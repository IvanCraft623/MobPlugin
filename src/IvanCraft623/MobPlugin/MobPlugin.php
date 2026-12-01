<?php

/*
 *   __  __       _     _____  _             _
 *  |  \/  |     | |   |  __ \| |           (_)
 *  | \  / | ___ | |__ | |__) | |_   _  __ _ _ _ __
 *  | |\/| |/ _ \| '_ \|  ___/| | | | |/ _` | | '_ \
 *  | |  | | (_) | |_) | |    | | |_| | (_| | | | | |
 *  |_|  |_|\___/|_.__/|_|    |_|\__,_|\__, |_|_| |_|
 *                                      __/ |
 *                                     |___/
 *
 * A PocketMine-MP plugin that implements mobs AI.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 *
 * @author IvanCraft623
 */

declare(strict_types=1);

namespace IvanCraft623\MobPlugin;

use bStats\PocketmineMp\charts\DrilldownPie;
use bStats\PocketmineMp\charts\SingleLineChart;
use bStats\PocketmineMp\Metrics;

use IvanCraft623\MobPlugin\bed\BedListener;
use IvanCraft623\MobPlugin\block\ExtraBlockRegisterHelper;
use IvanCraft623\MobPlugin\despawning\DespawnListener;
use IvanCraft623\MobPlugin\despawning\DespawnRuleRegistry;
use IvanCraft623\MobPlugin\despawning\NaturalDespawnTask;
use IvanCraft623\MobPlugin\despawning\WorldDespawnPass;
use IvanCraft623\MobPlugin\entity\aquatic\TropicalFish;
use IvanCraft623\MobPlugin\entity\aquatic\TropicalFishPreset;
use IvanCraft623\MobPlugin\entity\EntityRegistrar;
use IvanCraft623\MobPlugin\entity\Mob;
use IvanCraft623\MobPlugin\entity\monster\Drowned;
use IvanCraft623\MobPlugin\item\ExtraItemRegisterHelper;
use IvanCraft623\MobPlugin\loot\LootTableRegistry;
use IvanCraft623\MobPlugin\memory\MemoryListener;
use IvanCraft623\MobPlugin\spawning\event\SpawnEventRegistry;
use IvanCraft623\MobPlugin\spawning\event\TropicalFishPresetSpawnEventMap;
use IvanCraft623\MobPlugin\spawning\event\VanillaSpawnEvents;
use IvanCraft623\MobPlugin\spawning\NaturalSpawnerTask;
use IvanCraft623\MobPlugin\spawning\parse\SpawnRulesParseException;
use IvanCraft623\MobPlugin\spawning\SpawnRuleRegistry;
use IvanCraft623\Pathfinder\execution\AsyncSearchExecutor;
use IvanCraft623\Pathfinder\execution\SearchExecutor;

use pocketmine\plugin\DisablePluginException;
use pocketmine\plugin\PluginBase;
use pocketmine\scheduler\ClosureTask;
use pocketmine\utils\Random;
use pocketmine\utils\SingletonTrait;
use Symfony\Component\Filesystem\Path;

use xenialdan\apibossbar\API as BossBarAPI;

use function count;
use function mt_rand;
use function strtolower;

class MobPlugin extends PluginBase {
	use SingletonTrait;

	private const BSTATS_PLUGIN_ID = 32915;

	private ?Random $random = null;

	private ?SearchExecutor $pathSearchExecutor = null;

	private int $totalEntitiesCount = 0;

	/** @var array<string, array<string, int>> */
	private array $entitiesStats = [];

	public function onLoad() : void {
		self::setInstance($this);
	}

	public function onEnable() : void {
		Settings::init();
		CustomTimings::init();

		$this->registerSpawnRules();
		$this->registerLootTables();
		EntityRegistrar::init();
		$this->registerMetrics();
		$this->registerNaturalSpawning();
		$this->registerNaturalDespawning();

		ExtraBlockRegisterHelper::init();
		ExtraItemRegisterHelper::init();

		BossBarAPI::load($this);

		$this->getServer()->getPluginManager()->registerEvents(new EventListener(), $this);
		$this->getServer()->getPluginManager()->registerEvents(new DespawnListener(DespawnRuleRegistry::getInstance()), $this);
		$this->getServer()->getPluginManager()->registerEvents(new MemoryListener(), $this);
		$this->getServer()->getPluginManager()->registerEvents(BedListener::getInstance(), $this);
	}

	/**
	 * Runs before anything else is registered, so a failure leaves nothing half set up.
	 */
	private function registerSpawnRules() : void{
		$path = Path::join($this->getResourceFolder(), "bedrock", "spawning", "spawn_rules.json");
		try{
			$warnings = SpawnRuleRegistry::getInstance()->registerVanilla($path);
		}catch(SpawnRulesParseException $e){
			$this->getLogger()->critical("Could not load the spawn rules from $path: " . $e->getMessage());
			throw new DisablePluginException();
		}
		foreach($warnings as $warning){
			$this->getLogger()->warning($warning);
		}
	}

	private function registerLootTables() : void{
		$registry = LootTableRegistry::getInstance();
		$registry->registerVanilla(Path::join($this->getResourceFolder(), "bedrock", "loot_tables.json"));

		// Plugins enabled after this one can still add the items the tables name, so they are built once all are.
		$this->getScheduler()->scheduleDelayedTask(new ClosureTask(function() use ($registry) : void{
			foreach($registry->warmUp() as $problem){
				$this->getLogger()->debug($problem);
			}
		}), 1);
	}

	/**
	 * What the mobs do for the spawn events beyond the registry's own.
	 */
	public static function registerSpawnEvents(SpawnEventRegistry $registry) : void{
		$registry->register(VanillaSpawnEvents::AS_RIDER, Drowned::class, static fn(Drowned $drowned) => $drowned->becomeRider());
		$registry->registerVariants(
			TropicalFish::class,
			TropicalFishPresetSpawnEventMap::getInstance()->getAll(),
			static function(TropicalFish $fish, TropicalFishPreset $preset) : void{
				$fish->setVariant($preset->getShape(), $preset->getPattern(), $preset->getBaseColor(), $preset->getPatternColor());
			}
		);
	}

	private function registerNaturalSpawning() : void{
		$settings = Settings::getGlobalSettings();

		self::registerSpawnEvents(SpawnEventRegistry::getInstance());

		$this->getScheduler()->scheduleRepeatingTask(new NaturalSpawnerTask(
			SpawnRuleRegistry::getInstance(),
			$settings->getMobNaturalSpawningMaxAttemptsPerTick(),
			$this->getServer()->getWorldManager()
		), 1);
	}

	private function registerNaturalDespawning() : void{
		$this->getScheduler()->scheduleRepeatingTask(new NaturalDespawnTask(DespawnRuleRegistry::getInstance(), $this->getServer()), WorldDespawnPass::CHECK_INTERVAL);
	}

	public function getRandom() : Random {
		if ($this->random === null) {
			$this->random = new Random(mt_rand());
		}
		return $this->random;
	}

	public function getPathSearchExecutor() : SearchExecutor{
		return $this->pathSearchExecutor ??= new AsyncSearchExecutor($this->getServer()->getAsyncPool(), $this->getLogger());
	}

	public function trackEntity(Mob $mob) : void {
		$this->totalEntitiesCount++;
		$categoryName = SpawnRuleRegistry::getInstance()->get($mob::getNetworkTypeId())?->getCategoryId() ?? "unknown";
		$mobName = strtolower($mob->getName());
		$this->entitiesStats[$categoryName][$mobName] =
			($this->entitiesStats[$categoryName][$mobName] ?? 0) + 1
		;
	}

	public function untrackEntity(Mob $mob) : void {
		$categoryName = SpawnRuleRegistry::getInstance()->get($mob::getNetworkTypeId())?->getCategoryId() ?? "unknown";
		$mobName = strtolower($mob->getName());
		if (isset($this->entitiesStats[$categoryName][$mobName])) {
			$this->totalEntitiesCount--;
			if (--$this->entitiesStats[$categoryName][$mobName] <= 0) {
				unset($this->entitiesStats[$categoryName][$mobName]);
			}

			if (count($this->entitiesStats[$categoryName]) <= 0) {
				unset($this->entitiesStats[$categoryName]);
			}
		}
	}

	private function registerMetrics() : void {
		$metrics = new Metrics($this, self::BSTATS_PLUGIN_ID);

		$metrics->addCustomChart(new SingleLineChart("mobs_alive", function() : int {
			return $this->totalEntitiesCount;
		}));

		$metrics->addCustomChart(new DrilldownPie("mobs_alive_category", function() : array {
			return $this->entitiesStats;
		}));
	}
}
