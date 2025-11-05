<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Resep Makanan</title>
    <!-- Custom fonts for this template-->
    <link href="<?= base_url('sb_admin/vendor/fontawesome-free/css/all.min.css')?>" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet"   />
    <!-- Custom styles for this template-->
    <link href="<?= base_url('sb_admin/css/sb-admin-2.min.css')?>" rel="stylesheet">
    <!-- Custom styles for this page -->
    <link href="<?= base_url('sb_admin/')?>vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('#')?>">
                <div class="sidebar-brand-icon rotate-n-15">
                    <!-- <i class="fas fa-laugh-wink"></i> -->
                </div>
                <div class="sidebar-brand-text mx-3">Resep Makanan</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="<?= base_url('halutama/index')?>">
                    <ion-icon name="search-outline"></ion-icon>
                    <span>Cari</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Charts -->
            <li class="nav-item" style="cursor: pointer;">
                <a href="<?= base_url('auth/keluar')?>" class="nav-link" id="btntbl">
                    <ion-icon name="exit-outline"></ion-icon>
                    <span>Logout</span>
                </a>
            </li>

            <!-- Nav Item - Tables -->
            <!-- <li class="nav-item">
                <a class="nav-link" href="tables.html">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Tables</span></a>
            </li> -->

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    Resep Makanan
                    <!-- Topbar Search -->
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) digunakan untuk hp -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <!-- <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a> -->
                            <!-- Dropdown - Messages -->
                            <!-- <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown" >
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2" id="katanya">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button" id="btncari">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div> -->
                        </li>

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <!-- <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i> -->
                            <!-- Counter - Alerts -->
                            <!-- <span class="badge badge-danger badge-counter">3+</span> -->
                            </a>
                            <!-- Dropdown - Alerts -->


                            <div class="topbar-divider d-none d-sm-block"></div>

                            <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <!-- <span class="mr-2 d-none d-lg-inline text-gray-600 small">Douglas McGee</span> -->
                                <img class="img-profile rounded-circle"
                                    src="<?= base_url('sb_admin/')?>img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <!-- Page Heading -->
                <!-- search data  -->
                <div class="d-flex align-items-center justify-content-between mb-4 " >
                    <div class="input-group rounded pencariandat" style="width: 15rem;">
                        <input type="search" class="form-control rounded" placeholder="Cari" aria-label="Search"
                            aria-describedby="search-addon" id="carikata" />
                        <button class="btn btn-primary" type="button" onclick="tampildat()"><i
                                class="fas fa-search"></i></button>
                    </div>
                    </h1>
                </div>
                <h4 class="h4 text-grey-500 mx-auto px-2">

                </h4>
                <!-- Tempat datanya -->

                <div class="d-flex flex-row flex-wrap gap-2 px-2 " id="all">
                    <!-- ini adalah untuk cardnya -->
                </div>
                <div class="pagination pagination-sm pagination-boxed mb-0" id="pagination"></div>
                <!-- <div class="card" id="listakun">testing</div> -->
                <!-- <div class="d-flex flex-column flex-md-row justify-content-between align-items-center align-items-md-center flex-wrap gap-2">
                                	<label for="dt-length-0" class="mb-0">Tampilkan</label>
                                    <select class="form-select form-select-sm" id="dt-length-0">
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div> -->
                <!-- End of Main Content -->

                <!-- Footer -->
                <footer class="sticky-footer bg-white ">
                    <div class="container my-auto ">
                        <div class="copyright text-center my-auto position-fixed">
                            <span>
                                Copy&2025
                            </span>
                        </div>
                    </div>
                </footer>
                <!-- End of Footer -->

            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- <div class="listak">
            

        </div> -->

<!-- untuk form tambah akun -->
        <div class="modal fade " id="akunModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg  modal-dialog-scrollable">
                <div class="modal-content modal-dialog-scrollable  ">
                    <div class="modal-body">
                        <form id="formakunt" enctype="multipart/form-data">
                            <div class="form-grup">
                                <label for="">Nama</label>
                                <input type="hidden" name="id_makanan" readonly>
                                <input type="text" name="nama" class="form-control">
                            </div>
                            <div class="form-grup">
                                <label for="">Password</label>
                                <input type="text" name="password" class="form-control">
                            </div>
                            <div class="form-grup">
                                <label for="">role</label>
                                <select name="role" class="form-control">
                                    <option value="">--Pilih Pengolahan--</option>
                                    <option value="admin">admin</option>
                                    <option value="user">user</option>
                                </select>
                            </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" id="akunt">kirim data</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<!-- link start -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('sb_admin/')?>js/pagination.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<script>
$(document).ready(function() {
    tampildat();
})

function tampildat() {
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
            window.allData = data;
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
                     <div class=" card m-2 cardataa " style="width: 15rem; cursor: pointer; " onclick="lihatInfo(${item.id_makanan})" id="carda">
                        <img src="<?= base_url('images/')?>${item.gambar}" class="card-img-top" alt="${item.gambar}">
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
//detail data
function lihatInfo(id_makanan) {
    $.ajax({
        url: "<?= base_url('halutama/info/')?>",
        type: 'POST',
        data: {
            id_makanan: id_makanan
        },
        datatype: 'JSON',
        success: function(data, status, response) {
            const det = JSON.parse(data);
            let bahan = det.bahan_bahan
                .split('\n')
                .map(det => `<li>${det}</li>`)
                .join('');
            let cara = det.cara
                .split('\n')
                .map(det => `<li>${det}</li>`)
                .join('');
            // console.log(det);

            html = '';
            html += `
            <button type="button" class=" btn btn-close float-end btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close"></button>
            <p>Informasi sebuah produk</p>
            <h2>${det.nama_makanan}</h2>
            <img src="<?= base_url('images/')?>${det.gambar}" class="card-img-top"  alt="${det.gambar}" style="width: 20rem;">
            <p class="card-text">Deskripsi singkat : ${det.deskripsi_singkat}</p>
            <p>Bahan-bahan yang dibutuhkan :</p>
            <p>${bahan}</p>
            <p>Cara pembuatan :</p>
            <p>${cara}</p>

            `;

            $('#modalContent').html(html);
            const modal = new bootstrap.Modal(document.getElementById('modalWrapper'));
            modal.show();
        },

    })
}

function paging($selector, jumlah_tampil = 4) {
    console.log(jumlah_tampil);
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
</script>