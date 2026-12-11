<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - util
 *
 * timeDisplay.php
 *
 * This file contains helper functions for formatting.
 *
 ******************************************************************************/

function formatTime($minutes) {
    if ($minutes < 60) {
        return $minutes . ' min';
    }

    $hours = intdiv($minutes, 60);
    $remainingMinutes = $minutes % 60;

    if ($remainingMinutes === 0) {
        return $hours . ' hr';
    } else {
        return $hours . ' hr ' . $remainingMinutes . ' min';
    }
}