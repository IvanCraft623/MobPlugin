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

use IvanCraft623\MobPlugin\entity\ambient\Bat;
use IvanCraft623\MobPlugin\entity\animal\Panda;
use IvanCraft623\MobPlugin\entity\monster\Zombie;
use PHPUnit\Framework\TestCase;
use pocketmine\entity\AttributeFactory;
use pocketmine\entity\EntityFactory;

final class EntityRegistrarTest extends TestCase{
	public function testInitRegistersEntitiesAndAttributes() : void{
		EntityRegistrar::init();

		$attributes = AttributeFactory::getInstance();
		self::assertNotNull($attributes->get(CustomAttributes::ATTACK_KNOCKBACK));
		self::assertNotNull($attributes->get(CustomAttributes::AIR_MOVEMENT));

		$entities = EntityFactory::getInstance();
		self::assertTrue($entities->isRegistered(Bat::class));
		self::assertTrue($entities->isRegistered(Zombie::class));
		self::assertTrue($entities->isRegistered(Panda::class));
	}
}
