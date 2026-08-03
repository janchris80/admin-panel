<?php
$active = 'dis';
$title = 'Home | Imagine Web LLC';
?>
<div class="sm:mt-8 mt-6 flex flex-col space-y-4">
    <div id="stat"></div>
</div>
<script>

    document.addEventListener('DOMContentLoaded', function () {

        // Connect to the SSE endpoint
        const eventSource = new EventSource('/server/1/stream-stats');

        // Listen for updates
        eventSource.onmessage = function (event) {
            const stats = JSON.parse(event.data);

            // Display the stats
            document.getElementById('stats').innerHTML = JSON.stringify(stats, null, 2);
        };

        // Handle errors
        eventSource.onerror = function (event) {
            console.error('SSE error:', event);
            eventSource.close();
        };
    })
</script>
