<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Gate extends CI_Controller {
    public function index(){
        $this->load->model('Commeninfo');
		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$this->load->view('gate', $result);
	}
    public function GateTransportinsertupdate()
    {
        $this->load->model('Gateinfo');

        $tableId     = $this->input->post('tableId');
        $outtime     = $this->input->post('outtime');
        $intime      = $this->input->post('intime');
        $outmileage  = $this->input->post('outmileage');
        $inmileage   = $this->input->post('inmileage');

        if (empty($tableId)) {
            echo json_encode([
                'status' => 0,
                'action' => [
                    'type' => 'danger',
                    'message' => 'Invalid record ID'
                ]
            ]);
            return;
        }

        $result = $this->Gateinfo->updateGateData(
            $tableId,
            $outtime,
            $intime,
            $outmileage,
            $inmileage
        );

        if ($result) {
            echo json_encode([
                'status' => 1,
                'action' => [
                    'type' => 'success',
                    'message' => 'Gate details Aded successfully'
                ]
            ]);
        } else {
            echo json_encode([
                'status' => 0,
                'action' => [
                    'type' => 'danger',
                    'message' => 'Database update failed'
                ]
            ]);
        }
    }

    
    
}