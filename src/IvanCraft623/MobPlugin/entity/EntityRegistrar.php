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

namespace IvanCraft623\MobPlugin\entity;

use Closure;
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
use IvanCraft623\MobPlugin\entity\boss\Wither;
use IvanCraft623\MobPlugin\entity\golem\IronGolem;
use IvanCraft623\MobPlugin\entity\golem\SnowGolem;
use IvanCraft623\MobPlugin\entity\monster\CaveSpider;
use IvanCraft623\MobPlugin\entity\monster\Creeper;
use IvanCraft623\MobPlugin\entity\monster\Drowned;
use IvanCraft623\MobPlugin\entity\monster\Enderman;
use IvanCraft623\MobPlugin\entity\monster\Endermite;
use IvanCraft623\MobPlugin\entity\monster\Husk;
use IvanCraft623\MobPlugin\entity\monster\illager\Vindicator;
use IvanCraft623\MobPlugin\entity\monster\MagmaCube;
use IvanCraft623\MobPlugin\entity\monster\Silverfish;
use IvanCraft623\MobPlugin\entity\monster\skeleton\Bogged;
use IvanCraft623\MobPlugin\entity\monster\skeleton\Skeleton;
use IvanCraft623\MobPlugin\entity\monster\skeleton\Stray;
use IvanCraft623\MobPlugin\entity\monster\skeleton\WitherSkeleton;
use IvanCraft623\MobPlugin\entity\monster\Slime;
use IvanCraft623\MobPlugin\entity\monster\Spider;
use IvanCraft623\MobPlugin\entity\monster\Witch;
use IvanCraft623\MobPlugin\entity\monster\Zombie;
use IvanCraft623\MobPlugin\entity\monster\ZombifiedPiglin;
use IvanCraft623\MobPlugin\utils\Utils;
use pocketmine\entity\Entity;
use pocketmine\entity\EntityDataHelper as Helper;
use pocketmine\entity\EntityFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

/**
 * Registers the plugin's entities and custom attributes with PocketMine-MP.
 */
final class EntityRegistrar{

	public static function init() : void{
		CustomAttributes::register();
		self::registerEntities();
	}

	private static function registerEntities() : void{
		$factory = EntityFactory::getInstance();

		self::register($factory, Bat::class, static fn(World $world, CompoundTag $nbt) : Bat => new Bat(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Chicken::class, static fn(World $world, CompoundTag $nbt) : Chicken => new Chicken(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Cow::class, static fn(World $world, CompoundTag $nbt) : Cow => new Cow(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, MooshroomCow::class, static fn(World $world, CompoundTag $nbt) : MooshroomCow => new MooshroomCow(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Pig::class, static fn(World $world, CompoundTag $nbt) : Pig => new Pig(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Sheep::class, static fn(World $world, CompoundTag $nbt) : Sheep => new Sheep(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Axolotl::class, static fn(World $world, CompoundTag $nbt) : Axolotl => new Axolotl(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, IronGolem::class, static fn(World $world, CompoundTag $nbt) : IronGolem => new IronGolem(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, SnowGolem::class, static fn(World $world, CompoundTag $nbt) : SnowGolem => new SnowGolem(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, CaveSpider::class, static fn(World $world, CompoundTag $nbt) : CaveSpider => new CaveSpider(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Creeper::class, static fn(World $world, CompoundTag $nbt) : Creeper => new Creeper(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Enderman::class, static fn(World $world, CompoundTag $nbt) : Enderman => new Enderman(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Endermite::class, static fn(World $world, CompoundTag $nbt) : Endermite => new Endermite(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Silverfish::class, static fn(World $world, CompoundTag $nbt) : Silverfish => new Silverfish(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Slime::class, static fn(World $world, CompoundTag $nbt) : Slime => new Slime(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Spider::class, static fn(World $world, CompoundTag $nbt) : Spider => new Spider(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Zombie::class, static fn(World $world, CompoundTag $nbt) : Zombie => new Zombie(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Husk::class, static fn(World $world, CompoundTag $nbt) : Husk => new Husk(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Cod::class, static fn(World $world, CompoundTag $nbt) : Cod => new Cod(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Salmon::class, static fn(World $world, CompoundTag $nbt) : Salmon => new Salmon(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, TropicalFish::class, static fn(World $world, CompoundTag $nbt) : TropicalFish => new TropicalFish(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, GlowSquid::class, static fn(World $world, CompoundTag $nbt) : GlowSquid => new GlowSquid(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, MagmaCube::class, static fn(World $world, CompoundTag $nbt) : MagmaCube => new MagmaCube(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Bogged::class, static fn(World $world, CompoundTag $nbt) : Bogged => new Bogged(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Vindicator::class, static fn(World $world, CompoundTag $nbt) : Vindicator => new Vindicator(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, ZombifiedPiglin::class, static fn(World $world, CompoundTag $nbt) : ZombifiedPiglin => new ZombifiedPiglin(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Skeleton::class, static fn(World $world, CompoundTag $nbt) : Skeleton => new Skeleton(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Stray::class, static fn(World $world, CompoundTag $nbt) : Stray => new Stray(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, WitherSkeleton::class, static fn(World $world, CompoundTag $nbt) : WitherSkeleton => new WitherSkeleton(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Wither::class, static fn(World $world, CompoundTag $nbt) : Wither => new Wither(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Pufferfish::class, static fn(World $world, CompoundTag $nbt) : Pufferfish => new Pufferfish(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Drowned::class, static fn(World $world, CompoundTag $nbt) : Drowned => new Drowned(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, PolarBear::class, static fn(World $world, CompoundTag $nbt) : PolarBear => new PolarBear(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Rabbit::class, static fn(World $world, CompoundTag $nbt) : Rabbit => new Rabbit(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Witch::class, static fn(World $world, CompoundTag $nbt) : Witch => new Witch(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Wolf::class, static fn(World $world, CompoundTag $nbt) : Wolf => new Wolf(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Cat::class, static fn(World $world, CompoundTag $nbt) : Cat => new Cat(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Ocelot::class, static fn(World $world, CompoundTag $nbt) : Ocelot => new Ocelot(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Fox::class, static fn(World $world, CompoundTag $nbt) : Fox => new Fox(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Goat::class, static fn(World $world, CompoundTag $nbt) : Goat => new Goat(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Turtle::class, static fn(World $world, CompoundTag $nbt) : Turtle => new Turtle(Helper::parseLocation($nbt, $world), $nbt));
		self::register($factory, Panda::class, static fn(World $world, CompoundTag $nbt) : Panda => new Panda(Helper::parseLocation($nbt, $world), $nbt));
	}

	/**
	 * @phpstan-param class-string<Entity> $entityClass
	 * @phpstan-param Closure(World, CompoundTag) : Entity $creator
	 */
	private static function register(EntityFactory $factory, string $entityClass, Closure $creator) : void{
		//Did you know that bedrock entity's save ids are the same as network ids?
		$entityId = $entityClass::getNetworkTypeId();
		$factory->register($entityClass, $creator, [$entityId, Utils::getEntityNameFromId($entityId)]);
	}
}
