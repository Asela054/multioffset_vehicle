<?php
class Driverinfo extends CI_Model{
    
    public function Driverinsertupdate(){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];

        $name = $this->input->post('name');
        $nic = $this->input->post('nic');
        $oldnic = $this->input->post('oldnic');
        $contact = $this->input->post('contact');
        $driver_type = $this->input->post('driver_type');
      
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))) {
            $recordID = $this->input->post('recordID');
        }

        $insertdatetime = date('Y-m-d H:i:s');

        if($recordOption == 1){
            // Check if NIC already exists
            $this->db->select('idtbl_driver');
            $this->db->from('tbl_driver');
            $this->db->where('driver_nic', $nic);
            $this->db->where('status !=', 3);
            $existing = $this->db->get();

            if($existing->num_rows() > 0) {
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Driver with this NIC already exists';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');
                return;
            }

            $data = array(
                'driver_name' => $name, 
                'driver_nic' => $nic, 
                'contact' => $contact, 
                'driver_type' => $driver_type, 
                'status' => '1', 
                'insertdatetime' => $insertdatetime, 
                'tbl_user_idtbl_user' => $userID,
            );

            $this->db->insert('tbl_driver', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Driver Added Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Record Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');
            }
        } else {
            // Check if NIC already exists (excluding current record)
            if($nic != $oldnic) {
                $this->db->select('idtbl_driver');
                $this->db->from('tbl_driver');
                $this->db->where('driver_nic', $nic);
                $this->db->where('status !=', 3);
                $this->db->where('idtbl_driver !=', $recordID);
                $existing = $this->db->get();

                if($existing->num_rows() > 0) {
                    $actionObj = new stdClass();
                    $actionObj->icon = 'fas fa-warning';
                    $actionObj->title = '';
                    $actionObj->message = 'Another driver with this NIC already exists';
                    $actionObj->url = '';
                    $actionObj->target = '_blank';
                    $actionObj->type = 'danger';

                    $actionJSON = json_encode($actionObj);
                    $this->session->set_flashdata('msg', $actionJSON);
                    redirect('VehicleDriver');
                    return;
                }
            }

            $data = array(
                'driver_name' => $name, 
                'driver_nic' => $nic, 
                'contact' => $contact, 
                'driver_type' => $driver_type, 
                'updateuser' => $userID, 
                'updatedatetime' => $insertdatetime,
            );

            $this->db->where('idtbl_driver', $recordID);
            $this->db->update('tbl_driver', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Driver Updated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'primary';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Record Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');
            }
        }
    }

    public function Driverstatus($x, $y){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $recordID = $x;
        $type = $y;
        $updatedatetime = date('Y-m-d H:i:s');

        if($type == 1){
            $data = array(
                'status' => '1',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_driver', $recordID);
            $this->db->update('tbl_driver', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-check';
                $actionObj->title = '';
                $actionObj->message = 'Driver Activated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Record Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');
            }
        } else if($type == 2){
            $data = array(
                'status' => '2',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_driver', $recordID);
            $this->db->update('tbl_driver', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-times';
                $actionObj->title = '';
                $actionObj->message = 'Driver Deactivated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'warning';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Record Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');
            }
        } else if($type == 3){
            $data = array(
                'status' => '3',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_driver', $recordID);
            $this->db->update('tbl_driver', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-trash-alt';
                $actionObj->title = '';
                $actionObj->message = 'Driver Removed Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Record Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDriver');
            }
        }
    }

    public function Driveredit(){
        $recordID = $this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_driver');
        $this->db->where('idtbl_driver', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if($respond->num_rows() > 0) {
            $obj = new stdClass();
            $obj->id = $respond->row(0)->idtbl_driver;
            $obj->name = $respond->row(0)->driver_name;
            $obj->nic = $respond->row(0)->driver_nic;
            $obj->contact = $respond->row(0)->contact;
            $obj->driver_type = $respond->row(0)->driver_type;

            echo json_encode($obj);
        } else {
            echo json_encode(array('error' => 'Driver not found'));
        }
    }
}
?>