<?php
$ai = (require __DIR__ . '/../data/ai.php')[$lang];
$es = $lang === 'es';
$diagrams = $es ? [
    ['Datos', 'MCP', 'Lectura'],
    ['n8n', 'IA', 'Revisión'],
    ['v1', 'Cambio', 'v2'],
    ['Git', 'Pruebas', 'Test'],
    ['Aprobar', 'Docker', 'En vivo'],
] : [
    ['Data', 'MCP', 'Read'],
    ['n8n', 'AI', 'Review'],
    ['v1', 'Change', 'v2'],
    ['Git', 'Checks', 'Test'],
    ['Approve', 'Docker', 'Live'],
];
?>
<div class="ai-page" id="ai-start">
    <section class="container ai-intro">
        <div>
            <p class="micro"><?= $es ? 'Automatización para empresas' : 'Business automation' ?></p>
            <h1><?= $es ? 'IA integrada' : 'AI in' ?> <span><?= $es ? 'en producción.' : 'production.' ?></span></h1>
            <p><?= $es ? 'Menos tickets repetidos para IT. Más tiempo para resolver los difíciles. Te enseño cómo conecto la IA con tus datos, tu correo y tu software, paso a paso.' : 'Fewer repetitive tickets for IT. More time for the difficult ones. See how I connect AI to your data, email and software, step by step.' ?></p>
            <a class="ai-button" href="<?= $urlFor('ai') ?>#demo" data-section="demo"><?= $es ? 'Probar un ejemplo' : 'Try an example' ?> ↓</a>
        </div>
        <?php require __DIR__ . '/ai-player.php'; ?>
    </section>
    <aside class="container ai-goal">
        <div data-nosnippet><span class="micro"><?= $es ? 'Objetivo ilustrativo' : 'Illustrative target' ?></span><strong>95 %</strong></div>
        <div data-nosnippet>
            <h2><?= $es ? '¿Qué cuenta como un ticket resuelto?' : 'What counts as a resolved ticket?' ?></h2>
            <p><?= $es ? 'Si de 100 consultas rutinarias la IA resuelve 95 correctamente, sin intervención de IT ni reaperturas en 7 días, alcanzamos el objetivo. Los casos dudosos pasan al equipo con el contexto completo.' : 'If AI correctly resolves 95 of 100 routine requests without IT intervention or reopening within 7 days, we meet the target. Uncertain cases go to the team with full context.' ?></p>
            <p><?= $es ? 'Es una meta de ejemplo. En un piloto medimos tu tasa real, el tiempo de respuesta y las horas que recupera tu equipo.' : 'This is an example target. A pilot measures your actual resolution rate, response times and hours saved.' ?></p>
        </div>
    </aside>
    <?php require __DIR__ . '/ai-workspace.php'; ?>
    <section class="container ai-method" aria-labelledby="method-heading">
        <div class="section-kicker micro"><span>02 / <?= $es ? 'Mi forma de trabajar' : 'How I work' ?></span><span>Git / CI/CD</span></div>
        <h2 id="method-heading"><?= $es ? 'Qué ocurre en cada paso.' : 'What happens at each step.' ?></h2>
        <?php foreach ($ai['method'] as $i => [$tool, $title, $description]): ?>
            <article data-reveal>
                <div>
                    <span class="micro">0<?= $i + 1 ?> / <?= htmlspecialchars($tool) ?></span>
                    <div class="ai-diagram" aria-hidden="true">
                        <?php foreach ($diagrams[$i] as $node): ?><span><?= htmlspecialchars($node) ?></span><?php endforeach; ?>
                    </div>
                </div>
                <div><h3><?= htmlspecialchars($title) ?></h3><p><?= htmlspecialchars($description) ?></p></div>
            </article>
        <?php endforeach; ?>
        <a class="ai-button" href="<?= $urlFor('ai') ?>#contact" data-section="contact"><?= $es ? 'Cuéntame tu caso' : 'Tell me about your task' ?> ↓</a>
    </section>
</div>
