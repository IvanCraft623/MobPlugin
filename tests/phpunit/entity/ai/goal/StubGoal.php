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

namespace IvanCraft623\MobPlugin\entity\ai\goal;

final class StubGoal extends Goal{
	public int $starts = 0;
	public int $stops = 0;
	public int $ticks = 0;

	public function __construct(
		public bool $usable = true,
		public bool $continuable = true,
		public bool $interruptable = true,
		public bool $everyTick = false,
		int ...$flags
	){
		$this->setFlags(...$flags);
	}

	public function canUse() : bool{
		return $this->usable;
	}

	public function canContinueToUse() : bool{
		return $this->continuable;
	}

	public function isInterruptable() : bool{
		return $this->interruptable;
	}

	public function requiresUpdateEveryTick() : bool{
		return $this->everyTick;
	}

	public function start() : void{
		$this->starts++;
	}

	public function stop() : void{
		$this->stops++;
	}

	public function tick() : void{
		$this->ticks++;
	}
}
