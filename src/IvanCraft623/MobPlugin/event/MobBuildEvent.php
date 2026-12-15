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

namespace IvanCraft623\MobPlugin\event;

use pocketmine\entity\Living;
use pocketmine\event\Cancellable;
use pocketmine\event\CancellableTrait;
use pocketmine\event\Event;
use pocketmine\world\BlockTransaction;
use pocketmine\world\Position;

/**
 * Called when a block pattern is about to become a mob. Cancelling it leaves the blocks where they are.
 */
class MobBuildEvent extends Event implements Cancellable{
	use CancellableTrait;

	/**
	 * @param class-string<Living> $mobClass
	 */
	public function __construct(
		private readonly string $mobClass,
		private readonly Position $position,
		private readonly BlockTransaction $transaction,
		private readonly ?Living $builder
	){
	}

	/**
	 * @return class-string<Living>
	 */
	public function getMobClass() : string{
		return $this->mobClass;
	}

	/**
	 * The block that completed the pattern.
	 */
	public function getPosition() : Position{
		return $this->position;
	}

	/**
	 * The blocks of the pattern that will be removed.
	 */
	public function getTransaction() : BlockTransaction{
		return $this->transaction;
	}

	public function getBuilder() : ?Living{
		return $this->builder;
	}
}
