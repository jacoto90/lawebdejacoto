<?php /** @var array $profile */ /** @var array $editorial */ ?>
<section class="section about-section" id="about" aria-labelledby="aboutTitle">
    <div class="container">
        <div class="section-kicker micro"><span>02 / <?= htmlspecialchars($t['about_title']) ?></span><span><?= htmlspecialchars($editorial['about_label']) ?></span></div>
        <div class="about-intro" data-reveal>
            <div class="creator-art">
                <svg class="creator-lines" viewBox="0 0 500 500" fill="none" stroke="currentColor" aria-hidden="true">
                    <?php for ($i = 0; $i < 13; $i++): ?>
                        <ellipse cx="250" cy="250" rx="242" ry="176" transform="rotate(<?= $i * 10 - 60 ?> 250 250)"/>
                    <?php endfor; ?>
                </svg>
                <img class="creator-portrait" src="<?= htmlspecialchars($imageFor($profile['cv_photo'] ?? 'images/perfil_joseangel_linkedin.jpg')) ?>" loading="lazy" alt="<?= htmlspecialchars(sprintf($seoCopy['portrait_alt'], $profile['name'])) ?>">
                <span class="creator-star" aria-hidden="true">✳</span>
                <a class="creator-golf" href="<?= htmlspecialchars($urlFor('hobby')) ?>" data-section="hobby" aria-label="<?= htmlspecialchars($editorial['golf_alt'] . ' · ' . $t['hobby_title']) ?>">
                    <img src="<?= htmlspecialchars($imageFor($profile['golf_photo'])) ?>" loading="lazy" alt="">
                    <span aria-hidden="true">↗</span>
                </a>
            </div>
            <div class="creator">
                <?php $greeting = explode("\n", str_replace('\\n', "\n", $editorial['about_heading']), 2); ?>
                <h2 id="aboutTitle"><?= htmlspecialchars($greeting[0]) ?>
                    <?php if (isset($greeting[1])): ?><span><?= nl2br(htmlspecialchars($greeting[1])) ?></span><?php endif; ?>
                </h2>
                <strong><?= htmlspecialchars($profile['name']) ?></strong>
                <span><?= htmlspecialchars($profile['role'][$lang] ?? $profile['role']['es']) ?></span>
                <p><?= htmlspecialchars($t['about_text']) ?></p>
                <div class="hero-actions">
                    <a class="text-link" href="/cv.php?lang=<?= htmlspecialchars($lang) ?>&print=1" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($t['hero_generate_cv_pdf']) ?> <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="<?= htmlspecialchars($profile['cv']) ?>" download="<?= htmlspecialchars($profile['cv_download_name'] ?? 'CV.pdf') ?>"><?= htmlspecialchars($t['hero_download_cv']) ?> <span aria-hidden="true">↓</span></a>
                </div>
            </div>
        </div>
        <div class="highlight-grid">
            <?php foreach ($profile['highlights'] as $highlight): ?><div class="highlight-card" data-reveal><strong><?= htmlspecialchars($highlight['metric']) ?></strong><span class="micro"><?= htmlspecialchars($highlight['label'][$lang] ?? $highlight['label']['es']) ?></span></div><?php endforeach; ?>
        </div>
        <?php require __DIR__ . '/specialties.php'; ?>
        <div class="about-details">
            <div class="education"><h3 class="micro"><?= htmlspecialchars($t['studies_title']) ?></h3><div class="studies-list"><?php foreach ($profile['studies'] as $study): ?><article class="study-item"><span class="micro"><?= htmlspecialchars($study['period'][$lang] ?? $study['period']['es']) ?></span><h4><?= htmlspecialchars($study['title'][$lang] ?? $study['title']['es']) ?></h4><p><?= htmlspecialchars($study['center'][$lang] ?? $study['center']['es']) ?></p></article><?php endforeach; ?></div></div>
            <div><h3 class="micro"><?= htmlspecialchars($editorial['stack']) ?></h3><div class="skill-cloud"><?php foreach ($profile['skills'] as $skill): ?><?php if ($skill === 'Python / Odoo'): ?><button type="button" class="skill-chip" data-admin-entry><?= htmlspecialchars($skill) ?></button><?php else: ?><span class="skill-chip"><?= htmlspecialchars($skill) ?></span><?php endif; ?><?php endforeach; ?></div></div>
        </div>
    </div>
</section>
