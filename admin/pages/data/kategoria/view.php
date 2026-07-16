<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-database"></i> Kategoria Produtu</h1>
<hr>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Kategoria Produtu</h6>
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

        <a href="?p=data/kategoria/input" class="btn btn-primary mb-3"><i class="fas fa-plus-circle"></i> Aumenta Kategoria</a>
        <div class="table-responsive">
            <table class="table table-bordered" id="example2" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Naran Kategoria</th>
                        <th>Asaun</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    $query = mysqli_query($conn, "SELECT * FROM tbl_kategoria_produtu");
                    while ($data = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $data['naran_kategoria']; ?></td>
                        <td>
                            <div class="d-flex">
                                <a href="?p=data/kategoria/hadia&id=<?= $data['id_kategoria']; ?>" class="btn btn-sm btn-warning mr-1"><i class="fas fa-edit"></i> Hadia</a>
                                <a href="?p=data/kategoria/hamoos&id=<?= $data['id_kategoria']; ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Hamoos</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>