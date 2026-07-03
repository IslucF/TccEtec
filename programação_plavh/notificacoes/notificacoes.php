<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="../menu/menu.css">
    <link rel="shortcut icon" href="../menu/barcams-logo.png" type="image/x-icon">
    <title>Notificações - BARCAMS</title>
</head>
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

            <a href="../agendamentos/agendamentos.php">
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

            <a href="#" class="active">
                <i class="fa-regular fa-bell"></i>
                <h3>Notificações</h3>
            </a>

            <a href="../configuracoes/config.php">
                <i class="fa-solid fa-gear"></i>
                <h3>Configurações</h3>
            </a>
        </div>
    </aside>

    <main>

        <h1>Notificações</h1>
        <div class="conteudo">
            <div class="notificacoes">
                <div class="notificacao active">
                    Novo agendamento
                </div>

                <div class="notificacao nao-lido">
                    Agendamento cancelado
                </div>

                <div class="notificacao lido">
                    Agendamento cancelado
                </div>
            
            </div> <!-- notificacoes -->

            <div class="mensagem">
                <h2>Novo Agendamento</h2>
                <p id="mensagem">Pedro se agendou</p>
                <p id="data"><strong>Data:</strong> 07/08/2024 às 14:00</p>
                <p id="servico"><strong>Serviço:</strong> Mullet</p>
                <button id="btn-confirmar">Confirmar</button>
            </div>

        </div> <!-- conteudo -->

    </main>

    <script src="../menu/menu.js"></script>
    <script src="assets/js/script.js"></script>

</body>
</html>