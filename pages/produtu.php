
        <!-- Blog Start -->
        <div class="container-fluid blog py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">PRODUTU</h5>
                    <h1>PRODUTU JAYMALL</h1>
                </div>
                <div class="row g-5 justify-content-center">
                    <?php
                        $sql = mysqli_query($conn, "SELECT * FROM tbl_produtu");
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
                                    <a href="?p=order&id=<?= $data['id_produtu']; ?>" class="btn text-white"><i class="fas fa-cart-plus"></i> Order</a>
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
