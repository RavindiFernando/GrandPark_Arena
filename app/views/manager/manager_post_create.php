<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../../public/css/manager/manager_post_create.css">
  <title>Upload Form</title>
</head>
<body>
<div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>

    </div>
<div class="form-container">
  <form action="/submit" method="POST" enctype="multipart/form-data">
    <h2>Post Details</h2>
    
    <label for="name">Content</label>
    <textarea id="name" name="name" placeholder="Enter your content" required></textarea>
    
    <label for="image">Attach Image:</label>
    <input type="file" id="image" name="image" accept="image/*" >
    
    <button type="submit" id="button1">Submit</button>
  </form>
</div>
<script src="../../../public/js/manager/manager_post_create.js"></script>
</body>
</html>
