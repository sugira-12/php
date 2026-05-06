<?php 
include './connection.php';
 if(isset($_POST['register'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $sql = "insert into users(name,email) values('$name','$email')";
  if(mysqli_query($conn,$sql)){
   echo "inserted suceesfully";
}else{
   echo "Failed to insert";
}
}
if(isset($_POST['delete'])){
    
}
if(isset($_POST['update'])){
   
}
if(isset($_POST['select'])){
$sql="select* from users ";
$result =mysqli_query($conn, $sql);
if($result){
  while($row =mysqli_fetch_assoc($result)){
 echo $row['name'];
}
}
}
?>
<!doctype html>
<html>
<body>
<form method="POST">
  name:<input type="text" name="name"><br>
  email:<input type="email" name="email"><br>
  <button type="submit" name="register">Register User</button><br><br>
  name:<input type="text" name="name">
  <button type="submit" name="delete">Delete User</button><br><br>
  name:<input type="name" name="name">
  email:<input type= "email" name ="email">
  id:<input type= "number" name="email">
  <button type="submit" name="update">Update User</button><br><br>
  <button type="submit" name="select">Select User</button>
</form>
</body>
</html>