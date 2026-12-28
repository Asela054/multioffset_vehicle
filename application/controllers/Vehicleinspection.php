<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Vehicleinspection extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Vehicleinspectioninfo');
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
        $result['Vehicle']=$this->Vehicleinspectioninfo->Getvehicle();
        $result['Driver']=$this->Vehicleinspectioninfo->Getdriver();
        $result['Damagetype']=$this->Vehicleinspectioninfo->Getdamagetype();
		$this->load->view('vehicleinspection', $result);
	}
    public function Vehicleinspectioninsertupdate(){
		$this->load->model('Vehicleinspectioninfo');
        $result=$this->Vehicleinspectioninfo->Vehicleinspectioninsertupdate();
	}
    public function Vehicleinspectionstatus($x, $y){
		$this->load->model('Vehicleinspectioninfo');
        $result=$this->Vehicleinspectioninfo->Vehicleinspectionstatus($x, $y);
	}
    public function Vehicleinspectionedit(){
		$this->load->model('Vehicleinspectioninfo');
        $result=$this->Vehicleinspectioninfo->Vehicleinspectionedit();
	}
    public function getInspectionDamages()
    {
        $this->load->model('Vehicleinspectioninfo');
        $result=$this->Vehicleinspectioninfo->getInspectionDamages();
        echo json_encode($result);
    }

    public function updateApproveStatus()
    {

        $this->load->model('Vehicleinspectioninfo');
        $result=$this->Vehicleinspectioninfo->updateApproveStatus();

    }


}