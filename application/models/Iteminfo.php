<?php
class Iteminfo extends CI_Model{
    
    public function Iteminsertupdate(){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];

        $name = $this->input->post('name');
        $price = $this->input->post('price');
        $comment = $this->input->post('comment');
      
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))) {
            $recordID = $this->input->post('recordID');
        }

        $insertdatetime = date('Y-m-d H:i:s');

        if($recordOption == 1){
            // Check if item name already exists
            $this->db->select('idtbl_item');
            $this->db->from('tbl_item');
            $this->db->where('item_name', $name);
            $this->db->where('status !=', 3);
            $existing = $this->db->get();

            if($existing->num_rows() > 0) {
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Item with this name already exists';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleItem');
                return;
            }

            $data = array(
                'item_name' => $name, 
                'price' => $price, 
                'description' => $comment, 
                'status' => '1', 
                'insertdatetime' => $insertdatetime, 
                'tbl_user_idtbl_user' => $userID,
            );

            $this->db->insert('tbl_item', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Item Added Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleItem');                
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
                redirect('VehicleItem');
            }
        } else {
            // Check if item name already exists (excluding current record)
            $this->db->select('idtbl_item');
            $this->db->from('tbl_item');
            $this->db->where('item_name', $name);
            $this->db->where('status !=', 3);
            $this->db->where('idtbl_item !=', $recordID);
            $existing = $this->db->get();

            if($existing->num_rows() > 0) {
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Another item with this name already exists';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleItem');
                return;
            }

            $data = array(
                'item_name' => $name, 
                'price' => $price, 
                'description' => $comment, 
                'updateuser' => $userID, 
                'updatedatetime' => $insertdatetime,
            );

            $this->db->where('idtbl_item', $recordID);
            $this->db->update('tbl_item', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Item Updated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'primary';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleItem');                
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
                redirect('VehicleItem');
            }
        }
    }

    public function Itemstatus($x, $y){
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

            $this->db->where('idtbl_item', $recordID);
            $this->db->update('tbl_item', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-check';
                $actionObj->title = '';
                $actionObj->message = 'Item Activated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleItem');                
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
                redirect('VehicleItem');
            }
        } else if($type == 2){
            $data = array(
                'status' => '2',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_item', $recordID);
            $this->db->update('tbl_item', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-times';
                $actionObj->title = '';
                $actionObj->message = 'Item Deactivated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'warning';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleItem');                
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
                redirect('VehicleItem');
            }
        } else if($type == 3){
            $data = array(
                'status' => '3',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_item', $recordID);
            $this->db->update('tbl_item', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-trash-alt';
                $actionObj->title = '';
                $actionObj->message = 'Item Removed Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleItem');                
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
                redirect('VehicleItem');
            }
        }
    }

    public function Itemedit(){
        $recordID = $this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_item');
        $this->db->where('idtbl_item', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if($respond->num_rows() > 0) {
            $obj = new stdClass();
            $obj->id = $respond->row(0)->idtbl_item;
            $obj->name = $respond->row(0)->item_name;
            $obj->price = $respond->row(0)->price;
            $obj->comment = $respond->row(0)->description;

            echo json_encode($obj);
        } else {
            echo json_encode(array('error' => 'Item not found'));
        }
    }
}
?>