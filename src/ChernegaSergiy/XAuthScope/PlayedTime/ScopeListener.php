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

use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;
use DateInterval;
use DateTimeImmutable;
use pocketmine\event\Listener;
use supercrafter333\PlayedTime\PlayedTimeLoader;
use Throwable;

use function implode;

final class ScopeListener implements Listener {

    public function __construct(
        private readonly ScopeConfig $config,
    ) {}

    public function onFetchScopes(FetchScopesEvent $event): void {
        $wantPlaytime = $this->config->playtimeEnabled && $event->hasRequestedScope($this->config->playtimeScope);
        $wantSeconds = $this->config->secondsEnabled && $event->hasRequestedScope($this->config->secondsScope);

        if (!$wantPlaytime && !$wantSeconds) {
            return;
        }

        $manager = PlayedTimeLoader::getInstance()->getPlayedTimeManager();
        $player = $event->getPlayer();

        try {
            $total = $manager->getTotalTime($player ?? $event->getUsername());
        } catch (Throwable) {
            return;
        }

        if ($total === null) {
            return;
        }

        $totalSeconds = $this->intervalToSeconds($total);

        if ($wantPlaytime) {
            $sessionSeconds = null;
            if ($player !== null) {
                $sessionInterval = $manager->getSessionTime($player);
                if ($sessionInterval !== null) {
                    $sessionSeconds = $this->intervalToSeconds($sessionInterval);
                }
            }

            $event->setScopeValue($this->config->playtimeScope, [
                "total_seconds" => $totalSeconds,
                "formatted" => $this->formatInterval($total),
                "breakdown" => [
                    "years" => $total->y,
                    "months" => $total->m,
                    "days" => $total->d,
                    "hours" => $total->h,
                    "minutes" => $total->i,
                    "seconds" => $total->s,
                ],
                "session_seconds" => $sessionSeconds,
            ]);
        }

        if ($wantSeconds) {
            $event->setScopeValue($this->config->secondsScope, $totalSeconds);
        }
    }

    private function intervalToSeconds(DateInterval $interval): int {
        return (new DateTimeImmutable("@0"))->add($interval)->getTimestamp();
    }

    private function formatInterval(DateInterval $interval): string {
        $parts = [];
        if ($interval->y > 0) {
            $parts[] = $interval->y . "y";
        }
        if ($interval->m > 0) {
            $parts[] = $interval->m . "mo";
        }
        if ($interval->d > 0) {
            $parts[] = $interval->d . "d";
        }
        if ($interval->h > 0) {
            $parts[] = $interval->h . "h";
        }
        if ($interval->i > 0) {
            $parts[] = $interval->i . "m";
        }
        if ($interval->s > 0) {
            $parts[] = $interval->s . "s";
        }

        return $parts !== [] ? implode(" ", $parts) : "0s";
    }
}
