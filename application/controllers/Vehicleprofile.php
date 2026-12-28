<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Vehicleprofile extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Vehicleprofileinfo');
        $result['vehicle']=$this->Vehicleprofileinfo->getVehicle();
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$this->load->view('vehicleprofile', $result);
	}
    
public function getVehicleService()
{
    $this->load->model('Vehicleprofileinfo');
    $result = $this->Vehicleprofileinfo->getVehicleService();

    echo json_encode($result->result());
}

public function getRenewDetails()
{
    $this->load->model('Vehicleprofileinfo');
    $result = $this->Vehicleprofileinfo->getRenewDetails();
    
    echo json_encode($result->result());
}




	
}
