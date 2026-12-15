<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_06a707812b86fcae\kostamax27\loottable\condition;

use IvanCraft623\MobPlugin\libs\_06a707812b86fcae\kostamax27\loottable\LootContext;

interface LootCondition{

	public function test(LootContext $context) : bool;
}