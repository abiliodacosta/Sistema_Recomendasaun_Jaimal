<?php
require_once('../koneksaun.php');

// Check se iha sessão dp (departamento/role)
if (!isset($_SESSION['dp'])) {
    die("<center><h5>La iha autorizasaun! Favor login uluk.</h5></center>");
}
?>

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-chart-bar"></i> Relatóriu Produtu</h1>
<hr>

<div class="row">
    <div class="col-md-12">
        <!-- Filtru ba Relatório -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar"></i> Hili Periodu Relatóriu
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <input type="hidden" name="p" value="data/products/report">
                    
                    <div class="col-md-4">
                        <label for="data_inicio" class="form-label">Data Hahu:</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control" 
                               value="<?= isset($_GET['data_inicio']) ? $_GET['data_inicio'] : date('Y-m-01') ?>" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="data_fim" class="form-label">Data Remata:</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control" 
                               value="<?= isset($_GET['data_fim']) ? $_GET['data_fim'] : date('Y-m-t') ?>" required>
                    </div>
                    
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Hatudu Relatóriu
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <?php
        // Se iha filtru aplicadu, hatudu relatóriu
        if (isset($_GET['data_inicio'])) {
            $data_inicio = mysqli_real_escape_string($conn, $_GET['data_inicio']);
            $data_fim = mysqli_real_escape_string($conn, $_GET['data_fim']);
            
            // Query ba total transaksaun
            $query_total = "SELECT COUNT(*) as total FROM tbl_order 
                           WHERE data_order BETWEEN '$data_inicio' AND '$data_fim'";
            $result_total = mysqli_query($conn, $query_total);
            $total_data = mysqli_fetch_assoc($result_total);
            $total_transactions = $total_data['total'];
            
            if ($total_transactions == 0) {
                echo '<div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> La iha dadus transaksional iha periodu nee.
                      </div>';
            } else {
                // Query ba relatóriu
                $query = "SELECT o.*, p.*, tp.naran, tp.nu_telefone, tp.email, tp.hela_fatin,
                                 (o.kuantidade * p.folin) as total_osan
                          FROM tbl_order o
                          JOIN tbl_produtu p ON o.produtu_id = p.id_produtu
                          JOIN tbl_transaksaun_produtu tp ON o.transaksaun_key = tp.key_transaksaun
                          WHERE o.data_order BETWEEN '$data_inicio' AND '$data_fim'
                          ORDER BY o.data_order DESC, o.id_order DESC";
                
                $result = mysqli_query($conn, $query);
                
                if (!$result) {
                    echo '<div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> Erro iha prosesa dadus.
                          </div>';
                } else {
        ?>
        
        <!-- Resumu Estatístiku -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Transaksaun</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_transactions ?></div>
                                <div class="text-xs text-muted">
                                    Periodu: <?= date('d/m/Y', strtotime($data_inicio)) ?> - <?= date('d/m/Y', strtotime($data_fim)) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Aksaun</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
                                        <i class="fas fa-print"></i> Print
                                    </button>
                                </div>
                                <div class="text-xs text-muted">
                                    Klik ba print relatóriu
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-print fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Data Jenerasaun</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= date('d/m/Y H:i:s') ?>
                                </div>
                                <div class="text-xs text-muted">
                                    Relatóriu Genera iha momentu ne'e
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Relatóriu Detallu -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list"></i> Detallu Transaksaun
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nu</th>
                                <th>Data</th>
                                <th>Kódigu Produtu</th>
                                <th>Naran Produtu</th>
                                <th>Folin Unit.</th>
                                <th>Kuant.</th>
                                <th>Total</th>
                                <th>Kliente</th>
                                <th>Telefone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nu = 1;
                            $total_geral = 0;
                            $total_kuantidade = 0;
                            
                            while ($data = mysqli_fetch_array($result)) {
                                $total_item = $data['kuantidade'] * $data['folin'];
                                $total_geral += $total_item;
                                $total_kuantidade += $data['kuantidade'];
                            ?>
                            <tr>
                                <td><?= $nu++; ?></td>
                                <td><?= date('d/m/Y', strtotime($data['data_order'])) ?></td>
                                <td><span class="badge badge-info"><?= $data['id_produtu'] ?></span></td>
                                <td><?= htmlspecialchars($data['naran_produtu']) ?></td>
                                <td class="text-right">$ <?= number_format($data['folin'], 2) ?></td>
                                <td class="text-center"><?= $data['kuantidade'] ?></td>
                                <td class="text-right font-weight-bold">$ <?= number_format($total_item, 2) ?></td>
                                <td><?= htmlspecialchars($data['naran']) ?></td>
                                <td><?= $data['nu_telefone'] ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot class="font-weight-bold">
                            <tr>
                                <td colspan="4" class="text-right">TOTAL:</td>
                                <td class="text-center"><?= $total_kuantidade ?></td>
                                <td class="text-right">$ <?= number_format($total_geral, 2) ?></td>
                                <td colspan="3"><?= $total_transactions ?> Transaksaun</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <?php
                }
            }
        } else {
            // Hatudu instruksaun
            echo '<div class="card shadow">
                    <div class="card-body text-center">
                        <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                        <h5>Relatóriu Produtu</h5>
                        <p class="text-muted">Hili data hahu no data remata ba generasaun relatóriu.</p>
                        <div class="mt-3">
                            <div class="alert alert-info text-left">
                                <h6><i class="fas fa-lightbulb"></i> Informasaun:</h6>
                                <ul class="mb-0">
                                    <li>Relatóriu nee hatudu dadus transaksaun produtu</li>
                                    <li>Klik butaun "Hatudu Relatóriu" depois hili data</li>
                                    <li>Klik "Print" atu print relatóriu</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                  </div>';
        }
        ?>
    </div>
</div>

<!-- CSS Print Optimization -->
<style media="print">
@media print {
    body * {
        visibility: hidden;
    }
    
    .card, .card * {
        visibility: visible;
    }
    
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none;
        box-shadow: none;
    }
    
    .no-print, .btn, .form-control, .dropdown, .card-header {
        display: none !important;
    }
    
    .table {
        border-collapse: collapse !important;
        width: 100% !important;
        font-size: 11px !important;
    }
    
    .table th, .table td {
        border: 1px solid #000 !important;
        padding: 3px !important;
    }
    
    h1, h5, h6 {
        color: #000 !important;
    }
    
    /* Header Print */
    .print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 20px;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
    }
}
</style>

<!-- JavaScript -->
<script>
// Auto-set date range (último mês)
document.addEventListener('DOMContentLoaded', function() {
    const hoje = new Date();
    const primeiroDia = new Date(hoje.getFullYear(), hoje.getMonth(), 1);
    const ultimoDia = new Date(hoje.getFullYear(), hoje.getMonth() + 1, 0);
    
    const dataInicio = document.getElementById('data_inicio');
    const dataFim = document.getElementById('data_fim');
    
    // Set default to current month if not already set
    if (dataInicio && !dataInicio.value) {
        dataInicio.value = primeiroDia.toISOString().split('T')[0];
    }
    
    if (dataFim && !dataFim.value) {
        dataFim.value = ultimoDia.toISOString().split('T')[0];
    }
    
    // Add print header when printing
    const originalPrint = window.print;
    window.print = function() {
        // Add print header
        const printHeader = document.createElement('div');
        printHeader.className = 'print-header';
        printHeader.innerHTML = `
            <h2>Relatóriu Produtu</h2>
            <p>Periodu: ${document.getElementById('data_inicio').value} to ${document.getElementById('data_fim').value}</p>
            <p>Data Print: ${new Date().toLocaleDateString()} ${new Date().toLocaleTimeString()}</p>
            <hr>
        `;
        
        const cardBody = document.querySelector('.card-body');
        if (cardBody) {
            cardBody.insertBefore(printHeader, cardBody.firstChild);
        }
        
        // Call original print
        originalPrint.call(window);
        
        // Remove print header after printing
        setTimeout(() => {
            if (printHeader.parentNode) {
                printHeader.parentNode.removeChild(printHeader);
            }
        }, 100);
    };
});

// Initialize DataTable if exists
$(document).ready(function() {
    if ($('#dataTable').length) {
        $('#dataTable').DataTable({
            pageLength: 25,
            responsive: true,
            dom: '<"top"fl>rt<"bottom"ip><"clear">',
            language: {
                search: "Buska:",
                lengthMenu: "Hatudu _MENU_ rejistu",
                info: "_START_ to _END_ husi _TOTAL_ rejistu",
                paginate: {
                    first: "Primeiru",
                    last: "Ikus",
                    next: "Oinmai",
                    previous: "Molok"
                }
            }
        });
    }
});
</script>