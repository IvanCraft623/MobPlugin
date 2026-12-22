<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_117cd6d6f21640e9\kostamax27\loottable\function;

use IvanCraft623\MobPlugin\libs\_117cd6d6f21640e9\kostamax27\loottable\LootContext;
use pocketmine\item\Item;

final class SetLoreLootFunction implements LootFunction{

	/**
	 * @param list<string> $lore
	 */
	public function __construct(
		readonly public array $lore
	){}

	public function apply(Item $item, LootContext $context) : Item{
		$item->setLore($this->lore);
		return $item;
	}
}