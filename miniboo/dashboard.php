<?php
include("templates/header.php");

if(!isset($_SESSION['user_id'])) {
    header("Location:index.php");
}
?>

<div class="container">
    
    <div class="card"> 
<form id="postForm" enctype="multipart/form-data"> 
    <textarea name="content" placeholder="What's on your mind?" required></textarea> 
    <input type="file" name="image" accept="image/*">
    <button type="submit">Post</button> 
</form> 
</div>
    </div>

    <div id="posts"></div>
    <div id="loader" class="text-center card">No more post.</div>

</div>

<?php include("templates/footer.php"); ?>