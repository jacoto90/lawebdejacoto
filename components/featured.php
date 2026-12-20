<?php $featured = array_values($profile['projects']); ?>
<figure class="hero-portrait" aria-label="<?= htmlspecialchars($t['projects_title']) ?>">
    <div class="portrait-mat" aria-hidden="true"><span class="portrait-mat-label micro">JACOTO / <?= htmlspecialchars($t['projects_title']) ?></span></div>
    <div class="portrait-surface">
        <div class="portrait-frame reel" aria-live="off">
            <?php foreach ($featured as $i => $item):
                $visual = $projectVisuals[$item['logo'] ?? ''] ?? ['class' => 'custom', 'image' => ''];
            ?>
                <a class="showcase-slide project-<?= htmlspecialchars($visual['class']) ?>"
                   href="<?= htmlspecialchars(str_replace('%lang%', $lang, $item['url'])) ?>"
                   aria-label="<?= htmlspecialchars($t['projects_visit'] . ': ' . $item['name']) ?>" <?= $i ? 'hidden' : '' ?>>
                    <?php require __DIR__ . '/project-art.php'; ?>
                    <span class="poster-title"><?= htmlspecialchars($item['name']) ?></span>
                    <span class="reel-index"><?= sprintf('%02d', $i + 1) ?></span>
                    <?php if ($visual['image']): ?>
                        <img src="<?= htmlspecialchars($assetVersion($visual['image'])) ?>" width="1280" height="900" alt="<?= htmlspecialchars($seoCopy['projects_alt'][$item['logo']] ?? $item['name']) ?>" fetchpriority="<?= $i ? 'low' : 'high' ?>">
                    <?php else: ?>
                        <strong><?= $visual['class'] === 'content' ? 'Ideas.<br>Content.<br>Impact.' : htmlspecialchars($item['logo'] ?? 'J.') ?></strong>
                    <?php endif; ?>
                    <span class="reel-type"><?= htmlspecialchars($item['type'][$lang] ?? $item['type']['es']) ?></span>
                    <span class="reel-arrow" aria-hidden="true">↗</span>
                </a>
            <?php endforeach; ?>
            <?php if (!$featured): ?>
                <img src="<?= htmlspecialchars($imageFor($profile['cv_photo'] ?? 'images/perfil_joseangel_linkedin.jpg')) ?>" alt="<?= htmlspecialchars($profile['name']) ?>">
            <?php endif; ?>
        </div>
    </div>
    <?php if (count($featured) > 1): ?>
        <figcaption class="slide-controls" hidden>
            <button type="button" class="reel-toggle" data-pause="<?= htmlspecialchars($editorial['work_pause']) ?>" data-play="<?= htmlspecialchars($editorial['work_play']) ?>"></button>
            <?php foreach ($featured as $i => $item): ?>
                <button type="button" class="reel-step" aria-label="<?= htmlspecialchars($item['name']) ?>" title="<?= htmlspecialchars($item['name']) ?>" aria-pressed="<?= $i ? 'false' : 'true' ?>"></button>
            <?php endforeach; ?>
        </figcaption>
    <?php endif; ?>
</figure>
