<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_d07f217b60f58ca2\kostamax27\loottable\entry;

use IvanCraft623\MobPlugin\libs\_d07f217b60f58ca2\kostamax27\loottable\LootContext;
use pocketmine\item\Item;

interface LootEntry{

	/**
	 * @return list<Item>
	 */
	public function generate(LootContext $context) : array;
}