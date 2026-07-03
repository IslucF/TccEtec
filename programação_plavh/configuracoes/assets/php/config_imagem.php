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

        $id_usuario = $_SESSION["ID_Login"];

        if (!empty($_FILES["imagem"])) {
            $sql_check = "SELECT IMAGEM_Perfil FROM perfil WHERE ID_Perfil = '{$id_usuario}'";
            $result = mysqli_query($mysql->con, $sql_check);
        
            if ($result) {
                $row = mysqli_fetch_assoc($result);
                $imagem_antiga = $row['IMAGEM_Perfil'];
        
                if (file_exists("../../" . $imagem_antiga)) {
                    unlink("../../" . $imagem_antiga);
                }
            } else {
                echo "Erro ao buscar a imagem atual: " . mysqli_error($mysql->con);
            }
        
            $extensao_imagem = strtolower(pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION));
            $imagem = "../imagens/perfil/" . uniqid() . "." . $extensao_imagem;
        
            move_uploaded_file($_FILES["imagem"]["tmp_name"], "../../" . $imagem);
        
            $sql = "UPDATE perfil SET IMAGEM_Perfil = '{$imagem}' WHERE ID_Perfil = '{$id_usuario}'";
        
            if (mysqli_query($mysql->con, $sql)) {
                echo "<script>
                        Swal.fire({
                            title: 'Alteração bem-sucedida!',
                            text: 'A imagem foi alterada com sucesso!',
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
                echo "Erro ao modificar imagem: " . mysqli_error($mysql->con);
            }
        }

?>
</body>
</html>