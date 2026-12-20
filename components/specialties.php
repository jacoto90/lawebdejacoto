<?php
/** @var array $profile */ /** @var array $t */ /** @var array $editorial */
$hw = $heroCards ?: [
    ['label' => 'Full Stack', 'items' => [['label' => 'Laravel / PHP', 'url' => '#experience'], ['label' => '.NET / C#', 'url' => '#experience'], ['label' => 'Angular', 'url' => '#experience'], ['label' => 'SQL / APIs', 'url' => '#services']]],
    ['label' => 'ERP', 'items' => [['label' => 'Odoo', 'url' => '#experience'], ['label' => 'SAP', 'url' => '#experience'], ['label' => $lang === 'es' ? 'Automatizaciones' : 'Automation', 'url' => '#services'], ['label' => $lang === 'es' ? 'Procesos internos' : 'Internal processes', 'url' => '#services']]],
    ['label' => 'E-commerce', 'items' => [['label' => 'Shopify', 'url' => '#experience'], ['label' => 'SticNow', 'url' => 'https://sticnow.com'], ['label' => 'Checkout', 'url' => '#services'], ['label' => $lang === 'es' ? 'Conversión' : 'Conversion', 'url' => '#projects']]],
    ['label' => $lang === 'es' ? 'Logística' : 'Logistics', 'items' => [['label' => $lang === 'es' ? 'Proyecto Logístico' : 'Logistics Project', 'url' => '/proyecto-logistica/?lang=' . $lang], ['label' => $lang === 'es' ? 'Trazabilidad' : 'Traceability', 'url' => '#projects'], ['label' => 'Dashboards', 'url' => '#services']]],
    ['label' => $lang === 'es' ? 'Producto' : 'Product', 'items' => [['label' => 'Jacoto Fotografía', 'url' => 'https://jacotofotografia.com'], ['label' => 'Landings', 'url' => '#services'], ['label' => $lang === 'es' ? 'SEO técnico' : 'Technical SEO', 'url' => '#projects'], ['label' => $lang === 'es' ? 'Analítica' : 'Analytics', 'url' => '#contact']]],
];
?>
    <div class="specialties" aria-label="<?= htmlspecialchars($editorial['specialties']) ?>">
        <?php foreach ($hw as $card): ?>
            <details class="specialty" data-specialty>
                <summary><?= htmlspecialchars($card['label']) ?><span aria-hidden="true">+</span></summary>
                <div class="specialty-links">
                    <?php foreach ($card['items'] as $item): ?>
                        <?php $itemUrl = str_replace('%lang%', $lang, $item['url'] ?: '#projects'); ?>
                        <a href="<?= htmlspecialchars($itemUrl) ?>" <?= preg_match('~^https?://~i', $itemUrl) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><?= htmlspecialchars($item['label']) ?> <span aria-hidden="true">↗</span></a>
                    <?php endforeach; ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
