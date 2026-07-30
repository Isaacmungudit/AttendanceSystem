/**
 * Captures the device's GPS coordinates and posts to the given endpoint.
 * Used by employee check-in / check-out buttons.
 */
function captureLocationAndSubmit(endpoint, statusElId, onSuccess) {
    const statusEl = document.getElementById(statusElId);
    statusEl.textContent = 'Requesting device location...';

    if (!navigator.geolocation) {
        statusEl.textContent = 'Geolocation is not supported by this browser.';
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function (position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            statusEl.textContent = 'Location captured. Submitting...';

            fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'lat=' + encodeURIComponent(lat) + '&lng=' + encodeURIComponent(lng)
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        statusEl.textContent = data.message;
                        if (onSuccess) onSuccess(data);
                        setTimeout(() => window.location.reload(), 900);
                    } else {
                        statusEl.textContent = 'Error: ' + data.message;
                    }
                })
                .catch(err => {
                    statusEl.textContent = 'Network error: could not reach server.';
                });
        },
        function (error) {
            statusEl.textContent = 'Location access denied or unavailable. Please enable GPS/location permissions.';
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

/** Confirmation prompt before a supervisor force-logs-out an employee. */
function confirmForceLogout(attendanceId, employeeName) {
    const reason = prompt('Reason for forcing logout of ' + employeeName + ' (required):');
    if (reason === null) return; // cancelled
    if (reason.trim().length < 3) {
        alert('Please provide a valid reason.');
        return;
    }

    fetch('/AttendanceSystem/api/force_logout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'attendance_id=' + encodeURIComponent(attendanceId) + '&reason=' + encodeURIComponent(reason)
    })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.success) window.location.reload();
        })
        .catch(() => alert('Network error: could not reach server.'));
}
