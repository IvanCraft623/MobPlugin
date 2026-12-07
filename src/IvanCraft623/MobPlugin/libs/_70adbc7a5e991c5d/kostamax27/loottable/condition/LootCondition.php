<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_70adbc7a5e991c5d\kostamax27\loottable\condition;

use IvanCraft623\MobPlugin\libs\_70adbc7a5e991c5d\kostamax27\loottable\LootContext;

interface LootCondition{

	public function test(LootContext $context) : bool;
}