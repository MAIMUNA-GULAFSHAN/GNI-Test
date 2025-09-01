<?php 
include 'connect.php';
mysqli_select_db($conn, 'credentials');

if (isset($_GET['updateId'])) {
    $id = $_GET['updateId'];
    
    // Fetch the data for the selected user
    $selectQuery = "SELECT * FROM usersData WHERE id=$id";
    $result = mysqli_query($conn, $selectQuery);
    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row['name'];
        $email = $row['email'];
        $password = $row['password'];
    }
}

// Update the user details if the form is submitted
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $updateQuery = "UPDATE usersData SET name='$name', email='$email', password='$password' WHERE id=$id";
    
    if (mysqli_query($conn, $updateQuery)) {
        echo "Record updated successfully";
        header("Location: details.php");
        exit(); // Make sure to exit after redirection
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="m-5">Update the details of the users here!</h1>
    <form method="POST" class="m-5 gap-5 w-50">
      <div class="mb-3">
        <label class="form-label">Id</label>
        <input type="number" value="<?php echo $id; ?>" class="form-control" name="id" readonly>
      </div>
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" value="<?php echo $name; ?>" class="form-control" name="name" required>
      </div>
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Email address</label>
        <input type="email" name="email" value="<?php echo $email; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label">Password</label>
        <input type="password" name="password" value="<?php echo $password; ?>" class="form-control" required>
      </div>
      <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>
  </body>
</html>
