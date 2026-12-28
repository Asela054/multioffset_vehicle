<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class VehicleService extends CI_Controller {
    public function index(){
        $this->load->model('Serviceinfo');
        $this->load->model('Commeninfo');
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $result['ServiceType'] = $this->Serviceinfo->Getservicetype();
        $result['VehicleRegNo'] = $this->Serviceinfo->Getvehicleregno();
        $result['Supplier'] = $this->Serviceinfo->Getsupplier();
        $result['ServiceItem'] = $this->Serviceinfo->Getallitems();
        $this->load->view('service', $result);
    }
   
    public function serviceinsertupdate(){
        $this->load->model('Serviceinfo');
        $result = $this->Serviceinfo->serviceinsertupdate();
        echo $result;
    }
    
    public function serviceedit(){
        $this->load->model('Serviceinfo');
        $result = $this->Serviceinfo->serviceedit();
        echo json_encode($result);
    }
    
    public function servicestatus($x, $y){
        $this->load->model('Serviceinfo');
        $result = $this->Serviceinfo->servicestatus($x, $y);
        
        // Set flash message based on the result
        $this->session->set_flashdata('status_message', $result);
        $this->session->set_flashdata('status_type', 'success');
        
        // Redirect back to the service view page
        redirect('VehicleService');
    }

    // New AJAX method for status updates
    public function updatestatus() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        
        // Update the status
        $data = array('status' => $status);
        $this->db->where('idtbl_vehicle_service', $id);
        $this->db->update('tbl_vehicle_service', $data);
        
        // Prepare response message
        $message = '';
        if($status == 1) {
            $message = "Service activated successfully!";
        } else if($status == 2) {
            $message = "Service deactivated successfully!";
        } else if($status == 3) {
            $message = "Service deleted successfully!";
        }
        
        // Return JSON response
        echo json_encode(array(
            'success' => true,
            'message' => $message
        ));
    }

    public function mileage(){
        $this->load->model('Serviceinfo');
        $result = $this->Serviceinfo->getmileage();
        echo json_encode($result);
    }
    
    public function getitem(){
        $this->load->model('Serviceinfo');
        $result = $this->Serviceinfo->getitemdetails();
        echo json_encode($result);
    }

    public function viewservice() {
        $this->load->model('Serviceinfo');
        $result = $this->Serviceinfo->viewservice();
        echo json_encode($result);
    }

    public function getserviceitems() {
        $this->load->model('Serviceinfo');
        $service_id = $this->input->post('service_id');
        $result = $this->Serviceinfo->getserviceitems($service_id);
        echo json_encode($result);
    }
}