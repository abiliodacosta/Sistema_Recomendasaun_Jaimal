<?php
$id = $_GET['id'];
$sql = mysqli_query($conn, "SELECT * FROM tbl_produtu WHERE id_produtu='$id'");
$data = mysqli_fetch_array($sql);

if (isset($_POST['kontinua']) OR isset($_POST['transaksaun'])) {
    $id = $_GET['id'];
    $kuantidade = $_POST['kuantidade'];
    $date = date('Y-m-d');
    $query = "INSERT INTO tbl_order VALUES (NULL, '', '$date', '$id', '$kuantidade', 'Process');";
    $sql = mysqli_query($conn, $query);

    if (isset($_POST['kontinua'])) {
        echo '<script>document.location.href="?p=produtu";</script>';
    } else {
        echo '<script>document.location.href="?p=transaksaun";</script>';
    }
}
?>
        <!-- Blog Start -->
        <div class="container-fluid blog py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">TRANSAKSAUN</h5>
                    <h1>Transaksaun Produtu</h1>
                </div>

                <form action="" method="post">
                <div class="row">
                    <div class="col-lg-4"></div>
                    <div class="col-lg-4 text-center">
                        <img src="assets/img/produtu/<?= $data['imagem']; ?>" class="img-fluid w-100 rounded-top" alt="">
                                <table cellpadding="10" width="100%" style="text-align: left;">
                                    <thead>
                                        <tr>
                                            <th colspan="3"></th>
                                        </tr>
                                        <tr>
                                            <th>Produtu</th>
                                            <th>:</th>
                                            <td><?= $data['naran_produtu']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Folin</th>
                                            <th>:</th>
                                            <td>$ <?= number_format($data['folin'], 2); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Kuantidade</th>
                                            <th>:</th>
                                            <td><input type="number" name="kuantidade" class="form-control" required></td>
                                        </tr>
                                        <tr>
                                            <th colspan="3">
                                                <input type="hidden" name="keys" class="form-control" required value="<?= uniqid(); ?>">
                                                <button type="submit" name="kontinua" class="btn btn-info w-100 mb-2"><i class="fas fa-cart-plus"></i> Kontinua Order</button>
                                                <button type="submit" name="transaksaun" class="btn btn-primary w-100 mb-2"><i class="fas fa-dollar-sign"></i> Pagamentu / Checkout</button>
                                                <a href="?p=produtu" class="btn btn-danger w-100 mb-2"><i class="fas fa-cart-plus"></i> Kansela</a>
                                            </th>
                                        </tr>
                                    </thead>
                                </table>
                        </div>
                    </div>
                </div>
                        </form>
            </div>
        </div>
        <!-- Blog End -->


        <!-- Blog Start -->
        <div class="container-fluid blog mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h1>RELASAUN PRODUTU</h1>
                </div>
                <div class="row g-5 justify-content-center">
                    <?php
                        $kategoria = $data['kategoria_produtu'];
                        $sql = mysqli_query($conn, "SELECT * FROM tbl_produtu WHERE kategoria_produtu='$kategoria' AND id_produtu!='$id'");
                        while ($data = mysqli_fetch_array($sql)) {
                    ?>
                    <div class="col-lg-6 col-xl-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="blog-item position-relative bg-light rounded">
                            <img src="assets/img/produtu/<?= $data['imagem']; ?>" class="img-fluid w-100 rounded-top" alt="">
                            <span class="position-absolute px-4 py-3 bg-primary text-white rounded" style="top: -28px; right: 20px;">$ <?= number_format($data['folin'], 2); ?></span>
                            <div class="blog-content text-center position-relative px-3">
                                <h5 class="mt-3"><?= $data['naran_produtu']; ?></h5>
                                <p class="py-2">Ami nia produtu <span class="text-lowercase"><strong><?= $data['naran_produtu']; ?></strong></span> ho folin ne'ebe baratu.</p>

                                <div class="blog-icon btn btn-secondary px-3 rounded-pill mb-3">
                                    <a href="?p=order_process&id=<?= $data['id_produtu']; ?>" class="btn text-white"><i class="fas fa-cart-plus"></i> Order</a>
                                </div>
                            </div>
                            <div class="blog-coment px-4 py-2 border bg-primary rounded-bottom text-center">
                                <small class="text-white">Produtu JAYMALL</small>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <!-- Blog End -->
