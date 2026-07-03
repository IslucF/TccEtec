<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../menu/menu.css">
    <link rel="stylesheet" href="../menu/dialog.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="../menu/barcams-logo.png" type="image/x-icon">
    <title>Serviços Oferecidos - BARCAMS</title>
</head>

<?php
    require_once('../conexao/conexao.php');
    $mysql = new BancoDeDados();
    $mysql->conecta();

    session_start();
    $id_usuario = $_SESSION["ID_Login"];

    // consulta
    $sql = "SELECT * FROM servico WHERE ID_Perfil_fk = '{$id_usuario}'";
    $result = mysqli_query($mysql->con, $sql);
    $num_linhas = mysqli_num_rows($result);

    echo "<span id='num-linhas' style='display: none;'>$num_linhas</span>";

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

            <a href="../agendamentos/agendamentos.php">
                <i class="fa-regular fa-calendar"></i>
                <h3>Agendamentos</h3>
            </a>

            <a href="../gerador_de_graficos/graficos.php">
                <i class="fa-solid fa-chart-column"></i>
                <h3>Análises</h3>
            </a>

            <a href="#" class="active">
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

    <div class="container">
        <h1>Serviços oferecidos</h1>
        <main>
            <div class="servicos-oferecidos">
                <div class="servicos">

                    <?php
                        // Exibindo os serviços disponíveis
                        $x = 0;
                        while($servico = $result->fetch_assoc()) {
                            echo "<div class='servico' id='servico-$x'>
                                    <img src='{$servico["IMAGEM_Servico"]}' alt='{$servico["NOME_Servico"]}'>
                                    <h2>" . ucwords($servico["NOME_Servico"]) . "</h2>
                                </div>";
                            
                                echo "<dialog id='mudar-servico-$x'>
                                <button class=\"btn-fechar\" id=\"btn-fechar-modal-$x\"> <i class=\"fa-solid fa-x\"></i> </button>
                        
                                <h1>Mudar Serviço</h1>
                        
                                <form action=\"assets/php/mudar_servicos.php?id={$servico["ID_Servico"]}\" method=\"post\" enctype=\"multipart/form-data\">
                                         
                                    <label for=\"lembrete\"> Serviço: </label>
                                    <input type=\"text\" name=\"servico\" value=\"{$servico["NOME_Servico"]}\" required>
                                    <br>
                                    
                                    <label for=\"Valor\"> Valor: </label>
                                    <input type=\"number\" name=\"valor\" min=\"0\" value=\"{$servico["VALOR_Servico"]}\" required>
                                    
                                    <input type=\"submit\" value=\"Confirmar Serviço\" id=\"btn-servico\">

                                </form>
                                
                                <form action=\"assets/php/excluir_servicos.php?id={$servico["ID_Servico"]}\" method=\"post\" enctype=\"multipart/form-data\" style='margin-top: 2rem;'> 
                                    <input type=\"submit\" value=\"Excluir Serviço\" id=\"btn-servico\" style='background-color: var(--cor-secundaria);'>
                                </form>
                        
                            </dialog>";                        
                            
                            $x++;
                        }
                    ?>

                    <div class="servico" id="add-servico">
                        <img src="../imagens/servico/plus.png" alt="Adicionar Serviço">
                        <h2>Mais serviços</h2>
                    </div>

                </div><!-- servicos -->

            </div> <!-- servicos-oferecidos -->

        </main>

        <dialog id="adc-servico">
            <button class="btn-fechar" id="btn-fechar-modal"> <i class="fa-solid fa-x"></i> </button>

            <h1> Adicionar Serviço</h1>

            <form action="assets/php/adicionar_servicos.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="imagem"> Imagem: </label>
                <label for="picture-input" class="picture">
                    <input type="file" accept="image/*" name="imagem" id="picture-input" required>
                    <span class="picture-imagem"></span>
                </label>
                <br>
                <label for="lembrete"> Serviço: </label>
                <input type="text" name="servico" required>
                <br>
                <label for="Valor"> Valor: </label>
                <input type="number" name="valor" min="0" required>
                <input type="submit" value="Confirmar Serviço" id="btn-servico">
            </form>

        </dialog>

    </div> <!-- container -->

    <script src="assets/js/script.js"></script>
    <script src="../menu/menu.js"></script>

</body>
</html>
