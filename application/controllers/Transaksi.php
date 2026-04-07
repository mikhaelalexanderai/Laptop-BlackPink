<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mcrud');
        $this->load->library('template');
    }

    public function index() {
        $data['user_admin'] = $this->session->userdata('user_admin');
        $data['jf'] = "Transaksi";
        $data['transaksi'] = $this->Mcrud->data_traksaksi()->result();

        $this->template->load('layout_admin', 'admin/table_transaksi', $data);
    }

    public function status_transaksi($id) {
        $data_where = array('id_transaksi' => $id);
        $status_transaksi = $this->Mcrud->get_by_id('transaksi', $data_where)->row_object();

        if ($status_transaksi->status == "Y") {
            $data_update = array('status' => "N");
        } else {
            $data_update = array('status' => "Y");
        }

        $this->Mcrud->update('transaksi', $data_update, 'id_transaksi', $id);
        redirect('transaksi');
    }

    public function insert_transaksi() {
        $id_user = array('username' => $this->session->userdata('userName'));
        $data_user = $this->Mcrud->get_by_id('user', $id_user)->row_object();
        $id_transaksi = $this->Mcrud->new_id_transaksi()->row_object();
        $new_id_transaksi = 1 + $id_transaksi->id_transaksi;

        $data_transaksi = array(
            'id_transaksi' => $new_id_transaksi,
            'id_user' => $data_user->id_user,
            'tgl_transaksi' => date("Y-m-d"),
        );

        $this->Mcrud->insert('transaksi', $data_transaksi);

        foreach ($this->cart->contents() as $items) {
            $data_detail_transaksi = array(
                'id_transaksi' => $new_id_transaksi,
                'id_laptop' => $items["id"],
                'jumlah' => $items["qty"],
                'subtotal' => $items["subtotal"],
                'id_promo' => $this->session->tempdata('id_coupon')
            );
            $this->Mcrud->insert('detail_transaksi', $data_detail_transaksi);
        }

        $this->cart->destroy();
        $this->session->set_flashdata('alert-success', 'Pesanan Anda Sedang Di Proses');
        redirect('frontend');
    }
}
?>
