<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class VehicleItem extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Iteminfo');
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('item', $result);
    }
    
    public function Iteminsertupdate(){
        $this->load->model('Iteminfo');
        $result = $this->Iteminfo->Iteminsertupdate();
    }
    
    public function Itemstatus($x, $y){
        $this->load->model('Iteminfo');
        $result = $this->Iteminfo->Itemstatus($x, $y);
    }
    
    public function Itemedit(){
        $this->load->model('Iteminfo');
        $result = $this->Iteminfo->Itemedit();
    }
}
?>