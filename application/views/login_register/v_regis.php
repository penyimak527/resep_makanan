<!-- link start -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- link end -->
<section class="vh-100" style="background-color: #508bfc;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card shadow-2-strong" style="border-radius: 1rem;">
                    <div class="card-body p-5 text-center">
                        <h3 class="mb-5">Register</h3>
                        <form id="formre">
                            <div class="form-outline mb-4">
                                <label class="form-label float-start">Nama</label>
                                <input type="text" id="nama1" name="nama1" class="form-control form-control-lg" required/>
                                <input type="hidden" id="role1" name="role1" class="form-control form-control-lg" value="user" autocomplete="off" required/>
                            </div>
                            <div class="form-outline mb-4">
                                <label class="form-label float-start">Password</label>
                                <input type="password" id="password1" name="password1"
                                    class="form-control form-control-lg" autocomplete="off" required/>
                            </div>
                        </form>
                        <a href="<?= base_url('auth/index')?>" class="btn btn-danger"> kembali</a>
                        <button class="btn btn-primary  " type="button" id="btnre">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ajax -->
<script>
$(document).ready(function () {
    $('#btnre').click(function () {
        let nama = $('#nama1').val().trim();
    let password = $('#password1').val().trim();

    if (nama === '' || password === '') {
        Swal.fire({
            icon: 'warning',
            title: 'Validasi Gagal',
            text: 'Nama dan password harus diisi!',
        });
        return; // stop proses ajax
    }
        const reform = new FormData($('#formre')[0]);
        // for (let [key, value] of reform.entries()) {
        //     console.log(key + ": " + value);
        // }
        $.ajax({
            url: '<?= base_url("auth/simpanre")?>',
            type: 'POST',
            dataType: 'JSON',
            data: reform,
            processData: false,
            contentType: false,
            success: function (response1) {
                // console.log(response1);
                // console.log(response1.status);
                // console.log(response1.message);
                if (response1.status == 'success') {
                    Swal.fire({
                    icon: 'success',
                    title: 'Register Berhasil!',
                    text: response1.message,
                    // showConfirmButton: false,
                    
                }).then(() => {
                  window.location.href ="<?= base_url('auth/index') ?>";
                });
                } else {
                    Swal.fire({
                    icon: 'error',
                    title: 'Register gagal',
                    text: response1.message,
                    // showConfirmButton: false,
                    
                }).then(() => {
                  window.location.href ="<?= base_url('auth/register') ?>";
                });
                }
                
            },
            error: function (xhr, status, error) {
                // console.error('AJAX error:', status, error);
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Gagal mengirim data. Silakan coba lagi.',
                });
            }
        });
    });
});
</script>