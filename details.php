<?php include 'connect.php';
mysqli_select_db($conn,'credentials');

$selectQuery = "SELECT * FROM usersData" ;
$result = mysqli_query($conn,$selectQuery);

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
  <a class="btn btn-primary m-5" href="home.php" role="button">Add User</a>

  <table class="table m-5 w-10">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>

    </tr>
  </thead>

  

  <tbody>
    <?php 
    if($result){
        while($row = mysqli_fetch_assoc($result)){
        //  print_r($row);
        $id= $row['id'];
        $name= $row['name'];
        $email= $row['email'];
        $password= $row['password'];
    
        echo '<tr>
          <th scope="row">'.$id.'</th>
          <td>'.$name.'</td>
          <td>'.$email.'</td>
          <td>'.$password.'</td>
          <td>  <a class="btn btn-primary " href="update.php?updateId='.$id.'" role="button">Update User</a></td>
          <td>  <a class="btn btn-danger" href="delete.php?deleteId='.$id.'">Delete User</a></td>
        </tr>' ;
        }
    }
    ?>
  </tbody>
</table>
  </body>
</html>
