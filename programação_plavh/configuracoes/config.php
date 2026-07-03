<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="../menu/menu.css">
        <link rel="stylesheet" href="../menu/dialog.css">
        <link rel="stylesheet" href="assets/css/style.css">
        <link rel="shortcut icon" href="../menu/barcams-logo.png" type="image/x-icon">
        <title> Configurações - BARCAMS</title>
    </head>

    <?php
        require_once('../conexao/conexao.php');
        $mysql = new BancoDeDados();
        $mysql->conecta();

        session_start();
        $id_usuario = $_SESSION["ID_Login"];

            // consulta nome
            $sql_nome = "select NOME_Perfil as nome from perfil where ID_Perfil = '{$id_usuario}'";
            $result_nome = mysqli_query($mysql->con, $sql_nome);

            if ($result_nome) {
                $nome = $result_nome->fetch_assoc();   
                $nome_perfil = $nome['nome'];                      
            } else {
                echo "Erro na consulta: " . mysqli_error($mysql->con);
            }

            // consulta imagem
            $sql_img = "select IMAGEM_Perfil as img from perfil where ID_Perfil = '{$id_usuario}'";
            $result_img = mysqli_query($mysql->con, $sql_img);

            if ($result_img) {
                $img = $result_img->fetch_assoc();   
                $img_perfil = $img['img'];                      
            } else {
                echo "Erro na consulta: " . mysqli_error($mysql->con);
            }

            // consulta email
            $sql_email = "select EMAIL_Perfil as email from perfil where ID_Perfil = '{$id_usuario}'";
            $result_email = mysqli_query($mysql->con, $sql_email);

            if ($result_email) {
                $email = $result_email->fetch_assoc();   
                $email_perfil = $email['email'];                      
            } else {
                echo "Erro na consulta: " . mysqli_error($mysql->con);
            }

            echo "<span id='email-bd' style='display: none;'>$email_perfil</span>";

            // consulta telefone
            $sql_tel = "select CELULAR_Perfil as tel from perfil where ID_Perfil = '{$id_usuario}'";
            $result_tel = mysqli_query($mysql->con, $sql_tel);

            if ($result_tel) {
                $tel = $result_tel->fetch_assoc();   
                $tel_perfil = $tel['tel'];                      
            } else {
                echo "Erro na consulta: " . mysqli_error($mysql->con);
            }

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

                <a href="../servicos_oferecidos/servicos.php">
                    <i class="fa-solid fa-users"></i>
                    <h3>Serviços <br> Oferecidos</h3>
                </a>

                <a href="../notificacoes/notificacoes.php">
                    <i class="fa-regular fa-bell"></i>
                    <h3>Notificações</h3>
                    <span class="notification-count">+99</span>
                </a>

                <a href="#" class="active">
                    <i class="fa-solid fa-gear"></i>
                    <h3>Configurações</h3>
                </a>
            </div>
        </aside>


        <main>

            <h1>Configurações</h1>

            <section class="perfil-empresa">
                <h2>Perfil</h2>

                <div class="conteudo">
                    <div class="perfil imagem">
                        <img src="<?php echo ($img_perfil) ? $img_perfil : '../imagens/perfil/simbolo_plavh.png'; ?>" alt="imagem de perfil">
                        <span class="edit"><i class="fa-solid fa-pen-to-square"></i></span>
                    </div> <!-- img-perfil -->

                    <div class="perfil nome">
                        <span id="nome">
                            <?php
                                echo ucwords($nome_perfil);
                            ?>
                        </span>
                        <button id="btn-mudar-nome">Mudar nome</button>
                    </div> <!-- nome-perfil -->


                    <div class="perfil tel">
                        <span id="tel">
                            <?php
                                echo $tel_perfil;
                            ?>
                        </span>
                        <button id="btn-mudar-tel">Mudar número</button>
                    </div> <!-- tel-perfil -->

                    <div class="perfil descricao">
                        <span>Descrição da Empresa</span>
                        <button id="btn-mudar-desc">Mudar descrição</button>
                    </div> <!-- descricao-perfil -->

                </div>

                <div class="conteudo">
                    <div class="perfil email">
                        <span id="email">********@gmail.com</span> <a id="btn-mostrar">Mostrar</a>
                        <br>
                        <button id="btn-mudar-email">Mudar email</button>
                    </div> <!-- email-perfil -->

                </div>

            </section>

            <section class="senha">
                <h2> Senha e segurança </h2> 

                <div class="conteudo">
                    <button id="btn-mudar-senha"> Mudar senha </button>
                </div>

            </section> <!-- senha -->

            <section class="seguranca">
                <h2> Complemente a segurança da sua conta </h2>

                <div class="conteudo">
                    <button id="btn-add-email"> Adicionar outro email </button>

                    <button id="btn-add-tel"> Adicionar outro número de telefone </button>
                </div>

            </section>

            <section class="remover-conta">
                <h2> Remoção de Conta </h2>

                <div class="conteudo">
                    <button id="btn-desativar"> Desativar </button>
                    <button id="btn-excluir"> Excluir </button>
                </div>

            </section>

            <section class="relate">
                <h2> Relate </h2>

                <div class="conteudo">
                    <strong> Caso pense em desativar ou excluir, informe-nos o motivo: </strong>
                </div>

                <input type="text" name="relato">
            </section> <!-- relate -->

        </main>

        <!-- dialogs -->

        <dialog id="mudar-imagem">
            <button class="btn-fechar" id="btn-fechar-imagem"> <i class="fa-solid fa-x"></i> </button>

            <h1> Mudar imagem </h1>

            <form action="assets/php/config_imagem.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="picture-input" class="picture">
                    <input type="file" accept="image/*" name="imagem" id="picture-input">
                    <span class="picture-imagem"></span>
                </label>

                <input type="submit" value="Confirmar Imagem" id="btn-imagem" disabled>
                
            </form>

        </dialog>

        <dialog id="mudar-nome">
            <button class="btn-fechar" id="btn-fechar-nome"> <i class="fa-solid fa-x"></i> </button>

            <h1> Mudar nome</h1>

            <form action="assets/php/config_nome.php" method="post">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="nome"> Nome: </label>
                <input type="text" name="nome" id="input-nome" required>

                <input type="submit" value="Confirmar Nome" id="btn-nome">
                
            </form>

        </dialog>

        <dialog id="mudar-tel">
            <button class="btn-fechar" id="btn-fechar-tel"> <i class="fa-solid fa-x"></i> </button>

            <h1> Mudar número</h1>

            <form action="assets/php/config_numero.php" method="post">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="tel"> Número: </label>
                <input type="tel" name="tel" placeholder="(XX) XXXXX-XXXX" minlength="15" maxlength="15" id="input-mudar-tel" oninput="attCel(event)" required>

                <input type="submit" value="Confirmar Número" id="btn-mudar-tel">
                
            </form>

        </dialog>

        <dialog id="mudar-email">
            <button class="btn-fechar" id="btn-fechar-email"> <i class="fa-solid fa-x"></i> </button>

            <h1> Mudar email</h1>

            <form action="assets/php/config_email.php" method="post">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="email"> Email: </label>
                <input type="email" name="email" id="input-mudar-email" oninput="valEmail(inputMudarEmail, spanMudarEmail, btnMudarEmail)" required>
                <span class="required" id="span-mudar-email">E-mail inválido</span>

                <input type="submit" value="Confirmar Email" id="btn-mudar-email-modal" disabled>
                
            </form>

        </dialog>

        <dialog id="mudar-senha">
            <button class="btn-fechar" id="btn-fechar-senha"> <i class="fa-solid fa-x"></i> </button>

            <h1> Mudar senha</h1>

            <form action="assets/php/config_senha.php" method="post">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="senha"> Senha: </label>
                <input type="password" name="senha" minlength="8" maxlength="30" id="input-senha" oninput="valSenha()" required>
                <span class="required" id="span-senha">A senha deve conter no mínimo 8 caracteres com letras e números</span>

                <input type="submit" value="Confirmar Senha" id="btn-senha" disabled>
                
            </form>

        </dialog>

        <dialog id="mudar-desc">
            <button class="btn-fechar" id="btn-fechar-desc"> <i class="fa-solid fa-x"></i> </button>

            <h1> Mudar Descrição </h1>

            <form action="assets/php/config_desc.php" method="post">
                <label for="chave-seguranca"> Descrição: </label>
                <input type="text" name="desc" id="input-desc" required>
                <input type="submit" value="Confirmar Descrição" id="btn-chave">
                
            </form>

        </dialog>

        <dialog id="add-email">
            <button class="btn-fechar" id="btn-fechar-add-email"> <i class="fa-solid fa-x"></i> </button>

            <h1> Adicionar email</h1>

            <form action="assets/php/config_emaildois.php" method="post">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="email"> Email: </label>
                <input type="email" name="add-email" id="input-add-email" oninput="valEmail(inputAddEmail, spanAddEmail, btnAddEmail)" required>
                <span class="required" id="span-add-email">E-mail inválido</span>

                <input type="submit" value="Confirmar Email" id="btn-add-email-modal" disabled>
                
            </form>

        </dialog>

        <dialog id="add-tel">
            <button class="btn-fechar" id="btn-fechar-add-tel"> <i class="fa-solid fa-x"></i> </button>

            <h1> Adicionar número</h1>

            <form action="assets/php/config_numerodois.php" method="post">
                <input type="hidden" name="crud" value="cadastrar">
                <label for="tel"> Número: </label>
                <input type="tel" name="add-tel" id="input-add-tel" minlength="15" maxlength="15" oninput="attCel(event)" required>

                <input type="submit" value="Confirmar Número" id="btn-add-tel">
                
            </form>

        </dialog>

        <dialog id="desativar">
            <button class="btn-fechar" id="btn-fechar-desativar"> <i class="fa-solid fa-x"></i> </button>

            <h1> Desativar Conta</h1>

            <h2>Desejar mesmo desativar sua conta?</h2>

            <span><strong>Atenção:</strong> A conta poderá ser reativada.</span>

            <form action="assets/php/config_desativar.php" method="post">

                <input type="submit" value="Desativar conta" id="btn-desativar-modal">
                
            </form>

        </dialog>

        <dialog id="excluir">
            <button class="btn-fechar" id="btn-fechar-excluir"> <i class="fa-solid fa-x"></i> </button>

            <h1> Excluir Conta </h1>

            <h2>Desejar mesmo exluir sua conta?</h2>

            <span><strong>Atenção:</strong> A conta será excluída <strong>permanentemente</strong>!</span>

            <form action="assets/php/config_excluir.php" method="post">

                <input type="submit" value="Excluir conta" id="btn-excluir-modal">
                
            </form>

        </dialog>

        <!-- javascript -->
        <script src="../menu/menu.js"></script>
        <script src="assets/js/script.js"></script>

    </body>

</html>
