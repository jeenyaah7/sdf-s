<?php 
session_start(); 
include("../config/database.php"); 

$uid = $_SESSION['user_id']; 
$content = mysqli_real_escape_string($conn, $_POST['content']); 
$filename = NULL;

if(!empty($_FILES['image']['name'])){ 
   $filename = time() . "_" . $_FILES['image']['name'];    
   move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/".$filename); 
} 

if ($filename) {
    mysqli_query($conn,"INSERT INTO posts(user_id, content, image) VALUES('$uid', '$content', '$filename')"); 
} else {
    mysqli_query($conn,"INSERT INTO posts(user_id, content) VALUES('$uid', '$content')"); 
}

echo "posted"; 
?>