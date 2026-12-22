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

namespace IvanCraft623\MobPlugin\metrics;

use IvanCraft623\MobPlugin\libs\_117cd6d6f21640e9\bStats\PocketmineMp\charts\DrilldownPie;
use IvanCraft623\MobPlugin\libs\_117cd6d6f21640e9\bStats\PocketmineMp\charts\SingleLineChart;
use IvanCraft623\MobPlugin\libs\_117cd6d6f21640e9\bStats\PocketmineMp\Metrics;
use IvanCraft623\MobPlugin\entity\Mob;
use IvanCraft623\MobPlugin\MobPlugin;
use IvanCraft623\MobPlugin\spawning\SpawnRuleRegistry;
use pocketmine\world\WorldManager;
use function array_map;
use function array_sum;
use function strtolower;

/**
 * Reports the mobs alive to bStats, counted when it asks.
 */
final class MobMetrics{

	private const BSTATS_PLUGIN_ID = 32915;

	public static function init() : void{
		$plugin = MobPlugin::getInstance();
		$worlds = $plugin->getServer()->getWorldManager();
		$metrics = new Metrics($plugin, self::BSTATS_PLUGIN_ID);

		$metrics->addCustomChart(new SingleLineChart("mobs_alive", static fn() : int => array_sum(array_map(array_sum(...), self::countMobs($worlds)))));
		$metrics->addCustomChart(new DrilldownPie("mobs_alive_category", static fn() : array => self::countMobs($worlds)));
	}

	/**
	 * @phpstan-return array<string, array<string, int>> mobs alive by category id and name
	 */
	private static function countMobs(WorldManager $worlds) : array{
		$rules = SpawnRuleRegistry::getInstance();
		$counts = [];
		foreach($worlds->getWorlds() as $world){
			foreach($world->getEntities() as $entity){
				if(!$entity instanceof Mob){
					continue;
				}

				$category = $rules->get($entity::getNetworkTypeId())?->getCategoryId() ?? "unknown";
				$name = strtolower($entity->getName());
				$counts[$category][$name] = ($counts[$category][$name] ?? 0) + 1;
			}
		}

		return $counts;
	}
}