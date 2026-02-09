<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competition Details | Gemini 3 Hackathon</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .details-header {
            padding: 8rem 0 4rem;
            text-align: center;
            background: linear-gradient(to bottom, #111, var(--bg-dark));
        }
        .content-section {
            margin-bottom: 4rem;
        }
        h2 {
            border-bottom: 2px solid var(--primary);
            display: inline-block;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
        }
        ul {
            list-style: none;
            padding-left: 0;
        }
        li {
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
        }
        li::before {
            content: "✦";
            color: var(--primary);
            margin-right: 1rem;
        }
        .back-link {
            margin-bottom: 2rem;
            display: inline-block;
            color: var(--primary);
            text-decoration: none;
        }
    </style>
</head>
<body>

<header class="details-header">
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Home</a>
        <h1>Competition Details</h1>
        <p>Everything you need to know to win.</p>
    </div>
</header>

<main class="container">
    <div class="glass-card" style="margin-top: 0; padding: 4rem;">
        
        <section class="content-section">
            <h2>Key Themes</h2>
            <ul>
                <li><strong>Machine Learning/AI:&nbsp;</strong> Innovative use of Gemini 3 model family.</li>
                <li><strong>Open Ended:&nbsp;</strong> Build anything that pushes the medium forward.</li>
                <li><strong>Social Good:&nbsp;</strong> Projects that make a positive impact on the world.</li>
            </ul>
        </section>

        <section class="content-section">
            <h2>Requirements</h2>
            <ul>
                <li>Must leverage the <strong>&nbsp;Gemini 3 API</strong>.</li>
                <li>Strictly for <strong>&nbsp;new applications&nbsp;</strong> built during the hackathon.</li>
                <li>Public code repository (GitHub/GitLab).</li>
                <li>Video demonstration (max 3 minutes).</li>
            </ul>
        </section>

        <section class="content-section">
            <h2>Judging Criteria</h2>
            <div class="grid" style="margin-top: 1rem; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="prize-card">
                    <h4>Technical Execution (40%)</h4>
                </div>
                <div class="prize-card">
                    <h4>Innovation (30%)</h4>
                </div>
                <div class="prize-card">
                    <h4>Potential Impact (20%)</h4>
                </div>
                <div class="prize-card">
                    <h4>Presentation (10%)</h4>
                </div>
            </div>
        </section>

        <section style="text-align: center; margin-top: 4rem;">
            <a href="https://gemini3.devpost.com/" target="_blank" class="btn btn-primary">Register on Devpost</a>
        </section>
    </div>
</main>

<footer>
    <p>&copy; 2026 Gemini 3 Hackathon Showcase. Powered by Google DeepMind.</p>
</footer>

</body>
</html>
