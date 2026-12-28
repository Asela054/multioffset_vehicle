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
$table = 'tbl_routes';

// Table's primary key
$primaryKey = 'idtbl_routes';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
	array( 'db' => '`u`.`idtbl_routes`', 'dt' => 'idtbl_routes', 'field' => 'idtbl_routes' ),
	array( 'db' => '`u`.`route_name`', 'dt' => 'route_name', 'field' => 'route_name' ),
    array( 'db' => '`u`.`from`', 'dt' => 'from', 'field' => 'from' ),
    array( 'db' => '`u`.`to`', 'dt' => 'to', 'field' => 'to' ),
	// array( 'db' => '`ua`.`vehicle_type`', 'dt' => 'vehicle_type', 'field' => 'vehicle_type' ),
    array( 'db' => '`u`.`seat_capacity`', 'dt' => 'seat_capacity', 'field' => 'seat_capacity' ),
    array( 'db' => '`u`.`distance`', 'dt' => 'distance', 'field' => 'distance' ),	
	array( 'db' => '`u`.`status`', 'dt' => 'status', 'field' => 'status' )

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




$joinQuery = "FROM `tbl_routes` AS `u`";



$extraWhere = "`u`.`status` IN (1, 2)";
$groupBy ="`u`.`idtbl_routes`";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere,$groupBy)
);
