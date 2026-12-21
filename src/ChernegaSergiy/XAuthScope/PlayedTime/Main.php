<?php

/*
 *
 * __  __    _         _   _       ____
 * \ \/ /   / \  _   _| |_| |__   / ___|  ___ ___  _ __   ___
 *  \  /   / _ \| | | | __| '_ \  \___ \ / __/ _ \| '_ \ / _ \
 *  /  \  / ___ \ |_| | |_| | | |  ___) | (_| (_) | |_) |  __/
 * /_/\_\/_/   \_\__,_|\__|_| |_| |____/ \___\___/| .__/ \___|
 *                                                |_|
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
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\PlayedTime;

use ChernegaSergiy\XAuth\Presentation\Scope\ScopePlugin;
use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;
use DateInterval;
use DateTimeImmutable;
use supercrafter333\PlayedTime\PlayedTimeLoader;
use Throwable;

use function implode;

final class Main extends ScopePlugin {

    protected function getDefaultScopes(): array {
        return [
            "playtime" => "playtime",
            "seconds" => "playtime:seconds",
        ];
    }

    protected function resolveScopes(FetchScopesEvent $event): void {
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

        if ($this->scopes->isRequested($event, "playtime")) {
            $sessionSeconds = null;
            if ($player !== null) {
                $sessionInterval = $manager->getSessionTime($player);
                if ($sessionInterval !== null) {
                    $sessionSeconds = $this->intervalToSeconds($sessionInterval);
                }
            }

            $this->scopes->set($event, "playtime", [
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

        $this->scopes->set($event, "seconds", $totalSeconds);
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
