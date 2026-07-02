<?php
include "./conexao.php";

$idioma = $_GET['lang'] ?? 'pt';
$idioma = in_array($idioma, ['pt', 'en'], true) ? $idioma : 'pt';
$htmlLang = $idioma === 'en' ? 'en' : 'pt-BR';
$ogLocale = $idioma === 'en' ? 'en_US' : 'pt_BR';
$queryPt = http_build_query(array_merge($_GET, ['lang' => 'pt']));
$queryEn = http_build_query(array_merge($_GET, ['lang' => 'en']));
$urlPt = '?' . $queryPt;
$urlEn = '?' . $queryEn;
$textos = [
    'pt' => [
        'title' => 'Marés em Salinas - Tábua de Marés em Salinópolis, Pará',
        'description' => 'Consulte as marés em Salinas, em Salinópolis no Pará, com horários de baixa-mar, preamar, altura da maré e destaque da maré atual. Informações baseadas em dados da Marinha do Brasil.',
        'keywords' => 'Marés em Salinas, marés em Salinas, tábua de marés Salinas, maré Salinópolis, marés Salinópolis Pará, baixa-mar Salinas, preamar Salinas, horário da maré Salinas',
        'og_description' => 'Veja os horários de baixa-mar e preamar em Salinas, Salinópolis - PA, com altura da maré e destaque da maré atual.',
        'twitter_description' => 'Horários de baixa-mar e preamar em Salinas, com altura e maré atual.',
        'site_name' => 'Marés em Salinas',
        'eyebrow' => 'Salinópolis - Pará',
        'h1' => 'Marés em Salinas',
        'h2' => 'Tábua de marés, Baixa-mar e Preamar',
        'today' => 'Hoje',
        'time' => 'Hora',
        'current_tide' => 'Maré atual',
        'panel_label' => 'Marés de hoje',
        'empty' => 'Dia não registrado no banco de dados. Volte mais tarde!',
        'seo_copy' => 'Consulte aqui as Marés em Salinas, em Salinópolis - Pará, com a tábua de marés do dia, horários de baixa-mar e preamar, altura da maré e indicação da maré atual.',
        'source' => 'Dados de informações de maré obtidos a partir da Marinha do Brasil.',
        'created_by' => 'Criado por Lennon Sales Furtado',
        'rights' => 'Todos os direitos reservados - 2026',
        'br_label' => 'Ver site em português',
        'us_label' => 'View site in English'
    ],
    'en' => [
        'title' => 'Salinas Tides - Tide Table in Salinopolis, Para',
        'description' => 'Check Salinas tides in Salinopolis, Para, with low tide, high tide, tide height and current tide highlight. Tide information based on Brazilian Navy data.',
        'keywords' => 'Salinas tides, tides in Salinas, Salinas tide table, Salinopolis tide, tides Salinopolis Para, low tide Salinas, high tide Salinas, Salinas tide time',
        'og_description' => 'See low tide and high tide times in Salinas, Salinopolis - Para, with tide height and current tide highlight.',
        'twitter_description' => 'Low tide and high tide times in Salinas, with tide height and current tide.',
        'site_name' => 'Salinas Tides',
        'eyebrow' => 'Salinopolis - Para',
        'h1' => 'Salinas Tides',
        'h2' => 'Tide table, Low tide and High tide',
        'today' => 'Today',
        'time' => 'Time',
        'current_tide' => 'Current tide',
        'panel_label' => 'Today tides',
        'empty' => 'This day is not registered in the database. Please come back later.',
        'seo_copy' => 'Check Salinas Tides in Salinopolis - Para, with today tide table, low tide and high tide times, tide height and current tide indication.',
        'source' => 'Tide information data obtained from the Brazilian Navy.',
        'created_by' => 'Created by Lennon Sales Furtado',
        'rights' => 'All rights reserved - 2026',
        'br_label' => 'Ver site em português',
        'us_label' => 'View site in English'
    ]
];
$t = $textos[$idioma];

function normalizarTexto($texto)
{
    $texto = trim((string) $texto);
    $texto = strtr($texto, [
        'Á' => 'A',
        'À' => 'A',
        'Â' => 'A',
        'Ã' => 'A',
        'Ä' => 'A',
        'É' => 'E',
        'È' => 'E',
        'Ê' => 'E',
        'Ë' => 'E',
        'Í' => 'I',
        'Ì' => 'I',
        'Î' => 'I',
        'Ï' => 'I',
        'Ó' => 'O',
        'Ò' => 'O',
        'Ô' => 'O',
        'Õ' => 'O',
        'Ö' => 'O',
        'Ú' => 'U',
        'Ù' => 'U',
        'Û' => 'U',
        'Ü' => 'U',
        'Ç' => 'C',
        'á' => 'a',
        'à' => 'a',
        'â' => 'a',
        'ã' => 'a',
        'ä' => 'a',
        'é' => 'e',
        'è' => 'e',
        'ê' => 'e',
        'ë' => 'e',
        'í' => 'i',
        'ì' => 'i',
        'î' => 'i',
        'ï' => 'i',
        'ó' => 'o',
        'ò' => 'o',
        'ô' => 'o',
        'õ' => 'o',
        'ö' => 'o',
        'ú' => 'u',
        'ù' => 'u',
        'û' => 'u',
        'ü' => 'u',
        'ç' => 'c'
    ]);

    return strtolower($texto);
}

$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$hostAtual = $_SERVER['HTTP_HOST'] ?? 'localhost';
$caminhoAtual = strtok($_SERVER['REQUEST_URI'] ?? '/mare/', '?');
$urlCanonica = "$protocolo://$hostAtual$caminhoAtual?lang=$idioma";
?>

<!DOCTYPE html>
<html lang="<?php echo $htmlLang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($t['description'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($t['keywords'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="author" content="Lennon Sales Furtado">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#ff149d">
    <meta property="og:locale" content="<?php echo $ogLocale; ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($t['og_description'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($t['site_name'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($urlCanonica, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($t['site_name'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($t['twitter_description'], ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($urlCanonica, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="alternate" hreflang="pt-BR" href="<?php echo htmlspecialchars("$protocolo://$hostAtual$caminhoAtual?lang=pt", ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo htmlspecialchars("$protocolo://$hostAtual$caminhoAtual?lang=en", ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo htmlspecialchars("$protocolo://$hostAtual$caminhoAtual?lang=pt", ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="icon" type="image/svg+xml" href="./favicon.svg">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8048981882025505"
     crossorigin="anonymous"></script>
    <title><?php echo htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8'); ?></title>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "<?php echo htmlspecialchars($t['site_name'], ENT_QUOTES, 'UTF-8'); ?>",
            "description": "<?php echo htmlspecialchars($t['description'], ENT_QUOTES, 'UTF-8'); ?>",
            "inLanguage": "<?php echo $htmlLang; ?>",
            "about": {
                "@type": "Place",
                "name": "Salinópolis",
                "address": {
                    "@type": "PostalAddress",
                    "addressRegion": "PA",
                    "addressCountry": "BR"
                }
            },
            "publisher": {
                "@type": "Person",
                "name": "Lennon Sales Furtado"
            }
        }
    </script>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <header>
        <?php include_once "./header.php"; ?>
    </header>

    <?php $affiliateSlot = 'top'; include "./afiliados.php"; ?>

    <main>
        <?php
        date_default_timezone_set('America/Belem');
        $dia = date('d'); // Dia com dois dígitos (01 a 31)
        $mes = date('m'); // Mês com dois dígitos (01 a 12)
        $ano = date('y'); // Ano com dois dígitos (ex: 26)
        $diamesano = "$ano-$mes-$dia";
        $dataExibicao = $idioma === 'en' ? "$mes/$dia/20$ano" : "$dia/$mes/20$ano";
        $sql = "SELECT * FROM mares WHERE data_mare = '$diamesano' ORDER BY hora ASC";
        $resultado = $conexao->query($sql);
        $mares = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
        $diasSemana = [
            'Domingo',
            'Segunda-feira',
            'Terça-feira',
            'Quarta-feira',
            'Quinta-feira',
            'Sexta-feira',
            'Sábado'
        ];
        $diaSemana = $mares[0]['dia_semana'] ?? $diasSemana[(int) date('w')];
        $diasSemanaPt = [
            'domingo' => 'Domingo',
            'dom' => 'Domingo',
            'segunda-feira' => 'Segunda-feira',
            'segunda' => 'Segunda-feira',
            'seg' => 'Segunda-feira',
            'terca-feira' => 'Terça-feira',
            'terca' => 'Terça-feira',
            'ter' => 'Terça-feira',
            'quarta-feira' => 'Quarta-feira',
            'quarta' => 'Quarta-feira',
            'qua' => 'Quarta-feira',
            'quinta-feira' => 'Quinta-feira',
            'quinta' => 'Quinta-feira',
            'qui' => 'Quinta-feira',
            'sexta-feira' => 'Sexta-feira',
            'sexta' => 'Sexta-feira',
            'sex' => 'Sexta-feira',
            'sabado' => 'Sábado',
            'sab' => 'Sábado'
        ];
        $diasSemanaEn = [
            'domingo' => 'Sunday',
            'dom' => 'Sunday',
            'segunda-feira' => 'Monday',
            'segunda' => 'Monday',
            'seg' => 'Monday',
            'terca-feira' => 'Tuesday',
            'terca' => 'Tuesday',
            'ter' => 'Tuesday',
            'quarta-feira' => 'Wednesday',
            'quarta' => 'Wednesday',
            'qua' => 'Wednesday',
            'quinta-feira' => 'Thursday',
            'quinta' => 'Thursday',
            'qui' => 'Thursday',
            'sexta-feira' => 'Friday',
            'sexta' => 'Friday',
            'sex' => 'Friday',
            'sabado' => 'Saturday',
            'sab' => 'Saturday'
        ];
        $tiposMareEn = [
            'baixa-mar' => 'Low tide',
            'baixa mar' => 'Low tide',
            'baixamar' => 'Low tide',
            'mare baixa' => 'Low tide',
            'preamar' => 'High tide',
            'prea-mar' => 'High tide',
            'prea mar' => 'High tide',
            'alta-mar' => 'High tide',
            'alta mar' => 'High tide',
            'mare alta' => 'High tide'
        ];

        $diaSemanaNormalizado = normalizarTexto($diaSemana);
        $diaSemana = $idioma === 'en'
            ? ($diasSemanaEn[$diaSemanaNormalizado] ?? $diaSemana)
            : ($diasSemanaPt[$diaSemanaNormalizado] ?? $diaSemana);

        $agoraTimestamp = time();
        $mareAtualIndice = null;
        $menorDiferenca = null;

        foreach ($mares as $indice => $mare) {
            $horarioMare = strtotime("20$ano-$mes-$dia " . $mare['hora']);

            if ($horarioMare === false) {
                continue;
            }

            $diferenca = abs($agoraTimestamp - $horarioMare);

            if ($menorDiferenca === null || $diferenca < $menorDiferenca) {
                $menorDiferenca = $diferenca;
                $mareAtualIndice = $indice;
            }
        }
        ?>
        <section class="panel" aria-label="<?php echo htmlspecialchars($t['panel_label'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="today-row">
                <div class="today-title">
                    <h3 class="section-title"><?php echo htmlspecialchars($t['today'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <span class="weekday"><?php echo htmlspecialchars($diaSemana, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="top-actions">
                    <time class="date-pill" datetime="<?php echo "20$ano-$mes-$dia"; ?>">
                        <?php echo $dataExibicao; ?>
                    </time>
                    <time class="current-clock" id="currentClock" datetime="<?php echo date('H:i:s'); ?>">
                        <?php echo date('H:i:s'); ?>
                    </time>
                </div>
            </div>

            <?php if (count($mares) > 0) { ?>
                <ul class="tide-list">
                    <?php foreach ($mares as $indice => $dados) { ?>
                        <?php
                        $tipoMare = $idioma === 'en' ? ($tiposMareEn[normalizarTexto($dados['tipo'])] ?? $dados['tipo']) : $dados['tipo'];
                        $horaMareExibicao = preg_replace('/:\d{2}$/', '', $dados['hora']);
                        ?>
                        <li class="tide-card<?php echo $indice === $mareAtualIndice ? ' is-current' : ''; ?>" data-current-label="<?php echo htmlspecialchars($t['current_tide'], ENT_QUOTES, 'UTF-8'); ?>" data-tide-time="<?php echo htmlspecialchars($dados['hora'], ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="time-block">
                                <span><?php echo htmlspecialchars($t['time'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <strong><?php echo htmlspecialchars($horaMareExibicao, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                            <div class="tide-info">
                                <p class="tide-type"><?php echo htmlspecialchars($tipoMare, ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="meta">
                                    <span class="chip"><?php echo htmlspecialchars($dados['altura_m'], ENT_QUOTES, 'UTF-8'); ?> m</span>
                                </div>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p class="empty-state"><?php echo htmlspecialchars($t['empty'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>
            <p class="seo-copy">
                <?php echo htmlspecialchars($t['seo_copy'], ENT_QUOTES, 'UTF-8'); ?>
            </p>
        </section>
    </main>

    <?php $affiliateSlot = 'bottom'; include "./afiliados.php"; ?>

    <footer>
        <?php include_once "./footer.php"; ?>
    </footer>
    <script>
        const currentClock = document.getElementById('currentClock');

        function timeToSeconds(time) {
            const parts = time.split(':').map(Number);
            return ((parts[0] || 0) * 3600) + ((parts[1] || 0) * 60) + (parts[2] || 0);
        }

        function getBelemTimeParts() {
            const now = new Date();
            const formatter = new Intl.DateTimeFormat('<?php echo $idioma === 'en' ? 'en-US' : 'pt-BR'; ?>', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hourCycle: 'h23',
                timeZone: 'America/Belem'
            });
            const parts = formatter.formatToParts(now);

            return {
                display: formatter.format(now),
                seconds: ((Number(parts.find((part) => part.type === 'hour')?.value) || 0) * 3600) +
                    ((Number(parts.find((part) => part.type === 'minute')?.value) || 0) * 60) +
                    (Number(parts.find((part) => part.type === 'second')?.value) || 0)
            };
        }

        function updateCurrentTide(currentSeconds) {
            const cards = Array.from(document.querySelectorAll('.tide-card[data-tide-time]'));
            let currentCard = null;
            let smallestDifference = null;

            cards.forEach((card) => {
                const difference = Math.abs(currentSeconds - timeToSeconds(card.dataset.tideTime));

                if (smallestDifference === null || difference < smallestDifference) {
                    smallestDifference = difference;
                    currentCard = card;
                }
            });

            cards.forEach((card) => {
                card.classList.toggle('is-current', card === currentCard);
            });
        }

        function updateCurrentClock() {
            const belemTime = getBelemTimeParts();

            currentClock.textContent = belemTime.display;
            currentClock.setAttribute('datetime', belemTime.display);
            updateCurrentTide(belemTime.seconds);
        }

        updateCurrentClock();
        setInterval(updateCurrentClock, 1000);
    </script>
</body>

</html>
