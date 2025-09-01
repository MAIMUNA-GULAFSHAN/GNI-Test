<?php include 'connect.php';
mysqli_select_db($conn,'credentials');
if(isset($_GET['deleteId'])){
    $show = $_GET['deleteId'];
    echo $show;
   
    $deleteQuery = "DELETE FROM usersData WHERE id=$show";
    if(mysqli_query($conn,$deleteQuery)){
        echo "Record deleted successfully";
        header("Location: details.php");
    }
}
?>