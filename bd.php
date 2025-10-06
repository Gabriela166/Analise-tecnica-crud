<?php
// conexao.php
// Conexão simples ao MySQL usando mysqli (XAMPP). Ajuste usuário/senha se necessário.

require_once("bd.php");

$sql = "SELECT * FROM turma";
$resultado = $conn->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    $turmas = $resultado->fetch_all(MYSQLI_ASSOC);

    echo "<h2>Lista de Turmas</h2>";
    echo "<ul>";
    foreach ($turmas as $t) {
        echo "<li>" . htmlspecialchars($t['nome_turma']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<div>Não há turmas cadastradas!</div>";
}

$resultado->free();
$conn->close();
?>

<?php
$host     = "localhost";
$usuario  = "root";
$senha    = "root";
$banco    = "crud";

// Cria a conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica erro de conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Força charset utf8 para acentuação
$conn->set_charset("utf8");

// Opcional: define timezone (se for importante para consultas/datas)
date_default_timezone_set("America/Sao_Paulo");
?>