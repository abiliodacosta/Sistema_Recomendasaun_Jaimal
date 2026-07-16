<?php
    if (isset($_POST['submit'])) {
        $id_produtu = $_POST['id_produtu'];
        $kategoria_produtu = $_POST['kategoria_produtu'];
        $naran_produtu = $_POST['naran_produtu'];
        $folin = $_POST['folin'];
        $imagem = $_FILES['imagem']['name'];
        move_uploaded_file($_FILES['imagem']['tmp_name'], '../assets/img/produtu/' . $imagem);

        mysqli_query($conn, "INSERT INTO tbl_produtu VALUES(NULL, '$id_produtu', '$kategoria_produtu', '$naran_produtu', '$folin', '$imagem')");

        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Dadus Produtu Aumenta Ho Susesu!";
            echo '<script>document.location.href="?p=data/products/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Dadus Produtu Aumenta La Susesu, Favor Aumenta Fila Fali!";
            echo '<script>document.location.href="?p=data/products/input";</script>';
            exit;
        }
    }
?>
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-plus-circle"></i> Aumenta Dadus Produtu</h1>
<hr>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Dadus Produtu</h6>
    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="id_produtu">ID Produtu:</label>
                <input type="text" name="id_produtu" id="id_produtu" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="kategoria_produtu">Kategoria Produtu:</label>
                <select name="kategoria_produtu" id="kategoria_produtu" class="form-control" required>
                    <option value="">Hili Kategoria Produtu</option>
                    <?php
                    $qkp = mysqli_query($conn, "SELECT * FROM tbl_kategoria_produtu");
                    while ($dkp = mysqli_fetch_array($qkp)){
                    ?>
                        <option value="<?= $dkp['id_kategoria']; ?>"><?= $dkp['naran_kategoria']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="naran_produtu">Naran Produtu:</label>
                <input type="text" name="naran_produtu" id="naran_produtu" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="folin">Folin:</label>
                <input type="text" name="folin" id="folin" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="imagem">Imagem:</label>
                <input type="file" name="imagem" id="imagem" class="form-control" required>
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-check"></i> Save</button>
            </div>
        </form>
    </div>
</div>