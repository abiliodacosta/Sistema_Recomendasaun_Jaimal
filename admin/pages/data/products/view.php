<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-database"></i> Dadus Produtu</h1>
<hr>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Dadus Produtu</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <?php 
            if (isset($_SESSION['message-success'])) {
                echo '<div class="col-lg-12"><p class="bg-primary text-white p-2">'. $_SESSION['message-success'] .'</p></div>';
                unset($_SESSION['message-success']);
            }
             ?>
        </div>
        
        <a href="?p=data/products/input" class="btn btn-primary mb-3"><i class="fas fa-plus-circle"></i> Aumenta Produtu</a>
        <div class="table-responsive">
            <table class="table table-bordered" id="example2" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Kode Produtu</th>
                        <th>Kategoria Produtu</th>
                        <th>Naran Produtu</th>
                        <th>Folin</th>
                        <th>Imagem</th>
                        <th>Asaun</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    $query = mysqli_query($conn, "SELECT * FROM tbl_produtu JOIN tbl_kategoria_produtu ON kategoria_produtu=id_kategoria");
                    while ($data = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $data['id_produtu']; ?></td>
                        <td><?= $data['naran_kategoria']; ?></td>
                        <td><?= $data['naran_produtu']; ?></td>
                        <td>$ <?= number_format($data['folin'], 2); ?></td>
                        <td><img src="../assets/img/produtu/<?= $data['imagem']; ?>" alt="Imagem Produtu" width="50" height="50"></td>
                        <td>
                            <div class="d-flex">
                                <a href="?p=data/products/hadia&id=<?= $data['id_produtu']; ?>" class="btn btn-sm btn-warning mr-1"><i class="fas fa-edit"></i> Hadia</a>
                                <a href="?p=data/products/hamoos&id=<?= $data['id_produtu']; ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Hamoos</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>