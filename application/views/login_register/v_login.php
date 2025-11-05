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
                        <h3 class="mb-5">Login</h3>
                        <form id="formlo">
                            <div class="form-outline mb-4">
                                <label class="form-label float-start" for="typeEmailX-2">Nama</label>
                                <input type="text" id="nama" name="nama" required class="form-control form-control-lg" autocomplete="off"/>
                            </div>
                            <div class="form-outline mb-4">
                                <label class="form-label float-start" for="typePasswordX-2">Password</label>
                                <input type="password" id="password" name="password" required
                                    class="form-control form-control-lg" autocomplete="off"/>
                            </div>
                        </form>
                        <a href="<?= base_url('auth/register')?>" class="btn btn-danger ">Register</a>
                        <button class="btn btn-primary " type="button" name="btndat" id="btndat">Login</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ajax -->
<script>
$(document).ready(function() {
    $('#btndat').click(function() {
    let nama = $('#nama').val().trim();
    let password = $('#password').val().trim();

    if (nama === '' || password === '') {
        Swal.fire({
            icon: 'warning',
            title: 'Validasi Gagal',
            text: 'Nama dan password harus diisi!',
        });
        return; // stop proses ajax
    }
        const formData = new FormData($('#formlo')[0]);
        // Cara melihat isi FormData di console
        // for (let [key, value] of formData.entries()) {
        //     console.log(key + ": " + value);
        // }

        $.ajax({
            url: "<?= base_url('auth/login')?>",
            type: 'POST',
            dataType: 'JSON',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // console.log("Response from server:", response);
                if (response.status != 'error') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        // timer: 1500
                    }).then(() => {
                        if (response.role === 'admin') {
                            window.location.href =
                                "<?= base_url('halutama/index') ?>";
                        } else if (response.role === 'user') {
                            window.location.href =
                                "<?= base_url('halutama/pengguna') ?>";
                        } else {
                            window.location.href = "<?= base_url() ?>"; // Default ke login
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'salah',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = "<?= base_url() ?>"; // Default login
                    });
                }

            },
            error: function(xhr, status, error) {
                console.log(status);
                console.log(xhr);
                if (status == 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: `browser anda ${status}, ganti lah browsermu atau security` ,
                    }).then(()=>{
                        location.reload();
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: `beritahu developer`,
                    });
                }
                // console.error("AJAX Error:", status, error);
                // console.error("XHR Response Text:", xhr.responseText);
            },
        })
    })
})
</script>