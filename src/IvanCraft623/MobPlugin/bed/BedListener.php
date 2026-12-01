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

namespace IvanCraft623\MobPlugin\bed;

use IvanCraft623\MobPlugin\entity\SleepsWithOwner;
use pocketmine\block\Bed;
use pocketmine\block\Block;
use pocketmine\entity\Entity;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerBedLeaveEvent;
use pocketmine\event\world\WorldUnloadEvent;
use pocketmine\player\Player;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\Position;
use pocketmine\world\World;
use WeakMap;
use WeakReference;
use function count;

/**
 * The pet that claims each bed to sleep with its owner.
 */
final class BedListener implements Listener{
	use SingletonTrait;

	/**
	 * @var WeakMap<World, array<int, WeakReference<Entity&SleepsWithOwner>>>
	 *      the pet by bed block hash; weak, so a claim never keeps a pet or a world alive
	 */
	private WeakMap $claims;

	private function __construct(){
		$this->claims = new WeakMap();
	}

	/**
	 * Gives the bed to the pet, unless another pet has it.
	 *
	 * @return bool whether the pet has the bed
	 */
	public function claim(Position $bed, Entity&SleepsWithOwner $pet) : bool{
		$world = $bed->getWorld();
		$hash = World::blockHash($bed->getFloorX(), $bed->getFloorY(), $bed->getFloorZ());
		$claims = $this->claims[$world] ?? [];
		$claimant = ($claims[$hash] ?? null)?->get();
		if ($claimant !== null && $claimant !== $pet && !$claimant->isClosed()) {
			return false;
		}

		$claims[$hash] = WeakReference::create($pet);
		$this->claims[$world] = $claims;

		return true;
	}

	public function release(Position $bed, Entity&SleepsWithOwner $pet) : void{
		$world = $bed->getWorld();
		$claims = $this->claims[$world] ?? null;
		if ($claims === null) {
			return;
		}

		$hash = World::blockHash($bed->getFloorX(), $bed->getFloorY(), $bed->getFloorZ());
		if (($claims[$hash] ?? null)?->get() === $pet) {
			unset($claims[$hash]);
			if (count($claims) === 0) {
				unset($this->claims[$world]);
			} else {
				$this->claims[$world] = $claims;
			}
		}
	}

	/**
	 * @priority MONITOR
	 */
	public function onWorldUnload(WorldUnloadEvent $event) : void{
		unset($this->claims[$event->getWorld()]);
	}

	/**
	 * @priority MONITOR
	 */
	public function onPlayerBedLeave(PlayerBedLeaveEvent $event) : void{
		$bed = $event->getBed()->getPosition();
		$world = $bed->getWorld();
		$claims = $this->claims[$world] ?? null;
		if ($claims === null) {
			return;
		}

		$hash = World::blockHash($bed->getFloorX(), $bed->getFloorY(), $bed->getFloorZ());
		$pet = ($claims[$hash] ?? null)?->get();
		unset($claims[$hash]);
		if (count($claims) === 0) {
			unset($this->claims[$world]);
		} else {
			$this->claims[$world] = $claims;
		}
		if ($pet !== null && !$pet->isClosed() && self::isNaturalWake($event->getPlayer(), $event->getBed())) {
			$pet->onOwnerWakeUp();
		}
	}

	/**
	 * Whether the night was skipped, which sets the time of day to 0: the only wake-up vanilla doesn't force.
	 */
	private static function isNaturalWake(Player $player, Block $bed) : bool{
		return $bed instanceof Bed && $player->getWorld()->getTimeOfDay() === 0;
	}
}
