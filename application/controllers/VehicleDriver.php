<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class VehicleDriver extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Driverinfo');
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$this->load->view('driver', $result);
	}
    public function Driverinsertupdate(){
		$this->load->model('Driverinfo');
        $result=$this->Driverinfo->Driverinsertupdate();
	}
    public function Driverstatus($x, $y){
		$this->load->model('Driverinfo');
        $result=$this->Driverinfo->Driverstatus($x, $y);
	}
    public function Driveredit(){
		$this->load->model('Driverinfo');
        $result=$this->Driverinfo->Driveredit();
	}
}