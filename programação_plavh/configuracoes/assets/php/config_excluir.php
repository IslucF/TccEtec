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

// mudar numero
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

        // exluindo 
            $sql = "delete from `perfil` where ID_Perfil = '{$id_usuario}';
            delete from `login` where ID_Perfil = '{$id_usuario}'";
                    
                if (mysqli_multi_query($mysql->con, $sql)) {
                    echo "<script>
                                    Swal.fire({
                                        title: 'Exclusão bem-sucedida',
                                        text: '',
                                        icon: 'info',
                                        confirmButtonText: 'Obrigado',
					                    background: 'var(--cor-secundaria)',
                                        confirmButtonColor: 'var(--cor-branca)',
                                        padding: 'var(--padding-card) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem)',
                                        allowOutsideClick: false,
                                        allowEscapeKey: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
					                        location.href='../../../login_cadastro/index.html';
                                        }
                                      });
                                </script>";
                } else {
                            echo "Erro ao excluir conta: " . mysqli_error($mysql->con);
                        }
       
?>

</body>
</html>
