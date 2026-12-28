<?php
class Damagetypeinfo extends CI_Model{
    
    public function Damagetypeinsertupdate(){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];

        $type = $this->input->post('type');
        $comment = $this->input->post('comment');
      
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))) {
            $recordID = $this->input->post('recordID');
        }

        $insertdatetime = date('Y-m-d H:i:s');

        if($recordOption == 1){
            // Check if damage type already exists
            $this->db->select('idtbl_damage_type');
            $this->db->from('tbl_damage_type');
            $this->db->where('damage_type', $type);
            $this->db->where('status !=', 3);
            $existing = $this->db->get();

            if($existing->num_rows() > 0) {
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Damage Type with this name already exists';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDamagetype');
                return;
            }

            $data = array(
                'damage_type' => $type, 
                'description' => $comment, 
                'status' => '1', 
                'insertdatetime' => $insertdatetime, 
                'tbl_user_idtbl_user' => $userID,
            );

            $this->db->insert('tbl_damage_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Damage Type Added Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDamagetype');                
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
                redirect('VehicleDamagetype');
            }
        } else {
            // Check if damage type already exists (excluding current record)
            $this->db->select('idtbl_damage_type');
            $this->db->from('tbl_damage_type');
            $this->db->where('damage_type', $type);
            $this->db->where('status !=', 3);
            $this->db->where('idtbl_damage_type !=', $recordID);
            $existing = $this->db->get();

            if($existing->num_rows() > 0) {
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Another damage type with this name already exists';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDamagetype');
                return;
            }

            $data = array(
                'damage_type' => $type, 
                'description' => $comment, 
                'updateuser' => $userID, 
                'updatedatetime' => $insertdatetime,
            );

            $this->db->where('idtbl_damage_type', $recordID);
            $this->db->update('tbl_damage_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Damage Type Updated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'primary';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDamagetype');                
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
                redirect('VehicleDamagetype');
            }
        }
    }

    public function Damagetypestatus($x, $y){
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

            $this->db->where('idtbl_damage_type', $recordID);
            $this->db->update('tbl_damage_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-check';
                $actionObj->title = '';
                $actionObj->message = 'Damage Type Activated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDamagetype');                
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
                redirect('VehicleDamagetype');
            }
        } else if($type == 2){
            $data = array(
                'status' => '2',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_damage_type', $recordID);
            $this->db->update('tbl_damage_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-times';
                $actionObj->title = '';
                $actionObj->message = 'Damage Type Deactivated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'warning';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDamagetype');                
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
                redirect('VehicleDamagetype');
            }
        } else if($type == 3){
            $data = array(
                'status' => '3',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_damage_type', $recordID);
            $this->db->update('tbl_damage_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-trash-alt';
                $actionObj->title = '';
                $actionObj->message = 'Damage Type Removed Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleDamagetype');                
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
                redirect('VehicleDamagetype');
            }
        }
    }

    public function Damagetypeedit(){
        $recordID = $this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_damage_type');
        $this->db->where('idtbl_damage_type', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if($respond->num_rows() > 0) {
            $obj = new stdClass();
            $obj->id = $respond->row(0)->idtbl_damage_type;
            $obj->type = $respond->row(0)->damage_type;
            $obj->comment = $respond->row(0)->description;

            echo json_encode($obj);
        } else {
            echo json_encode(array('error' => 'Damage Type not found'));
        }
    }
}
?>