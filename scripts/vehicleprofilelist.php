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
    array( 'db' => 'uc.idtbl_driver', 'dt' => 'idtbl_driver', 'field' => 'idtbl_driver' ),
    array( 'db' => 'ud.vehicle_reg_no', 'dt' => 'vehicle_reg_no', 'field' => 'vehicle_reg_no' ),
    array( 'db' => 'ud.idtbl_vehicle', 'dt' => 'idtbl_vehicle', 'field' => 'idtbl_vehicle' ),
    array( 'db' => 'ua.route_name', 'dt' => 'route_name', 'field' => 'route_name' ),
    array( 'db' => 'u.pre_planner_fromdate', 'dt' => 'pre_planner_fromdate', 'field' => 'pre_planner_fromdate' ),
    array( 'db' => 'u.pre_planner_todate', 'dt' => 'pre_planner_todate', 'field' => 'pre_planner_todate' ),
    array( 'db' => 'ua.`to` AS route_to', 'dt' => 'route_to', 'field' => 'route_to' ),
    array( 'db' => 'ua.`from` AS route_from', 'dt' => 'route_from', 'field' => 'route_from' ),
        array(
        'db' => 'u.`pre_planner_fromdate`', 
        'dt' => 'date',
        'field' => 'pre_planner_fromdate',
        'formatter' => function($d, $row) {
            return $row['pre_planner_fromdate'] . ' → ' . $row['pre_planner_todate'];
        }
    ),
    array(
        'db' => 'ua.`from`', 
        'dt' => 'route',
        'field' => 'from',
        'formatter' => function($d, $row) {
            return $row['route_from'] . ' → ' . $row['route_to'];
        }
    ),
    array( 'db' => 'u.status', 'dt' => 'status', 'field' => 'status' ),
    array( 'db' => 'uc.driver_name', 'dt' => 'driver_name', 'field' => 'driver_name' ),
    array( 'db' => 'uc.contact', 'dt' => 'contact', 'field' => 'contact' ),
    array( 'db' => 'ud.mileage', 'dt' => 'mileage', 'field' => 'mileage' ),
    array( 'db' => 'vs.next_service_mileage', 'dt' => 'next_service_mileage', 'field' => 'next_service_mileage' ),

);


// SQL server connection information
require('config.php');
$sql_details = array(
	'user' => $db_username,
	'pass' => $db_password,
	'db'   => $db_name,
	'host' => $db_host
);

$vehicle   = $_POST['vehicle'] ?? '';
$fromdate = $_POST['fromdate'] ?? '';
$todate   = $_POST['todate'] ?? '';


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

// require( 'ssp.class.php' );
require('ssp.customized.class.php' );




$joinQuery = "FROM `tbl_vehicle_pre_planner` AS `u` 
				JOIN `tbl_routes` AS `ua` ON (`ua`.`idtbl_routes` = `u`.`tbl_routes_idtbl_routes`) 
                LEFT JOIN `tbl_driver` AS `uc` ON (`uc`.`idtbl_driver` = `u`.`tbl_driver_idtbl_driver`)
                LEFT JOIN `tbl_vehicle` AS `ud` ON (`ud`.`idtbl_vehicle` = `u`.`tbl_vehicle_idtbl_vehicle`)
                LEFT JOIN `tbl_vehicle_service` AS `vs` ON (`vs`.`tbl_vehicle_idtbl_vehicle` = `ud`.`idtbl_vehicle`)";



$where = [];

// Only show data if a vehicle is selected
if (!empty($vehicle)) {
    $where[] = "ud.idtbl_vehicle = '".intval($vehicle)."'";
    $where[] = "u.status IN (1,2)"; // keep status filter
} else {
    // No vehicle selected → make query return nothing
    $where[] = "1=0"; // This ensures no rows are returned
}


$extraWhere = implode(" AND ", $where);

$groupBy    = "u.idtbl_vehicle_pre_planner";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere,$groupBy)
);
