<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title " id="exampleModalLabel">Tambah resep</h4>
                <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <ion-icon name="close-outline"></ion-icon>
                </button>
            </div>
            <div class="modal-body m-1">
                <form id="isiData" enctype="multipart/form-data">
                    <div class="form-grup">
                        <label for="">Nama Makanan</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>
                    <div class="form-grup">
                        <label for="">Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control" required>
                    </div>
                    <div class="form-grup">
                        <label for="">Jenis Pengolahan</label>
                        <select name="jenis" id="jenis" class="form-control" required>
                            <option value="">--Pilih Pengolahan--</option>
                            <option value="g">Goreng</option>
                            <option value="k">Kuah</option>
                            <option value="b">Bakar</option>
                            <option value="kuu">Kukus</option>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label for="">bahan-bahan</label>
                        <textarea class="form-control" id="bahan" name="bahan" rows="3" required></textarea>
                    </div>
                    <div class="form-grup">
                        <label for="">cara-cara</label>
                        <input type="text" name="cara" id="cara" class="form-control" required>
                    </div>
                    <div class="form-grup">
                        <label for="">Gambar</label>
                        <input type="file" class="form-control" name="gambar" id="gambar" accept="image/*" required>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="simpandat">kirim data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade " id="modalWrapper" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-body" id="modalContent">
                <!-- Isi detail AJAX akan muncul di sini -->
            </div>
        </div>
    </div>
</div>

<!-- tampilan edit -->
<div class="modal fade " id="tamdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg  modal-dialog-scrollable">
        <div class="modal-content modal-dialog-scrollable  ">
            <div class="modal-body" id="modalContent">
                <form id="updata" enctype="multipart/form-data">
                    <div class="form-grup">
                        <label for="">Nama</label>
                        <input type="hidden" name="id_makanan" readonly>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="form-grup">
                        <label for="">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control">
                    </div>
                    <div class="form-grup">
                        <label for="">Jenis Pengolahan</label>
                        <select name="jenis" class="form-control">
                            <option value="">--Pilih Pengolahan--</option>
                            <option value="g">Goreng</option>
                            <option value="k">Kuah</option>
                            <option value="b">Bakar</option>
                            <option value="kuu">Kukus</option>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label for="">bahan-bahan</label>
                        <textarea class="form-control" name="bahan" rows="3"></textarea>
                    </div>
                    <div class="form-grup">
                        <label for="">cara-cara</label>
                        <input type="text" name="cara" class="form-control">
                    </div>
                    <div class="form-grup">
                        <label for="">Gambar</label>
                        <img src="" alt="tampil gambar" style="width: 15rem" class="m-1">
                        <input type="file" class="form-control" accept="image/*" name="gambar">
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="simpanedit">kirim data</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="http://localhost/belajarci3/sb_admin/vendor/jquery/jquery.min.js"></script>
<script src="http://localhost/belajarci3/sb_admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="http://localhost/belajarci3/sb_admin/vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="http://localhost/belajarci3/sb_admin/js/sb-admin-2.min.js"></script>

<!-- Page level plugins -->
<script src="http://localhost/belajarci3/sb_admin/vendor/chart.js/Chart.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script src="<?= base_url('sb_admin/')?>js/pagination.js"></script>

<!-- untuk ajax -->

<script>
$(document).ready(function() {
    tampildata();
    //tambah data
    $('#simpandat').click(
        function() {
            $('#simpandat').prop('disabled', true);
            $('#simpandat').html('proses sedang dilakukan');
            let nama = $('#nama').val();
            let deskripsi = $('#deskripsi').val();
            let jenis = $('#jenis').val();
            let bahan = $('#bahan').val();
            let cara = $('#cara').val();
            let gambar = $('#gambar').val();


            if (nama === "" || deskripsi === "" || jenis === "" || bahan === "" || cara === "" || gambar ===
                "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Gagal',
                    text: 'inputan harus diisi',
                }).then(() => {
                    $('#simpandat').prop('disabled', false);
                    $('#simpandat').html('kirim data');
                });
                return;
            }
            // location.reload();

            const kiform = new FormData($('#isiData')[0]);
            $.ajax({
                url: "<?= base_url('halutama/tambahdat/')?>",
                type: 'POST',
                data: kiform,
                processData: false,
                contentType: false,
                success: function(status, response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: "data sudah ditambahkan",
                            icon: "success",
                            draggable: true
                        });
                    }
                    $('#simpandat').prop('disabled', false);
                    $('#simpandat').html('kirim data');
                    $('#isiData')[0].reset();
                    tampildata();
                    $('#exampleModal').modal('hide');
                },
            })
        }
    )
    //btn edit
    $('#simpanedit').click(function() {
        $('#simpanedit').prop('disabled', true);
        $('#simpanedit').html('sedang kirim data');
        const editf = new FormData($('#updata')[0]);
        // for (let [key, value] of editf.entries()) {
        //     console.log(key + ": " + value);
        // }
        $.ajax({
            url: '<?= base_url('halutama/edit')?>',
            type: 'POST',
            data: editf,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);

                if (response === 'success') {
                    Swal.fire({
                        title: "data tersimpan",
                        icon: "success",
                        draggable: true
                    });
                }
                $('#simpanedit').prop('disabled', false);
                $('#simpanedit').html('kirim data');
                $('#tamdit').modal('hide');
                tampildata();
            },
        })
    })
    //simpan akun
    $('#akunt').click(
        function() {
            $('#akunt').prop('disabled', true);
            $('#akunt').html('sedang kirim data');
            const formakun = new FormData($('#formakunt')[0]);
            console.log(formakun);
            for (let [key, value] of formakun.entries()) {
                console.log(key + ": " + value);
            }
            let namaa = $('#nama').val();
            let passworda = $('#password').val();
            let rolea = $('#role').val();
            if (namaa === '' || passworda === '' || rolea === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Gagal',
                    text: 'Nama dan password harus diisi!',
                });
                return; // stop proses ajax
            }
            $.ajax({
                url: '<?= base_url("auth/tambahakun")?>',
                type: "POST",
                data: formakun,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log(response);
                    Swal.fire({
                        title: "data berhasil",
                        icon: "success",
                        draggable: true
                    });
                    $('#akunt').prop('disabled', false);
                    $('#akunt').html('kirim data');
                    $('#formakunt')[0].reset();
                    btnakun();
                },
            })
        }
    )
})

//tampil data 
function tampildata() {
    $('listakun').hide();
    var search = $('#carikata').val();
    $.ajax({
        url: "<?= base_url('halutama/ambildata');?>",
        type: 'POST',
        data: {
            key: search,
        },
        dataType: 'JSON',
        success: function(data, response) {
            // window.allData = data;
            htmll = '';
            if (data.length == 0) {
                htmll += `
                <p>tidak ada data</p>
                `;
                $('#all').html(htmll);
                $('#pagination').html(''); // kosongkan pagination
                return;
            } else {
                data.forEach(item => {
                    htmll += `
                     <div class="card m-2 cardataa " style="width: 15rem;  cursor: pointer; " onclick="lihatInfo('${btoa(JSON.stringify(item))}')" id="carda">
                        <img src="<?= base_url('images/')?>${item.gambar}" class="card-img-top " alt="${item.gambar}">
                        <div class="card-body">
                            <h4>${item.nama_makanan}</h4>
                        </div>
                    </div>
                    `;
                });
            }
            $('#all').html(htmll);
            paging($('#all .cardataa'))
        },
    })
}

function paging($selector, jumlah_tampil = 4) {
    window.tp = new Pagination('#pagination', {
        itemsCount: $selector.length,
        pageSize: parseInt(jumlah_tampil),
        onPageChange: function(paging) {
            let start = paging.pageSize * (paging.currentPage - 1);
            let end = start + paging.pageSize;
            let $row = $selector;

            $row.hide();
            for (let i = start; i < end; i++) {
                $row.eq(i).show();
            }
        }
    })
}

//list & tambah akun
function btnakun() {
    $('.btntambahd').hide();
    $('.pencariandat').hide();
    $('.pagination').hide();
    $.ajax({
        url: '<?= base_url("auth/datak")?>',
        type: 'POST',
        success: function(response) {
            const data = JSON.parse(response);
            html = "";
            html += `
            <div class="listak ">
            <a id="btntamakun" data-bs-toggle="modal" data-bs-target="#akunModal" class="btn btn-primary">Tambah akun</a>
                <table class="table table-bordered m-1">
                <thead>
                    <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama akun</th>
                    <th scope="col">Role</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                </div>`;
            let no = 1;
            data.forEach(item => {
                html += `
                <tr>
      <th scope="row">${no++}</th>
      <td>${item.username}</td>
      <td>${item.role}</td>
      <td>${item.tanggal}</td>
      <td><a onclick="hapusakun(${item.id_users})" class="btn btn-danger btn-sm">Hapus</a></td>
    </tr>`;
            });
            $('#all').html(html);
        },
    })
}

//hapus akun
function hapusakun(id_users) {
    console.log('testing');
    console.log(id_users);
    Swal.fire({
        title: "Yakin mau dihapus ?",
        text: "Data tidak dapat dikembalikan lagi!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, hapus data!"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "<?= base_url('auth/hapusak')?>",
                type: "POST",
                data: {
                    id_users: id_users,
                },
                datatype: 'JSON',
                success: function(data, status, response) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success",
                    });
                    console.log('terhapus');
                    btnakun();
                },
            })
        }
    });
}


//detail data
function lihatInfo(encodedData) {
    const ambiel = JSON.parse(atob(encodedData))
    // console.log('testing sebuah data', ambiel);
    html = '';
    html += `
    <p>Informasi sebuah produk</p>
    <h2>${ambiel.nama_makanan}</h2>
    <div class="row  ">
    <img src="<?= base_url('images/')?>${ambiel.gambar}" class="card-img-top m-1"  alt="${ambiel.gambar}" style="width : 15rem ; ">
    <div class="column">
    <p class="card-text"><span class="text-uppercase">Deskripsi singkat :</span> </p>
    <p class="text-break">${ambiel.deskripsi_singkat}</p>
    <p><span class="text-uppercase">Bahan-bahan yang dibutuhkan :</span> </p>
    <li>${ambiel.bahan_bahan}</li>
    <p><span class="text-uppercase">Cara pembuatan :</span></p>
    <li>${ambiel.cara}</li>
    </div>
    </div>

            <a onclick="vedit('${btoa(JSON.stringify(ambiel))}')" class="btn btn-warning" id="editd">edit</a>
            <a onclick="hapus(${ambiel.id_makanan})" class="btn btn-danger" id="hapusd">delete</a>
            `;

    $('#modalContent').html(html);
    const modal = new bootstrap.Modal(document.getElementById('modalWrapper'));
    modal.show();
}

//hapus data terdapat pemahaman yang masih belum selesai
function hapus(id_makanan) {
    Swal.fire({
        title: "Yakin mau dihapus ?",
        text: "Data tidak dapat dikembalikan lagi!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, hapus data!"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "<?= base_url('halutama/hapusdat/')?>",
                type: "POST",
                data: {
                    id_makanan: id_makanan,
                },
                datatype: 'JSON',
                success: function(data, status, response) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success",
                    });
                    console.log('terhapus');
                    //gak mau reload pindah halaman
                    tampildata();
                },
            })
            $('#modalWrapper').modal('hide');
        }
    });
}

//tampilan edit
function vedit(encodedData) {
    const ambiel = JSON.parse(atob(encodedData))
    // console.log('testing sebuah data', ambiel);
    $('#modalWrapper').modal('hide');
    $('#tamdit').modal('show');
    $('#tamdit input[name="id_makanan"]').val(ambiel.id_makanan);
    $('#tamdit input[name="nama"]').val(ambiel.nama_makanan);
    $('#tamdit input[name="deskripsi"]').val(ambiel.deskripsi_singkat);
    $('#tamdit select[name="jenis"]').val(ambiel.jenis_pengolahan);
    $('#tamdit textarea[name="bahan"]').val(ambiel.bahan_bahan);
    $('#tamdit input[name="cara"]').val(ambiel.cara);
    $('#tamdit img').attr('src', '<?= base_url("images/")?>' + ambiel.gambar)
}
</script>
</body>

</html>