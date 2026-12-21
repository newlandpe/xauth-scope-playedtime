<?php

/*
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\PlayedTime;

use pocketmine\utils\Config;

use function is_bool;
use function is_string;

final class ScopeConfig {

    public function __construct(
        public readonly bool $playtimeEnabled,
        public readonly string $playtimeScope,
        public readonly bool $secondsEnabled,
        public readonly string $secondsScope,
    ) {}

    public static function fromConfig(Config $config): self {
        return new self(
            playtimeEnabled: self::readBool($config, "scopes.playtime.enabled", true),
            playtimeScope: self::readString($config, "scopes.playtime.name", "playtime"),
            secondsEnabled: self::readBool($config, "scopes.seconds.enabled", true),
            secondsScope: self::readString($config, "scopes.seconds.name", "playtime:seconds"),
        );
    }

    private static function readBool(Config $config, string $path, bool $default): bool {
        $value = $config->getNested($path, $default);
        return is_bool($value) ? $value : $default;
    }

    private static function readString(Config $config, string $path, string $default): string {
        $value = $config->getNested($path, $default);
        return is_string($value) && $value !== "" ? $value : $default;
    }
}
