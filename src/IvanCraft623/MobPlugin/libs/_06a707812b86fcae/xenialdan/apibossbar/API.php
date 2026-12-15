<?php

declare(strict_types=1);

namespace IvanCraft623\MobPlugin\libs\_06a707812b86fcae\xenialdan\apibossbar;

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