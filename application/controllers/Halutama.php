<?php
class Halutama extends CI_Controller{

    public function __construct(){
        parent::__construct( );
        $this->load->model('m_resep');
        $this->load->library('pagination');
        // $this->load->library('upload');
    }

    public function index(){
        if (!isset($_SESSION['logged_in'])) {
            redirect('/');
            $data = $this->m_auth->getDat($_SESSION['id_user']);
        }
        if ($this->session->userdata('role') != 'admin') {
            show_error('anda bukan admin', 404);
            exit();
        }
        $this->load->view('v_utama');
        $this->load->view('v_footer');
    }
    
    
    public function pengguna(){
        if (!isset($_SESSION['logged_in'])) {
            redirect('/');
        }
        if ($this->session->userdata('role') != 'user') {
            show_error('anda bukan user, silahkan kembali', 404);
            exit();
        }
        $this->load->view('v_pengguna');
    }

    //ambil semua data  dan search nyaa
    public function ambildata(){
        $data = $this->m_resep->ambild();
        //keluar nya data langsung json
        echo json_encode($data);
    }

    public function info(){
        $data = $this->m_resep->ambil_id();
        echo json_encode($data);
    }
    
    //tambah data
    public function tambahdat(){
        $data = $this->m_resep->input();
        echo json_encode($data);
    }

    //hapus data
    public function hapusdat(){
        $data = $this->m_resep->hapus();
        echo json_encode($data);
    }
    
    //edit data
    public function edit(){
        $data = $this->m_resep->edit();
        echo json_encode($data);
    }


}
?>


 