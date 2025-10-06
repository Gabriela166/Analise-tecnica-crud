<?php
require("bd.php");
session_start();

if (!isset($_SESSION["conectado"])) {
    header("Location: login.php");
    exit;
}

$id_professor = $_SESSION["professor_id"];

$sql = "SELECT * FROM turma WHERE fk_professor = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_professor);
$stmt->execute();
$resultado = $stmt->get_result();

echo "<h2>Suas Turmas</h2>";

if ($resultado->num_rows > 0) {
    while ($t = $resultado->fetch_assoc()) {
        echo "<p>" . htmlspecialchars($t['nome_turma']) . "</p>";
    }
} else {
    echo "<p>Você ainda não possui turmas cadastradas.</p>";
}

$stmt->close();
$conn->close();
?>