<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_c8e3a099ca1c08c2\kostamax27\loottable\pool;

use IvanCraft623\MobPlugin\libs\_c8e3a099ca1c08c2\kostamax27\loottable\LootContext;
use pocketmine\item\Item;

interface LootPool{

	/**
	 * @return list<Item>
	 */
	public function generate(LootContext $context) : array;
}