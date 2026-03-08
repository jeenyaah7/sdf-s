<?php 
include("templates/header.php"); 
if(!isset($_SESSION['user_id'])){ header("Location:index.php"); exit; } 

$view_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['user_id'];
$is_own_profile = ($view_id === $_SESSION['user_id']);

$res = mysqli_query($conn, "SELECT * FROM users WHERE id=$view_id");
$profile_user = mysqli_fetch_assoc($res);

if(!$profile_user) { echo "User not found."; exit; }
?> 

<div class="card" style="text-align: center;"> 
    <img src="assets/uploads/<?php echo $profile_user['profile_pic']; ?>" style="width:100px; height:100px; border-radius:50%;">
    <h2><?php echo htmlspecialchars($profile_user['fullname']); ?></h2>
    <p><?php echo $profile_user['bio'] ? htmlspecialchars($profile_user['bio']) : "No bio yet."; ?></p>

    <?php if($is_own_profile): ?>
        <hr>
        <h3>Edit Profile</h3>
        <form id="editProfileForm" enctype="multipart/form-data">
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($profile_user['fullname']); ?>" required>
            <textarea name="bio" placeholder="Short bio..."><?php echo htmlspecialchars($profile_user['bio']); ?></textarea>
            <input type="file" name="profile_pic" accept="image/*">
            <button type="submit">Save Changes</button>
        </form>
    <?php endif; ?>
</div> 

<div id="posts">
    </div> 

<?php include("templates/footer.php"); ?>