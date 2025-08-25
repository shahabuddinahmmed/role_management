@if(session('alert'))
<div class="alert alert-{{ session('alert')['type'] }} alert-dismissible fade show" role="alert" id="autoCloseAlert">
    <strong>{{ session('alert')['title'] }}</strong> {{ session('alert')['message'] }}
    <span class="countdown-timer" id="countdownTimer">15</span> seconds
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    var alertElement = document.getElementById('autoCloseAlert');
    var countdownElement = document.getElementById('countdownTimer');
    var countdownTime = 15; // seconds

    if (alertElement && countdownElement) {
        var countdownInterval = setInterval(function() {
            countdownTime--;
            countdownElement.textContent = countdownTime;

            if (countdownTime <= 0) {
                clearInterval(countdownInterval);
                var alert = new bootstrap.Alert(alertElement);
                alert.close();
            }
        }, 1000); // Update every 1 second
    }
});
</script>