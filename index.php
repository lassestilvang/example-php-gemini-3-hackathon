<?php
$deadline = strtotime("February 10, 2026 02:00:00 GMT+1");
$now = time();
$diff = $deadline - $now;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gemini 3 Hackathon | Build What's Next</title>
    <link rel="stylesheet" href="style.css">
    <meta name="description" content="Join the global Gemini 3 Hackathon and push the boundaries of AI with Google DeepMind.">
</head>
<body>

<header class="hero">
    <h1>GEMINI 3</h1>
    <p>Push the boundaries of AI. Enhance reasoning, unlock multimodality, and reduce latency.</p>
    <div class="cta-group">
        <a href="details.php" class="btn btn-primary">Join the Competition</a>
        <a href="https://gemini3.devpost.com/" target="_blank" class="btn btn-outline" style="margin-left: 10px;">Visit Devpost</a>
    </div>
</header>

<main class="container">
    <section class="glass-card">
        <h2 style="text-align: center; margin-bottom: 2rem;">Submission Deadline</h2>
        <div class="countdown" id="countdown">
            <div class="countdown-item">
                <span class="count-num" id="days">--</span>
                <span class="count-label">Days</span>
            </div>
            <div class="countdown-item">
                <span class="count-num" id="hours">--</span>
                <span class="count-label">Hours</span>
            </div>
            <div class="countdown-item">
                <span class="count-num" id="minutes">--</span>
                <span class="count-label">Minutes</span>
            </div>
            <div class="countdown-item">
                <span class="count-num" id="seconds">--</span>
                <span class="count-label">Seconds</span>
            </div>
        </div>
        
        <div style="margin-top: 3rem; text-align: center;">
            <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto;">
                A global hackathon hosted by Google DeepMind inviting developers to push the boundaries of AI using the Gemini 3 model family.
            </p>
        </div>
    </section>

    <section style="margin-top: 5rem;">
        <h2 style="text-align: center; font-size: 2.5rem;">Prizes</h2>
        <div class="grid">
            <div class="prize-card">
                <h3>$50,000</h3>
                <p>Grand Prize Winner</p>
                <small>+ 30-min interview with AI Futures Fund</small>
            </div>
            <div class="prize-card">
                <h3>$20,000</h3>
                <p>Second Place</p>
                <small>+ Social promotion</small>
            </div>
            <div class="prize-card">
                <h3>$10,000</h3>
                <p>Third Place</p>
                <small>+ Global exposure</small>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="details.php" class="btn btn-primary">View Full Breakdown</a>
        </div>
    </section>
</main>

<footer>
    <p>&copy; 2026 Gemini 3 Hackathon Showcase. Powered by Google DeepMind.</p>
</footer>

<script>
    const deadline = new Date("Feb 10, 2026 02:00:00 GMT+0100").getTime();

    function updateCountdown() {
        const now = new Date().getTime();
        const diff = deadline - now;

        if (diff > 0) {
            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('days').innerText = d;
            document.getElementById('hours').innerText = h;
            document.getElementById('minutes').innerText = m;
            document.getElementById('seconds').innerText = s;
        } else {
            document.getElementById('countdown').innerHTML = "<h3>Submissions Closed</h3>";
        }
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
</script>

</body>
</html>
