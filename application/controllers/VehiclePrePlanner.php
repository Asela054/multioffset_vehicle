<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class VehiclePrePlanner extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('VehiclePrePlannerinfo');
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
        $result['Driver']=$this->VehiclePrePlannerinfo->Getdriver();
        $result['Route']=$this->VehiclePrePlannerinfo->Getroute();
        // $result['Factory']=$this->VehiclePrePlannerinfo->Getfactory();
        $result['Vehicle']=$this->VehiclePrePlannerinfo->Getvehicle();
		$this->load->view('vehiclePrePlanner', $result);
	}
    public function VehiclePrePlannerinsertupdate(){
		$this->load->model('VehiclePrePlannerinfo');
        $result=$this->VehiclePrePlannerinfo->VehiclePrePlannerinsertupdate();
	}
    public function VehiclePrePlannerstatus($x, $y){
		$this->load->model('VehiclePrePlannerinfo');
        $result=$this->VehiclePrePlannerinfo->VehiclePrePlannerstatus($x, $y);
	}
    public function vehiclereturnstatus($x){
		$this->load->model('VehiclePrePlannerinfo');
        $result=$this->VehiclePrePlannerinfo->vehiclereturnstatus($x);
	}
    public function VehiclePrePlanneredit(){
		$this->load->model('VehiclePrePlannerinfo');
        $result=$this->VehiclePrePlannerinfo->VehiclePrePlanneredit();
	}
    public function routefromto(){
        $this->load->model('VehiclePrePlannerinfo');
        $result=$this->VehiclePrePlannerinfo->routefromto();
    }
    
}
