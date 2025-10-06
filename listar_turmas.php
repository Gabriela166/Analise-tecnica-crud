<?php
    /*include("bd.php"); //Ele tentar incluir este arquivo. Se ele não encontrar, ele va apenas gerar uma mensagem de WARNING. Utilizar quando o arquivo não é crítico para o funcionamento do sistema.

    include_once("bd.php"); //Ele também tenta incluir, mas apenas uma vez. Ou seja, se em algum momento passado este arquivo já foi incluído, não vai chamar de novo.

    require("bd.php"); //Ele tenta chamar o arquivo. Caso não encontre, ele geta um FATAL ERROR e para a execução da página. Utilizar para arquivos essenciais do sistema.*/

    require_once("bd.php"); //Ele vai tenta incluir o arquivo, somente se o arquivo não tiver sido chamado antes. Caso ele não encontre o arquivo gera FATAL ERROR. Utilizar arquivos essenciais que não podem ser carregados mais de uma vez.

    $sql = "SELECT * FROM turma";
    $resultado = $conn->query($sql);

    echo "<pre>";
    var_dump($resultado);
    echo "</pre>";

    if($resultado && $resultado->num_rows >= 1) {
        $turmas = $resultados->fetch_all (MYSQLI_ASSOC);

        echo "<pre>";
        print_r($turmas);
        echo "</pre>";
    } else {
        echo "<div> Não há turmas cadastradas! </div>";
    }

    $resultado->free();
    $conn->close()
?>