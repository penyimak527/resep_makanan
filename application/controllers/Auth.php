<?php
class Auth extends CI_Controller{
    public function __construct(){
        parent::__construct( );
        $this->load->model('m_auth');
        $this->load->library('session');
    }
    public function index(){
        if (isset($_SESSION['logged_in'])) {
            redirect('/'. $_SESSION['role']);
        }
        $this->load->view('login_register/v_login');
    }
    public function login(){
        // $this->m_auth->set_session($this->session);
         $this->m_auth->session = $this->session;
        $data = $this->m_auth->login();
        echo json_encode($data);
        // $this->output
        //  ->set_content_type('application/json')
        //  ->set_output(json_encode($response));
    }

    // public function login(){
    //     if(isset(($_POST['btndat']))){
    //         $username = htmlspecialchars($this->input->post('nama'));
    //         $password = htmlspecialchars($this->input->post('password'));

    //         $cekdat = $this->m_auth->login($username);
    //         // var_dump($cekdat);

    //         if ($cekdat) {
    //             if (password_verify($password, $cekdat->password)) {
    //                 echo 'berhasil masuk';
    //                 $_SESSION['id_users'] = $cekdat->$id_us;
    //                 $_SESSION['role'] = $cekdat->role;
    //                 $_SESSION['logged_in'] = true;

    //                 redirect($_SESSION['role']);
    //             }
    //             else {
    //                 echo 'salah memasukkan password <a href="./">kembali</a>';
    //                 exit;
    //             }
    //         } else {
    //             echo 'pengguna tidak ada <a href="./">kembali</a>';
    //         }   
    //     } 
    // }
    
    //untuk logout
    public function keluar(){
        session_destroy();
        redirect('/');
    }

    //untuk hapus akun
    public function hapusak(){
        $data = $this->m_auth->destroyak();
        echo json_encode($data);
    }

    //list akun
    public function datak(){
        $data = $this->m_auth->datak();
        echo json_encode($data);
    }

    //untuk tambah akun
    public function tambahakun(){
        $data = $this->m_auth->tambahaku();
        echo json_encode($data);
    }



    public function register(){
        $this->load->view('login_register/v_regis');
    }
    public function simpanre(){
        $data = $this->m_auth->simre();
        echo json_encode($data);
    }
}
?>