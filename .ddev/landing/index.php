<?php
/**
 * DDEV Development Environment Landing Page
 * nr_saml_auth - TYPO3 SAML Authentication Extension
 *
 * @author Lufox Digital GmbH
 *
 * SPDX-License-Identifier: GPL-2.0-or-later
 * SPDX-FileCopyrightText: Lufox Digital GmbH
 */

// Get git information
$gitBranch = trim(shell_exec('git rev-parse --abbrev-ref HEAD 2>/dev/null') ?? 'unknown');
$gitCommit = trim(shell_exec('git rev-parse --short HEAD 2>/dev/null') ?? 'unknown');
$gitRemote = trim(shell_exec('git config --get remote.origin.url 2>/dev/null') ?? '');

// Extract GitHub repo info for PR link
$prUrl = '';
$repoUrl = '';
if (preg_match('/github\.com[:\\/]([^\\/]+)\\/([^\\/]+?)(?:\\.git)?$/', $gitRemote, $matches)) {
    $owner = $matches[1];
    $repo = $matches[2];
    $repoUrl = "https://github.com/{$owner}/{$repo}";
    if ($gitBranch !== 'main' && $gitBranch !== 'master') {
        // Check if there's an open PR for this branch
        $prUrl = "{$repoUrl}/pulls?q=head:{$gitBranch}";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nr_saml_auth - DDEV Development Environment</title>
    <link rel="icon" href="lufox_kopf_blau-favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        /* Lufox tokens, light surface */
        :root {
            --lx-surface-100: #F5F3EE;
            --lx-surface-000: #FFFFFF;
            --lx-surface-inverse: #15171C;
            --lx-ink: #15171C;
            --lx-ink-muted: #3D4048;
            --lx-ink-subtle: #5F626A;
            --lx-line: #15171C1F;
            --lx-brand-blue: #2563EB;
            --lx-brand-blue-light: #60A5FA;
            --lx-on-blue: #FFFFFF;
            --lx-focus-ring: #2563EB;
            --lx-ring-hover: inset 0 0 0 1.5px #15171C;
            --lx-font-display: Manrope, "Helvetica Neue", Arial, sans-serif;
            --lx-font-text: "IBM Plex Sans", system-ui, sans-serif;
            --lx-font-mono: "IBM Plex Mono", ui-monospace, monospace;
            --lx-radius-sm: 4px;
            /* fixed values of the dark surface (commands box, footer) */
            --lx-dark-ink: #F5F3EE;
            --lx-dark-ink-subtle: #9A9DA4;
            --lx-dark-surface-000: #1F2228;
        }
        /* Lufox tokens, dark surface */
        @media (prefers-color-scheme: dark) {
            :root {
                --lx-surface-100: #15171C;
                --lx-surface-000: #1F2228;
                --lx-surface-inverse: #1F2228;
                --lx-ink: #F5F3EE;
                --lx-ink-muted: #C5C7CC;
                --lx-ink-subtle: #9A9DA4;
                --lx-line: #F5F3EE1F;
                --lx-focus-ring: #60A5FA;
                --lx-ring-hover: inset 0 0 0 1.5px #F5F3EE;
            }
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: var(--lx-font-text);
            font-size: 16px;
            background: var(--lx-surface-100);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--lx-ink);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        .container { width: 100%; max-width: 900px; margin: 0 auto; padding: 2rem; flex: 1; }
        a:focus-visible { outline: 2px solid var(--lx-focus-ring); outline-offset: 3px; border-radius: 2px; }

        /* Header with Lufox branding */
        .header {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--lx-line);
        }
        .logo {
            display: block;
            height: 32px;
            margin-bottom: 1.5rem;
        }
        .logo img {
            height: 100%;
            width: auto;
            display: block;
        }
        h1 {
            font-family: var(--lx-font-display);
            font-size: clamp(32px, 4.6vw, 48px);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--lx-ink);
        }
        .subtitle {
            color: var(--lx-ink-muted);
            font-size: 18px;
            margin-top: 0.25rem;
        }

        /* Git info banner */
        .git-info {
            background: var(--lx-brand-blue);
            color: var(--lx-on-blue);
            border-radius: var(--lx-radius-sm);
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .git-info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .git-info-label {
            font-size: 16px;
            font-weight: 500;
        }
        .git-info-value {
            font-family: var(--lx-font-mono);
            font-weight: 500;
        }
        .git-info a {
            color: var(--lx-on-blue);
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .git-info a:hover {
            text-decoration-thickness: 2px;
        }
        .git-info a:focus-visible {
            outline-color: var(--lx-on-blue);
        }

        /* Credentials box */
        .credentials-box {
            background: var(--lx-surface-000);
            border-left: 4px solid var(--lx-brand-blue);
            border-radius: var(--lx-radius-sm);
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        .credentials-box h3 {
            font-family: var(--lx-font-display);
            font-weight: 700;
            color: var(--lx-ink);
            margin-bottom: 0.5rem;
            font-size: 20px;
            letter-spacing: -0.005em;
        }
        .credentials-box code {
            background: var(--lx-surface-100);
            padding: 0.2rem 0.5rem;
            border-radius: var(--lx-radius-sm);
            font-family: var(--lx-font-mono);
            font-size: 16px;
        }

        /* Grid layout */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Cards */
        .card {
            background: var(--lx-surface-000);
            border-radius: var(--lx-radius-sm);
            padding: 1.5rem;
            transition: box-shadow 0.2s;
        }
        .card:hover {
            box-shadow: var(--lx-ring-hover);
        }
        .card h2 {
            font-family: var(--lx-font-display);
            font-size: clamp(22px, 2vw, 28px);
            line-height: 1.2;
            font-weight: 700;
            letter-spacing: -0.015em;
            margin-bottom: 1rem;
            color: var(--lx-ink);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .card a {
            display: block;
            color: var(--lx-ink);
            font-weight: 600;
            text-decoration: none;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--lx-line);
            transition: color 0.2s;
        }
        .card a:last-child { border-bottom: none; }
        .card a:hover { color: var(--lx-focus-ring); }
        .card a span {
            color: var(--lx-ink-subtle);
            font-weight: 400;
            font-size: 16px;
        }

        /* Badge */
        .badge {
            display: inline-block;
            background: var(--lx-brand-blue);
            color: var(--lx-on-blue);
            padding: 0.15rem 0.5rem;
            border-radius: var(--lx-radius-sm);
            font-family: var(--lx-font-text);
            font-size: 16px;
            line-height: 1.25;
            font-weight: 500;
            letter-spacing: 0;
        }

        /* Commands box */
        .commands-box {
            background: var(--lx-surface-inverse);
            color: var(--lx-dark-ink);
            border-radius: var(--lx-radius-sm);
            padding: 1.5rem;
        }
        .commands-box h3 {
            font-family: var(--lx-font-display);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 20px;
            letter-spacing: -0.005em;
        }
        .commands-box code {
            background: rgba(245, 243, 238, 0.1);
            padding: 0.2rem 0.5rem;
            border-radius: var(--lx-radius-sm);
            font-family: var(--lx-font-mono);
            font-size: 16px;
            color: var(--lx-brand-blue-light);
        }
        .commands-box p {
            line-height: 2;
        }

        /* Footer on the dark surface */
        .footer {
            background: #15171C;
            color: var(--lx-dark-ink-subtle);
            padding: 2rem;
            font-size: 16px;
        }
        .footer-inner {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .footer-logo { height: 24px; width: auto; display: block; }
        .footer nav { display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: center; }
        .footer a {
            color: var(--lx-dark-ink-subtle);
            text-decoration: none;
        }
        .footer a:hover {
            color: var(--lx-brand-blue-light);
        }
        .footer a:focus-visible {
            outline-color: var(--lx-brand-blue-light);
        }

        @media (prefers-reduced-motion: reduce) {
            .card, .card a { transition: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <picture class="logo">
                <source srcset="lufox_horizontal_blau-weiss.svg" media="(prefers-color-scheme: dark)">
                <img src="lufox_horizontal_schwarz-blau.svg" alt="Lufox Digital GmbH" width="128" height="32">
            </picture>
            <div>
                <h1>nr_saml_auth</h1>
                <p class="subtitle">TYPO3 SAML Authentication Extension</p>
            </div>
        </header>

        <div class="git-info">
            <div class="git-info-item">
                <span class="git-info-label">Branch</span>
                <span class="git-info-value">
                    <?php if ($repoUrl): ?>
                        <a href="<?= htmlspecialchars($repoUrl) ?>/tree/<?= htmlspecialchars($gitBranch) ?>" target="_blank"><?= htmlspecialchars($gitBranch) ?></a>
                    <?php else: ?>
                        <?= htmlspecialchars($gitBranch) ?>
                    <?php endif; ?>
                </span>
            </div>
            <div class="git-info-item">
                <span class="git-info-label">Commit</span>
                <span class="git-info-value">
                    <?php if ($repoUrl): ?>
                        <a href="<?= htmlspecialchars($repoUrl) ?>/commit/<?= htmlspecialchars($gitCommit) ?>" target="_blank"><?= htmlspecialchars($gitCommit) ?></a>
                    <?php else: ?>
                        <?= htmlspecialchars($gitCommit) ?>
                    <?php endif; ?>
                </span>
            </div>
            <?php if ($prUrl && $gitBranch !== 'main' && $gitBranch !== 'master'): ?>
            <div class="git-info-item">
                <span class="git-info-label">PR</span>
                <span class="git-info-value">
                    <a href="<?= htmlspecialchars($prUrl) ?>" target="_blank">View PRs</a>
                </span>
            </div>
            <?php endif; ?>
        </div>

        <div class="credentials-box">
            <h3>Backend Credentials</h3>
            <p>Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>Joh316!</code></p>
        </div>

        <div class="grid">
            <div class="card">
                <h2>TYPO3 13.4 LTS</h2>
                <a href="https://v13.nr-saml-auth.ddev.site/">
                    Frontend <span>v13.nr-saml-auth.ddev.site</span>
                </a>
                <a href="https://v13.nr-saml-auth.ddev.site/typo3/">
                    Backend <span>/typo3/</span>
                </a>
            </div>

            <div class="card">
                <h2>TYPO3 14.3 LTS <span class="badge">Latest</span></h2>
                <a href="https://v14.nr-saml-auth.ddev.site/">
                    Frontend <span>v14.nr-saml-auth.ddev.site</span>
                </a>
                <a href="https://v14.nr-saml-auth.ddev.site/typo3/">
                    Backend <span>/typo3/</span>
                </a>
            </div>

            <div class="card">
                <h2>Documentation</h2>
                <a href="https://docs.nr-saml-auth.ddev.site/">
                    Local Docs <span>Run: ddev docs</span>
                </a>
                <?php if ($repoUrl): ?>
                <a href="<?= htmlspecialchars($repoUrl) ?>" target="_blank">
                    GitHub <span>Source repository</span>
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="commands-box">
            <h3>Quick Commands</h3>
            <p>
                <code>make up</code> Start DDEV + install all TYPO3 versions<br>
                <code>make test</code> Run tests &nbsp;|&nbsp;
                <code>make lint</code> Check code style &nbsp;|&nbsp;
                <code>make ci</code> Full CI pipeline
            </p>
        </div>

    </div>

    <footer class="footer">
        <div class="footer-inner">
            <img class="footer-logo" src="lufox_horizontal_blau-weiss.svg" alt="Lufox" width="96" height="24">
            <nav aria-label="Legal">
                <span>&copy; <?= date('Y') ?> <a href="https://www.lufox.de/" target="_blank">Lufox Digital GmbH</a></span>
                <a href="https://www.lufox.de/impressum/" target="_blank">Impressum</a>
                <a href="https://www.lufox.de/datenschutz/" target="_blank">Datenschutz</a>
            </nav>
        </div>
    </footer>
</body>
</html>
