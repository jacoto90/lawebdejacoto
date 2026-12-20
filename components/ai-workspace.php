<?php
$tickets = [
    [1842, 'IT', true, $es ? 'Informe de ventas' : 'Sales report'],
    [1843, 'IT', false, $es ? 'Acceso a la VPN' : 'VPN access'],
    [1844, 'Web', true, $es ? 'Actualizar catálogo' : 'Update catalogue'],
    [1845, 'IT', true, $es ? 'Impresora de etiquetas' : 'Label printer'],
];
?>
<section class="ai-demo" id="demo" aria-labelledby="demo-heading">
    <div class="container">
        <div class="section-kicker micro"><span>01 / OpenCode</span><span><?= $es ? 'Conversación simulada' : 'Simulated conversation' ?></span></div>
        <h2 id="demo-heading"><?= $es ? 'Del chat al botón.' : 'From chat to button.' ?></h2>
        <p class="ai-guide"><?= $es ? 'Así le pido una función a OpenCode. Mira cómo cambia el panel y prueba el botón con los tickets de ejemplo.' : 'Watch me request a feature in OpenCode. See the dashboard change and try the button with sample tickets.' ?></p>
        <div class="workbench" data-nosnippet>
            <div class="dev-chat">
                <div class="dev-head">
                    <strong>▣ OpenCode</strong>
                    <div class="dev-controls" hidden>
                        <button type="button" class="dev-play" data-pause="<?= $es ? 'Pausar' : 'Pause' ?>" data-play="<?= $es ? 'Continuar' : 'Resume' ?>" data-replay="<?= $es ? 'Repetir' : 'Replay' ?>"></button>
                        <button type="button" class="dev-skip"><?= $es ? 'Ver resultado' : 'See result' ?> ↓</button>
                    </div>
                </div>
                <div class="dev-thread">
                    <div class="dev-prompt">
                        <b><?= $es ? 'Tú' : 'You' ?></b>
                        <p data-typewriter><?= $es ? 'Añade un botón para exportar a Excel solo los tickets abiertos de mi equipo, IT. Que el CSV no incluya los cerrados ni los de otros equipos.' : 'Add an Excel export button for open IT tickets only. Keep closed tickets and other teams out of the CSV.' ?></p>
                    </div>
                    <div class="dev-answer">
                        <b>✳ OpenCode</b>
                        <p data-typewriter><?= $es ? 'Voy a revisar el panel, añadir el filtro y probarlo con los cuatro tickets.' : 'I’ll inspect the dashboard, add a filter and test it against all four tickets.' ?></p>
                    </div>
                    <div class="dev-log" data-reveal-at="read">✓ <?= $es ? 'Leído' : 'Read' ?> · support/tickets.js</div>
                    <div class="dev-diff" data-reveal-at="code">
                        <div>+ support/tickets.js</div>
                        <pre><code></code></pre>
                    </div>
                    <div class="dev-log" data-reveal-at="tests">✓ <?= $es ? 'Pruebas superadas · 2 de 4 tickets incluidos' : 'Tests passed · 2 of 4 tickets included' ?></div>
                    <div class="dev-done" data-reveal-at="ready"><?= $es ? 'Listo. Ya puedes descargar el CSV desde el panel.' : 'Done. Download the CSV from the dashboard.' ?></div>
                </div>
            </div>
            <div class="dev-preview">
                <div class="dev-head"><strong><?= $es ? 'Vista previa' : 'Preview' ?></strong><span>● Local</span></div>
                <div class="dev-app">
                    <div class="dev-app-title">
                        <h3><?= $es ? 'Soporte' : 'Support' ?></h3>
                        <button type="button" class="dev-export" hidden><?= $es ? 'Exportar CSV' : 'Export CSV' ?> ↓</button>
                    </div>
                    <table>
                        <thead><tr><th>Ticket</th><th><?= $es ? 'Equipo' : 'Team' ?></th><th><?= $es ? 'Estado' : 'Status' ?></th></tr></thead>
                        <tbody>
                        <?php foreach ($tickets as [$id, $team, $open, $subject]): ?>
                            <tr data-team="<?= $team ?>" data-open="<?= $open ? 'yes' : 'no' ?>">
                                <td><small>#<?= $id ?></small> <?= htmlspecialchars($subject) ?></td>
                                <td><?= $team ?></td>
                                <td><span><?= $open ? ($es ? 'Abierto' : 'Open') : ($es ? 'Cerrado' : 'Closed') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="dev-status" role="status" data-saved="<?= $es ? 'CSV generado con los tickets #1842 y #1845.' : 'CSV generated with tickets #1842 and #1845.' ?>"
                        data-ready="<?= $es ? 'Las dos filas marcadas se incluirán en el CSV.' : 'The CSV will include the two highlighted rows.' ?>"><?= $es ? '4 tickets de ejemplo · El equipo de IT tiene 2 abiertos.' : '4 sample tickets · IT has 2 open tickets.' ?></p>
                    <noscript><?= $es ? 'Activa JavaScript para ver el código y probar la descarga.' : 'Enable JavaScript to see the code and try the download.' ?></noscript>
                </div>
            </div>
        </div>
    </div>
</section>
