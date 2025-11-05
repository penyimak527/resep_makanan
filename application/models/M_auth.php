<?php
class M_auth extends CI_Model{
    // protected $session;
    private $CI;
    public $session;

    public function __construct(){
        parent::__construct();
        $this->CI =& get_instance();
        // $this->CI->load->library('session');
        $this->load->library('session');
        $this->load->database();
    }
    // untuk ambil semua data pada tbl
    // public function login($username){
    //     $this->db->select('*');
    //     $this->db->where('username', $username);
    //     $this->db->from('tbl_users');
    //     return $this->db->get()->row();
    // }
    public function login(){
            $response = [];
            # code...
            $username = htmlspecialchars( $this->input->post('nama'));
            $password = htmlspecialchars( $this->input->post('password'));
            $cekuser = $this->db->get_where('tbl_users', ['username' => $username])->row();

            if ($cekuser) {
                if (password_verify($password, $cekuser->password)) {
                    // echo "berhasil masuk";
                    $session_data = [
                    // $_SESSION['id_users'] => $cekuser->$id_us,
                    // $_SESSION['role'] => $cekuser->role,
                    // $_SESSION['logged_in'] => true,
                    'id_users' => $cekuser->id_users,
                    'role' => $cekuser->role,
                    'logged_in' => true,
                    ];
                    $this->session->set_userdata($session_data);
                    $response['status'] = 'success';
                    $response['message'] = 'Login berhasil';
                    $response['role'] = $cekuser->role;
                    // switch ($cekuser->role) {
                    //     case 'admin':
                    //         $response['redirect_url'] = base_url('halutama/index');
                    //         break;
                    //     case 'user':
                    //         $response['redirect_url'] = base_url('halutama/pengguna');
                    //         break;
                        
                    //     default:
                    //         $response['redirect_url'] = base_url('./');
                    //         break;
                    // }
                } else {
                $response['status'] = 'error';
                $response['message'] = 'Password salah';
                }  
            }
            else {
            $response['status'] = 'error';
            $response['message'] = 'Pengguna tidak ada';
            }
            // return $response;
            // var_dump($cekuser);
            // return $cekuser;
        //      $this->output
        //      ->set_content_type('application/json')
        //      ->set_output(json_encode($response));
        // return;
        return $response;
    }
        //list semua akun
    public function datak(){
        $this->db->select('*');
        $this->db->from('tbl_users');
        return $this->db->get()->result();
    }

    //hapus akun
    public function destroyak(){
        $id = $this->input->post('id_users');
        return $this->db->delete('tbl_users', ['id_users' => $id]);

    }

    //tambah akun di admin
    public function tambahaku(){
       $username = $this->input->post('nama');
       $password = $this->input->post('password');
       $role = $this->input->post('role');
       //hash pw
       $haspw = password_hash($password, PASSWORD_DEFAULT);

       $kirimf = array(
        'username'  => $username,
        'password' => $haspw,
        'role' => $role,
       );
       return $this->db->insert('tbl_users', $kirimf);
    }



    //cek user login apa belum
    public function getDat($id_user){
        $this->db->select('*');
        $this->db->where('id_users', $id_user);
        return $this->db->get('tbl_users')->row();
    }


    //register
    public function simre(){
        $response1 = [];
        $username1 = $this->input->post('nama1');
        $password1 = $this->input->post('password1');
        $role1 =$this->input->post('role1');
        $haspw = password_hash($password1, PASSWORD_DEFAULT);

        $cek = $this->db->get_where('tbl_users', ['username' => $username1])->row();
        if ($cek) {
            $response1['message'] = 'Gagal register, akun sudah ada';
            $response1['status'] = 'error';
        } else {
            # code...
            $response1['message'] = 'data berhasil ditambahkan';
            $response1['status'] = 'success';
            $data = array(
                'username' => $username1,
                'password' => $haspw,
                'role' => $role1,
            );
            $this->db->insert('tbl_users', $data);
        }
           return $response1;
        

    }
}
?>
