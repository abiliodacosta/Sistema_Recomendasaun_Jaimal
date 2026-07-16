<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-dollar-sign"></i> Dadus Transaksaun</h1>
<hr>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Dadus Transaksaun</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="example2example2" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Data Transaksaun</th>
                        <th>Kode Produtu</th>
                        <th>Naran Produtu</th>
                        <th>Folin</th>
                        <th>Kuantidade</th>
                        <th>Total Osan</th>
                        <th>Naran</th>
                        <th>Nu Telefone</th>
                        <th>Email</th>
                        <th>Hela Fatin</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    $query = mysqli_query($conn, "SELECT * FROM tbl_order");
                    while ($data = mysqli_fetch_array($query)) {
                        $idp = $data['produtu_id'];
                        $pp = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_produtu WHERE id_produtu='$idp'"))
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $data['data_order']; ?></td>
                        <td><?= $pp['id_produtu']; ?></td>
                        <td><?= $pp['naran_produtu']; ?></td>
                        <td>$ <?= number_format($pp['folin'], 2); ?></td>
                        <td><?= $data['kuantidade']; ?></td>
                        <td>$ <?= number_format($data['kuantidade'] * $pp['folin'], 2); ?></td>
                        <?php 
                        $keys = $data['transaksaun_key'];
                        $dataTransaksaun = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_transaksaun_produtu WHERE key_transaksaun='$keys'"));
                         ?>
                         <td><?= $dataTransaksaun['naran']; ?></td>
                         <td><?= $dataTransaksaun['nu_telefone']; ?></td>
                         <td><?= $dataTransaksaun['email']; ?></td>
                         <td><?= $dataTransaksaun['hela_fatin']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>