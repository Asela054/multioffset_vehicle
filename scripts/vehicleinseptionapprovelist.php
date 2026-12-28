<?php

/*
 * DataTables example server-side processing script.
 *
 * Please note that this script is intentionally extremely simply to show how
 * server-side processing can be implemented, and probably shouldn't be used as
 * the basis for a large complex system. It is suitable for simple use cases as
 * for learning.
 *
 * See http://datatables.net/usage/server-side for full details on the server-
 * side processing requirements of DataTables.
 *
 * @license MIT - http://datatables.net/license_mit
 */

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * Easy set variables
 */

// DB table to use
$table = 'tbl_vehicle_inspection';

// Table's primary key
$primaryKey = 'idtbl_vehicle_inspection';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
    array( 'db' => 'u.idtbl_vehicle_inspection', 'dt' => 'idtbl_vehicle_inspection', 'field' => 'idtbl_vehicle_inspection' ),
    array( 'db' => 'u.inspection_date', 'dt' => 'inspection_date', 'field' => 'inspection_date' ),
    array( 'db' => 'u.description', 'dt' => 'description', 'field' => 'description' ),
    array( 'db' => 'u.mileage', 'dt' => 'mileage', 'field' => 'mileage' ),
    array( 'db' => 'u.status', 'dt' => 'status', 'field' => 'status' ),
    array( 'db' => 'ua.vehicle_reg_no', 'dt' => 'vehicle_reg_no', 'field' => 'vehicle_reg_no' ),
    array( 'db' => 'uc.driver_name', 'dt' => 'driver_name', 'field' => 'driver_name' ),
    array( 'db' => 'ue.damage_type', 'dt' => 'damage_type', 'field' => 'damage_type' ),
    array( 'db' => 'ud.comment', 'dt' => 'comment', 'field' => 'comment' ),
    array( 'db' => 'u.approve', 'dt' => 'approve', 'field' => 'approve' )

);


// SQL server connection information
require('config.php');
$sql_details = array(
	'user' => $db_username,
	'pass' => $db_password,
	'db'   => $db_name,
	'host' => $db_host
);

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

// require( 'ssp.class.php' );
require('ssp.customized.class.php' );




$joinQuery = "FROM `tbl_vehicle_inspection` AS `u` 
                LEFT JOIN `tbl_vehicle_inspection_details` AS `ud` ON (`ud`.`tbl_vehicle_inspection_idtbl_vehicle_inspection` = `u`.`idtbl_vehicle_inspection`)
                LEFT JOIN `tbl_damage_type` AS `ue` ON (`ue`.`idtbl_damage_type` = `ud`.`tbl_damage_type_idtbl_damage_type`) 
				LEFT JOIN `tbl_vehicle` AS `ua` ON (`ua`.`idtbl_vehicle` = `u`.`tbl_vehicle_idtbl_vehicle`) 
                LEFT JOIN `tbl_driver` AS `uc` ON (`uc`.`idtbl_driver` = `u`.`tbl_driver_idtbl_driver`)";



$extraWhere = "u.status IN (1,2) AND u.approve IN(1)";
$groupBy    = "u.idtbl_vehicle_inspection";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere,$groupBy)
);
