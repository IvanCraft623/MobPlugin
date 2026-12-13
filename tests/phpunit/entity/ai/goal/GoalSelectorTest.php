<?php

/*
 *   __  __       _     _____  _             _
 *  |  \/  |     | |   |  __ \| |           (_)
 *  | \  / | ___ | |__ | |__) | |_   _  __ _ _ _ __
 *  | |\/| |/ _ \| '_ \|  ___/| | | | |/ _` | | '_ \
 *  | |  | | (_) | |_) | |    | | |_| | (_| | | | | |
 *  |_|  |_|\___/|_.__/|_|    |_|\__,_|\__, |_|_| |_|
 *                                      __/ |
 *                                     |___/
 *
 * A PocketMine-MP plugin that implements mobs AI.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 *
 * @author IvanCraft623
 */

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\entity\ai\goal;

use IvanCraft623\MobPlugin\CustomTimings;
use PHPUnit\Framework\TestCase;

final class GoalSelectorTest extends TestCase{
	public static function setUpBeforeClass() : void{
		CustomTimings::init();
	}

	public function testStartsTicksAndStopsGoal() : void{
		$selector = new GoalSelector();
		$goal = new StubGoal(usable: true, continuable: true);
		$wrapped = $selector->addGoal(1, $goal);

		$selector->tick();
		self::assertTrue($wrapped->isRunning());
		self::assertSame(1, $goal->starts);
		self::assertSame(1, $goal->ticks);
		self::assertSame(0, $goal->stops);

		$goal->continuable = false;
		$goal->usable = false;
		$selector->tick();
		self::assertFalse($wrapped->isRunning());
		self::assertSame(1, $goal->stops);
		self::assertSame(1, $goal->ticks);
	}

	public function testHigherPriorityPreemptsSharedFlag() : void{
		$selector = new GoalSelector();
		$low = new StubGoal(true, true, true, false, Goal::FLAG_MOVE);
		$high = new StubGoal(false, true, true, false, Goal::FLAG_MOVE);

		$lowWrapped = $selector->addGoal(2, $low);
		$highWrapped = $selector->addGoal(0, $high);

		$selector->tick();
		self::assertTrue($lowWrapped->isRunning());
		self::assertFalse($highWrapped->isRunning());

		$high->usable = true;
		$selector->tick();
		self::assertFalse($lowWrapped->isRunning());
		self::assertTrue($highWrapped->isRunning());
		self::assertSame(1, $low->stops);
		self::assertSame(1, $high->starts);
	}

	public function testEqualOrLowerPriorityCannotPreempt() : void{
		$selector = new GoalSelector();
		$first = new StubGoal(true, true, true, false, Goal::FLAG_MOVE);
		$equal = new StubGoal(true, true, true, false, Goal::FLAG_MOVE);
		$lower = new StubGoal(true, true, true, false, Goal::FLAG_MOVE);

		$firstWrapped = $selector->addGoal(2, $first);
		$equalWrapped = $selector->addGoal(2, $equal);
		$lowerWrapped = $selector->addGoal(3, $lower);

		$selector->tick();
		self::assertTrue($firstWrapped->isRunning());
		self::assertFalse($equalWrapped->isRunning());
		self::assertFalse($lowerWrapped->isRunning());
	}

	public function testUninterruptableGoalBlocksPreemption() : void{
		$selector = new GoalSelector();
		$low = new StubGoal(true, true, false, false, Goal::FLAG_MOVE);
		$high = new StubGoal(false, true, true, false, Goal::FLAG_MOVE);

		$lowWrapped = $selector->addGoal(2, $low);
		$highWrapped = $selector->addGoal(0, $high);

		$selector->tick();
		self::assertTrue($lowWrapped->isRunning());

		$high->usable = true;
		$selector->tick();
		self::assertTrue($lowWrapped->isRunning());
		self::assertFalse($highWrapped->isRunning());
		self::assertSame(0, $low->stops);
	}

	public function testIndependentFlagsRunTogether() : void{
		$selector = new GoalSelector();
		$move = new StubGoal(true, true, true, false, Goal::FLAG_MOVE);
		$look = new StubGoal(true, true, true, false, Goal::FLAG_LOOK);

		$moveWrapped = $selector->addGoal(1, $move);
		$lookWrapped = $selector->addGoal(2, $look);

		$selector->tick();
		self::assertTrue($moveWrapped->isRunning());
		self::assertTrue($lookWrapped->isRunning());
	}

	public function testDisabledFlagStopsRunningGoalAndBlocksStart() : void{
		$selector = new GoalSelector();
		$move = new StubGoal(true, true, true, false, Goal::FLAG_MOVE);
		$wrapped = $selector->addGoal(1, $move);

		$selector->tick();
		self::assertTrue($wrapped->isRunning());

		$selector->disableControlFlag(Goal::FLAG_MOVE);
		$selector->tick();
		self::assertFalse($wrapped->isRunning());
		self::assertSame(1, $move->stops);

		$selector->enableControlFlag(Goal::FLAG_MOVE);
		$selector->tick();
		self::assertTrue($wrapped->isRunning());
		self::assertSame(2, $move->starts);
	}

	public function testRemoveGoalStopsAndRemovesIt() : void{
		$selector = new GoalSelector();
		$goal = new StubGoal(true, true);
		$wrapped = $selector->addGoal(1, $goal);

		$selector->tick();
		self::assertTrue($wrapped->isRunning());

		$selector->removeGoal($goal);
		self::assertFalse($wrapped->isRunning());
		self::assertSame(1, $goal->stops);
		self::assertCount(0, $selector->getAvailableGoals());
		self::assertCount(0, $selector->getRunningGoals());
	}

	public function testTickRunningGoalsRespectsRequiresUpdateEveryTick() : void{
		$selector = new GoalSelector();
		$everyTick = new StubGoal(true, true, true, true, Goal::FLAG_MOVE);
		$throttled = new StubGoal(true, true, true, false, Goal::FLAG_LOOK);

		$selector->addGoal(1, $everyTick);
		$selector->addGoal(1, $throttled);

		$selector->tick();
		self::assertSame(1, $everyTick->ticks);
		self::assertSame(1, $throttled->ticks);

		$selector->tickRunningGoals(false);
		self::assertSame(2, $everyTick->ticks);
		self::assertSame(1, $throttled->ticks);

		$selector->tickRunningGoals(true);
		self::assertSame(3, $everyTick->ticks);
		self::assertSame(2, $throttled->ticks);
	}

	public function testStopRunningGoalsStopsAll() : void{
		$selector = new GoalSelector();
		$a = new StubGoal(true, true, true, false, Goal::FLAG_MOVE);
		$b = new StubGoal(true, true, true, false, Goal::FLAG_LOOK);

		$aWrapped = $selector->addGoal(1, $a);
		$bWrapped = $selector->addGoal(1, $b);

		$selector->tick();
		$selector->stopRunningGoals();

		self::assertFalse($aWrapped->isRunning());
		self::assertFalse($bWrapped->isRunning());
		self::assertSame(1, $a->stops);
		self::assertSame(1, $b->stops);
	}
}
