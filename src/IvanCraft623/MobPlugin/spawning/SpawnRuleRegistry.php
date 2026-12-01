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

namespace IvanCraft623\MobPlugin\spawning;

use IvanCraft623\MobPlugin\data\bedrock\VanillaEntitySizes;
use IvanCraft623\MobPlugin\entity\ambient\Bat;
use IvanCraft623\MobPlugin\entity\animal\Axolotl;
use IvanCraft623\MobPlugin\entity\animal\Cat;
use IvanCraft623\MobPlugin\entity\animal\Chicken;
use IvanCraft623\MobPlugin\entity\animal\Cow;
use IvanCraft623\MobPlugin\entity\animal\Fox;
use IvanCraft623\MobPlugin\entity\animal\Goat;
use IvanCraft623\MobPlugin\entity\animal\MooshroomCow;
use IvanCraft623\MobPlugin\entity\animal\Ocelot;
use IvanCraft623\MobPlugin\entity\animal\Panda;
use IvanCraft623\MobPlugin\entity\animal\Pig;
use IvanCraft623\MobPlugin\entity\animal\PolarBear;
use IvanCraft623\MobPlugin\entity\animal\Rabbit;
use IvanCraft623\MobPlugin\entity\animal\Sheep;
use IvanCraft623\MobPlugin\entity\animal\Turtle;
use IvanCraft623\MobPlugin\entity\animal\Wolf;
use IvanCraft623\MobPlugin\entity\aquatic\Cod;
use IvanCraft623\MobPlugin\entity\aquatic\GlowSquid;
use IvanCraft623\MobPlugin\entity\aquatic\Pufferfish;
use IvanCraft623\MobPlugin\entity\aquatic\Salmon;
use IvanCraft623\MobPlugin\entity\aquatic\TropicalFish;
use IvanCraft623\MobPlugin\entity\monster\CaveSpider;
use IvanCraft623\MobPlugin\entity\monster\Creeper;
use IvanCraft623\MobPlugin\entity\monster\Drowned;
use IvanCraft623\MobPlugin\entity\monster\Enderman;
use IvanCraft623\MobPlugin\entity\monster\Husk;
use IvanCraft623\MobPlugin\entity\monster\MagmaCube;
use IvanCraft623\MobPlugin\entity\monster\skeleton\Bogged;
use IvanCraft623\MobPlugin\entity\monster\skeleton\Skeleton;
use IvanCraft623\MobPlugin\entity\monster\skeleton\Stray;
use IvanCraft623\MobPlugin\entity\monster\skeleton\WitherSkeleton;
use IvanCraft623\MobPlugin\entity\monster\Slime;
use IvanCraft623\MobPlugin\entity\monster\Spider;
use IvanCraft623\MobPlugin\entity\monster\Witch;
use IvanCraft623\MobPlugin\entity\monster\Zombie;
use IvanCraft623\MobPlugin\entity\monster\ZombifiedPiglin;
use IvanCraft623\MobPlugin\spawning\condition\AllOf;
use IvanCraft623\MobPlugin\spawning\condition\AnyOf;
use IvanCraft623\MobPlugin\spawning\condition\BiomeTagCondition;
use IvanCraft623\MobPlugin\spawning\condition\BlockLightCondition;
use IvanCraft623\MobPlugin\spawning\condition\HeightCondition;
use IvanCraft623\MobPlugin\spawning\condition\LightChanceCondition;
use IvanCraft623\MobPlugin\spawning\condition\MoonPhaseChanceCondition;
use IvanCraft623\MobPlugin\spawning\condition\Not;
use IvanCraft623\MobPlugin\spawning\condition\SlimeChunkCondition;
use IvanCraft623\MobPlugin\spawning\condition\SpawnCondition;
use IvanCraft623\MobPlugin\spawning\parse\SpawnRulesParseException;
use IvanCraft623\MobPlugin\spawning\parse\SpawnRulesParser;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\entity\Squid;
use pocketmine\math\Vector3;
use pocketmine\utils\AssumptionFailedError;
use pocketmine\utils\SingletonTrait;
use pocketmine\utils\Utils;
use pocketmine\world\World;
use function array_map;
use function array_values;
use function count;

/**
 * @phpstan-import-type SpawnFactory from SpawnRules
 */
final class SpawnRuleRegistry{
	use SingletonTrait;

	private const SLIME_SURFACE_BIOME_TAG = "spawns_slimes_on_surface";

	/** @phpstan-var array<string, SpawnRules> */
	private array $rules = [];

	private int $revision = 0;

	/**
	 * @throws \InvalidArgumentException if the identifier already has rules, or the category is not registered
	 */
	public function register(SpawnRules $rules, bool $override = false) : void{
		$identifier = $rules->getIdentifier();
		if(!$override && isset($this->rules[$identifier])){
			throw new \InvalidArgumentException("Spawn rules for \"$identifier\" are already registered");
		}
		$categoryId = $rules->getCategoryId();
		if(!MobCategoryRegistry::getInstance()->has($categoryId)){
			throw new \InvalidArgumentException("Spawn rules for \"$identifier\": unknown mob category \"$categoryId\"");
		}
		$this->rules[$identifier] = $rules;
		$this->revision++;
	}

	/**
	 * @phpstan-return list<string> non-fatal problems found in the rules, for the caller to log
	 * @phpstan-throws SpawnRulesParseException
	 */
	public function registerVanilla(string $spawnRulesPath) : array{
		$parser = SpawnRulesParser::createVanilla();
		$parsed = $parser->parseFile($spawnRulesPath);

		$unknownTags = $parser->getUnknownBiomeTags();
		if(!BiomeTagMap::getInstance()->isKnownTag(self::SLIME_SURFACE_BIOME_TAG)){
			$unknownTags[] = self::SLIME_SURFACE_BIOME_TAG;
		}
		$warnings = array_map(
			static fn(string $tag) : string => "Spawn rules test the biome tag \"$tag\", which no biome has: those tests never match",
			$unknownTags
		);

		// Ambient, animals & aquatic
		$this->registerVanillaMob($parsed, Bat::class);
		$this->registerVanillaMob($parsed, Chicken::class);
		$this->registerVanillaMob($parsed, Cow::class);
		$this->registerVanillaMob($parsed, MooshroomCow::class);
		$this->registerVanillaMob($parsed, Pig::class);
		$this->registerVanillaMob($parsed, Sheep::class);
		$this->registerVanillaMob($parsed, Axolotl::class);
		$this->registerVanillaMob($parsed, PolarBear::class);
		$this->registerVanillaMob($parsed, Rabbit::class);
		$this->registerVanillaMob($parsed, Wolf::class);
		$this->registerVanillaMob($parsed, Cat::class);
		$this->registerVanillaMob($parsed, Ocelot::class);
		$this->registerVanillaMob($parsed, Fox::class);
		$this->registerVanillaMob($parsed, Goat::class);
		$this->registerVanillaMob($parsed, Turtle::class);
		$this->registerVanillaMob($parsed, Panda::class);
		$this->registerVanillaMob($parsed, Cod::class);
		$this->registerVanillaMob($parsed, Salmon::class);
		$this->registerVanillaMob($parsed, TropicalFish::class);
		$this->registerVanillaMob($parsed, GlowSquid::class);
		$this->registerVanillaMob($parsed, Pufferfish::class);
		$this->registerVanillaMob($parsed, Squid::class); // implemented by PocketMine-MP

		// Slimes (vanilla hardcodes slime chunk & swamp moon-phase rules in the engine)
		$this->registerVanillaMob($parsed, Slime::class, new AnyOf([
			new AllOf([
				new HeightCondition(null, 38),
				new SlimeChunkCondition(),
			]),
			new AllOf([
				new HeightCondition(50, 68),
				new BiomeTagCondition(self::SLIME_SURFACE_BIOME_TAG),
				new Not(new LightChanceCondition(8)), // the darker, the likelier
				new MoonPhaseChanceCondition(),
			]),
		]));
		$this->registerVanillaMob($parsed, MagmaCube::class);

		// Monsters (vanilla hardcodes the block-light rule in the engine)
		//TODO: the Nether has its own rule, and thunderstorms darken the sky
		$monsterLight = new BlockLightCondition(0, 0);
		$this->registerVanillaMob($parsed, CaveSpider::class, $monsterLight);
		$this->registerVanillaMob($parsed, Creeper::class, $monsterLight);
		$this->registerVanillaMob($parsed, Enderman::class, $monsterLight);
		$this->registerVanillaMob($parsed, Spider::class, $monsterLight);
		$this->registerVanillaMob($parsed, Zombie::class, $monsterLight);
		$this->registerVanillaMob($parsed, Husk::class, $monsterLight);
		$this->registerVanillaMob($parsed, Bogged::class, $monsterLight);
		$this->registerVanillaMob($parsed, ZombifiedPiglin::class, $monsterLight);
		$this->registerVanillaMob($parsed, Skeleton::class, $monsterLight);
		$this->registerVanillaMob($parsed, Stray::class, $monsterLight);
		$this->registerVanillaMob($parsed, WitherSkeleton::class, $monsterLight);
		$this->registerVanillaMob($parsed, Drowned::class, $monsterLight);
		$this->registerVanillaMob($parsed, Witch::class, $monsterLight);

		return $warnings;
	}

	/**
	 * @phpstan-param array<string, array{string, list<SpawnRuleGroup>}> $parsed
	 * @phpstan-param class-string<Entity>                               $entityClass
	 */
	private function registerVanillaMob(array $parsed, string $entityClass, SpawnCondition ...$extraConditions) : void{
		$identifier = $entityClass::getNetworkTypeId();
		if(!isset($parsed[$identifier])){
			throw new AssumptionFailedError("No vanilla spawn rules found for \"$identifier\"");
		}
		[$categoryId, $groups] = $parsed[$identifier];

		if(count($extraConditions) !== 0){
			$extra = array_values($extraConditions);
			$groups = array_map(static fn(SpawnRuleGroup $group) : SpawnRuleGroup => $group->withConditions($extra), $groups);
		}

		$size = VanillaEntitySizes::get($identifier) ?? self::getLargestSize($identifier) ?? throw new AssumptionFailedError("No vanilla collision box data for found for \"$identifier\"");
		$this->register(new SpawnRules($identifier, $categoryId, $groups, self::createFactory($entityClass), $size));
	}

	/**
	 * For the entities that only declare the boxes of their variants (babies, adults).
	 */
	private static function getLargestSize(string $identifier) : ?EntitySizeInfo{
		$largest = null;
		foreach(VanillaEntitySizes::getAll($identifier) as $size){
			if($largest === null || $size->getWidth() * $size->getHeight() > $largest->getWidth() * $largest->getHeight()){
				$largest = $size;
			}
		}

		return $largest;
	}

	/**
	 * @phpstan-param class-string<Entity> $entityClass
	 * @phpstan-return SpawnFactory
	 */
	private static function createFactory(string $entityClass) : \Closure{
		return static fn(World $world, Vector3 $pos, SpawnRuleGroup $group) : Entity => new $entityClass(Location::fromObject($pos, $world, Utils::getRandomFloat() * 360.0));
	}

	public function unregister(string $identifier) : void{
		if(isset($this->rules[$identifier])){
			unset($this->rules[$identifier]);
			$this->revision++;
		}
	}

	public function get(string $identifier) : ?SpawnRules{
		return $this->rules[$identifier] ?? null;
	}

	/**
	 * @phpstan-return array<string, SpawnRules>
	 */
	public function getAll() : array{
		return $this->rules;
	}

	/**
	 * Drops every cached rule evaluation. Call it when state read by a
	 * CacheableCondition changes.
	 */
	public function invalidateCache() : void{
		$this->revision++;
	}

	public function getRevision() : int{
		return $this->revision;
	}
}
