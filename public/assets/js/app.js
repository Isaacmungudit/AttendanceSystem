/**
 * Captures the device's GPS coordinates and posts to the given endpoint.
 * Used by employee check-in / check-out buttons.
 */
function captureLocationAndSubmit(endpoint, statusElId, onSuccess) {
    const statusEl = document.getElementById(statusElId);
    if (!statusEl) return;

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
                .catch(() => {
                    statusEl.textContent = 'Network error: could not reach server.';
                });
        },
        function () {
            statusEl.textContent = 'Location access denied or unavailable. Please enable GPS/location permissions.';
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

/** Confirmation prompt before a supervisor force-logs-out an employee. */
function confirmForceLogout(attendanceId, employeeName) {
    if (window.Swal) {
        Swal.fire({
            title: 'Force logout',
            text: 'Record a reason for logging out ' + employeeName + '.',
            input: 'textarea',
            inputPlaceholder: 'Reason',
            inputAttributes: {
                'aria-label': 'Reason'
            },
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Force logout',
            confirmButtonColor: '#dc3545',
            inputValidator: function (value) {
                if (!value || value.trim().length < 3) {
                    return 'Please provide a valid reason.';
                }
                return null;
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                submitForceLogout(attendanceId, result.value);
            }
        });
        return;
    }

    const reason = prompt('Reason for forcing logout of ' + employeeName + ' (required):');
    if (reason === null) return; // cancelled
    if (reason.trim().length < 3) {
        alert('Please provide a valid reason.');
        return;
    }

    submitForceLogout(attendanceId, reason);
}

function submitForceLogout(attendanceId, reason) {
    fetch('/AttendanceSystem/api/force_logout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'attendance_id=' + encodeURIComponent(attendanceId) + '&reason=' + encodeURIComponent(reason)
    })
        .then(res => res.json())
        .then(data => {
            if (window.Swal) {
                Swal.fire({
                    icon: data.success ? 'success' : 'error',
                    text: data.message
                }).then(function () {
                    if (data.success) window.location.reload();
                });
                return;
            }

            alert(data.message);
            if (data.success) window.location.reload();
        })
        .catch(() => {
            if (window.Swal) {
                Swal.fire({ icon: 'error', text: 'Network error: could not reach server.' });
                return;
            }
            alert('Network error: could not reach server.');
        });
}
