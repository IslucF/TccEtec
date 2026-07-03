<html>
    <head>
        <link rel="stylesheet" href="../../../menu/sweetalert.css">
        <link rel="stylesheet" href="../../../menu/menu.css">
        <script src="../../../menu/sweetalert.js"></script>
    </head>
<body>
<?php 

require_once('../../../conexao/conexao.php');
$mysql = new BancoDeDados();
$mysql->conecta();

        session_start();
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

        // buscando o id do usuario logado
        $id_usuario = $_SESSION["ID_Login"];
        $email_novo = $_POST["email"];

        $sql_verifica_email_principal = "select EMAIL_Perfil from perfil where EMAIL_Perfil = '{$email_novo}'";
        $result_verifica_email_principal = mysqli_query($mysql->con, $sql_verifica_email_principal);

        $sql_verifica_email_secundario = "select EMAIL2_Perfil from perfil where EMAIL2_Perfil = '{$email_novo}'";
        $result_verifica_email_secundario = mysqli_query($mysql->con, $sql_verifica_email_secundario);

            if (mysqli_num_rows($result_verifica_email_principal) != 0 || mysqli_num_rows($result_verifica_email_secundario) != 0) {
                // Se o e-mail já existe, exibir uma mensagem de erro
                echo "<script>
                        Swal.fire({
                            title: 'Erro',
                            text: 'Este e-mail já está cadastrado!',
                            icon: 'error',
                            confirmButtonText: 'Ok',
                            confirmButtonColor: 'var(--cor-primaria)',
                            padding: 'var(--padding-card) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem)',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '../../config.php';
                            }
                        });
                    </script>";
            } else {

        // alterar nome 
        if (!empty($email_novo)) {

            $sql = "update perfil set EMAIL_Perfil = '{$email_novo}' where ID_Perfil = '{$id_usuario}';
            update login set USUARIO_Login = '{$email_novo}' where ID_Login = '{$id_usuario}';";
                    
                if (mysqli_multi_query($mysql->con, $sql)) {
                    echo "<script>
                            Swal.fire({
                                title: 'Alteração bem-sucedida!',
                                text: 'Seu email foi alterado com sucesso!',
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
                }
                } else {
                            echo "Erro modificar email: " . mysqli_error($mysql->con);
                        }
        }
?>
</body>
</html>