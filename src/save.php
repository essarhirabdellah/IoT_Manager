<?php
session_start();
include('./conctions.php');
include('./qouries.php');
// session_start();
if($_SERVER['REQUEST_METHOD'] == 'POST'){
$name          = trim($_POST['name']);
$serial_number = trim($_POST['serial_number']);
$status        = trim($_POST['status']);
$location_id   = (int) $_POST['location_id'];
$group_id      = (int) $_POST['group_id'];
    // array(5) { ["name"]=> string(17) "Abdellah ESSARHIR" ["serial_number"]=> string(3) "shh" ["status"]=> string(6) "Online" ["location_id"]=> string(1) "4" ["group_id"]=> string(1) "1" }


  
$vrify =  mysqli_prepare($con,$Query_insert_divace);
mysqli_stmt_bind_param($vrify, 'sssii', $name, $serial_number, $status, $location_id, $group_id);
try{
 mysqli_stmt_execute($vrify);
  $_SESSION['alert'] = '<script>
  Swal.fire({
  title: "Done",
  icon: "success",
  draggable: true
});
</script>';
  header('Location: add_eq.php');
  exit;

}  
catch(mysqli_sql_exception $e){
    
   
//   echo 'hi';
 if($e->getCode() == 1062){
  $_SESSION['alert'] = '<script>
Swal.fire({
  icon: "error",
  title: "this sreal number  already execait",
  text: "Something went wrong!",
  
  
});
</script>';
}
else{
    $_SESSION['alert'] = '<script>
Swal.fire({
  icon: "error",
  title: "please try again",
  text: "Something went wrong!",
  
  
});
</script>';
}
  header('Location: add_eq.php');
  exit;
}
}
