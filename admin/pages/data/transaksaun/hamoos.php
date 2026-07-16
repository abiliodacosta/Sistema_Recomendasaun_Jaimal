<?php
        $id = $_GET['id'];
        mysqli_query($conn, "DELETE FROM tbl_transaksaun WHERE id_transaksaun='$id'");
        
        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Dadus Transaksaun Hamoos Ho Susesu!";
            echo '<script>document.location.href="?p=data/transaksaun/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Dadus Transaksaun Hamoos La Susesu, Favor Hamoos Fila Fali!";
            echo '<script>document.location.href="?p=data/transaksaun/hamoos&id='. $id .'";</script>';
            exit;
        }
?>