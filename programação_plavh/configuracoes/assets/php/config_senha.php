<html>
    <head>
        <link rel="stylesheet" href="../../../menu/sweetalert.css">
        <link rel="stylesheet" href="../../../menu/menu.css">
        <script src="../../../menu/sweetalert.js"></script>
    </head>
<body>
<?php
session_start();
require_once('../../../conexao/conexao.php');
$mysql = new BancoDeDados();
$mysql->conecta();

// verificação se está logado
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

        // variaveis 
        $nova_senha = $_POST["senha"];
        $senha_atual = $_SESSION["SENHA_Login"];
        $id_usuario = $_SESSION["ID_Login"];


        // alterar senha
        if (!empty($nova_senha) && !($nova_senha === $senha_atual)) {

            $sql = "update login set SENHA_Login = '{$nova_senha}' where ID_Login = '{$id_usuario}'";
        
                    
                if (mysqli_query($mysql->con, $sql)) {
                    echo "<script>
                                    Swal.fire({
                                        title: 'Alteração bem-sucedida!',
                                        text: 'A senha foi alterada com sucesso!',
                                        icon: 'success',
                                        confirmButtonText: 'Obrigado!',
                                        confirmButtonColor: 'var(--cor-primaria)',
                                        padding: 'var(--padding-card) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem)',
                                        allowOutsideClick: false,
                                        allowEscapeKey: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
					                        location.href='../../../painel_administrativo/index.php';
                                        }
                                      });
                                </script>";
                } else {
                            echo "Erro ao modificar senha: " . mysqli_error($mysql->con);
                        }
        }
?>
</body>
</html>