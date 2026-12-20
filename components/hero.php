<section class="hero container" id="top" aria-labelledby="heroTitle">
    <div class="hero-scroll-scene">
    <div class="hero-stage">
        <div class="hero-scenography" aria-hidden="true">
            <span class="hero-scene-coordinate">FIG. 01 — J/A</span>
            <svg class="hero-orbit" viewBox="0 0 600 600" fill="none">
                <g stroke="currentColor" stroke-width=".75">
                    <?php for ($orbit = 0; $orbit < 18; $orbit++): ?>
                    <ellipse cx="300" cy="300" rx="<?= 65 + $orbit * 10 ?>" ry="240" style="--orbit-angle:<?= $orbit * 10 ?>deg;--orbit-scale:<?= number_format(240 / (65 + $orbit * 10), 4, '.', '') ?>"/>
                    <?php endfor; ?>
                </g>
                <circle cx="300" cy="60" r="5" fill="currentColor"/>
            </svg>
            <span class="hero-scene-axis"></span>
        </div>
        <div class="hero-title-wrap">
            <div class="hero-type-space">
            <div class="hero-title-motion">
            <h1 class="hero-title<?= $editorial['headline'][0] === 'Creo' ? ' hero-short' : '' ?>" id="heroTitle">
                <span class="hero-opening"><span><?= htmlspecialchars($editorial['headline'][0]) ?></span></span>
                <span class="hero-middle"><span class="hero-connector"><?= htmlspecialchars($editorial['headline'][1]) ?></span><svg class="hero-simplicity" viewBox="0 0 100 100" fill="none" aria-hidden="true" focusable="false">
                    <g class="simplicity-lines" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <path class="simplicity-line" d="M30 38h40"/>
                        <path class="simplicity-line" d="M30 50h40"/>
                        <path class="simplicity-line" d="M30 62h40"/>
                    </g>
                    <path class="simplicity-check" d="m30 50 14 14 28-28" pathLength="1" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg></span>
                <span class="hero-ending"><span><?php $heroEnding = $editorial['headline'][2]; ?><?= htmlspecialchars(str_ends_with($heroEnding, '.') ? substr($heroEnding, 0, -1) : $heroEnding) ?><?php if (str_ends_with($heroEnding, '.')): ?><span class="hero-ending-dot">.</span><?php endif; ?></span></span>
            </h1>
            </div>
            <a class="ai-nav" href="<?= htmlspecialchars($urlFor('ai')) ?>">
                <span class="ai-invite">
                    <span class="ai-top">TOP</span>
                    <strong><?= $lang === 'es' ? 'Skills de IA' : 'AI skills' ?></strong>
                    <span class="ai-link"><?= $lang === 'es' ? 'Ver aquí' : 'See more' ?> <span aria-hidden="true">↗</span></span>
                </span>
            </a>
            </div>
            <p class="hero-identity"><?= $lang === 'es' ? 'Diseño y desarrollo por' : 'Design and development by' ?>
                <a href="<?= htmlspecialchars($urlFor('about')) ?>" data-section="about"><?= htmlspecialchars($profile['name']) ?> ↘</a>
            </p>
        </div>
        <?php require __DIR__ . '/featured.php'; ?>
    <div class="hero-sequence" aria-label="<?= htmlspecialchars($editorial['hero_sequence']) ?>">
        <a class="scroll-link micro" href="<?= htmlspecialchars($urlFor('projects')) ?>" data-section="projects"><span class="circle-arrow" aria-hidden="true">↓</span><?= htmlspecialchars($lang === 'es' ? 'Ver proyectos' : 'View projects') ?></a>
        <button type="button" class="hero-replay micro" hidden aria-label="<?= htmlspecialchars($editorial['hero_replay']) ?>"><span aria-hidden="true">↺</span><span><?= htmlspecialchars($editorial['hero_replay']) ?></span></button>
        <span class="hero-sequence-track" aria-hidden="true"><span></span></span>
    </div>
    </div>
    </div>
</section>
