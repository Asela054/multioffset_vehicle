<?php
class VehiclePrePlannerinfo extends CI_Model{

    public function Getvehicle(){
        $this->db->select('idtbl_vehicle , vehicle_reg_no');
        $this->db->from('tbl_vehicle');
        $this->db->where('status', 1);
		// $this->db->where('preplanner', 'Yes'); // Add this line to filter by 'preplanner' = 'yes'

        return $respond=$this->db->get();
    }
    // public function Getfactory(){
    //     $this->db->select('idtbl_factory , factory_name');
    //     $this->db->from('tbl_factory');
    //     $this->db->where('status', 1);

    //     return $respond=$this->db->get();
    // }
    public function Getroute(){
        $this->db->select('idtbl_routes , route_name');
        $this->db->from('tbl_routes');
        $this->db->where('status', 1);

        return $respond=$this->db->get();
    }
    public function Getdriver(){
        $this->db->select('idtbl_driver , driver_name');
        $this->db->from('tbl_driver');
        $this->db->where('status',1);

        return $respond=$this->db->get();
    }
    public function routefromto(){
        $recordID=$this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_routes');
        $this->db->where('idtbl_routes', $recordID);
        $this->db->where('status', 1);

        $respond=$this->db->get();

        $obj=new stdClass();
        $obj->id=$respond->row(0)->idtbl_routes;
        $obj->preplanner_from=$respond->row(0)->from;
        $obj->preplanner_to=$respond->row(0)->to;
        echo json_encode($obj);
    }


    public function VehiclePrePlannerinsertupdate(){
        $this->db->trans_begin();

        $userID=$_SESSION['userid'];

        $route_name=$this->input->post('routename');
        $driver_name=$this->input->post('driver_name');
        $vehicle_number=$this->input->post('vehiclenumber');
        $pre_planner_startdate=$this->input->post('pre_planner_startdate');
        $pre_planner_enddate=$this->input->post('pre_planner_enddate');
        $vehicle_preplanner_from=$this->input->post('preplanner_from');
        $vehicle_preplanner_to=$this->input->post('preplanner_to');
        $recordOption=$this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){$recordID=$this->input->post('recordID');}

        $insertdatetime=date('Y-m-d H:i:s');

        if($recordOption==1){
            $data = array(
                'tbl_vehicle_idtbl_vehicle'=> $vehicle_number, 
                'tbl_routes_idtbl_routes'=> $route_name, 
                'tbl_driver_idtbl_driver '=> $driver_name, 
                'pre_planner_fromdate'=> $pre_planner_startdate, 
                'pre_planner_todate'=> $pre_planner_enddate, 
                'vehicle_from'=> $vehicle_preplanner_from, 
                'vehicle_to'=> $vehicle_preplanner_to, 
                'status'=> '1', 
                'insertdatetime'=> $insertdatetime, 
                'tbl_user_idtbl_user'=> $userID,
            );

            $this->db->insert('tbl_vehicle_pre_planner', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj=new stdClass();
                $actionObj->icon='fas fa-save';
                $actionObj->title='';
                $actionObj->message='Record Added Successfully';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='success';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');                
            } else {
                $this->db->trans_rollback();

                $actionObj=new stdClass();
                $actionObj->icon='fas fa-warning';
                $actionObj->title='';
                $actionObj->message='Record Error';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='danger';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');
            }
        }
        else{
            $data = array(
                'tbl_vehicle_idtbl_vehicle'=> $vehicle_number, 
                'tbl_routes_idtbl_routes'=> $route_name, 
                'tbl_driver_idtbl_driver '=> $driver_name, 
                'pre_planner_fromdate'=> $pre_planner_startdate, 
                'pre_planner_todate'=> $pre_planner_enddate, 
                'vehicle_from'=> $vehicle_preplanner_from, 
                'vehicle_to'=> $vehicle_preplanner_to, 
                'updateuser'=> $userID, 
                'updatedatetime' => $insertdatetime,
               
            );

            $this->db->where('idtbl_vehicle_pre_planner', $recordID);
            $this->db->update('tbl_vehicle_pre_planner', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj=new stdClass();
                $actionObj->icon='fas fa-save';
                $actionObj->title='';
                $actionObj->message='Record Update Successfully';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='primary';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');                
            } else {
                $this->db->trans_rollback();

                $actionObj=new stdClass();
                $actionObj->icon='fas fa-warning';
                $actionObj->title='';
                $actionObj->message='Record Error';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='danger';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');
            }
        }
    }
    public function VehiclePrePlannerstatus($x, $y){
        $this->db->trans_begin();

        $userID=$_SESSION['userid'];
        $recordID=$x;
        $type=$y;
        $updatedatetime=date('Y-m-d H:i:s');

        if($type==1){
            $data = array(
                'status' => '1',
                'updateuser'=> $userID, 
                'updatedatetime'=> $updatedatetime
            );

            $this->db->where('idtbl_vehicle_pre_planner', $recordID);
            $this->db->update('tbl_vehicle_pre_planner', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj=new stdClass();
                $actionObj->icon='fas fa-check';
                $actionObj->title='';
                $actionObj->message='Record Activate Successfully';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='success';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');                
            } else {
                $this->db->trans_rollback();

                $actionObj=new stdClass();
                $actionObj->icon='fas fa-warning';
                $actionObj->title='';
                $actionObj->message='Record Error';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='danger';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');
            }
        }
        else if($type==2){
            $data = array(
                'status' => '2',
                'updateuser'=> $userID, 
                'updatedatetime'=> $updatedatetime
            );

            $this->db->where('idtbl_vehicle_pre_planner', $recordID);
            $this->db->update('tbl_vehicle_pre_planner', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj=new stdClass();
                $actionObj->icon='fas fa-times';
                $actionObj->title='';
                $actionObj->message='Record Deactivate Successfully';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='warning';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');                
            } else {
                $this->db->trans_rollback();

                $actionObj=new stdClass();
                $actionObj->icon='fas fa-warning';
                $actionObj->title='';
                $actionObj->message='Record Error';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='danger';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');
            }
        }
        else if($type==3){
            $data = array(
                'status' => '3',
                'updateuser'=> $userID, 
                'updatedatetime'=> $updatedatetime
            );

            $this->db->where('idtbl_vehicle_pre_planner', $recordID);
            $this->db->update('tbl_vehicle_pre_planner', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj=new stdClass();
                $actionObj->icon='fas fa-trash-alt';
                $actionObj->title='';
                $actionObj->message='Record Remove Successfully';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='danger';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');                
            } else {
                $this->db->trans_rollback();

                $actionObj=new stdClass();
                $actionObj->icon='fas fa-warning';
                $actionObj->title='';
                $actionObj->message='Record Error';
                $actionObj->url='';
                $actionObj->target='_blank';
                $actionObj->type='danger';

                $actionJSON=json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehiclePrePlanner');
            }
        }
  
    }


    public function vehiclereturnstatus($x) {

		$this->db->trans_begin();

		$userID=$_SESSION['userid'];
		$recordID=$x;
		$updatedatetime=date('Y-m-d H:i:s');
		$data=array('vehicle_status'=>'1',
			'tbl_user_idtbl_user'=> $userID,
			'updatedatetime'=> $updatedatetime);

		$this->db->where('idtbl_vehicle_pre_planner', $recordID);
		$this->db->update('tbl_vehicle_pre_planner', $data);


		$this->db->trans_complete();

		if ($this->db->trans_status()===TRUE) {
			$this->db->trans_commit();

			$actionObj=new stdClass();
			$actionObj->icon='fas fa-times';
			$actionObj->title='';
			$actionObj->message='Vehicle Return Successfully';
			$actionObj->url='';
			$actionObj->target='_blank';
			$actionObj->type='info';

			$actionJSON=json_encode($actionObj);

			$this->session->set_flashdata('msg', $actionJSON);
			redirect('VehiclePrePlanner');
		}

		else {
			$this->db->trans_rollback();

			$actionObj=new stdClass();
			$actionObj->icon='fas fa-warning';
			$actionObj->title='';
			$actionObj->message='Record Error';
			$actionObj->url='';
			$actionObj->target='_blank';
			$actionObj->type='danger';

			$actionJSON=json_encode($actionObj);

			$this->session->set_flashdata('msg', $actionJSON);
			redirect('VehiclePrePlanner');
		}
	}

    public function VehiclePrePlanneredit(){
        $recordID=$this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_vehicle_pre_planner');
        $this->db->where('idtbl_vehicle_pre_planner', $recordID);
        $this->db->where('status', 1);

        $respond=$this->db->get();

        $obj=new stdClass();
        $obj->id=$respond->row(0)->idtbl_vehicle_pre_planner ;
        $obj->vehicle_number=$respond->row(0)->tbl_vehicle_idtbl_vehicle;
        $obj->driver_name=$respond->row(0)->tbl_driver_idtbl_driver;
        $obj->routename=$respond->row(0)->tbl_routes_idtbl_routes;
        $obj->pre_planner_startdate=$respond->row(0)->pre_planner_fromdate;
        $obj->pre_planner_enddate=$respond->row(0)->pre_planner_todate;
        $obj->preplanner_from=$respond->row(0)->vehicle_from;
        $obj->preplanner_to=$respond->row(0)->vehicle_to;


    
        echo json_encode($obj);
    }
}
