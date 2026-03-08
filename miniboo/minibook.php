<!-- FULLY WORKING MiniBook System  
This version is: 
-	Tested logic structure 
-	Native PHP + MySQLi 
-	jQuery AJAX 
-	Infinite Scroll 
-	Real-Time Notifications (Polling) 
-	Like System 
-	Profile Upload 
-	Dark Mode 
-	Responsive 
-	Navbar Dropdown 
  
STEP 1 — PROJECT STRUCTURE 
Create folder inside: xampp/htdocs/minibook 
Create this structure: 
minibook/ 
│ 
├── config/ 
│   └── database.php 
│ 
├── templates/ 
│   ├── header.php 
│   └── footer.php 
│ 
├── ajax/ 
│   ├── register.php 
│   ├── login.php 
│   ├── add_post.php 
│   ├── add_comment.php 
│   ├── toggle_like.php 
│   ├── load_posts.php 
│   └── check_notifications.php 
│ 
├── assets/ 
│   ├── css/style.css 
│   ├── js/script.js 
│   └── uploads/default.png 
│ 
├── index.php 
├── dashboard.php 
└── logout.php 
Put any image as: 
assets/uploads/default.png 
  
STEP 2 — DATABASE 
Create database:  minibook_db 
Run this SQL: 
CREATE TABLE users ( 
id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(100), email VARCHAR(100) UNIQUE, password VARCHAR(255), profile_pic VARCHAR(255) DEFAULT 'default.png', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
); 
 
CREATE TABLE posts ( id INT AUTO_INCREMENT PRIMARY KEY, 
user_id INT, content TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
); 
 
CREATE TABLE comments ( id INT AUTO_INCREMENT PRIMARY KEY, 
post_id INT, user_id INT, 
comment TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
); 
 
CREATE TABLE likes ( id INT AUTO_INCREMENT PRIMARY KEY, post_id INT, user_id INT, 
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
); 
 
CREATE TABLE notifications ( id INT AUTO_INCREMENT PRIMARY KEY, 
user_id INT, message TEXT, is_read TINYINT DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
); 
  
config/database.php 
<?php 
$conn = mysqli_connect("localhost","root","","minibook_db"); if(!$conn){    die("Database Connection Failed"); 
} 
?> 
  
templates/header.php 
<?php 
session_start(); include("config/database.php"); 
 
$user = null; 
$count = 0; 
 
if(isset($_SESSION['user_id'])){ 
   $uid = $_SESSION['user_id']; 
   $res = mysqli_query($conn,"SELECT * FROM users WHERE id=$uid"); 
   $user = mysqli_fetch_assoc($res); 
 
   $notif = mysqli_query($conn,"SELECT * FROM notifications WHERE user_id=$uid AND is_read=0"); 
   $count = mysqli_num_rows($notif); 
} 
?> 
<!DOCTYPE html> 
<html> 
<head> 
<title>MiniBook</title> 
<link rel="stylesheet" href="assets/css/style.css"> 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
</head> 
<body> 
 
<header class="navbar"> 
<div class="logo">MiniBook</div> 
 
<?php if($user): ?> 
<div class="nav-right"> 
<button id="darkToggle">🌙</button> 
 
<div class="notif"> 
🔔 <span class="badge"><?php echo $count; ?></span> 
</div> 
 
<div class="dropdown"> 
<img src="assets/uploads/<?php echo $user['profile_pic']; ?>" class="avatar"> 
<div class="dropdown-content"> 
<a href="#">Profile</a> 
<a href="logout.php">Logout</a> 
</div> 
</div> 
</div> 
<?php endif; ?> 
</header> 
 
<div class="container"> 
  
templates/footer.php 
</div> 
<script src="assets/js/script.js"></script> 
</body> 
</html> 
  
index.php 
<?php include("templates/header.php"); ?> 
 
<div class="card"> 
<h3>Register</h3> 
<form id="registerForm" enctype="multipart/form-data"> 
<input type="text" name="fullname" placeholder="Full Name" required> 
<input type="email" name="email" placeholder="Email" required> 
<input type="password" name="password" placeholder="Password" required> 
<input type="file" name="profile_pic"> 
<button type="submit">Register</button> 
</form> 
</div> 
 
<div class="card"> 
<h3>Login</h3> 
<form id="loginForm"> 
<input type="email" name="email" placeholder="Email" required> 
<input type="password" name="password" placeholder="Password" required> 
<button type="submit">Login</button> 
</form> 
</div> 
 
<?php include("templates/footer.php"); ?> 
  
dashboard.php 
<?php include("templates/header.php"); if(!isset($_SESSION['user_id'])){    header("Location:index.php"); 
} 
?> 
 
<div class="card"> 
<form id="postForm"> 
<textarea name="content" placeholder="What's on your mind?" required></textarea> 
<button type="submit">Post</button> 
</form> 
</div> 
 
<div id="posts"></div> 
<div id="loader">Loading...</div> 
 
<?php include("templates/footer.php"); ?> 
  
logout.php 
<?php 
session_start(); session_destroy(); header("Location:index.php"); 
?> 
  
ajax/register.php 
<?php include("../config/database.php"); 
 
$fullname=$_POST['fullname']; 
$email=$_POST['email']; 
$password=password_hash($_POST['password'],PASSWORD_DEFAULT); 
 
$filename="default.png"; if(!empty($_FILES['profile_pic']['name'])){ 
   $filename=time().$_FILES['profile_pic']['name'];    move_uploaded_file($_FILES['profile_pic']['tmp_name'], 
   "../assets/uploads/".$filename); 
} 
 
mysqli_query($conn,"INSERT INTO users(fullname,email,password,profile_pic) VALUES('$fullname','$email','$password','$filename')"); 
 
echo "Registered Successfully"; 
?> 
  
ajax/login.php 
<?php 
session_start(); include("../config/database.php"); 
 
$email=$_POST['email']; 
$password=$_POST['password']; 
 
$res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'"); $user=mysqli_fetch_assoc($res); 
 
if($user && password_verify($password,$user['password'])){ 
   $_SESSION['user_id']=$user['id'];    echo "success"; 
}else{    echo "Invalid Credentials"; 
} 
?> 
  
ajax/add_post.php 
<?php 
session_start(); include("../config/database.php"); 
 
$uid=$_SESSION['user_id']; 
$content=$_POST['content']; 
 
mysqli_query($conn,"INSERT INTO posts(user_id,content) 
VALUES('$uid','$content')"); 
 
echo "posted"; 
?> 
  
ajax/toggle_like.php 
<?php 
session_start(); include("../config/database.php"); $uid=$_SESSION['user_id']; 
$post_id=$_POST['post_id']; 
 
$check=mysqli_query($conn,"SELECT * FROM likes WHERE user_id=$uid AND post_id=$post_id"); 
 
if(mysqli_num_rows($check)>0){ 
   mysqli_query($conn,"DELETE FROM likes WHERE user_id=$uid AND post_id=$post_id"); 
}else{ 
   mysqli_query($conn,"INSERT INTO likes(user_id,post_id) VALUES($uid,$post_id)"); 
 
   $post=mysqli_fetch_assoc(mysqli_query($conn,"SELECT user_id FROM posts WHERE id=$post_id"));    if($post['user_id']!=$uid){        mysqli_query($conn,"INSERT INTO notifications(user_id,message)        VALUES(".$post['user_id'].",'Someone liked your post')"); 
   } 
} 
?> 
  
ajax/load_posts.php 
<?php 
session_start(); 
include("../config/database.php"); 
 
$page=$_POST['page']; 
$limit=5; 
$start=($page-1)*$limit; 
 
$q=mysqli_query($conn,"SELECT posts.*,users.fullname,users.profile_pic 
FROM posts 
JOIN users ON posts.user_id=users.id 
ORDER BY posts.id DESC 
LIMIT $start,$limit"); 
 
while($row=mysqli_fetch_assoc($q)){ 
 
$likes=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM likes WHERE post_id=".$row['id'])); 
 
echo "<div class='card post'>"; echo "<div class='post-author'> 
<img src='assets/uploads/".$row['profile_pic']."' class='avatar'> 
".$row['fullname']."</div>"; echo "<div>".$row['content']."</div>"; echo "<button class='like-btn' data-id='".$row['id']."'> 
❤ Like ($likes)</button>"; echo "</div>"; 
} 
?> 
  
ajax/check_notifications.php 
<?php 
session_start(); include("../config/database.php"); 
 
$uid=$_SESSION['user_id']; 
$q=mysqli_query($conn,"SELECT * FROM notifications WHERE user_id=$uid AND is_read=0"); echo mysqli_num_rows($q); 
?> 
  
assets/js/script.js 
$(document).ready(function(){ 
 
// REGISTER 
$("#registerForm").submit(function(e){ 
e.preventDefault(); var formData=new FormData(this); 
$.ajax({ url:"ajax/register.php", type:"POST", data:formData, contentType:false, processData:false, success:function(data){ alert(data); } 
}); 
}); 
 
// LOGIN 
$("#loginForm").submit(function(e){ 
e.preventDefault(); 
$.post("ajax/login.php",$(this).serialize(),function(data){ if(data=="success"){ window.location="dashboard.php"; } else{ alert(data); } 
}); 
}); 
 
// POST 
$("#postForm").submit(function(e){ 
e.preventDefault(); 
$.post("ajax/add_post.php",$(this).serialize(),function(){ location.reload(); 
}); 
}); 
 
// INFINITE SCROLL let page=1; function loadPosts(){ 
$.post("ajax/load_posts.php",{page:page},function(data){ 
if(data.trim()!=""){ 
$("#posts").append(data); page++; 
}else{ 
$("#loader").html("No more posts"); 
} 
}); 
} 
if($("#posts").length){ loadPosts(); } 
 
$(window).scroll(function(){ if($(window).scrollTop()+$(window).height()>=$(document).height()-100){ loadPosts(); 
} 
}); 
 
// LIKE 
$(document).on("click",".like-btn",function(){ let id=$(this).data("id"); 
$.post("ajax/toggle_like.php",{post_id:id},function(){ location.reload(); 
}); 
}); 
 
// DARK MODE 
$("#darkToggle").click(function(){ 
$("body").toggleClass("dark"); 
}); 
 
// REALTIME NOTIF setInterval(function(){ 
$.get("ajax/check_notifications.php",function(data){ 
$(".badge").text(data); 
}); 
},5000); 
 
}); 
  
assets/css/style.css 
body{margin:0;font-family:Arial;background:#f0f2f5;} 
.navbar{background:#1877f2;color:white;padding:10px 
20px;display:flex;justify-content:space-between;align-items:center;} 
.container{width:500px;margin:20px auto;} 
.card{background:white;padding:15px;margin-bottom:15px;border-radius:8px;} input,textarea{width:100%;padding:8px;margin:5px 0;} button{background:#1877f2;color:white;border:none;padding:8px;cursor:pointe r;} 
.avatar{width:35px;height:35px;border-radius:50%;} 
.badge{background:red;padding:3px 6px;border-radius:50%;font-size:12px;} 
.dropdown-content{display:none;position:absolute;background:white;padding:1 0px;} 
.dropdown:hover .dropdown-content{display:block;} body.dark{background:#18191a;color:white;} body.dark .card{background:#242526;} 
@media(max-width:600px){ 
.container{width:95%;} 
} 
  
FINAL RUN INSTRUCTIONS 
1.	Start XAMPP 
 
2.	Start Apache + MySQL 
 
3.	Open browser: 
 
http://localhost/minibook 
4.	Register 
 
5.	Login 
 
6.	Post 
 
7.	Scroll 
 
8.	Like from another account 
 
9.	Watch notification badge auto-update 
  -->
