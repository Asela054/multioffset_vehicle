<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class VehicleRenew extends CI_Controller {
    public function index(){
	    $this->load->model('VehicleRenewinfo');
		$this->load->model('Commeninfo');
		 $result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$this->load->view('vehicleRenew',$result);
	}
   
	// public function Vehicleinsertupdate(){
	// 	$this->load->model('VehicleRenewinfo');
    //     $result=$this->VehicleRenewinfo->Vehicleinsertupdate();
	// }
	public function VehicleRenewedit(){
		$this->load->model('VehicleRenewinfo');
        $result=$this->VehicleRenewinfo->VehicleRenew();
	}
	public function VehicleRenewstatus($x, $y){
		$this->load->model('VehicleRenewinfo');
        $result=$this->VehicleRenewinfo->VehicleRenewstatus($x, $y);
	}
	
}