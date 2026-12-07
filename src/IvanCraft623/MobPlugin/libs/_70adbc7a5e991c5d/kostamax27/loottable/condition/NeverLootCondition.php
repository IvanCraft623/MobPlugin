<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_70adbc7a5e991c5d\kostamax27\loottable\condition;

use IvanCraft623\MobPlugin\libs\_70adbc7a5e991c5d\kostamax27\loottable\LootContext;

final class NeverLootCondition implements LootCondition{

	private static self $instance;

	public static function instance() : self{
		return self::$instance ??= new self();
	}

	private function __construct(){
	}

	public function test(LootContext $context) : bool{
		return false;
	}
}