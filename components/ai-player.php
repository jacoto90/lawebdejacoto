<?php $stories = (require __DIR__ . '/../data/ai-scenes.php')[$lang]; ?>
<section class="film" aria-label="<?= $es ? 'Demostraciones de IA' : 'AI demonstrations' ?>">
    <div class="film-tabs" hidden>
        <?php foreach ($stories as $index => [$title]): ?>
            <button type="button" aria-pressed="<?= $index ? 'false' : 'true' ?>"><?= htmlspecialchars($title) ?></button>
        <?php endforeach; ?>
    </div>
    <div class="film-screen" data-nosnippet>
        <div class="film-status micro"><span>Jacoto ✳</span><span><?= $es ? 'Simulación · Datos ficticios' : 'Simulation · Fictional data' ?></span></div>
        <?php foreach ($stories as $story => [$title, $frames]): ?>
            <?php foreach ($frames as $index => [$app, $task, $type, $content, $check, $result, $caption]): ?>
                <article class="film-frame" data-story="<?= $story ?>" data-type="<?= $type ?>">
                    <div class="film-window">
                        <div class="film-bar"><span aria-hidden="true">● ● ●</span><?= htmlspecialchars($app) ?><small>0<?= $index + 1 ?> / 0<?= count($frames) ?></small></div>
                        <div class="film-body">
                            <h3><?= htmlspecialchars($task) ?></h3>
                            <?php if ($type === 'flow'): ?>
                                <div class="film-flow">
                                    <?php foreach (explode('|', $content) as $node): ?><span><?= htmlspecialchars($node) ?></span><?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="film-output"><?= htmlspecialchars(str_replace('\n', "\n", $content)) ?></div>
                            <?php endif; ?>
                            <ul><li><?= htmlspecialchars($check) ?></li><li><?= htmlspecialchars($result) ?></li></ul>
                        </div>
                    </div>
                    <p><?= htmlspecialchars($caption) ?></p>
                </article>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <div class="film-controls" hidden>
            <button type="button" class="film-play" data-play="<?= $es ? 'Reproducir' : 'Play' ?>" data-pause="<?= $es ? 'Pausar' : 'Pause' ?>"></button>
            <input type="range" min="0" step="0.1" value="0" aria-label="<?= $es ? 'Posición de la demostración' : 'Playback position' ?>">
            <time></time>
            <button type="button" class="film-prev" aria-label="<?= $es ? 'Paso anterior' : 'Previous step' ?>">←</button>
            <button type="button" class="film-next" aria-label="<?= $es ? 'Paso siguiente' : 'Next step' ?>">→</button>
        </div>
    </div>
</section>
