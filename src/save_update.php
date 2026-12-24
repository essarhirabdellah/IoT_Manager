<?php
session_start();   
include('./qouries.php');
include('./conctions.php');
if($_SERVER['REQUEST_METHOD'] == 'POST'){

$name          = trim($_POST['name']);
$serial_number = trim($_POST['serial_number']);
$status        = trim($_POST['status']);
$location_id   = (int) $_POST['location_id'];
$group_id      = (int) $_POST['group_id'];
$id            = (int) $_POST['id'];
$preperToUpdate = mysqli_prepare($con ,$Qoury_update);
mysqli_stmt_bind_param($preperToUpdate,"sssiii",$name,$serial_number,$status,$location_id,$group_id,$id);
try{
mysqli_stmt_execute($preperToUpdate);
$_SESSION['alertupdate'] = '<script>
  Swal.fire({
  title: "Done",
  icon: "success",
  draggable: true
});
</script>';
  header("Location: update_from.php?id=$id");
  exit;
}
catch(mysqli_sql_exception $e){
    $_SESSION['alertupdate'] = '<script>
Swal.fire({
  icon: "error",
  title: "please try again",
  text: "Something went wrong!",
  
  
});
</script>';
  header("Location: update_from.php?id=$id");
  exit; 
}
}
?>