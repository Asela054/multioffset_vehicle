<?php 
class Vehicleprofileinfo extends CI_Model{
    public function getVehicle(){
        $this->db->select('idtbl_vehicle , vehicle_reg_no');
        $this->db->from('tbl_vehicle');
        $this->db->where('status', 1);

        return $respond=$this->db->get();
    }

public function getVehicleService()
{
    $vehicle_id   = $this->input->post('vehicle_id');
    $service_type = $this->input->post('service_type');

    $this->db->select('
        vs.service_date,
        vs.service_location,
        s.name AS supplier,
        GROUP_CONCAT(i.item_name SEPARATOR ", ") AS items
    ');
    $this->db->from('tbl_vehicle_service AS vs');
    $this->db->join(
        'tbl_vehicle_service_items si',
        'si.tbl_vehicle_service_idtbl_vehicle_service = vs.idtbl_vehicle_service'
    );
    $this->db->join(
        'tbl_item i',
        'i.idtbl_item = si.tbl_item_idtbl_item'
    );
    $this->db->join(
        'tbl_supplier_vehical s',
        's.idtbl_supplier = vs.tbl_supplier_vehical_idtbl_supplier'
    );

    $this->db->where('vs.tbl_vehicle_idtbl_vehicle', $vehicle_id);
    $this->db->where('vs.tbl_vehicle_service_type_idtbl_vehicle_service_type', $service_type);
    $this->db->group_by('vs.idtbl_vehicle_service');

    return $this->db->get();
}

public function getRenewDetails()
{
    $vehicle_id = $this->input->post('vehicle_id');

    $this->db->select('
        r.renew_type,
        rd.renew_date,
        rd.next_renew_date,
        s.name AS supplier
    ');
    $this->db->from('tbl_renew_details AS rd');
    $this->db->join(
        'tbl_renew_type r',
        'r.idtbl_renew_type = rd.tbl_renew_type_idtbl_renew_type'
    );
    $this->db->join(
        'tbl_supplier_vehical s',
        's.idtbl_supplier = rd.tbl_supplier_idtbl_supplier'
    );
    $this->db->where('rd.tbl_vehicle_idtbl_vehicle', $vehicle_id);

    return $this->db->get();
}


}