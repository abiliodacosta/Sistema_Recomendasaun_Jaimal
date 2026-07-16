<?php
$sql = mysqli_query($conn, "SELECT * FROM tbl_order JOIN tbl_produtu ON produtu_id=id_produtu WHERE status_order='Process'");

if (isset($_POST['submete'])) {
    $date = date('Y-m-d');
    $naran = $_POST['naran'];
    $keys = $_POST['keys'];
    $hela_fatin = $_POST['hela_fatin'];
    $email = $_POST['email'];
    $nu_telefone = $_POST['nu_telefone'];

    $queryOder = mysqli_query($conn, "SELECT * FROM tbl_order WHERE status_order='Process'");
    while ($dataOrder = mysqli_fetch_array($queryOder)) {
        $idp = $dataOrder['produtu_id'];
        mysqli_query($conn, "UPDATE tbl_order SET transaksaun_key='$keys', status_order='Order' WHERE produtu_id='$idp' AND status_order='Process'");
    }
    
    mysqli_query($conn, "INSERT INTO tbl_transaksaun_produtu VALUES(NULL, '$keys', '$date', '$naran', '$hela_fatin', '$email', '$nu_telefone', 'Paid');");
    echo '<script>document.location.href="?p=result";</script>';
}
?>
        <!-- Blog Start -->
        <div class="container-fluid blog py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">TRANSAKSAUN</h5>
                    <h1>Transaksaun Produtu</h1>
                </div>
                <?php $total = 0; ?>
                <?php if (mysqli_num_rows($sql) > 0) { ?>

                <form action="" method="post">
                <div class="row">
                    <div class="col-lg-6 text-center">
                        <?php while ($dataSql = mysqli_fetch_array($sql)) { ?>
                        <div class="row">
                            <div class="col-4">
                                <img src="assets/img/produtu/<?= $dataSql['imagem']; ?>" class="img-fluid w-100 rounded-top" alt="">
                            </div>
                            <?php 
                            $total += ($dataSql['folin'] * $dataSql['kuantidade']);
                             ?>
                            <div class="col-8">
                                <table cellpadding="10" width="100%" style="text-align: left;">
                                    <thead>
                                        <tr>
                                            <th>Produtu</th>
                                            <th>:</th>
                                            <td><?= $dataSql['naran_produtu']; ?></td>
                                            <th><a href="?p=kansela&id=<?= $dataSql['id_produtu']; ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></a></th>
                                        </tr>
                                        <tr>
                                            <th>Folin</th>
                                            <th>:</th>
                                            <td>$ <?= number_format($dataSql['folin'], 2); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Kuantidade</th>
                                            <th>:</th>
                                            <td><?= $dataSql['kuantidade']; ?></td>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    <?php } ?>
                    </div>
                    <div class="col-lg-5">
                        <h3>Total : $ <?= number_format($total); ?></h3>

                        <h5>Prosesu Pagamentu / Checkout</h5>
                            <input type="text" name="naran" class="form-control mb-3" placeholder="Naran Kompletu" required>
                            <input type="text" name="hela_fatin" class="form-control mb-3" placeholder="Hela Fatin" required>
                            <input type="number" name="nu_telefone" class="form-control mb-3" placeholder="Numeru Telefone" required>
                            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                            
                            <br>

                            <input type="hidden" name="keys" class="form-control" required value="<?= uniqid(); ?>">
                            <button type="submit" name="submete" class="btn btn-primary w-100 mb-2"><i class="fas fa-dollar-sign"></i> Pagamentu / Checkout</button>
                            <a href="?p=produtu" class="btn btn-info w-100 mb-2"><i class="fas fa-cart-plus"></i> Kontinua Order</a>
                    </div>
                </div>
                        </form>
                    <?php } else { ?>
                        <center>
                            <h2>Ita Sidauk Order Produtu Ruma!</h2>
                        </center>
                    <?php } ?>
            </div>
        </div>
        <!-- Blog End -->