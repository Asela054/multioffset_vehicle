<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Serviceinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get Service Type from database
    public function Getservicetype() {
        $this->db->select('idtbl_vehicle_service_type, service_type');
        $this->db->from('tbl_vehicle_service_type');
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get Supplier from database
    public function Getsupplier() {
        $this->db->select('idtbl_supplier, name');
        $this->db->from('tbl_supplier_vehical');
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get Vehicle Reg No from database
    public function Getvehicleregno() {
        $this->db->select('v.idtbl_vehicle, v.vehicle_reg_no, v.mileage');
        $this->db->from('tbl_vehicle v');
        $this->db->where('v.status', 1);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get all Items from database (for dropdown)
    public function Getallitems() {
        $this->db->select('idtbl_item, item_name');
        $this->db->from('tbl_item');
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get mileage for selected vehicle
    public function getmileage() {
        $vehicle_id = $this->input->post('recordID');
        $this->db->select('mileage as currentmileage');
        $this->db->from('tbl_vehicle');
        $this->db->where('idtbl_vehicle', $vehicle_id);
        $query = $this->db->get();
        
        if($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }
    
    // Get single item details by ID
    public function getitemdetails() {
        $item_id = $this->input->post('recordID');
        $this->db->select('*');
        $this->db->from('tbl_item');
        $this->db->where('idtbl_item', $item_id);
        $query = $this->db->get();
        
        if($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }
    
    // Insert/Update service information
    public function serviceinsertupdate() {
        $recordID = $this->input->post('recordID');
        $recordOption = $this->input->post('recordOption');
        
        $data = array(
            'tbl_vehicle_service_type_idtbl_vehicle_service_type' => $this->input->post('servicetype'),
            'tbl_supplier_vehical_idtbl_supplier' => $this->input->post('supplier'),
            'tbl_vehicle_idtbl_vehicle' => $this->input->post('vehicleregno'),
            'service_date' => $this->input->post('servicedate'),
            'service_location' => $this->input->post('servicelocation'),
            'discription' => $this->input->post('discription'),
            'amount' => $this->input->post('amount'),
            'current_mileage' => $this->input->post('currentmileage'),
            'add_mileage' => $this->input->post('mileage'),
            'next_service_mileage' => $this->input->post('nextservicemileage'),
            'tbl_user_idtbl_user' => $this->session->userdata('user_id')
        );
        
        if($recordOption == 1) {
            // Insert new record
            $this->db->insert('tbl_vehicle_service', $data);
            $service_id = $this->db->insert_id();
            
            // Insert service items
            $tableData = json_decode($this->input->post('tableData'), true);
            if($tableData && is_array($tableData)) {
                foreach($tableData as $item) {
                    $item_data = array(
                        'tbl_vehicle_service_idtbl_vehicle_service' => $service_id,
                        'tbl_item_idtbl_item' => $item['col_3'],
                        'quantity' => $item['col_2']
                    );
                    $this->db->insert('tbl_vehicle_service_items', $item_data);
                }
            }
            
            // Update vehicle mileage
            $new_mileage = $this->input->post('nextservicemileage');
            $this->db->where('idtbl_vehicle', $this->input->post('vehicleregno'));
            $this->db->update('tbl_vehicle', array('mileage' => $new_mileage));
            
            $response = array('status' => 1, 'action' => 'Service information added successfully!');
            
        } else if($recordOption == 2) {
            // Update existing record
            $this->db->where('idtbl_vehicle_service', $recordID);
            $this->db->update('tbl_vehicle_service', $data);
            
            // Delete existing items and insert new ones
            $this->db->where('tbl_vehicle_service_idtbl_vehicle_service', $recordID);
            $this->db->delete('tbl_vehicle_service_items');
            
            // Insert updated service items
            $tableData = json_decode($this->input->post('tableData'), true);
            if($tableData && is_array($tableData)) {
                foreach($tableData as $item) {
                    $item_data = array(
                        'tbl_vehicle_service_idtbl_vehicle_service' => $recordID,
                        'tbl_item_idtbl_item' => $item['col_3'],
                        'quantity' => $item['col_2']
                    );
                    $this->db->insert('tbl_vehicle_service_items', $item_data);
                }
            }
            
            $response = array('status' => 1, 'action' => 'Service information updated successfully!');
        }
        
        return json_encode($response);
    }
    
    // Edit service information
    public function serviceedit() {
        $service_id = $this->input->post('recordID');
        
        $this->db->select('s.*, 
                          vt.service_type,
                          sv.name as supplier_name,
                          v.vehicle_reg_no');
        $this->db->from('tbl_vehicle_service s');
        $this->db->join('tbl_vehicle_service_type vt', 'vt.idtbl_vehicle_service_type = s.tbl_vehicle_service_type_idtbl_vehicle_service_type');
        $this->db->join('tbl_supplier_vehical sv', 'sv.idtbl_supplier = s.tbl_supplier_vehical_idtbl_supplier');
        $this->db->join('tbl_vehicle v', 'v.idtbl_vehicle = s.tbl_vehicle_idtbl_vehicle');
        $this->db->where('s.idtbl_vehicle_service', $service_id);
        $query = $this->db->get();
        
        if($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }
    
    // Get service items for a specific service
    public function getserviceitems($service_id) {
        $this->db->select('si.*, i.item_name');
        $this->db->from('tbl_vehicle_service_items si');
        $this->db->join('tbl_item i', 'i.idtbl_item = si.tbl_item_idtbl_item');
        $this->db->where('si.tbl_vehicle_service_idtbl_vehicle_service', $service_id);
        $this->db->where('si.status', 1);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Update service status (active/inactive/delete)
    public function servicestatus($x, $y) {
        $data = array('status' => $y);
        $this->db->where('idtbl_vehicle_service', $x);
        $this->db->update('tbl_vehicle_service', $data);
        
        if($y == 1) {
            return "Service activated successfully!";
        } else if($y == 2) {
            return "Service deactivated successfully!";
        } else if($y == 3) {
            return "Service deleted successfully!";
        }
    }

    // View service details with items
    public function viewservice() {
        $service_id = $this->input->post('recordID');
        
        // Get service main details
        $this->db->select('s.*, 
                          vt.service_type,
                          sv.name as supplier_name,
                          v.vehicle_reg_no');
        $this->db->from('tbl_vehicle_service s');
        $this->db->join('tbl_vehicle_service_type vt', 'vt.idtbl_vehicle_service_type = s.tbl_vehicle_service_type_idtbl_vehicle_service_type');
        $this->db->join('tbl_supplier_vehical sv', 'sv.idtbl_supplier = s.tbl_supplier_vehical_idtbl_supplier');
        $this->db->join('tbl_vehicle v', 'v.idtbl_vehicle = s.tbl_vehicle_idtbl_vehicle');
        $this->db->where('s.idtbl_vehicle_service', $service_id);
        $query = $this->db->get();
        
        $service = array();
        if($query->num_rows() > 0) {
            $service = $query->row_array();
            
            // Get service items
            $this->db->select('si.*, i.item_name');
            $this->db->from('tbl_vehicle_service_items si');
            $this->db->join('tbl_item i', 'i.idtbl_item = si.tbl_item_idtbl_item');
            $this->db->where('si.tbl_vehicle_service_idtbl_vehicle_service', $service_id);
            $this->db->where('si.status', 1);
            $items_query = $this->db->get();
            $service['service_items'] = $items_query->result_array();
        }
        
        return $service;
    }
}