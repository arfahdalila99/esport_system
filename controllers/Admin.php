<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MX_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('esport_model', 'em');
        $this->load->library('session');
        $this->load->helper('url');
        
        // Dummy Admin Auth
        if (!$this->session->userdata('admin_id')) {
            $this->session->set_userdata('admin_id', 'ADMIN_001'); // Auto login dummy admin
        }
    }

    public function index() {
        $data['bookings'] = $this->em->get_all_bookings();
        
        $this->template->set('bookings', $data['bookings']);
        $this->template->title('Admin E-SPORT: Pengurusan Tempahan');
        
        // Assuming admin uses pb3 theme as well or sip
        $this->template->set_theme('pb3');
        $this->template->render('admin_dashboard');
    }

    public function approve($id) {
        $remarks = $this->input->post('remarks');
        if ($this->em->update_booking_status($id, 'Approved', $remarks)) {
            $this->session->set_flashdata('success', 'Tempahan telah diluluskan.');
        } else {
            $this->session->set_flashdata('error', 'Ralat semasa meluluskan tempahan.');
        }
        redirect('esport/admin');
    }

    public function reject($id) {
        $remarks = $this->input->post('remarks');
        if ($this->em->update_booking_status($id, 'Rejected', $remarks)) {
            $this->session->set_flashdata('success', 'Tempahan telah ditolak.');
        } else {
            $this->session->set_flashdata('error', 'Ralat semasa menolak tempahan.');
        }
        redirect('esport/admin');
    }

    public function equipment() {
        $data['equipment'] = $this->em->get_all_equipment_admin();
        
        $this->template->set('equipment', $data['equipment']);
        $this->template->title('Admin E-SPORT: Pengurusan Alatan');
        $this->template->set_theme('pb3');
        $this->template->render('admin_equipment');
    }

    public function add_equipment() {
        $data = array(
            'name' => $this->input->post('name'),
            'quantity' => $this->input->post('quantity'),
            'condition' => $this->input->post('condition'),
            'status' => $this->input->post('status')
        );

        if ($this->em->insert_equipment($data)) {
            $this->session->set_flashdata('success', 'Alatan baru berjaya ditambah.');
        } else {
            $this->session->set_flashdata('error', 'Ralat semasa menambah alatan.');
        }
        redirect('esport/admin/equipment');
    }

    public function delete_equipment($id) {
        if ($this->em->delete_equipment($id)) {
            $this->session->set_flashdata('success', 'Alatan berjaya dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Ralat semasa menghapus alatan.');
        }
        redirect('esport/admin/equipment');
    }
}
