<?php 
$Query_select_devices = "SELECT * FROM devices";
$Query_select_devices_online = "SELECT * FROM devices WHERE status = 'Online'";
$Query_select_devices_offline = "SELECT * FROM devices WHERE status = 'Offline'";
$Query_select_devices_UnderMaintenance = "SELECT * FROM devices WHERE status = 'Under maintenance'";
$Query_select_devices_info = "SELECT d.id, d.name, d.serial_number, d.status ,l.name FROM devices d INNER JOIN locations l ON l.id = d.location_id ";
$Query_insert_divace = 'INSERT INTO devices (name, serial_number, status, location_id, group_id)
        VALUES (?, ?, ?, ?, ?)';
function Qoury_row_id_dives($id){
    return  "SELECT * FROM devices WHERE id=$id";
}
// function Qoury_update($name,$serial_number,$status,$location_id,$group_id,$id){
//     return "UPDATE devices  SET name = '$name' , serial_number = '$serial_number', status = '$status', location_id = $location_id, group_id = $group_id WHERE id = $id ";
// }

$Qoury_update = "UPDATE devices  SET name = ? , serial_number = ?, status = ?, location_id = ?, group_id = ? WHERE id = ? ";

