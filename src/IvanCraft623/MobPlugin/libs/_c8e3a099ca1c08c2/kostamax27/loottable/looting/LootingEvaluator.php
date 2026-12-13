<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_c8e3a099ca1c08c2\kostamax27\loottable\looting;

use IvanCraft623\MobPlugin\libs\_c8e3a099ca1c08c2\kostamax27\loottable\LootContext;

interface LootingEvaluator{

	/**
	 * Returns the looting level in effect for a roll.
	 *
	 * @return int<0, max>
	 */
	public function evaluate(LootContext $context) : int;
}