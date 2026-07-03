<html>
    <head>
        <link rel="stylesheet" href="../../../menu/sweetalert.css">
        <link rel="stylesheet" href="../../../menu/menu.css">
        <script src="../../../menu/sweetalert.js"></script>
    </head>
<body>
<?php

// CODIGO EM CONSTRUÇÃO, IREMOS TER ATUALIZAÇÕES IMPORTANTES NA ADIÇÃO DE SERVIÇOS

require_once('../../../conexao/conexao.php');
 $mysql = new BancoDeDados();
 $mysql->conecta();

 session_start();

        // vereficação se está logado
        if (!isset($_SESSION["ID_Login"])) {
            echo "<script>
            Swal.fire({
                title: 'Erro encontrado!',
                text: 'Você precisa estar logado para realizar essa ação.',
                icon: 'error',
                confirmButtonText: 'Ok!',
                confirmButtonColor: 'var(--cor-primaria)',
                padding: 'var(--padding-card) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem)',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    location.href='../../../login_cadastro/index.html';
                }
              });
            </script>";
        }

        // buscando o id do usuario logado
        $id_usuario = $_SESSION["ID_Login"];

 // preparando para um dialog futuro no front-end
 $imagem_servico = $_FILES['imagem']['name'];
 $valor_servico = $_POST['valor'];
 $nome_servico = $_POST['servico'];

 // qual é a extensão da imagem
 $extensao = pathinfo ( $imagem_servico, PATHINFO_EXTENSION );
 // deixar a extensão em letra minuscula
 $extensao = strtolower($extensao);

 // mudar o nome do arquivo
 if ( strstr ( '.jpg;.jpeg;.gif;.png', $extensao ) ) {
    $novoNome = "../imagens/servico/" . uniqid () .".". $extensao;

        move_uploaded_file($_FILES["imagem"]["tmp_name"], "../../" . $novoNome);


    $sql = "insert into servico(NOME_Servico, VALOR_Servico, IMAGEM_Servico, ID_Perfil_fk)
                values ('{$nome_servico}', '{$valor_servico}', '{$novoNome}', '$id_usuario')";

        if (mysqli_query($mysql->con, $sql)) {
            echo "<script>
                                    Swal.fire({
                                        title: 'Serviço bem-sucedido!',
                                        text: 'O serviço foi adicionado com sucesso!',
                                        icon: 'success',
                                        confirmButtonText: 'Obrigado!',
                                        confirmButtonColor: 'var(--cor-primaria)',
                                        padding: 'var(--padding-card) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem)',
                                        allowOutsideClick: false,
                                        allowEscapeKey: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
					    location.href='../../servicos.php';
                                        }
                                      });
                                </script>";
        } else {
            echo "Erro ao cadastrar: " . mysqli_error($mysql->con);
            }
        }
        else {
            echo "<script> alert('Erro ao adicionar imagem, use imagens com extensão (.jpg;.jpeg;.gif;.png)! ❌');
                         location.href='servicos.html';
                        </script>";
        } 



?>
</body>
</html>