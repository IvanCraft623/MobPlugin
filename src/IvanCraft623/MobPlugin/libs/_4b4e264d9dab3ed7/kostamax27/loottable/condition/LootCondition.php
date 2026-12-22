<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_4b4e264d9dab3ed7\kostamax27\loottable\condition;

use IvanCraft623\MobPlugin\libs\_4b4e264d9dab3ed7\kostamax27\loottable\LootContext;

interface LootCondition{

	public function test(LootContext $context) : bool;
}