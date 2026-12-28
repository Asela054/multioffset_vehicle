<?php
/*
 * DataTables example server-side processing script for Damage Types.
 */

// DB table to use
$table = 'tbl_damage_type';

// Table's primary key
$primaryKey = 'idtbl_damage_type';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array( 'db' => '`u`.`idtbl_damage_type`', 'dt' => 'idtbl_damage_type', 'field' => 'idtbl_damage_type' ),
    array( 'db' => '`u`.`damage_type`', 'dt' => 'damage_type', 'field' => 'damage_type' ),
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

$joinQuery = "FROM `tbl_damage_type` AS `u`";
$extraWhere = "`u`.`status` IN (1, 2)";
$groupBy = "`u`.`idtbl_damage_type`";

echo json_encode(
    SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere, $groupBy)
);
?>