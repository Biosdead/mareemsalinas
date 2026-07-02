<?php
$idioma = $idioma ?? 'pt';
$affiliateSlot = $affiliateSlot ?? 'top';

$affiliateText = [
    'pt' => [
        'label' => 'Produtos recomendados para praia e piscina',
        'eyebrow' => 'Seleção de afiliados',
        'title' => 'Achados para Salinas',
        'more_title' => 'Mais itens de praia',
        'note' => 'Ao comprar por estes links, o site pode receber uma comissão.',
        'cta' => 'Ver produto',
    ],
    'en' => [
        'label' => 'Recommended beach and pool products',
        'eyebrow' => 'Affiliate picks',
        'title' => 'Salinas finds',
        'more_title' => 'More beach items',
        'note' => 'When you buy through these links, the site may earn a commission.',
        'cta' => 'View product',
    ],
];

$affiliateProducts = [
    [
        'href' => 'https://link.amazon/B06CV2fPJ',
        'image' => 'https://m.media-amazon.com/images/I/71rvn56KXhL._AC_SL1500_.jpg',
        'name' => 'Item para praia e piscina',
    ],
    [
        'href' => 'https://link.amazon/B0984zR7p',
        'image' => 'https://m.media-amazon.com/images/I/61lkEgufiyL._AC_SL1500_.jpg',
        'name' => 'Acessório para lazer na praia',
    ],
    [
        'href' => 'https://link.amazon/A0e4YrClf',
        'image' => 'https://m.media-amazon.com/images/I/41tD5Q5bVGL._AC_SL1000_.jpg',
        'name' => 'Produto compacto para viagem',
    ],
    [
        'href' => 'https://link.amazon/B03O3P3Pu',
        'image' => 'https://m.media-amazon.com/images/I/61p0F1Mi1RL._AC_SX679_.jpg',
        'name' => 'Acessório para banho de mar',
    ],
    [
        'href' => 'https://link.amazon/B067l59u2',
        'image' => 'https://m.media-amazon.com/images/I/61---sf8WuL._AC_SY879_.jpg',
        'name' => 'Item infantil para praia',
    ],
    [
        'href' => 'https://link.amazon/B0hTIZnha',
        'image' => 'https://m.media-amazon.com/images/I/515cXXd5fxL._AC_SL1000_.jpg',
        'name' => 'Acessório para piscina',
    ],
    [
        'href' => 'https://link.amazon/B0657gaRk',
        'image' => 'https://m.media-amazon.com/images/I/61xwgOZWN6L._AC_SL1200_.jpg',
        'name' => 'Boia infantil tubarão 3D',
    ],
    [
        'href' => 'https://link.amazon/B01ShVzDi',
        'image' => 'https://m.media-amazon.com/images/I/61z3CQTquGL._AC_SL1200_.jpg',
        'name' => 'Boia infantil com colete salva-vidas',
    ],
];

$affiliateCopy = $affiliateText[$idioma] ?? $affiliateText['pt'];
$affiliateColumns = array_chunk($affiliateProducts, (int) ceil(count($affiliateProducts) / 2));

$columnIndex = $affiliateSlot === 'bottom' ? 1 : 0;
$products = $affiliateColumns[$columnIndex] ?? [];
$railTitle = $columnIndex === 0 ? $affiliateCopy['title'] : $affiliateCopy['more_title'];
$railSide = $columnIndex === 0 ? 'left' : 'right';
?>
<section class="affiliate-rails affiliate-rails-<?php echo $affiliateSlot; ?>" aria-label="<?php echo htmlspecialchars($affiliateCopy['label'], ENT_QUOTES, 'UTF-8'); ?>">
    <aside class="affiliate-rail affiliate-rail-<?php echo $railSide; ?>">
        <div class="affiliate-heading">
            <span><?php echo htmlspecialchars($affiliateCopy['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></span>
            <h3><?php echo htmlspecialchars($railTitle, ENT_QUOTES, 'UTF-8'); ?></h3>
        </div>

        <div class="affiliate-list">
            <?php foreach ($products as $product) { ?>
                <a class="affiliate-card" href="<?php echo htmlspecialchars($product['href'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="sponsored noopener" aria-label="<?php echo htmlspecialchars($affiliateCopy['cta'] . ': ' . $product['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="affiliate-image-wrap">
                        <img src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                    </span>
                    <span class="affiliate-card-title"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            <?php } ?>
        </div>
    </aside>

    <?php if ($affiliateSlot === 'bottom') { ?>
        <p class="affiliate-note"><?php echo htmlspecialchars($affiliateCopy['note'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>
</section>
