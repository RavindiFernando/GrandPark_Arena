<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notifications</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/manageNotifications.css">
</head>
<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>

    <br/>
    <br/>
    <div class="notification-container">
        <h2>Manage Notifications</h2>
        
        <!-- Form to Add New Notification -->
        <form method="POST" enctype="multipart/form-data" class="notification-form" id="notificationForm" action="<?php echo URLROOT; ?>/ManagerEvent/NotifyAdd">



        <textarea 
    name="description" 
    id="description"
    placeholder="Notification Description" 
    required 
    style="width: 100%; 
           min-height: 100px; 
           padding: 10px; 
           margin-bottom: 10px; 
           resize: vertical;
           z-index: 1;
           position: relative;"
></textarea>
    <select name="target" id="target" required>
        <option value="all" name="target" >All</option>
        <option value="general-player">General Player</option>
        <option value="academy-player">Academy Player</option>
        <option value="coach">Coach</option>
        <option value="guest">Guest</option>
    </select>
    <input type="file" name="image" id = "image">
    <button type="submit">Add Notification</button>
</form>
<?php 
if (isset($data['notifications']) && !empty($data['notifications'])): ?>
    <?php foreach ($data['notifications'] as $notification): ?>
        <div class="notification">
            <?php if (!empty($notification->image)): ?>
                <img src="/GPA-FrontEnd/<?php echo htmlspecialchars($notification->image); ?>" alt="Notification Image" class="notification-image">
            <?php endif; ?>
            <div class="notification-content">
                <p class="notification-text">
                    <?php 
                    $short_text = substr($notification->description, 0, 100);
                    echo htmlspecialchars($short_text);
                    if (strlen($notification->description) > 100) {
                        echo '<span class="ellipsis">...</span> <a href="#" class="read-more">Read More</a>';
                    }
                    ?>
                    <span class="full-text" style="display: none;"><?php echo htmlspecialchars($notification->description); ?></span>
                </p>
                <p class="target-info">Target: <?php echo ucfirst($notification->role); ?></p>
            </div>
            <button class="edit-btn" onclick="editNotification(<?php echo $notification->id; ?>)">Edit</button>
            <button class="delete-btn" onclick="deleteNotification(<?php echo $notification->id; ?>)">Delete</button>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No notifications found.</p>
<?php endif; ?>





    </div>

    <script>
        document.querySelectorAll('.read-more').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const parent = link.closest('.notification-text');
                parent.querySelector('.ellipsis').style.display = 'none';
                parent.querySelector('.full-text').style.display = 'inline';
                link.style.display = 'none';
            });
        });

        function editNotification(index) {
            alert('Edit functionality is under development!'); // Placeholder for editing logic
        }

        function deleteNotification(index) {
            alert('Delete functionality is under development!'); // Placeholder for deletion logic
        }
    </script>




<script>
document.getElementById('notificationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,

    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if(data.success) {
            this.reset();
            alert('Notification added successfully!');
            location.reload();
        } else {
            alert('Error adding notification');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error processing request');
    });
});
</script>






</body>
</html>
