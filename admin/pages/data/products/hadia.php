<?php
$id = $_GET['id'];
$sql = mysqli_query($conn, "SELECT * FROM tbl_produtu WHERE id_produtu='$id'");
$data = mysqli_fetch_array($sql);
?>
<?php
    if (isset($_POST['submit'])) {
        $id_produtu = $_POST['id_produtu'];
        $naran_produtu = $_POST['naran_produtu'];
        $folin = $_POST['folin'];
        $kategoria_produtu = $_POST['kategoria_produtu'];
        $imagem = $_POST['oldimagem'];

        if ($_FILES['imagem']['error']!==4) {
            unlink('../assets/img/produtu/' . $imagem);
            $imagem = $_FILES['imagem']['name'];
            move_uploaded_file($_FILES['imagem']['tmp_name'], '../assets/img/produtu/' . $imagem);
        }

        mysqli_query($conn, "UPDATE tbl_produtu SET kategoria_produtu='$kategoria_produtu', naran_produtu='$naran_produtu', folin='$folin', imagem='$imagem' WHERE id_produtu='$id_produtu'");
        
        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Dadus Produtu Hadia Ho Susesu!";
            echo '<script>document.location.href="?p=data/products/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Dadus Produtu Hadia La Susesu, Favor Hadia Fila Fali!";
            echo '<script>document.location.href="?p=data/products/hadia&id='. $id .'";</script>';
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
                <input type="text" name="id_produtu" id="id_produtu" class="form-control" required value="<?= $data['id_produtu']; ?>" readonly>
            </div>

            <div class="form-group">
                <label for="kategoria_produtu">Kategoria Produtu:</label>
                <select name="kategoria_produtu" id="kategoria_produtu" class="form-control" required>
                    <option value="">Hili Kategoria Produtu</option>
                    <?php
                    $qkp = mysqli_query($conn, "SELECT * FROM tbl_kategoria_produtu");
                    while ($dkp = mysqli_fetch_array($qkp)){
                    ?>
                        <option <?= ($data['kategoria_produtu']==$dkp['id_kategoria'])? 'selected': ''; ?> value="<?= $dkp['id_kategoria']; ?>"><?= $dkp['naran_kategoria']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="naran_produtu">Naran Produtu:</label>
                <input type="text" name="naran_produtu" id="naran_produtu" class="form-control" required value="<?= $data['naran_produtu']; ?>">
            </div>

            <div class="form-group">
                <label for="folin">Folin:</label>
                <input type="text" name="folin" id="folin" class="form-control" required value="<?= $data['folin']; ?>">
            </div>

            <div class="form-group">
                <label for="imagem">Imagem:</label>
                <input type="file" name="imagem" id="imagem" class="form-control">
                <input type="hidden" name="oldimagem" id="imagem" class="form-control" required value="<?= $data['imagem']; ?>">
                <img src="../assets/img/produtu/<?= $data['imagem']; ?>" alt="Imagem Produtu" width="100" height="100" class="img-thumbnail mt-2">
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-check"></i> Save</button>
            </div>
        </form>
    </div>
</div>