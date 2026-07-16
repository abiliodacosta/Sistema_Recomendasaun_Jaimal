<?php
$id = $_GET['id'];
$sql = mysqli_query($conn, "SELECT * FROM tbl_transaksaun WHERE id_transaksaun='$id'");
$data = mysqli_fetch_array($sql);
?>
<?php
    if (isset($_POST['submit'])) {
        $data_transaksaun = $_POST['data_transaksaun'];
        $naran_produtu = $_POST['naran_produtu'];

        mysqli_query($conn, "UPDATE tbl_transaksaun SET produtu='$naran_produtu', data='$data_transaksaun' WHERE id_transaksaun='$id'");

        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Dadus Transaksaun Hadia Ho Susesu!";
            echo '<script>document.location.href="?p=data/transaksaun/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Dadus Transaksaun Hadia La Susesu, Favor Hadia Fila Fali!";
            echo '<script>document.location.href="?p=data/transaksaun/add";</script>';
            exit;
        }
    }
?>
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-edit"></i> Hadia Dadus Produtu</h1>
<hr>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Dadus Produtu</h6>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="form-group">
                <label for="data_transaksaun">Data Transaksaun:</label>
                <input type="date" name="data_transaksaun" id="data_transaksaun" class="form-control" required value="<?= $data['data']; ?>">
            </div>

            <div class="form-group">
                <label for="naran_produtu">Naran Produtu:</label>
                <select name="naran_produtu" id="naran_produtu" class="form-control" required>
                    <option value="">Hili Produtu!</option>
                    <?php
                    $queryProdutu = mysqli_query($conn, "SELECT * FROM tbl_produtu");
                    foreach ($queryProdutu as $dataProdutu) {
                    ?>
                        <option <?= ($data['produtu']==$dataProdutu['id_produtu'])? 'selected' : ''; ?> value="<?= $dataProdutu['id_produtu']; ?>"><?= $dataProdutu['id_produtu']; ?> - <?= $dataProdutu['naran_produtu']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-check"></i> Save</button>
            </div>
        </form>
    </div>
</div>