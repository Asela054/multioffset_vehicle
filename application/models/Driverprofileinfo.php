<?php
class Driverprofileinfo extends CI_Model{

    public function Getdriver(){

        $this->db->select('idtbl_driver , driver_name');
        $this->db->from('tbl_driver');
        $this->db->where('status',1);

        return $respond=$this->db->get();
    }
    public function getDriverDamages()
    {
        $driver_id  = $this->input->post('driver_id');
        $vehicle_id = $this->input->post('vehicle_id');

        $this->db->select('
            d.damage_type,
            v.idtbl_vehicle_inspection
        ');
        $this->db->from('tbl_vehicle_inspection v');
        $this->db->join(
            'tbl_vehicle_inspection_details vd',
            'vd.tbl_vehicle_inspection_idtbl_vehicle_inspection = v.idtbl_vehicle_inspection'
        );
        $this->db->join(
            'tbl_damage_type d',
            'd.idtbl_damage_type = vd.tbl_damage_type_idtbl_damage_type'
        );
        $this->db->where('v.tbl_driver_idtbl_driver', $driver_id);
        $this->db->where('v.tbl_vehicle_idtbl_vehicle', $vehicle_id);

        return $result = $this->db->get()->result();

    }

}