<?php
class Vehicleinspectioninfo extends CI_Model{
    
    public function Getvehicle(){
        $this->db->select('idtbl_vehicle , vehicle_reg_no');
        $this->db->from('tbl_vehicle');
        $this->db->where('status', 1);

        return $respond=$this->db->get();
    }

    public function Getdriver(){
        $this->db->select('idtbl_driver , driver_name');
        $this->db->from('tbl_driver');
        $this->db->where('status',1);

        return $respond=$this->db->get();
    }

    public function Getdamagetype(){
        $this->db->select('idtbl_damage_type , damage_type');
        $this->db->from('tbl_damage_type');
        $this->db->where('status',1);

        return $respond=$this->db->get();
    }

    public function Vehicleinspectioninsertupdate()
    {
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $insertdatetime = date('Y-m-d H:i:s');

        $recordOption = $this->input->post('recordOption');
        $recordID     = $this->input->post('recordID');

        $inspectionData = [
            'inspection_date' => $this->input->post('date'),
            'tbl_vehicle_idtbl_vehicle' => $this->input->post('vehicle'),
            'tbl_driver_idtbl_driver' => $this->input->post('driver'),
            'description'     => $this->input->post('description'),
            'mileage'         => $this->input->post('mileage'),
            'insertdatetime'  => $insertdatetime,
            'tbl_user_idtbl_user' => $userID,
            'status'          => 1
        ];

        if ($recordOption == 1) {

            $this->db->insert('tbl_vehicle_inspection', $inspectionData);
            $inspectionID = $this->db->insert_id();

            $damageIds      = $this->input->post('damage_id');
            $damageComments = $this->input->post('damage_comment');

            if (!empty($damageIds)) {
                foreach ($damageIds as $key => $damageId) {
                    $detailData = [
                        'tbl_vehicle_inspection_idtbl_vehicle_inspection'  => $inspectionID,
                        'tbl_damage_type_idtbl_damage_type' => $damageId,
                        'comment'        => $damageComments[$key],
                        'status' => 1,
                        'insertdatetime' => $insertdatetime,
                        'tbl_user_idtbl_user' => $userID
                    ];
                    $this->db->insert('tbl_vehicle_inspection_details', $detailData);
                }
            }

        }


        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();

            $actionObj = new stdClass();
            $actionObj->icon    = 'fas fa-save';
            $actionObj->title   = '';
            $actionObj->message = ($recordOption == 1)
                ? 'Vehicle Inspection Added Successfully'
                : 'Vehicle Inspection Updated Successfully';
            $actionObj->url     = '';
            $actionObj->target  = '_blank';
            $actionObj->type    = 'success';

        } else {
            $this->db->trans_rollback();

            $actionObj = new stdClass();
            $actionObj->icon    = 'fas fa-warning';
            $actionObj->title   = '';
            $actionObj->message = 'Record Error';
            $actionObj->url     = '';
            $actionObj->target  = '_blank';
            $actionObj->type    = 'danger';
        }

        $this->session->set_flashdata('msg', json_encode($actionObj));
        redirect('Vehicleinspection');
    }

    public function Vehicleinspectionstatus($x, $y){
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

            $this->db->where('idtbl_vehicle_inspection ', $recordID);
            $this->db->update('tbl_vehicle_inspection', $data);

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
                redirect('Vehicleinspection');                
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
                redirect('Vehicleinspection');
            }
        }
        else if($type==2){
            $data = array(
                'status' => '2',
                'updateuser'=> $userID, 
                'updatedatetime'=> $updatedatetime
            );

            $this->db->where('idtbl_vehicle_inspection', $recordID);
            $this->db->update('tbl_vehicle_inspection', $data);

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
                redirect('Vehicleinspection');                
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
                redirect('Vehicleinspection');
            }
        }
        else if($type==3){
            $data = array(
                'status' => '3',
                'updateuser'=> $userID, 
                'updatedatetime'=> $updatedatetime
            );

            $this->db->where('idtbl_vehicle_inspection', $recordID);
            $this->db->update('tbl_vehicle_inspection', $data);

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
                redirect('Vehicleinspection');                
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
                redirect('Vehicleinspection');
            }
        }
    }

    public function updateApproveStatus(){
        $userID=$_SESSION['userid'];

        $id = $this->input->post('inspection_id');
        $approve = $this->input->post('approve');

        $this->db->where('idtbl_vehicle_inspection', $id);
        $this->db->update('tbl_vehicle_inspection', [
            'approve' => $approve,
            'approved_by' =>$userID
        ]);
    }

    public function getInspectionDamages(){
         $id = $this->input->post('inspection_id');

        $this->db->select('d.damage_type, vd.comment');
        $this->db->from('tbl_vehicle_inspection_details vd');
        $this->db->join(
            'tbl_damage_type d',
            'd.idtbl_damage_type = vd.tbl_damage_type_idtbl_damage_type'
        );
        $this->db->where(
            'vd.tbl_vehicle_inspection_idtbl_vehicle_inspection',
            $id
        );
        
        return $result =$this->db->get()->result();
    }
}