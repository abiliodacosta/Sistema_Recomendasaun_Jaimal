<?php
$id = $_GET['id'];
$sql = mysqli_query($conn, "SELECT * FROM tbl_kategoria_produtu WHERE id_kategoria='$id'");
$data = mysqli_fetch_array($sql);
?>
<?php
    if (isset($_POST['submit'])) {
        $naran_kategoria = $_POST['naran_kategoria'];

        mysqli_query($conn, "UPDATE tbl_kategoria_produtu SET  naran_kategoria='$naran_kategoria' WHERE id_kategoria='$id'");
        
        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['message-success'] = "Kategoria Produtu Hadia Ho Susesu!";
            echo '<script>document.location.href="?p=data/kategoria/view";</script>';
            exit;
        } else {
            $_SESSION['message-error'] = "Kategoria Produtu Hadia La Susesu, Favor Hadia Fila Fali!";
            echo '<script>document.location.href="?p=data/kategoria/hadia&id='. $id .'";</script>';
            exit;
        }
    }
?>
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-edit"></i> Hadia Kategoria Produtu</h1>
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
                <input type="text" name="naran_kategoria" id="naran_kategoria" class="form-control" required value="<?= $data['naran_kategoria']; ?>">
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-check"></i> Save</button>
            </div>
        </form>
    </div>
</div>