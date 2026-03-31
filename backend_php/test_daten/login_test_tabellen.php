<?php
include_once( '../c_dbzugriff.php' );
$db=new dbzugriff();
$db->connect();

$sql_create_table_verwaltung="
            CREATE TABLE IF NOT EXISTS users (
                ID INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50),
                password VARCHAR(50),
                rolle VARCHAR(255))";
$db->query($sql_create_table_verwaltung);

$sql_verwaltung_datensaetze ="INSERT IGNORE INTO personal_info (ID, name, password, rolle)
        VALUES
            (1, 'Vadim', 1234, 'admin'),
            (2, 'Max', 4574, 'admin'),
            (3, 'Roma', 5959, 'admin'),
            (4, 'Dima', 7878, 'user'),
            (5, 'Sam', 2565, 'user'),
            (6, 'Bob', 89378, 'user'),
            (7, 'Anton', 8585, 'user')";
$db->query($sql_verwaltung_datensaetze);
?>