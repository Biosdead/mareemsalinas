<?php
$t = $t ?? [
    'source' => 'Dados de informações de maré obtidos a partir da Marinha do Brasil.',
    'created_by' => 'Criado por Lennon Sales Furtado',
    'rights' => 'Todos os direitos reservados - 2026'
];
?>
<div class="footer-content">
    <small><?php echo htmlspecialchars($t['source'], ENT_QUOTES, 'UTF-8'); ?></small>
    <small><?php echo htmlspecialchars($t['created_by'], ENT_QUOTES, 'UTF-8'); ?></small>
    <small><?php echo htmlspecialchars($t['rights'], ENT_QUOTES, 'UTF-8'); ?></small>
</div>
