<?php
define('TITLE', 'Work Report');
define('PAGE','workreport');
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
<div class="col-sm-9 col-md-10 mt-5 text-center">
    <form action="" method="POST" class="d-print-none">
        <div class="form-row">
            <div class="form-group col-md-2">
                <input type="date" class="form-control"
                id="startdate" name="startdate">
            </div><span>to</span>
            <div class="form-group col-md-2">
                <input type="date" class="form-control" 
                id="enddate" name="enddate">
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-secondary"
                name="searchsubmit" value="search">
            </div>
        </div>
    </form>
    <?php
    if(isset($_REQUEST['searchsubmit'])){
        $startdate = $_REQUEST['startdate'];
        $enddate = $_REQUEST['enddate'];
        $sql = "SELECT * FROM assignwork_tb WHERE assign_date BETWEEN
        '$startdate' AND '$enddate'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            echo '<p class="bg-dark text-white p-d mt-4">Details</p>';
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th scope="col">Req ID</th>';
            echo '<th scope="col">Request info</th>';
            echo '<th scope="col">Name</th>';
            echo '<th scope="col">Address</th>';
            echo '<th scope="col">city</th>';
            echo '<th scope="col">Mobile</th>';
            echo '<th scope="col">Technician</th>';
            echo '<th scope="col">Assigned Date</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            while ($row = $result->fetch_assoc()){
                echo '<tr>';
                echo '<td>'.$row['request_id'].'</td>';
                echo '<td>'.$row['request_info'].'</td>';
                echo '<td>'.$row['requester_name'].'</td>';
                echo '<td>'.$row['requester_add2'].'</td>';
                echo '<td>'.$row['requester_city'].'</td>';
                echo '<td>'.$row['requester_mobile'].'</td>';
                echo '<td>'.$row['assign_tech'].'</td>';
                echo '<td>'.$row['assign_date'].'</td>';
                echo '<tr>';
            }
            echo '<tr>';
            echo '<td>';
            echo '<div class="mt-5"><input type="submit" class="btn btn-danger d-print-none"
            value="print" onClick="window.print()"></div>';
            echo '<td>';
            echo '<tr>';
            echo '</tbody>';
            echo '</table>';
        }else{
            echo "<div class='alert alert-warning col-sm-6 ml-5
            mt-2' role='alert'>No Records Found </div>";
        }
    }
    ?>
</div>

<?php
include('includes/footer.php')?>