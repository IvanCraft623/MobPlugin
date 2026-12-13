<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_c8e3a099ca1c08c2\kostamax27\loottable\condition;

use IvanCraft623\MobPlugin\libs\_c8e3a099ca1c08c2\kostamax27\loottable\LootContext;

interface LootCondition{

	public function test(LootContext $context) : bool;
}