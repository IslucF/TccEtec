<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../menu/menu.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="../menu/barcams-logo.png" type="image/x-icon">
    <title>Agendamentos - BARCAMS</title>
</head>

<?php
    require_once('../conexao/conexao.php');
    $mysql = new BancoDeDados();
    $mysql->conecta();

    session_start();
    $id_usuario = $_SESSION["ID_Login"];

    // consulta
    $sql = "SELECT * FROM agendamento WHERE ID_Perfil_fk = '{$id_usuario}' ORDER BY DATAEHORA_Agend ASC";
    $result = mysqli_query($mysql->con, $sql);

?>

<body>

    <div class="secao-direita">
        <nav>
            <button id="btn-menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </nav>
    </div>

    <aside>
        <div class="toggle">
            <a href="../painel_administrativo/index.php">
                <div class="logo">
                    <img src="../menu/barcams-logo.png" alt="logo do Barcams">
                    <h2>BARCAMS</h2>
                </div>
            </a>
            <div class="btn-fechar" id="btn-fechar-menu">
                <i class="fa-solid fa-x"></i>
            </div> <!-- fechar -->
        </div> <!-- toggle -->

        <div class="sidebar">
            <a href="../painel_administrativo/index.php">
                <i class="fa-solid fa-house-laptop"></i>
                <h3>Painel <br> Administrativo</h3>
            </a>

            <a href="#" class="active">
                <i class="fa-regular fa-calendar"></i>
                <h3>Agendamentos</h3>
            </a>

            <a href="../gerador_de_graficos/graficos.php">
                <i class="fa-solid fa-chart-column"></i>
                <h3>Análises</h3>
            </a>

            <a href="../servicos_oferecidos/servicos.php">
                <i class="fa-solid fa-users"></i>
                <h3>Serviços <br> Oferecidos</h3>
            </a>

            <a href="../notificacoes/notificacoes.php">
                <i class="fa-regular fa-bell"></i>
                <h3>Notificações</h3>
                <span class="notification-count">+99</span>
            </a>

            <a href="../configuracoes/config.php">
                <i class="fa-solid fa-gear"></i>
                <h3>Configurações</h3>
            </a>
        </div>
    </aside>

    <main>

        <h1>Agendamentos</h1>

        <div class="semana">
            <strong>
                <div class="dia">
                    <div class="numero" id="num-ant"></div>
                    <div class="dia-semana" id="sem-ant"></div>
                </div>
            </strong> <!-- dia -->

            <div class="dia active">
                <div class="numero" id="num-meio"></div>
                <div class="dia-semana" id="sem-meio"></div>
            </div> <!-- dia -->

            <div class="dia">
                <div class="numero" id="num-post"></div>
            <div class="dia-semana" id="sem-post"></div>
            </div> <!-- dia -->

        </div> <!-- semana -->

        <!-- <div class="periodos">
            <div class="periodo">Manhã</div>
            <div class="periodo">Tarde</div>
            <div class="periodo">Noite</div>
        </div> -->

        <div class="horarios">
            <?php
                while($agendamento = $result->fetch_assoc()) {
                    $data = $agendamento["DATAEHORA_Agend"];
                    $datetime = DateTime::createFromFormat('Y-m-d H:i:s', $data);

                    $dia = $datetime->format('d');
                    $hora = $datetime->format('H');

                    echo "<div class='agendamento' data-dia='" . $dia . "'><strong>" . $hora . "h -</strong> " . $agendamento['NOME_Agend'] . "</div>";
                }
            ?>

        </div>

    </main>
    
    <script src="../menu/menu.js"></script>
    <script src="assets/js/script.js"></script>

</body>
</html>