<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_d07f217b60f58ca2\kostamax27\loottable\condition;

use IvanCraft623\MobPlugin\libs\_d07f217b60f58ca2\kostamax27\loottable\LootContext;

interface LootCondition{

	public function test(LootContext $context) : bool;
}