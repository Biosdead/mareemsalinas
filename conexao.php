<?php 

//localhost
$host = "localhost"; 
$login = "root"; 
$password = ""; 
$dbname = "mares_salinopolis"; 

// $host = "mares_salinas.mysql.dbaas.com.br"; //myshared2023
// $login = "mares_salinas"; // mares_salinas
// $password = "RT#4060Ti"; //RT#4060Ti
// $dbname = "mares_salinas"; // mares_salinas

$conexao = new mysqli($host, $login, $password, $dbname);

if($conexao->connect_error){
    die($conexao);
}

// $sql = "SELECT * FROM mares WHERE data_mare = '2026-01-01'";

// $res = $conexao->query($sql);

// if($res->num_rows > 0){
//     while($dados = $res->fetch_assoc()){
//         echo "Dia - " . $dados['dia_semana'] . " Hora - " . $dados['hora'] . " Altura - " . $dados['altura_m'] . " Tipo - " . $dados['tipo'] . "<br>";
//     }
// }else{
//     echo "Dados não encontrados na tabela";
// }


?>