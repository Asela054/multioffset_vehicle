<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class VehicleDamagetype extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
        $this->load->model('Damagetypeinfo');
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('damagetype', $result);
    }
    
    public function Damagetypeinsertupdate(){
        $this->load->model('Damagetypeinfo');
        $result = $this->Damagetypeinfo->Damagetypeinsertupdate();
    }
    
    public function Damagetypestatus($x, $y){
        $this->load->model('Damagetypeinfo');
        $result = $this->Damagetypeinfo->Damagetypestatus($x, $y);
    }
    
    public function Damagetypeedit(){
        $this->load->model('Damagetypeinfo');
        $result = $this->Damagetypeinfo->Damagetypeedit();
    }
}
?>