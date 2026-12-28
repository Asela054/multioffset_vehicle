<?php

/*
 * DataTables server-side processing script for Renew Details table
 */

// DB table to use
$table = 'tbl_renew_details';

// Table's primary key
$primaryKey = 'idtbl_renew_details';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array( 'db' => 'u.idtbl_renew_details', 'dt' => 'idtbl_renew_details', 'field' => 'idtbl_renew_details' ),
    array( 'db' => 'rt.renew_type', 'dt' => 'renew_type', 'field' => 'renew_type' ),
    array( 'db' => 'supplier.suppliername', 'dt' => 'suppliername', 'field' => 'suppliername' ),
    array( 'db' => 'u.amount', 'dt' => 'amount', 'field' => 'amount' ),
    array( 'db' => 'u.renew_date', 'dt' => 'renew_date', 'field' => 'renew_date' ),
    array( 'db' => 'u.next_renew_date', 'dt' => 'next_renew_date', 'field' => 'next_renew_date' ),
    array( 'db' => 'u.comments', 'dt' => 'comments', 'field' => 'comments' ),
    array( 'db' => 'u.status', 'dt' => 'status', 'field' => 'status' )
);

// SQL server connection information
require('config.php');
$sql_details = array(
    'user' => $db_username,
    'pass' => $db_password,
    'db'   => $db_name,
    'host' => $db_host
);

require('ssp.customized.class.php');

// Get vehicle ID from POST data
$vehicleid = isset($_POST['vehicleid']) ? $_POST['vehicleid'] : '';

$joinQuery = "FROM `tbl_renew_details` AS `u` 
              JOIN `tbl_renew_type` AS `rt` ON (`u`.`tbl_renew_type_idtbl_renew_type` = `rt`.`idtbl_renew_type`)
              JOIN `tbl_supplier` AS `supplier` ON (`u`.`tbl_supplier_idtbl_supplier` = `supplier`.`idtbl_supplier`)";

$extraWhere = "`u`.`status` IN (1, 2)";

// Add vehicle filter if vehicle ID is provided
if (!empty($vehicleid)) {
    $extraWhere .= " AND `u`.`tbl_vehicle_idtbl_vehicle` = " . intval($vehicleid);
}

echo json_encode(
    SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);