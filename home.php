<?php include 'connect.php';

if(isset($_POST['submit'])){

if(empty($_POST['id']) || empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password'])){
    echo "fill out mandatory fields";
}
else{
    // session_start();
    $id = mysqli_escape_string($conn,$_POST['id']);
    $name = mysqli_escape_string($conn,$_POST['name']);
    $email = mysqli_escape_string($conn,$_POST['email']);
    $password = mysqli_escape_string($conn,$_POST['password']);
   

    // $_SESSION['id'] = $id;
    // $_SESSION['name'] = $name;
    // $_SESSION['email'] = $email;
    // $_SESSION['password'] = $password;
    mysqli_select_db($conn,'credentials');
      
    function execute($conn, $query){
        if(mysqli_query($conn, $query)){
            echo "Success";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    
    $createQuery = "CREATE TABLE IF NOT EXISTS usersData(id int(10),
                    name varchar(20),email varchar(20),password varchar(20) )"; 
       
       execute($conn,$createQuery);

       $insertQuery = "INSERT INTO usersData(id,name,email,password)
                       VALUES($id,'$name','$email','$password')"; 

                       execute($conn,$insertQuery);

                       if($createQuery && $insertQuery){
                        header("Location: details.php");
                       }

                    }

                }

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
    <h1 class="flex">Enter the detais of the users here !</h1>
  <form method="POST" class="m-5 gap-5 w-2">
  <div class="">
    <label class="form-label">Id</label>
    <input type="number" class="form-control" name="id">
  </div>
  <div class="">
    <label class="form-label">Name</label>
    <input type="text" class="form-control" name="name" aria-describedby="emailHelp">
  </div>
  <div class="">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label" autoComplete="off">Password</label>
    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
  </div>
  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
</form>
  </body>
</html>