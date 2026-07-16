<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-spinner"></i> Prosesu Dadus</h1>
<hr>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Input Valor Support & Confidence</h6>
    </div>
    <div class="card-body">
        
        <form action="?p=data/result/veiw" method="post">
            <div class="form-group">
                <select name="process" class="form-control" required>
                    <option value="">Hili Prosesa Dadus!</option>
                    <option value="Kliente">Prosesa Dadus Transaksaun Kliente</option>
                    <option value="Admin">Prosesa Dadus Transaksaun Admin</option>
                </select>
            </div>

            <div class="form-group">
                    <select name="data" class="form-control" required>
                        <option value="">Hili Fulan</option>
                        <option value="1">Janeiru</option>
                        <option value="2">Fevereiru</option>
                        <option value="3">Marsu</option>
                        <option value="4">Abril</option>
                        <option value="5">Maiu</option>
                        <option value="6">Junu</option>
                        <option value="7">Jullu</option>
                        <option value="8">Agostu</option>
                        <option value="9">Setembru</option>
                        <option value="10">Outubru</option>
                        <option value="11">Novembru</option>
                        <option value="12">Dezembru</option>
                    </select>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Min Support</span>
                    </div>
                    <input type="number" name="min_support" required class="form-control" value="50">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Min Confidence</span>
                    </div>
                    <input type="number" name="min_confidence" required class="form-control" value="50">
                    <div class="input-group-append">
                        <button type="submit" name="submete" class="btn btn-danger"><i class="fas fa-spinner"></i> Prosesu Dadus</button>
                    </div>
                </div>
            </div>
        </form>

    </div>
</div>