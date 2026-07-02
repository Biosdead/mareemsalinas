<?php

include './conexao.php';

if ($_SERVER['QUERY_STRING'] != "") {
    $parametros = $_SERVER['QUERY_STRING'];
    $data = substr($parametros, strpos($parametros, '=') + 1);

    $dia = substr($data, 0, 2);
    $mes = substr($data, 2, 2);
    $ano = substr($data, 4, 2);

    $dpreparada = $conexao->prepare("SELECT * FROM mares WHERE data_mare = ?");
    $dpreparada->bind_param("s", $diamesano);
    $diamesano = "$ano-$mes-$dia";
    $dpreparada->execute();

    $res = $dpreparada->get_result();

    if ($res->num_rows > 0) {
        $ler = $res->fetch_all();
        echo json_encode($ler, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    } else {
        http_response_code(404);
        echo json_encode([
            "erro" => "Data não encontrada",
            "data" => $diamesano
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "erro" => "Não foram passados parâmetros"
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
