<?php
define('TITLE', 'Work Order');
define('PAGE','work');
include('includes/header.php');
include('../dbconnection.php');
session_start();
if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
}else{
    echo "<script> location.href='login.php'</script>";
}
?>
<!--start 2nd column-->
<div class="col-sm-9 col-md-10 mt-5">
  <?php 
  $sql  = "SELECT * FROM assignwork_tb";
  $result =  $conn->query($sql);
  if($result->num_rows > 0) {
      echo  '<table class="table">';
      echo  '<thead>';
      echo '<tr>';
      echo '<th scop="col">Req ID</th>';
      echo '<th scop="col">Req Info</th>';
      echo '<th scop="col">Name</th>';
      echo '<th scop="col">Address</th>';
      echo '<th scop="col">City</th>';
      echo '<th scop="col">Mobile</th>';
      echo '<th scop="col">Technician</th>';
      echo '<th scop="col">Assign Date</th>';
      echo '<th scop="col">Action</th>';
      echo '</tr>';
      echo '</thead>';
      echo '<tbody>';
      while($row = $result->fetch_assoc()){
          echo '<tr>';
          echo '<td>'.$row['request_id'].'</td>';
          echo '<td>'.$row['request_info'].'</td>';
          echo '<td>'.$row['requester_name'].'</td>';
          echo '<td>'.$row['requester_add2'].'</td>';
          echo '<td>'.$row['requester_city'].'</td>';
          echo '<td>'.$row['requester_mobile'].'</td>';
          echo '<td>'.$row['assign_tech'].'</td>';
          echo '<td>'.$row['assign_date'].'</td>';
          echo '<td>';
          echo '<form action="viewassignwork.php" method="POST"
          class="d-inline">';
          echo '<input type="hidden" name="id" value='.$row['request_id'].'>
          <button class="btn btn-warning" name="view" value="view"
          type="submit"><i class="far fa-eye"></i></button>';
          echo '</form>';
          echo '<form action="" method="POST" class="d-inline">';
          echo '<input type="hidden" name="id" value='.$row['request_id'].'>
          <button class="btn btn-secondary" name="delete" value="delete"
          type="submit"><i class="far fa-trash-alt"></i></button>';
          echo '</form>';
          echo '</td>';
          echo '</tr>';
      }
      echo '</tbody>';
      echo '</table>';
  }else{
      echo '0 result';
  }
  if(isset($_REQUEST['delete'])){
      $sql = "DELETE FROM assignwork_tb WHERE request_id=
      {$_REQUEST['id']}";
      if($conn->query($sql) == TRUE){
          echo '<meta http-equiv="refresh" content="0;URL=?deleted"/>';
      }else{
          echo "unable to delete Data";
      }
  }
  ?>

</div>

<?php
include('includes/footer.php')?>