<?php 
session_start();
include("../conn.php");

extract($_POST);

$selAcc = $conn->query("SELECT * FROM examinee_tbl WHERE student_email='$username' AND student_password='$pass'");
$selAccRow = $selAcc->fetch(PDO::FETCH_ASSOC);

if($selAcc->rowCount() > 0)
{
  $_SESSION['examineeSession'] = array(
  	 'exmne_id' => $selAccRow['student_id'],    // this is your student id
  	 'examineelogin' => true
  );

  // Optional: For easier access, also set a direct session var
  $_SESSION['student_id'] = $selAccRow['student_id'];

  $res = array("res" => "success");
}
else
{
  $res = array("res" => "invalid");
}

echo json_encode($res);
?>
