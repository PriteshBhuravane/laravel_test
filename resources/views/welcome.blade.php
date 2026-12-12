<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f5ef">
    <meta name="description"
        content="Pleximus helps software teams move from commit to production with a clearer, calmer release workflow.">
    <title>Pleximus - Release with confidence</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header class="site-header">
        <a class="brand" href="#top" aria-label="Pleximus home">
            <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span>pleximus</span>
        </a>
        <nav class="site-nav" aria-label="Main navigation">
            <a href="#workflow">Workflow</a>
            <a href="#principles">Principles</a>
            <a class="nav-cta" href="#workflow">Explore the flow <span aria-hidden="true">&nearr;</span></a>
        </nav>
    </header>

    <main id="top">
        <section class="hero page-width" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Release engineering, made clearer</p>
                <h1 id="hero-title">Ship good work.<br><span>Skip the drama.</span></h1>
                <p class="hero-intro">A dependable path from the first commit to production. Keep every check visible,
                    every handoff intentional, and every release moving.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#workflow">See the release flow <span
                            aria-hidden="true">&darr;</span></a>
                    <a class="text-link" href="#principles">What we optimize for <span
                            aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="hero-note"><span class="note-rule"></span><span>Built for teams that care how software gets
                        shipped.</span></div>
            </div>

            <div class="release-window" aria-label="Example release pipeline">
                <div class="window-topbar">
                    <div class="window-brand"><span class="mini-mark" aria-hidden="true"></span><span>release /
                            production</span></div>
                    <span class="live-state"><span></span> All systems go</span>
                </div>
                <div class="release-heading">
                    <div>
                        <p class="micro-label">LATEST RUN <span class="run-number">#418</span></p>
                        <h2>Deploy to production</h2>
                    </div>
                    <span class="success-badge"><span aria-hidden="true">&#10003;</span> Passed</span>
                </div>
                <div class="branch-row"><span class="branch-icon"
                        aria-hidden="true">&#9095;</span><code>main</code><span
                        class="branch-divider"></span><span>commit</span><code class="commit-id">a82c1f4</code><span
                        class="branch-author">by you</span></div>
                <div class="pipeline" role="list" aria-label="Pipeline stages">
                    <div class="pipeline-step is-complete" role="listitem">
                        <span class="step-icon" aria-hidden="true">&#10003;</span>
                        <span class="step-name">Build</span>
                        <span class="step-time">1m 24s</span>
                    </div>
                    <span class="pipeline-connector" aria-hidden="true"></span>
                    <div class="pipeline-step is-complete" role="listitem">
                        <span class="step-icon" aria-hidden="true">&#10003;</span>
                        <span class="step-name">Test</span>
                        <span class="step-time">3m 08s</span>
                    </div>
                    <span class="pipeline-connector" aria-hidden="true"></span>
                    <div class="pipeline-step is-complete" role="listitem">
                        <span class="step-icon" aria-hidden="true">&#10003;</span>
                        <span class="step-name">Review</span>
                        <span class="step-time">1m 16s</span>
                    </div>
                    <span class="pipeline-connector" aria-hidden="true"></span>
                    <div class="pipeline-step is-deployed" role="listitem">
                        <span class="step-icon" aria-hidden="true">&#8599;</span>
                        <span class="step-name">Deploy</span>
                        <span class="step-time">2m 54s</span>
                    </div>
                </div>
                <div class="window-footer">
                    <span><span class="footer-pulse"></span> Production is healthy</span>
                    <span class="duration">Total <strong>8m 42s</strong></span>
                </div>
                <div class="command-bar">
                    <code>pleximus release --environment production</code>
                    <button class="copy-button" type="button"
                        data-copy-command="pleximus release --environment production" aria-label="Copy release command"
                        title="Copy release command">
                        <span class="copy-icon" aria-hidden="true"></span>
                    </button>
                </div>
                <span class="copy-feedback" aria-live="polite"></span>
            </div>
            <span class="hero-index" aria-hidden="true">01 / RELEASE WITH INTENT</span>
        </section>

        <section class="signal-strip" aria-label="Release workflow stages">
            <div class="page-width signal-inner">
                <p>One clear path, from</p>
                <div class="signal-item"><span class="signal-number">01</span> Commit</div>
                <span class="signal-arrow" aria-hidden="true">&rarr;</span>
                <div class="signal-item"><span class="signal-number">02</span> Confidence</div>
                <span class="signal-arrow" aria-hidden="true">&rarr;</span>
                <div class="signal-item"><span class="signal-number">03</span> Production</div>
                <span class="signal-end">No mystery steps.</span>
            </div>
        </section>

        <section class="workflow-section page-width" id="workflow" aria-labelledby="workflow-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="section-index">01</span> The release path</p>
                    <h2 id="workflow-title">Small steps.<br>One reliable rhythm.</h2>
                </div>
                <p class="section-intro">A good pipeline does more than move code. It gives the whole team a shared view
                    of what is ready, what needs attention, and what happens next.</p>
            </div>
            <div class="workflow-grid">
                <article class="workflow-card card-build">
                    <span class="card-index">01 / BUILD</span>
                    <div class="card-graphic build-graphic" aria-hidden="true"><span class="build-block"></span><span
                            class="build-block"></span><span class="build-block"></span><span
                            class="build-line"></span><span class="build-cursor"></span></div>
                    <h3>Make every change count.</h3>
                    <p>Turn each commit into a repeatable, traceable build artifact.</p>
                </article>
                <article class="workflow-card card-verify">
                    <span class="card-index">02 / VERIFY</span>
                    <div class="card-graphic verify-graphic" aria-hidden="true"><span
                            class="verify-ring"><span>&#10003;</span></span><span class="verify-label">checks
                            passed</span></div>
                    <h3>Know before you ship.</h3>
                    <p>Run the checks that matter and make the result easy to understand.</p>
                </article>
                <article class="workflow-card card-release">
                    <span class="card-index">03 / RELEASE</span>
                    <div class="card-graphic release-graphic" aria-hidden="true"><span
                            class="release-track"></span><span class="release-node node-one"></span><span
                            class="release-node node-two"></span><span class="release-node node-three"></span><span
                            class="release-tag">live</span></div>
                    <h3>Move forward with context.</h3>
                    <p>Make deployments visible, predictable, and easy to roll forward.</p>
                </article>
            </div>
        </section>

        <section class="principles-section" id="principles" aria-labelledby="principles-title">
            <div class="page-width principles-inner">
                <div class="principles-copy">
                    <p class="eyebrow"><span class="section-index">02</span> Less friction, more focus</p>
                    <h2 id="principles-title">Good delivery<br>feels <span>uneventful.</span></h2>
                    <p>Release work should be boring in the best possible way: clear ownership, useful feedback, and a
                        dependable route back when a change needs another look.</p>
                    <a class="light-link" href="#top">Back to the beginning <span aria-hidden="true">&uarr;</span></a>
                </div>
                <div class="principles-list">
                    <div class="principle-row"><span class="principle-number">01</span>
                        <div>
                            <h3>Visible by default</h3>
                            <p>Every stage has a status. Every decision has a reason.</p>
                        </div><span class="principle-mark" aria-hidden="true">&#8599;</span>
                    </div>
                    <div class="principle-row"><span class="principle-number">02</span>
                        <div>
                            <h3>Repeatable on purpose</h3>
                            <p>The same process works on a quiet Tuesday and a busy launch day.</p>
                        </div><span class="principle-mark" aria-hidden="true">&#8599;</span>
                    </div>
                    <div class="principle-row"><span class="principle-number">03</span>
                        <div>
                            <h3>Designed for people</h3>
                            <p>Useful signals help teams act. Noise just slows them down.</p>
                        </div><span class="principle-mark" aria-hidden="true">&#8599;</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer page-width">
        <a class="brand footer-brand" href="#top" aria-label="Pleximus home"><span class="brand-mark"
                aria-hidden="true"><i></i><i></i><i></i><i></i></span><span>pleximus</span></a>
        <p>Make the path to production a little clearer.</p>
        <span class="footer-caption">RELEASE ENGINEERING / 2026</span>
    </footer>
</body>

</html>