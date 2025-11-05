<?php
class Resep extends CI_Controller{

    public function __construct(){
        parent::__construct( );
        $this->load->model('m_resep');
        $this->load->library('pagination');
    }


    public function index(){
        $this->load->view('v_utama');
        $this->load->view('v_footer');
    }
    public function alldat(){
        
    }

}
?>