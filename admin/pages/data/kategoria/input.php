<?php
    if (isset($_POST['submit'])) {
        $naran_kategoria = $_POST['naran_kategoria'];

        mysqli_query($conn, "INSERT INTO tbl_kategoria_produtu VALUES(NULL, '$naran_kategoria')");

        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Kategoria Produtu Aumenta Ho Susesu!";
            echo '<script>document.location.href="?p=data/kategoria/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Kategoria Produtu Aumenta La Susesu, Favor Aumenta Fila Fali!";
            echo '<script>document.location.href="?p=data/kategoria/input";</script>';
            exit;
        }
    }
?>
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-plus-circle"></i> Aumenta Kategoria Produtu</h1>
<hr>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Kategoria Produtu</h6>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="form-group">
                <label for="naran_kategoria">Naran Kategoria:</label>
                <input type="text" name="naran_kategoria" id="naran_kategoria" class="form-control" required>
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-check"></i> Save</button>
            </div>
        </form>
    </div>
</div>