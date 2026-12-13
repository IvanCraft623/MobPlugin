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

use pocketmine\entity\AttributeFactory;

final class CustomAttributes {
	public const MP_PREFIX = "mobplugin:";

	public const ATTACK_KNOCKBACK = self::MP_PREFIX . "attack_knockback";
	public const AIR_MOVEMENT = self::MP_PREFIX . "air_movement";

	private const FLOAT_MAX = 3.4028234663852886E+38; //largest single-precision float

	public static function register() : void{
		$factory = AttributeFactory::getInstance();

		$factory->register(self::ATTACK_KNOCKBACK, 0.00, self::FLOAT_MAX, 0.4, false);
		$factory->register(self::AIR_MOVEMENT, 0.00, self::FLOAT_MAX, 0.02, false);
	}
}
