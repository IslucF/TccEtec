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

 // buscando o id do usuario logado
 $id_usuario = $_SESSION["ID_Login"];

 $id_servico = $_GET['id'];


    $sql = "delete from `servico` where ID_Servico = '{$id_servico}'";
        

        if (mysqli_query($mysql->con, $sql)) {
            echo "<script>
                                    Swal.fire({
                                        title: 'Exclusão bem-sucedida!',
                                        text: 'O serviço foi excluido com sucesso!',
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

?>

</body>
</html>