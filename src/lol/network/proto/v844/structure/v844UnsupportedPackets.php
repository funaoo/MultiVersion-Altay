<?php

declare(strict_types=1);

namespace lol\network\proto\v844\structure;

final class v844UnsupportedPackets
{

	private const FIRST_UNSUPPORTED_ID = 328;

	private function __construct()
	{

	}

	public static function isUnsupported(int $packetId) : bool
	{
		return $packetId >= self::FIRST_UNSUPPORTED_ID;
	}
}
