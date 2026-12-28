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
$table = 'tbl_vehicle_pre_planner';

// Table's primary key
$primaryKey = 'idtbl_vehicle_pre_planner';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
    array( 'db' => 'u.idtbl_vehicle_pre_planner', 'dt' => 'idtbl_vehicle_pre_planner', 'field' => 'idtbl_vehicle_pre_planner' ),
    array( 'db' => 'ud.vehicle_reg_no', 'dt' => 'vehicle_reg_no', 'field' => 'vehicle_reg_no' ),
    array( 'db' => 'u.pre_planner_fromdate', 'dt' => 'pre_planner_fromdate', 'field' => 'pre_planner_fromdate' ),
    array( 'db' => 'ua.out_time', 'dt' => 'out_time', 'field' => 'out_time' ),
    array( 'db' => 'ua.out_mileage', 'dt' => 'out_mileage', 'field' => 'out_mileage' ),
    array( 'db' => 'ua.in_time', 'dt' => 'in_time', 'field' => 'in_time' ),
    array( 'db' => 'ua.in_mileage', 'dt' => 'in_mileage', 'field' => 'in_mileage' ),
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




$joinQuery = "FROM `tbl_vehicle_pre_planner` AS `u` 
                LEFT JOIN `tbl_vehicle` AS `ud` ON (`ud`.`idtbl_vehicle` = `u`.`tbl_vehicle_idtbl_vehicle`) 
				LEFT JOIN `tbl_vehicle_gate` AS `ua` ON (`ua`.`tbl_vehicle_pre_planner_idtbl_vehicle_pre_planner` = `u`.`idtbl_vehicle_pre_planner`) ";



$extraWhere = "u.status IN (1,2)";
$groupBy    = "u.idtbl_vehicle_pre_planner";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere,$groupBy)
);
