<?php

/*
 * DataTables server-side processing script for Supplier table
 */

// DB table to use
$table = 'tbl_supplier_vehical';

// Table's primary key
$primaryKey = 'idtbl_supplier';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array( 'db' => '`u`.`idtbl_supplier`', 'dt' => 'idtbl_supplier', 'field' => 'idtbl_supplier' ),
    array( 'db' => '`u`.`name`', 'dt' => 'name', 'field' => 'name' ),
    array( 'db' => '`u`.`address`', 'dt' => 'address', 'field' => 'address' ),
    array( 'db' => '`u`.`contact_no`', 'dt' => 'contact_no', 'field' => 'contact_no' ),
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

// Use the customized SSP class that supports JOIN queries
require('ssp.customized.class.php');

$joinQuery = "FROM `tbl_supplier_vehical` AS `u`";
$extraWhere = "`u`.`status` IN (1, 2)";
$groupBy = "`u`.`idtbl_supplier`";

echo json_encode(
    SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere, $groupBy)
);