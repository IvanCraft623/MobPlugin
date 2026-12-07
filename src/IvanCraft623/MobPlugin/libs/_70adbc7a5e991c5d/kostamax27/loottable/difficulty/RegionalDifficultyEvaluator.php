<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_70adbc7a5e991c5d\kostamax27\loottable\difficulty;

use IvanCraft623\MobPlugin\libs\_70adbc7a5e991c5d\kostamax27\loottable\LootContext;

interface RegionalDifficultyEvaluator{

	/**
	 * Returns the regional difficulty in effect for a roll.
	 *
	 * @return float 0.0-1.0
	 */
	public function evaluate(LootContext $context) : float;
}