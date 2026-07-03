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

// Verificação se está logado
session_start();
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

// Buscando o id do usuário logado
$id_usuario = $_SESSION["ID_Login"];
$numero_novo = $_POST["add-tel"];

// Alterar número
if (!empty($numero_novo)) {
    $sql_checar = "SELECT CELULAR_Perfil FROM perfil WHERE ID_Perfil = '{$id_usuario}'";
    $result_checar = mysqli_query($mysql->con, $sql_checar);
    
    if ($result_checar) {
        $row = mysqli_fetch_assoc($result_checar);
        $numero_principal = $row['CELULAR_Perfil'];
        
        if ($numero_novo == $numero_principal) {
            echo "<script>
                    Swal.fire({
                        title: 'Erro encontrado!',
                        text: 'O segundo número não pode ser igual ao principal.',
                        icon: 'error',
                        confirmButtonText: 'Ok!',
                        confirmButtonColor: 'var(--cor-secundaria)',
                        padding: 'var(--padding-card) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem) calc(var(--padding-card) + 1rem)',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.href='../../config.php';
                        }
                    });
                </script>";
        } else {
            $sql_adc = "UPDATE perfil SET CELULAR2_Perfil = '{$numero_novo}' WHERE ID_Perfil = '{$id_usuario}'";
            if (mysqli_query($mysql->con, $sql_adc)) {
                echo "<script>
                    Swal.fire({
                        title: 'Alteração bem-sucedida!',
                        text: 'O telefone foi alterado com sucesso!',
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
                echo "Erro ao adicionar número: " . mysqli_error($mysql->con);
            }
        }
    } else {
        echo "Erro ao buscar número principal: " . mysqli_error($mysql->con);
    }
}
?>
</body>
</html>
