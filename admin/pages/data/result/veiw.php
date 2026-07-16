<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-medal"></i> Rezultadu Dadus</h1>
<hr>
<?php
if (isset($_POST['submete'])) {
    $_SESSION['dp'] = $_POST['process'];
    $_SESSION['min_support'] = $_POST['min_support'];
    $_SESSION['min_confidence'] = $_POST['min_confidence'];
    $_SESSION['data'] = $_POST['data'];
    $_SESSION['process'] = true;
}
if (isset($_SESSION['dp'])) {
if ($_SESSION['dp']=="Kliente") {
 ?>
<?php if (isset($_SESSION['process'])) { ?>
<?php
$imp = [];
$queryP = mysqli_query($conn, "SELECT * FROM tbl_order");
while ($dataP = mysqli_fetch_array($queryP)) {
    $imp[] = "'$dataP[produtu_id]'";
    $id_produtu = implode(',', $imp);
}

function find_frequent_itemsets($dados) {
    $itemsets_frequentes = [];
    foreach ($dados as $item => $suporte) {
        $itemsets_frequentes[$item] = $suporte;
    }

    return $itemsets_frequentes;
}

function generate_pairs($frequent_items) {
    $pairs = [];
    $items = array_keys($frequent_items);
    $num_items = count($items);

    for ($i = 0; $i < $num_items; $i++) {
        for ($j = $i + 1; $j < $num_items; $j++) {
            $pair = $items[$i] . ',' . $items[$j];
            $pairs[] = $pair;
        }
    }

    return $pairs;
}

$items = [];
$queryItem = mysqli_query($conn, "SELECT * FROM tbl_produtu WHERE id_produtu IN($id_produtu)");
while ($dataItem = mysqli_fetch_array($queryItem)) {
    $items[$dataItem['id_produtu']] = $dataItem['naran_produtu'];
}

$transaksaun = [];
foreach ($items as $keyItem => $valueItem) {
    $end = 20;
    $ci = 0;
    for ($i=1; $i <= $end; $i++) {
        $data = date('Y-' . $_SESSION['data'] . '-' . $i);
        $countData = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_order WHERE produtu_id='$keyItem' AND data_order='$data'"));
        $transaksaun[$keyItem][$i] = $countData;
        // $ci += $countData;
        if ($countData > 0) {
            $ci += 1;
        } else {
            $ci += 0;
        }
    }
    $transaksaun[$keyItem]['total'] = $ci;
    $result = round(($ci/$end) * 100);
    $transaksaun[$keyItem]['support'] = $result;
    $transaksaun[$keyItem]['status'] = ($result >= $_SESSION['min_support'])? "Liu": "La Liu";
}
function getDatas($id)
{
    global $conn;
    $transaksaun = [];
    foreach ($id as $keyItem => $valueItem) {
        $end = 20;
        $ci = 0;
        for ($i=1; $i <= $end; $i++) {
            $data = date('Y-' . $_SESSION['data'] . '-' . $i);
            $countData = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_order WHERE produtu_id='$keyItem' AND data_order='$data'"));
            $transaksaun[$keyItem][$i] = $countData;
            // $ci += $countData;
            if ($countData > 0) {
                $ci += 1;
            } else {
                $ci += 0;
            }
        }
    }
    return $transaksaun;
}

$support = [];
foreach ($transaksaun as $keyT1 => $valueT1) {
    if ($valueT1['status']=="Liu") {
        $support[$keyT1] = 0;
    }
}

$keys2 = find_frequent_itemsets($support);
$pairs2 = generate_pairs($keys2);
$itemset2 = [];
$getdata = getDatas($keys2);
foreach ($pairs2 as $keyData => $valueData) {
    $exp = explode(',', $valueData);
    $item1 = $exp[0];
    $item2 = $exp[1];
    $itemset2[$valueData] = 0;
    for ($k=1; $k < 21; $k++) {
        if ($getdata[$item1][$k]==1 && $getdata[$item2][$k]==1) {
            $itemset2[$valueData] += 1;
        }
        
    }
}

$itemset2support = [];
foreach ($itemset2 as $keyDataSet => $valueDataSet) {
    $itemset2support[$keyDataSet]['ttl'] = $valueDataSet;
    $itemset2support[$keyDataSet]['support'] = round(($valueDataSet/20)*100, 0);
    $itemset2support[$keyDataSet]['status'] = (round(($valueDataSet/20)*100, 0) >= $_SESSION['min_support'])? "Liu": "La Liu";
}

$pass = [];
$keyPass = [];
$ddt = $dat = $dst = $idt = 1;
foreach ($itemset2support as $keyDataSp => $valueDataSp) {
    if ($valueDataSp['status']=="Liu") {
        $dataExp = explode(',', $keyDataSp);
        $pass[$dat++]['ttl'] = $valueDataSp['ttl'];
        $pass[$dat++]['ttl'] = $valueDataSp['ttl'];

        $ddExp = explode(',', $keyDataSp);

        $pass[$idt++]['ids'] = $ddExp[0] . ',' . $ddExp[1];
        $pass[$idt++]['ids'] = $ddExp[1] . ',' . $ddExp[0];

        $pass[$dst++]['support'] = $valueDataSp['support'];
        $pass[$dst++]['support'] = $valueDataSp['support'];

        $keyPass[$ddt++] = $dataExp[0];
        $keyPass[$ddt++] = $dataExp[1];
    }
}

$keyPasss = [];
foreach ($keyPass as $keyPassData => $valuePassData) {
    $keyPasss[] = $transaksaun[$valuePassData]['total'];
}

$confidence = [];
$start = $st = 1;
foreach ($keyPasss as $keyKeyPass => $valueKeyPass) {
    $confidence[$pass[$st++]['ids']] = round(($pass[$start++]['ttl']/$valueKeyPass)*100, 0);
}
// var_dump($confidence);
$ratio = [];
$start = $idt = $st = 1;
foreach ($confidence as $keyKeyPass => $valueKeyPass) {
    $ratio[$keyKeyPass] = round($confidence[$keyKeyPass]/$pass[$start++]['support'], 1);
}
?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Support</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($transaksaun as $keyTransaksaun => $valueTransaksaun) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyTransaksaun; ?></td>
                        <td><?= $valueTransaksaun['total']; ?></td>
                        <td><?= $valueTransaksaun['support']; ?> %</td>
                        <td><?= $valueTransaksaun['status']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div><hr>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Min Support <?= $_SESSION['min_support']; ?>%</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($transaksaun as $keyTransaksaun => $valueTransaksaun) {
                        if ($valueTransaksaun['support']>=$_SESSION['min_support']) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyTransaksaun; ?></td>
                        <td><?= $valueTransaksaun['total']; ?></td>
                        <td><?= $valueTransaksaun['support']; ?> %</td>
                        <td><?= $valueTransaksaun['status']; ?></td>
                    </tr>
                <?php }} ?>
                </tbody>
            </table>
        </div>
    </div>
</div><hr>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Kombinasaun Entre Itemset 2</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($itemset2support as $keyItem2 => $valueItem2) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyItem2; ?></td>
                        <td><?= $valueItem2['ttl']; ?></td>
                        <td><?= $valueItem2['support']; ?> %</td>
                        <td><?= $valueItem2['status']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Min Support <?= $_SESSION['min_support']; ?>% ba Kombinasaun Entre Itemset 2</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($itemset2support as $keyItem2 => $valueItem2) {
                        if ($valueItem2['status']=="Liu") {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyItem2; ?></td>
                        <td><?= $valueItem2['ttl']; ?></td>
                        <td><?= $valueItem2['support']; ?> %</td>
                        <td><?= $valueItem2['status']; ?></td>
                    </tr>
                <?php }} ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Confidence</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Confidencce</th>
                        <th>Lift Ratio</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    $start = 1;
                    foreach ($ratio as $keyRatio => $valueRatio) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyRatio; ?></td>
                        <td><?= $confidence[$keyRatio]; ?> %</td>
                        <td><?= $valueRatio; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php } else { ?>
    <center>
        <h5>Ita Sidauk Prosesa Dadus! Favor Prosesa Uluk Dadus!</h5>
    </center>
<?php } ?>
<?php 
} else {
 ?>
<?php if (isset($_SESSION['process'])) { ?>
<?php
$imp = [];
$queryP = mysqli_query($conn, "SELECT * FROM tbl_transaksaun");
while ($dataP = mysqli_fetch_array($queryP)) {
    $imp[] = "'$dataP[produtu]'";
    $id_produtu = implode(',', $imp);
}

function find_frequent_itemsets($dados) {
    $itemsets_frequentes = [];
    foreach ($dados as $item => $suporte) {
        $itemsets_frequentes[$item] = $suporte;
    }

    return $itemsets_frequentes;
}

function generate_pairs($frequent_items) {
    $pairs = [];
    $items = array_keys($frequent_items);
    $num_items = count($items);

    for ($i = 0; $i < $num_items; $i++) {
        for ($j = $i + 1; $j < $num_items; $j++) {
            $pair = $items[$i] . ',' . $items[$j];
            $pairs[] = $pair;
        }
    }

    return $pairs;
}

$items = [];
$queryItem = mysqli_query($conn, "SELECT * FROM tbl_produtu WHERE id_produtu IN($id_produtu)");
while ($dataItem = mysqli_fetch_array($queryItem)) {
    $items[$dataItem['id_produtu']] = $dataItem['naran_produtu'];
}

$transaksaun = [];
foreach ($items as $keyItem => $valueItem) {
    $end = 20;
    $ci = 0;
    for ($i=1; $i <= $end; $i++) {
        $data = date('Y-' . $_SESSION['data'] . '-' . $i);
        $countData = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_transaksaun WHERE produtu='$keyItem' AND data='$data'"));
        $transaksaun[$keyItem][$i] = $countData;
        // $ci += $countData;
        if ($countData > 0) {
            $ci += 1;
        } else {
            $ci += 0;
        }
    }
    $transaksaun[$keyItem]['total'] = $ci;
    $result = round(($ci/$end) * 100);
    $transaksaun[$keyItem]['support'] = $result;
    $transaksaun[$keyItem]['status'] = ($result >= $_SESSION['min_support'])? "Liu": "La Liu";
}
function getDatas($id)
{
    global $conn;
    $transaksaun = [];
    foreach ($id as $keyItem => $valueItem) {
        $end = 20;
        $ci = 0;
        for ($i=1; $i <= $end; $i++) {
            $data = date('Y-' . $_SESSION['data'] . '-' . $i);
            $countData = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_transaksaun WHERE produtu='$keyItem' AND data='$data'"));
            $transaksaun[$keyItem][$i] = $countData;
            // $ci += $countData;
            if ($countData > 0) {
                $ci += 1;
            } else {
                $ci += 0;
            }
        }
    }
    return $transaksaun;
}

$support = [];
foreach ($transaksaun as $keyT1 => $valueT1) {
    if ($valueT1['status']=="Liu") {
        $support[$keyT1] = 0;
    }
}

$keys2 = find_frequent_itemsets($support);
$pairs2 = generate_pairs($keys2);
$itemset2 = [];
$getdata = getDatas($keys2);
foreach ($pairs2 as $keyData => $valueData) {
    $exp = explode(',', $valueData);
    $item1 = $exp[0];
    $item2 = $exp[1];
    $itemset2[$valueData] = 0;
    for ($k=1; $k < 21; $k++) {
        if ($getdata[$item1][$k]==1 && $getdata[$item2][$k]==1) {
            $itemset2[$valueData] += 1;
        }
        
    }
}

$itemset2support = [];
foreach ($itemset2 as $keyDataSet => $valueDataSet) {
    $itemset2support[$keyDataSet]['ttl'] = $valueDataSet;
    $itemset2support[$keyDataSet]['support'] = round(($valueDataSet/20)*100, 0);
    $itemset2support[$keyDataSet]['status'] = (round(($valueDataSet/20)*100, 0) >= $_SESSION['min_support'])? "Liu": "La Liu";
}

$pass = [];
$keyPass = [];
$ddt = $dat = $dst = $idt = 1;
foreach ($itemset2support as $keyDataSp => $valueDataSp) {
    if ($valueDataSp['status']=="Liu") {
        $dataExp = explode(',', $keyDataSp);
        $pass[$dat++]['ttl'] = $valueDataSp['ttl'];
        $pass[$dat++]['ttl'] = $valueDataSp['ttl'];

        $ddExp = explode(',', $keyDataSp);

        $pass[$idt++]['ids'] = $ddExp[0] . ',' . $ddExp[1];
        $pass[$idt++]['ids'] = $ddExp[1] . ',' . $ddExp[0];

        $pass[$dst++]['support'] = $valueDataSp['support'];
        $pass[$dst++]['support'] = $valueDataSp['support'];

        $keyPass[$ddt++] = $dataExp[0];
        $keyPass[$ddt++] = $dataExp[1];
    }
}

$keyPasss = [];
foreach ($keyPass as $keyPassData => $valuePassData) {
    $keyPasss[] = $transaksaun[$valuePassData]['total'];
}

$confidence = [];
$start = $st = 1;
foreach ($keyPasss as $keyKeyPass => $valueKeyPass) {
    $confidence[$pass[$st++]['ids']] = round(($pass[$start++]['ttl']/$valueKeyPass)*100, 0);
}
// var_dump($confidence);
$ratio = [];
$start = $idt = $st = 1;
foreach ($confidence as $keyKeyPass => $valueKeyPass) {
    $ratio[$keyKeyPass] = round($confidence[$keyKeyPass]/$pass[$start++]['support'], 1);
}
?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Support</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($transaksaun as $keyTransaksaun => $valueTransaksaun) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyTransaksaun; ?></td>
                        <td><?= $valueTransaksaun['total']; ?></td>
                        <td><?= $valueTransaksaun['support']; ?> %</td>
                        <td><?= $valueTransaksaun['status']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div><hr>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Min Support <?= $_SESSION['min_support']; ?>%</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($transaksaun as $keyTransaksaun => $valueTransaksaun) {
                        if ($valueTransaksaun['support']>=$_SESSION['min_support']) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyTransaksaun; ?></td>
                        <td><?= $valueTransaksaun['total']; ?></td>
                        <td><?= $valueTransaksaun['support']; ?> %</td>
                        <td><?= $valueTransaksaun['status']; ?></td>
                    </tr>
                <?php }} ?>
                </tbody>
            </table>
        </div>
    </div>
</div><hr>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Kombinasaun Entre Itemset 2</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($itemset2support as $keyItem2 => $valueItem2) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyItem2; ?></td>
                        <td><?= $valueItem2['ttl']; ?></td>
                        <td><?= $valueItem2['support']; ?> %</td>
                        <td><?= $valueItem2['status']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Min Support <?= $_SESSION['min_support']; ?>% ba Kombinasaun Entre Itemset 2</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Support</th>
                        <th>Frequent Item</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    foreach ($itemset2support as $keyItem2 => $valueItem2) {
                        if ($valueItem2['status']=="Liu") {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyItem2; ?></td>
                        <td><?= $valueItem2['ttl']; ?></td>
                        <td><?= $valueItem2['support']; ?> %</td>
                        <td><?= $valueItem2['status']; ?></td>
                    </tr>
                <?php }} ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Confidence</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nu</th>
                        <th>Item</th>
                        <th>Confidencce</th>
                        <th>Lift Ratio</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $nu = 1;
                    $start = 1;
                    foreach ($ratio as $keyRatio => $valueRatio) {
                ?>
                    <tr>
                        <td><?= $nu++; ?></td>
                        <td><?= $keyRatio; ?></td>
                        <td><?= $confidence[$keyRatio]; ?> %</td>
                        <td><?= $valueRatio; ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php } else { ?>
    <center>
        <h5>Ita Sidauk Prosesa Dadus! Favor Prosesa Uluk Dadus!</h5>
    </center>
<?php } ?>
<?php }} else { ?>
    <center>
        <h5>Ita Sidauk Prosesa Dadus! Favor Prosesa Uluk Dadus!</h5>
    </center>
<?php } ?>