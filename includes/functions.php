<?php
/**
 * General-purpose helpers used across the app.
 */

/** Escape output for safe HTML display. */
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Haversine formula: distance in METERS between two GPS coordinates.
 * Used to check whether a check-in/out happened within a work site's geofence.
 */
function distance_meters($lat1, $lng1, $lat2, $lng2) {
    $earthRadius = 6371000; // meters

    $lat1 = deg2rad($lat1);
    $lng1 = deg2rad($lng1);
    $lat2 = deg2rad($lat2);
    $lng2 = deg2rad($lng2);

    $dLat = $lat2 - $lat1;
    $dLng = $lng2 - $lng1;

    $a = sin($dLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dLng / 2) ** 2;
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $earthRadius * $c;
}

/**
 * Given a lat/lng, find the nearest registered work site and whether the
 * point falls inside its geofence radius.
 * Returns ['site_id' => int|null, 'within_geofence' => bool|null]
 */
function check_geofence($conn, $lat, $lng) {
    $result = mysqli_query($conn, "SELECT id, latitude, longitude, radius_meters FROM work_sites");
    $best = null;
    $bestDistance = null;

    while ($site = mysqli_fetch_assoc($result)) {
        $dist = distance_meters($lat, $lng, $site['latitude'], $site['longitude']);
        if ($bestDistance === null || $dist < $bestDistance) {
            $bestDistance = $dist;
            $best = $site;
        }
    }

    if ($best === null) {
        return ['site_id' => null, 'within_geofence' => null];
    }

    return [
        'site_id' => $best['id'],
        'within_geofence' => $bestDistance <= $best['radius_meters'],
    ];
}

/** Set a one-time flash message shown on the next page load. */
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Render and clear the flash message, if any. */
function render_flash() {
    if (empty($_SESSION['flash'])) {
        return;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $class = $flash['type'] === 'error' ? 'alert-danger' : 'alert-success';
    echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">'
        . h($flash['message'])
        . '<button type="button" class="close" data-dismiss="alert" aria-label="Close">'
        . '<span aria-hidden="true">&times;</span>'
        . '</button></div>';
}
