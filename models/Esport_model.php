<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Esport_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Assuming default database
        // $this->load->database(); 
    }

    // --- VENUES ---
    public function get_all_venues() {
        $this->db->where('status', 'Active');
        $query = $this->db->get('esport_venues');
        return $query->result();
    }

    public function get_venue_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('esport_venues');
        return $query->row();
    }

    // --- EQUIPMENT ---
    public function get_all_equipment() {
        $this->db->where('status', 'Available');
        $query = $this->db->get('esport_equipment');
        return $query->result();
    }

    public function get_all_equipment_admin() {
        $query = $this->db->get('esport_equipment');
        return $query->result();
    }

    public function insert_equipment($data) {
        return $this->db->insert('esport_equipment', $data);
    }

    public function update_equipment($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('esport_equipment', $data);
    }

    public function delete_equipment($id) {
        $this->db->where('id', $id);
        return $this->db->delete('esport_equipment');
    }

    public function get_equipment_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('esport_equipment');
        return $query->row();
    }

    // --- BOOKINGS ---
    public function insert_booking($data) {
        return $this->db->insert('esport_bookings', $data);
    }

    public function get_user_bookings($user_id) {
        $this->db->select('b.*, v.name as venue_name, e.name as equipment_name');
        $this->db->from('esport_bookings b');
        $this->db->join('esport_venues v', 'b.item_id = v.id AND b.booking_type = "Venue"', 'left');
        $this->db->join('esport_equipment e', 'b.item_id = e.id AND b.booking_type = "Equipment"', 'left');
        $this->db->where('b.user_id', $user_id);
        $this->db->order_by('b.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_all_bookings() {
        $this->db->select('b.*, v.name as venue_name, e.name as equipment_name');
        $this->db->from('esport_bookings b');
        $this->db->join('esport_venues v', 'b.item_id = v.id AND b.booking_type = "Venue"', 'left');
        $this->db->join('esport_equipment e', 'b.item_id = e.id AND b.booking_type = "Equipment"', 'left');
        $this->db->order_by('b.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function update_booking_status($id, $status, $remarks = '') {
        $data = array(
            'status' => $status,
            'remarks' => $remarks
        );
        $this->db->where('id', $id);
        return $this->db->update('esport_bookings', $data);
    }

    public function check_venue_availability($venue_id, $start_date, $end_date) {
        // Query to check if there are any overlapping approved/pending bookings
        $this->db->where('item_id', $venue_id);
        $this->db->where('booking_type', 'Venue');
        $this->db->where_in('status', array('Pending', 'Approved'));
        $this->db->group_start();
            $this->db->where("start_date <=", $end_date);
            $this->db->where("end_date >=", $start_date);
        $this->db->group_end();
        
        $query = $this->db->get('esport_bookings');
        if ($query->num_rows() > 0) {
            return false; // Not available
        }
        return true; // Available
    }

}
