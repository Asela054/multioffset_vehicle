<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Route extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Routeinfo');
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
        // $result['Vehicletype']=$this->Routeinfo->Getvehicletype();
      
        // $result['Route']=$this->Routeinfo->Getroute();
		$this->load->view('route', $result);
	}
    public function Routeinsertupdate(){
		$this->load->model('Routeinfo');
        $result=$this->Routeinfo->Routeinsertupdate();
	}
    // public function Routepriceinsertupdate(){
	// 	$this->load->model('Routeinfo');
    //     $result=$this->Routeinfo->Routepriceinsertupdate();
	// }
    public function Routestatus($x, $y){
		$this->load->model('Routeinfo');
        $result=$this->Routeinfo->Routestatus($x, $y);
	}
    // public function Routepricestatus($x, $y){
	// 	$this->load->model('Routeinfo');
    //     $result=$this->Routeinfo->Routepricestatus($x, $y);
	// }
    public function Routeedit(){
		$this->load->model('Routeinfo');
        $result=$this->Routeinfo->Routeedit();
	}
    // public function Routepriceedit(){
	// 	$this->load->model('Routeinfo');
    //     $result=$this->Routeinfo->Routepriceedit();
	// }
    
}
