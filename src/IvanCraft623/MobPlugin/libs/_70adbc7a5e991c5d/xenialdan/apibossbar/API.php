<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_70adbc7a5e991c5d\xenialdan\apibossbar;

use pocketmine\plugin\Plugin;

class API
{

	/**
	 * Needs to be run by plugins using the virion in onEnable(), used to register a listener for BossBarPacket
	 * @param Plugin $plugin
	 */
	public static function load(Plugin $plugin) : void
	{
		//Handle packets related to boss bars
		PacketListener::register($plugin);
	}
}