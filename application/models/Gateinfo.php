<?php
class Gateinfo extends CI_Model{

    public function updateGateData($tableId, $outtime, $intime, $outmileage, $inmileage)
    {
        $this->db->trans_begin();

        $data = [
            'out_time'     => $outtime,
            'out_mileage'  => $outmileage,
            'in_time'      => $intime,
            'in_mileage'   => $inmileage,
            'tbl_vehicle_pre_planner_idtbl_vehicle_pre_planner' => $tableId,
            'insertdatetime' => date('Y-m-d H:i:s'),
            'tbl_user_idtbl_user'     => $_SESSION['userid']
        ];

        $this->db->insert('tbl_vehicle_gate', $data);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

}