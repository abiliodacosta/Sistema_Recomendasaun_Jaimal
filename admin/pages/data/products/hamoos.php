<?php
    $id = $_GET['id'];
    $sql = mysqli_query($conn, "SELECT * FROM tbl_produtu WHERE id_produtu='$id'");
    $data = mysqli_fetch_array($sql);
    unlink('../assets/img/produtu/' . $data['imagem']);

        mysqli_query($conn, "DELETE FROM tbl_produtu WHERE id_produtu='$id'");
        
        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Dadus Produtu Hamoos Ho Susesu!";
            echo '<script>document.location.href="?p=data/products/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Dadus Produtu Hamoos La Susesu, Favor Hamoos Fila Fali!";
            echo '<script>document.location.href="?p=data/products/hamoos&id='. $id .'";</script>';
            exit;
        }
?>