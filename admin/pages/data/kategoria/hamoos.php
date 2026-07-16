<?php
        $id = $_GET['id'];
        mysqli_query($conn, "DELETE FROM tbl_kategoria_produtu WHERE id_kategoria='$id'");
        
        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Kategoria Produtu Hamoos Ho Susesu!";
            echo '<script>document.location.href="?p=data/kategoria/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Kategoria Produtu Hamoos La Susesu, Favor Hamoos Fila Fali!";
            echo '<script>document.location.href="?p=data/kategoria/hamoos&id='. $id .'";</script>';
            exit;
        }
?>