<h1>form</h1>
    <form id="isiData">
                    <div class="form-grup">
                        <label for="">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control">
                    </div>
                    <div class="form-grup">
                        <label for="">Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control">
                    </div>
                    <div class="form-grup">
                        <label for="">Jenis Pengolahan</label>
                        <select name="jenis" class="form-control" id="jenis">
                            <option value="">--Pilih Pengolahan--</option>
                            <option value="g">Goreng</option>
                            <option value="k">Kuah</option>
                            <option value="b">Bakar</option>
                            <option value="kuu">Kukus</option>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label for="">bahan-bahan</label>
                        <textarea class="form-control" name="bahan" id="bahan" rows="3"></textarea>
                    </div>
                    <div class="form-grup">
                        <label for="">cara-cara</label>
                        <input type="text" name="cara" id="cara" class="form-control">
                    </div>
                    <div class="form-grup">
                        <label for="">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" required>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" onclick="simpanData()">Save changes</button>
                </form>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
