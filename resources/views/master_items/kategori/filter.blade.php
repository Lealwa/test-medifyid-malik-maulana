<div id="kategori-filter-container">
    <h4>Filter</h4>
    <div class="row">
        <div class="col-4">
            <div class="form-group" id="kategori-filter-container">
                <label>Nama</label>
                <input type="text" class="form-control" id="kategori-filter-nama">
            </div>
        </div>
        <div class="dropdown">
            <label>Jenis</label>
            <select name="kategori" id="kategori-filter-kategori">
                <option value=""> --Pilih--</option>
                <option value="Obat">Obat</option>
                <option value="Alkes">Alkes</option>
                <option value="Matkes">Matkes</option>
            </select>
        </div>
        <div class="print">
            <a href="{{url('master-items/print')}}" target="_blank" class="btn btn-primary">Print</a>
        </div>
    </div>
    <button class="btn btn-primary mt-1 btn-get-data">Filter</button>
    <span id="loading-filter" style="display: none;">Loading...</span>
</div>