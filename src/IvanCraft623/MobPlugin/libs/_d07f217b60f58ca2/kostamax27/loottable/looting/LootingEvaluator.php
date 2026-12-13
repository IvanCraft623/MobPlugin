<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_d07f217b60f58ca2\kostamax27\loottable\looting;

use IvanCraft623\MobPlugin\libs\_d07f217b60f58ca2\kostamax27\loottable\LootContext;

interface LootingEvaluator{

	/**
	 * Returns the looting level in effect for a roll.
	 *
	 * @return int<0, max>
	 */
	public function evaluate(LootContext $context) : int;
}