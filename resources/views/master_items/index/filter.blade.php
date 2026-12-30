<div id="filter-container">
    <h4>Filter</h4>
    <div class="row">
        <div class="col-4">
            <div class="form-group" id="filter-container">
                <label>Kode</label>
                <input type="text" class="form-control" id="filter-kode">
            </div>
        </div>
        <div class="col-4">
            <div class="form-group" id="filter-container">
                <label>Nama</label>
                <input type="text" class="form-control" id="filter-nama">
            </div>
        </div>
        <div class="col-2">
            <div class="form-group" id="filter-container">
                <label>Harga Min</label>
                <input type="number" class="form-control" id="filter-harga-min">
            </div>
        </div>
        <div class="col-2">
            <div class="form-group" id="filter-container">
                <label>Harga Max</label>
                <input type="number" class="form-control" id="filter-harga-max">
            </div>
        </div>
        <div class="dropdown">
            <label>Jenis</label>
            <select name="kategori" id="filter-kategori">
                <option value=""> --Pilih--</option>
                <option value="Obat">Obat</option>
                <option value="Alkes">Alkes</option>
                <option value="Matkes">Matkes</option>
            </select>
        </div>
        <div class="print">
            <a href="{{url('master-items/print')}}" target="_blank" class="btn btn-primary">Print</a>
        </div>
        <div class="cetak-excel">
            <a href="{{url('master-items/cetak-excel')}}" target="_blank" class="btn btn-primary">Cetak Excel</a>
        </div>
    </div>
    <button class="btn btn-primary mt-1 btn-get-data">Filter</button>
    <span id="loading-filter" style="display: none;">Loading...</span>
</div>