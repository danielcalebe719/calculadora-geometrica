<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Calculadora de Áreas</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Calculadora de Áreas</h1>

        <form action="calcular.php" method="POST">

            <label>Forma Geométrica</label>

            <select name="forma" id="forma"
            onchange="alterarCampos()">

                <option value="">Selecione</option>

                <?php

                $sql = "SELECT * FROM formas_geometricas";

                $resultado = mysqli_query($conexao,$sql);

                while($dados = mysqli_fetch_assoc($resultado)){

                    echo "<option value='".$dados['id']."'>
                    ".$dados['nome']."</option>";
                }

                ?>

            </select>

            <div id="campos"></div>

            <label>Unidade</label>

            <select name="unidade">

                <option value="cm">Centímetros</option>

                <option value="m">Metros</option>

            </select>

            <button type="submit">
                Calcular Área
            </button>

        </form>

    </div>

    <div class="card">

        <h2>Histórico de Cálculos</h2>

        <table>

            <tr>

                <th>Forma</th>
                <th>Resultado</th>
                <th>Data</th>
                <th>Ação</th>

            </tr>

            <?php

            $sqlHistorico = "
            SELECT historico_calculos.*,
            formas_geometricas.nome

            FROM historico_calculos

            INNER JOIN formas_geometricas

            ON formas_geometricas.id =
            historico_calculos.forma_id

            ORDER BY historico_calculos.id DESC
            ";

            $resultadoHistorico =
            mysqli_query($conexao,$sqlHistorico);

            while($historico =
            mysqli_fetch_assoc($resultadoHistorico)){

            ?>

            <tr>

                <td>
                    <?php echo $historico['nome']; ?>
                </td>

                <td>
                    <?php echo $historico['resultado_area']; ?>
                    <?php echo $historico['unidade']; ?>²
                </td>

                <td>
                    <?php echo $historico['data_calculo']; ?>
                </td>

                <td>

                    <a class="excluir"

                    onclick="return confirm
                    ('Tem certeza que deseja apagar este cálculo?')"

                    href="excluir.php?id=
                    <?php echo $historico['id']; ?>">

                    Excluir

                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script src="script.js"></script>

</body>
</html>