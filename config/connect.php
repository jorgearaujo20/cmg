<?php
// Credenciais do banco de dados
$host = DBHOST;
$user = DBUSER;
$password = DBPASS;
$dbname = DBNAME;
$port = DBPORT;

// Conexao com o banco de dados usando a porta
//$conn = mysqli_connect($host . ":" . $port, $user, $password, $dbname);

//mysqli_report(MYSQLI_REPORT_OFF);

// Conexao com o banco de dados sem a porta
$conn = mysqli_connect($host, $user, $password, $dbname);

if($conn){
    //echo "Conexão realizada com sucesso!<br>";
    //mysqli_set_charset($conn, "utf8mb4");
    // LINHA ADICIONADA: Ajusta o fuso horário do banco de dados
    mysqli_query($conn, "SET time_zone = '-03:00'");
}else{
    error_log("Falha de conexão MySQL: " . mysqli_connect_error());
    die("Erro - 002: Por favor tente novamente. Caso o problema persista, entre em contato o administrador ");
}
