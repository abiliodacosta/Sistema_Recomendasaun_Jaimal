<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-dollar-sign"></i> Dadus Transaksaun</h1>
<a href="?p=data/transaksaun/trans" class="btn btn-primary"><i class="fas fa-clipboard-list"></i> Transaksaun Kliente</a>
<hr>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Dadus Transaksaun</h6>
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
        
        <a href="?p=data/transaksaun/add" class="btn btn-primary mb-3"><i class="fas fa-plus-circle"></i> Aumenta Transaksaun</a>
        <div class="table-responsive">
            <table class="table table-bordered" id="example2" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Data Transaksaun</th>
                        <th>Kode Produtu</th>
                        <th>Naran Produtu</th>
                        <th>Asaun</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    $query = mysqli_query($conn, "SELECT * FROM tbl_transaksaun JOIN tbl_produtu ON produtu=id_produtu");
                    while ($data = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $data['data']; ?></td>
                        <td><?= $data['id_produtu']; ?></td>
                        <td><?= $data['naran_produtu']; ?></td>
                        <td>
                            <div class="d-flex">
                                <a href="?p=data/transaksaun/hadia&id=<?= $data['id_transaksaun']; ?>" class="btn btn-sm btn-warning mr-1"><i class="fas fa-edit"></i> Hadia</a>
                                <a href="?p=data/transaksaun/hamoos&id=<?= $data['id_transaksaun']; ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Hamoos</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>