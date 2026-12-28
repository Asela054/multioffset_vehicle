<?php
/*
 * DataTables example server-side processing script for Items.
 */

// DB table to use
$table = 'tbl_item';

// Table's primary key
$primaryKey = 'idtbl_item';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array( 'db' => '`u`.`idtbl_item`', 'dt' => 'idtbl_item', 'field' => 'idtbl_item' ),
    array( 'db' => '`u`.`item_name`', 'dt' => 'item_name', 'field' => 'item_name' ),
    array( 'db' => '`u`.`price`', 'dt' => 'price', 'field' => 'price' ),
    array( 'db' => '`u`.`description`', 'dt' => 'description', 'field' => 'description' ),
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

$joinQuery = "FROM `tbl_item` AS `u`";
$extraWhere = "`u`.`status` IN (1, 2)";
$groupBy = "`u`.`idtbl_item`";

echo json_encode(
    SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere, $groupBy)
);
?>