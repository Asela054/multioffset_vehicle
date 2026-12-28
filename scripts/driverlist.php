<?php
/*
 * DataTables example server-side processing script for Drivers.
 */

// DB table to use
$table = 'tbl_driver';

// Table's primary key
$primaryKey = 'idtbl_driver';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array( 'db' => '`u`.`idtbl_driver`', 'dt' => 'idtbl_driver', 'field' => 'idtbl_driver' ),
    array( 'db' => '`u`.`driver_name`', 'dt' => 'driver_name', 'field' => 'driver_name' ),
    array( 'db' => '`u`.`driver_nic`', 'dt' => 'driver_nic', 'field' => 'driver_nic' ),
    array( 'db' => '`u`.`contact`', 'dt' => 'contact', 'field' => 'contact' ),
    array( 'db' => '`u`.`driver_type`', 'dt' => 'driver_type', 'field' => 'driver_type' ),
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

require('ssp.customized.class.php');

$joinQuery = "FROM `tbl_driver` AS `u`";
$extraWhere = "`u`.`status` IN (1, 2)";
$groupBy = "`u`.`idtbl_driver`";

echo json_encode(
    SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere, $groupBy)
);
?>