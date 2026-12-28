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
    array( 'db' => 'ua.route_name', 'dt' => 'route_name', 'field' => 'route_name' ),
    array( 'db' => 'u.pre_planner_fromdate', 'dt' => 'pre_planner_fromdate', 'field' => 'pre_planner_fromdate' ),
    array( 'db' => 'u.pre_planner_todate', 'dt' => 'pre_planner_todate', 'field' => 'pre_planner_todate' ),
    array( 'db' => 'ua.`to` AS route_to', 'dt' => 'route_to', 'field' => 'route_to' ),
    array( 'db' => 'ua.`from` AS route_from', 'dt' => 'route_from', 'field' => 'route_from' ),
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

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

// require( 'ssp.class.php' );
require('ssp.customized.class.php' );




$joinQuery = "FROM `tbl_vehicle_pre_planner` AS `u` 
				JOIN `tbl_routes` AS `ua` ON (`ua`.`idtbl_routes` = `u`.`tbl_routes_idtbl_routes`) 
                LEFT JOIN `tbl_driver` AS `uc` ON (`uc`.`idtbl_driver` = `u`.`tbl_driver_idtbl_driver`)
                LEFT JOIN `tbl_vehicle` AS `ud` ON (`ud`.`idtbl_vehicle` = `u`.`tbl_vehicle_idtbl_vehicle`)";



$extraWhere = "u.status IN (1,2)";
$groupBy    = "u.idtbl_vehicle_pre_planner";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere,$groupBy)
);
