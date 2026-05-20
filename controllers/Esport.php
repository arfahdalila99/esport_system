<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Esport extends MX_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('esport_model', 'em');
        $this->load->library('session');
        $this->load->helper('url');
        
        // Dummy User Auth for demonstration
        if (!$this->session->userdata('user_id')) {
            $this->session->set_userdata('user_id', 'USER_001'); // Auto login dummy
        }
    }

    public function index() {
        $data['venues'] = $this->em->get_all_venues();
        $data['equipments'] = $this->em->get_all_equipment();
        
        $this->template->set('venues', $data['venues']);
        $this->template->set('equipments', $data['equipments']);
        $this->template->title('E-SPORT: Tempahan Tempat & Alatan Sukan');
        
        // Ensure template render uses monster bootstrap via pb3
        $this->template->set_theme('pb3'); // Assuming pb3 is Monster Bootstrap
        $this->template->render('dashboard');
    }

    public function book($type, $item_id) {
        $item = null;
        if ($type == 'Venue') {
            $item = $this->em->get_venue_by_id($item_id);
        } else if ($type == 'Equipment') {
            $item = $this->em->get_equipment_by_id($item_id);
        }

        if (!$item) {
            show_404();
        }

        $this->template->set('type', $type);
        $this->template->set('item', $item);
        $this->template->title('Borang Tempahan ' . $type);
        $this->template->set_theme('pb3');
        $this->template->render('borang_tempahan');
    }

    public function submit_booking() {
        $user_id = $this->session->userdata('user_id');
        $type = $this->input->post('booking_type');
        $item_id = $this->input->post('item_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $purpose = $this->input->post('purpose');

        if ($type == 'Venue') {
            $is_available = $this->em->check_venue_availability($item_id, $start_date, $end_date);
            if (!$is_available) {
                $this->session->set_flashdata('error', 'Tempat ini telah ditempah pada tarikh dan masa tersebut.');
                redirect('esport/book/'.$type.'/'.$item_id);
            }
        }

        $data = array(
            'user_id' => $user_id,
            'booking_type' => $type,
            'item_id' => $item_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'purpose' => $purpose,
            'status' => 'Pending'
        );

        if ($this->em->insert_booking($data)) {
            $this->session->set_flashdata('success', 'Tempahan berjaya dihantar dan sedang menunggu kelulusan.');
        } else {
            $this->session->set_flashdata('error', 'Ralat semasa menghantar tempahan.');
        }

        redirect('esport/my_bookings');
    }

    public function my_bookings() {
        $user_id = $this->session->userdata('user_id');
        $data['bookings'] = $this->em->get_user_bookings($user_id);
        
        $this->template->set('bookings', $data['bookings']);
        $this->template->title('Senarai Tempahan Saya');
        $this->template->set_theme('pb3');
        $this->template->render('my_bookings');
    }

}
