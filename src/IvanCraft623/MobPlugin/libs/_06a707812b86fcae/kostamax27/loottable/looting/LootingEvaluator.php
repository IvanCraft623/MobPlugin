<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_06a707812b86fcae\kostamax27\loottable\looting;

use IvanCraft623\MobPlugin\libs\_06a707812b86fcae\kostamax27\loottable\LootContext;

interface LootingEvaluator{

	/**
	 * Returns the looting level in effect for a roll.
	 *
	 * @return int<0, max>
	 */
	public function evaluate(LootContext $context) : int;
}