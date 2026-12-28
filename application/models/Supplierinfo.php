<?php
class Supplierinfo extends CI_Model{
    
    public function Supplierinsertupdate(){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];

        $name = $this->input->post('name');
        $address = $this->input->post('address');
        $contact = $this->input->post('contact');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))) {
            $recordID = $this->input->post('recordID');
        }

        $insertdatetime = date('Y-m-d H:i:s');

        if($recordOption == 1){
            $data = array(
                'name' => $name, 
                'address' => $address, 
                'contact_no' => $contact, 
                'status' => '1', 
                'insertdatetime' => $insertdatetime, 
                'tbl_user_idtbl_user' => $userID,
            );

            $this->db->insert('tbl_supplier_vehical', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Added Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Record Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');
            }
        }
        else{
            $data = array(
                'name' => $name, 
                'address' => $address, 
                'contact_no' => $contact, 
                'updateuser' => $userID, 
                'updatedatetime' => $insertdatetime,
            );

            $this->db->where('idtbl_supplier', $recordID);
            $this->db->update('tbl_supplier_vehical', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-save';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Updated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'primary';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Update Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');
            }
        }
    }

    public function Supplierstatus($x, $y){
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

            $this->db->where('idtbl_supplier', $recordID);
            $this->db->update('tbl_supplier_vehical', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-check';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Activated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'success';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Activation Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');
            }
        }
        else if($type == 2){
            $data = array(
                'status' => '2',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_supplier', $recordID);
            $this->db->update('tbl_supplier_vehical', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-times';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Deactivated Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'warning';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Deactivation Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');
            }
        }
        else if($type == 3){
            $data = array(
                'status' => '3',
                'updateuser' => $userID, 
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_supplier', $recordID);
            $this->db->update('tbl_supplier_vehical', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                
                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-trash-alt';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Removed Successfully';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');                
            } else {
                $this->db->trans_rollback();

                $actionObj = new stdClass();
                $actionObj->icon = 'fas fa-warning';
                $actionObj->title = '';
                $actionObj->message = 'Supplier Removal Error';
                $actionObj->url = '';
                $actionObj->target = '_blank';
                $actionObj->type = 'danger';

                $actionJSON = json_encode($actionObj);
                
                $this->session->set_flashdata('msg', $actionJSON);
                redirect('VehicleSupplier');
            }
        }
    }

    public function Supplieredit(){
        $recordID = $this->input->post('recordID');

        $this->db->select('*');
        $this->db->from('tbl_supplier_vehical');
        $this->db->where('idtbl_supplier', $recordID);
        $this->db->where('status', 1);

        $respond = $this->db->get();

        if($respond->num_rows() > 0) {
            $obj = new stdClass();
            $obj->id = $respond->row(0)->idtbl_supplier;
            $obj->name = $respond->row(0)->name;
            $obj->address = $respond->row(0)->address;
            $obj->contact_no = $respond->row(0)->contact_no;
        } else {
            $obj = new stdClass();
            $obj->id = '';
            $obj->name = '';
            $obj->address = '';
            $obj->contact_no = '';
        }

        echo json_encode($obj);
    }

    // Additional method to get all active suppliers (useful for dropdowns)
    public function GetActiveSuppliers(){
        $this->db->select('idtbl_supplier, name');
        $this->db->from('tbl_supplier_vehical');
        $this->db->where('status', 1);
        $this->db->order_by('name', 'ASC');

        return $this->db->get();
    }
}