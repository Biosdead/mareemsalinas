<?php
$idioma = $idioma ?? 'pt';
$urlPt = $urlPt ?? '?lang=pt';
$urlEn = $urlEn ?? '?lang=en';
$t = $t ?? [
    'br_label' => 'Ver site em português',
    'us_label' => 'View site in English',
    'eyebrow' => 'Salinópolis - Pará',
    'h1' => 'Marés em Salinas',
    'h2' => 'Tábua de marés, Baixa-mar e Preamar'
];
?>
<div class="hero">
    <nav class="language-switcher" aria-label="<?php echo $idioma === 'en' ? 'Language selector' : 'Seletor de idioma'; ?>">
        <a class="language-link<?php echo $idioma === 'pt' ? ' is-active' : ''; ?>" href="<?php echo htmlspecialchars($urlPt, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars($t['br_label'], ENT_QUOTES, 'UTF-8'); ?>">
            <span class="flag-icon flag-br" aria-hidden="true"></span>
            <span>PT</span>
        </a>
        <a class="language-link<?php echo $idioma === 'en' ? ' is-active' : ''; ?>" href="<?php echo htmlspecialchars($urlEn, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars($t['us_label'], ENT_QUOTES, 'UTF-8'); ?>">
            <span class="flag-icon flag-us" aria-hidden="true"></span>
            <span>EN</span>
        </a>
    </nav>
    <p class="eyebrow"><?php echo htmlspecialchars($t['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
    <h1><?php echo htmlspecialchars($t['h1'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <h2><?php echo htmlspecialchars($t['h2'], ENT_QUOTES, 'UTF-8'); ?></h2>
</div>
