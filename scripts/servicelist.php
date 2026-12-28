<?php
/*
 * DataTables server-side processing script for Vehicle Service table
 */

// DB table to use
$table = 'tbl_vehicle_service';

// Table's primary key
$primaryKey = 'idtbl_vehicle_service';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array( 'db' => '`s`.`idtbl_vehicle_service`', 'dt' => 'idtbl_vehicle_service', 'field' => 'idtbl_vehicle_service' ),
    array( 'db' => '`st`.`service_type`', 'dt' => 'service_type_name', 'field' => 'service_type' ),
    array( 'db' => '`s`.`service_date`', 'dt' => 'service_date', 'field' => 'service_date' ),
    array( 'db' => '`v`.`vehicle_reg_no`', 'dt' => 'vehicle_reg_no', 'field' => 'vehicle_reg_no' ),
    array( 'db' => '`s`.`service_location`', 'dt' => 'service_location', 'field' => 'service_location' ),
    array( 'db' => '`sp`.`name`', 'dt' => 'supplier_name', 'field' => 'name' ),
    array( 'db' => '`s`.`amount`', 'dt' => 'amount', 'field' => 'amount' ),
    array( 'db' => '`s`.`discription`', 'dt' => 'discription', 'field' => 'discription' ),
    array( 'db' => '`s`.`status`', 'dt' => 'status', 'field' => 'status' ),
    array( 'db' => '`st`.`idtbl_vehicle_service_type`', 'dt' => 'servicetype', 'field' => 'idtbl_vehicle_service_type' )
);

// SQL server connection information
require('config.php');
$sql_details = array(
    'user' => $db_username,
    'pass' => $db_password,
    'db'   => $db_name,
    'host' => $db_host
);

// Use the customized SSP class that supports JOIN queries
require('ssp.customized.class.php');

$joinQuery = "FROM `tbl_vehicle_service` AS `s` 
              LEFT JOIN `tbl_vehicle_service_type` AS `st` ON (`st`.`idtbl_vehicle_service_type` = `s`.`tbl_vehicle_service_type_idtbl_vehicle_service_type`)
              LEFT JOIN `tbl_supplier_vehical` AS `sp` ON (`sp`.`idtbl_supplier` = `s`.`tbl_supplier_vehical_idtbl_supplier`)
              LEFT JOIN `tbl_vehicle` AS `v` ON (`v`.`idtbl_vehicle` = `s`.`tbl_vehicle_idtbl_vehicle`)";

$extraWhere = "`s`.`status` IN (1, 2)";
$groupBy = "`s`.`idtbl_vehicle_service`";

echo json_encode(
    SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere, $groupBy)
);