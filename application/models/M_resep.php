<?php
class M_resep extends CI_Model{

    //ambil semua data dan pencariannya
    public function ambild(){
        $cari = $this->input->post('key');
        // return $this->db->get()->result();
        if ($cari != null) {
            $this->db->like('nama_makanan', $cari);
            $this->db->or_like('deskripsi_singkat', $cari);
            $this->db->or_like('bahan_bahan', $cari);
            $this->db->or_like('cara', $cari);
            $this->db->or_like('gambar', $cari);
            $this->db->or_like('jenis_pengolahan', $cari);
        }
        $this->db->order_by('id_makanan', 'DESC');
        return $this->db->get('tbl_makanan')->result_array();
    }

    //tambah resep
    public function input(){
        $nama = $this->input->post('nama');
        $deskripsi = $this->input->post('deskripsi');
        $jenis = $this->input->post('jenis');
        $bahan = $this->input->post('bahan');
        $cara = $this->input->post('cara');
        // $gambar = $this->input->post('gambar');

        //tambah data gambar
        $gambar = $_FILES['gambar']['name'];
        if ($gambar === null) {
            echo 'tidak ada file ';
        }
        else {
            $config['upload_path'] = './images/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = '2024';
    
            //load library
            $this->load->library('upload', $config);
            
            if (!$this->upload->do_upload('gambar')) {
                # code...
                echo "gagal mengupload".  $this->upload->display_errors();
                die();
            }
            else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $data = array(
            'nama_makanan' => $nama,
            'deskripsi_singkat' => $deskripsi,
            'jenis_pengolahan'  => $jenis,
            'bahan_bahan'   => $bahan,
            'cara'      => $cara,
            'gambar'    => $gambar,
        );
        return $this->db->insert('tbl_makanan', $data);
    }

    //simpan edit
    public function edit(){
        $id = $this->input->post('id_makanan');
        $nama = $this->input->post('nama');
        $deskripsi = $this->input->post('deskripsi');
        $jenis = $this->input->post('jenis');
        $bahan = $this->input->post('bahan');
        $cara = $this->input->post('cara');
        // $gambar = $this->input->post('gambar');

        //tambah data gambar
        // $gambar = $_FILES['gambar']['name'];
        // if ($gambar === null) {
        //     echo 'tidak ada file ';
        // }
        if ($id == null) {
            show_error('data tidak ditemukan', 404);
            return;
        }
        else {
            //ambil dta lam
            $datlam = $this->db->get_where('tbl_makanan', ['id_makanan' => $id]);

            $data = array(
            'nama_makanan' => $nama,
            'deskripsi_singkat' => $deskripsi,
            'jenis_pengolahan'  => $jenis,
            'bahan_bahan'   => $bahan,
            'cara'      => $cara,
            
        );
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path'] = './images/';
                $config['allowed_types'] = 'jpg|png|jpeg';
                $config['max_size'] = 2048;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $gambar = $this->upload->data('file_name');
                    $data['gambar'] = $gambar;

                    //hapus
                    if (!empty($datlam->gambar) && file_exists('./images/'. $datlam->gambar)) {
                        unlink('./images/'. $datlam->gambar);
                    }
                }
                else {
                     log_message('error', 'Upload error: ' . $this->upload->display_errors());
                }
            }
            
        

        return $this->db->update('tbl_makanan', $data, ['id_makanan' => $id]);
    }}

    //tampil secara id
    public function ambil_id(){
        $id = $this->input->post('id_makanan');
        return $this->db->get_where('tbl_makanan', ['id_makanan' =>$id])->row_array();
    }


    //hapus produk 
    public function hapus(){
        $id = $this->input->post('id_makanan');
        return $this->db->delete('tbl_makanan', ['id_makanan' => $id]);
    }
    //pencarian
    // public function cari($key){
    //     $this->db->select('*');
    //     $this->db->from('tbl_makanan');
    //     $this->db->like('nama_makanan', $key);
    //     $this->db->or_like('deskripsi_singkat', $key);
    //     $this->db->or_like('bahan_bahan', $key);
    //     $this->db->or_like('cara', $key);
    //     $this->db->or_like('gambar', $key);
    //     $this->db->or_like('jenis_pengolahan', $key);
    //     return $this->db->get()->result_array();
    //     // return $this->db->get('tbl_makanan')->result();
    // }

    //tampile
    // public function tampile(){
    //     $id = $this->input->post('id_makanan');
    //     $this->db->from('tbl_makanan');
    //     $this->db->where('id_makanan', $id);
    //     return $this->db->get()->row();
    // }

    //update data
    public function update($datapost, $dimana, $table){
        $this->db->where($dimana);
        return $this->db->update($table, $datapost);
    }

    //pagination
    // public function getlimit($limit, $offset){
    //     return $this->db->get('tbl_makanan', $limit, $offset)->result();
    // }

    // public function datcount(){
    //     return $this->db->count_all('tbl_makanan');
    // }
}
?>