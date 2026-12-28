<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Driverprofile extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Driverprofileinfo');
        $result['driver']=$this->Driverprofileinfo->Getdriver();
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$this->load->view('driverprofile', $result);
	}
        public function getDriverDamages()
    {
        $this->load->model('Driverprofileinfo');
        $result=$this->Driverprofileinfo->getDriverDamages();
        echo json_encode($result);
    }
}