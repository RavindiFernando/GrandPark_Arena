<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>

<style>
body {
    background: #1a1a1a;
    color: #ffffff;
    font-family: 'Inter', sans-serif;
}

.notification-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px;
}

.notification-container h2 {
    font-size: 36px;

    text-align: center;
    margin-bottom: 40px;
    color: white
}

.notification-form {
    background: #2d2d2d;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    margin-bottom: 40px;
}

#description {
    background: #363636;
    color: #ffffff;
    border: 2px solid #4a4a4a;
    border-radius: 10px;
    font-size: 16px;
    transition: all 0.3s ease;
}

#description:focus {
    border-color:rgb(191, 191, 191);
    box-shadow: 0 0 15px rgba(78, 205, 196, 0.2);
}

#target {
    background: #363636;
    color: #ffffff;
    border: 2px solid #4a4a4a;
    border-radius: 10px;
    padding: 15px;
    width: 100%;
    margin: 15px 0;
}

input[type="file"] {
    background: #363636;
    color: #ffffff;
    border: 2px dashedrgb(217, 217, 217);
    border-radius: 10px;
    padding: 15px;
    width: 100%;
    margin: 15px 0;
}

button {
    background: #1d1d1d;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.notification {
    background: #2d2d2d;
    border-radius: 15px;
    margin: 25px 0;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease;
}

.notification:hover {
    transform: translateY(-5px);
}

.notification-image {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
}

.notification-content {
    padding: 25px;
}

.notification-text {
    color: #e0e0e0;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 15px;
}

.target-info {
    color: #4ECDC4;
    font-size: 14px;
    font-weight: 500;
}

.read-more {
    color: #FF6B6B;
    text-decoration: none;
    font-weight: 500;
}

.edit-btn {
    background: #1d1d1d;
}

.delete-btn {
    background: linear-gradient(45deg, #FF6B6B, #FF4757);
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.notification {
    animation: fadeIn 0.5s ease forwards;
}

@media (max-width: 768px) {
    .notification-container {
        padding: 15px;
    }
    
    .notification-container h2 {
        font-size: 28px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}

.success-message {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #4CAF50;
    color: white;
    padding: 15px 25px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    display: none;
    animation: slideIn 0.5s ease-out;
    z-index: 1000;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}


.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    z-index: 1000;
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #2d2d2d;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    text-align: center;
    min-width: 300px;
}

.modal-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.modal-buttons button {
    padding: 10px 25px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}

.confirm-delete {
    background: linear-gradient(45deg, #FF6B6B, #FF4757);
}

.cancel-delete {
    background: linear-gradient(45deg, #4ECDC4, #2ECC71);
}



</style>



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
        <option value="general-academy">General Player & Academy Player</option>
        <option value="coach">Coach</option>
        <option value="guest">Guest</option>
    </select>
    <input type="file" name="image" id = "image">
    <button type="submit">Add Notification</button>
</form>
<?php 
if (isset($data['notifications']) && !empty($data['notifications'])): ?>
    <?php foreach ($data['notifications'] as $notification): ?>
        <div class="notification" data-notification-id="<?php echo $notification->id; ?>">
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

        function editNotification(id) {
    const notificationDiv = document.querySelector(`[data-notification-id="${id}"]`);
    const description = notificationDiv.querySelector('.notification-text .full-text').textContent;
    const roleText = notificationDiv.querySelector('.target-info').textContent.split(': ')[1];
    
    // Convert displayed role text back to the value format used in the database
    let role = roleText.toLowerCase();
    if (role === "general player") role = "general-player";
    if (role === "academy player") role = "academy-player";
    if (role === "general player & academy player") role = "general-academy";
    
    notificationDiv.innerHTML = `
        <form class="edit-form" onsubmit="saveNotification(event, ${id})">
            <textarea name="description" required>${description}</textarea>
            <select name="role" required>
                <option value="all" ${role === 'all' ? 'selected' : ''}>All</option>
                <option value="general-player" ${role === 'general-player' ? 'selected' : ''}>General Player</option>
                <option value="academy-player" ${role === 'academy-player' ? 'selected' : ''}>Academy Player</option>
                <option value="general-academy" ${role === 'general-academy' ? 'selected' : ''}>General Player & Academy Player</option>
                <option value="coach" ${role === 'coach' ? 'selected' : ''}>Coach</option>
                <option value="guest" ${role === 'guest' ? 'selected' : ''}>Guest</option>
            </select>
            <input type="file" name="image">
            <button type="submit">Save</button>
            <button type="button" onclick="cancelEdit(${id})">Cancel</button>
        </form>
    `;
}


function saveNotification(event, id) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    formData.append('id', id);
    
    fetch('/GPA-FrontEnd/ManagerEvent/updateNotification', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const successMessage = document.getElementById('successMessage');
            successMessage.textContent = "Notification updated successfully!";
            successMessage.style.display = 'block';
            
            setTimeout(() => {
                successMessage.style.display = 'none';
                location.reload();
            }, 3000);
        }
    })
    .catch(error => {
        const successMessage = document.getElementById('successMessage');
        successMessage.textContent = "Error updating notification";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 3000);
    });
}

function cancelEdit(id) {
    location.reload();
}


function deleteNotification(id) {
    const modal = document.getElementById('deleteModal');
    const confirmBtn = document.getElementById('confirmDelete');
    const cancelBtn = document.getElementById('cancelDelete');
    
    modal.style.display = 'block';

    confirmBtn.onclick = function() {
        fetch('/GPA-FrontEnd/ManagerEvent/deleteNotification', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const successMessage = document.getElementById('successMessage');
                successMessage.textContent = "Notification deleted successfully!";
                successMessage.style.display = 'block';
                
                setTimeout(() => {
                    successMessage.style.display = 'none';
                    location.reload();
                }, 3000);
            }
            modal.style.display = 'none';
        })
        .catch(error => {
            const successMessage = document.getElementById('successMessage');
            successMessage.textContent = "Error deleting notification";
            successMessage.style.backgroundColor = "#f44336";
            successMessage.style.display = 'block';
            
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 3000);
            modal.style.display = 'none';
        });
    };

    cancelBtn.onclick = function() {
        modal.style.display = 'none';
    };

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    };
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
            const successMessage = document.getElementById('successMessage');
            successMessage.textContent = "Notification added successfully!";
            successMessage.style.display = 'block';
            
            setTimeout(() => {
                successMessage.style.display = 'none';
                location.reload();
            }, 3000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        const successMessage = document.getElementById('successMessage');
        successMessage.textContent = "Error adding notification";
        successMessage.style.backgroundColor = "#f44336";
        successMessage.style.display = 'block';
        
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 3000);
    });
});
</script>

<div id="deleteModal" class="modal">
    <div class="modal-content">
        <h3>Delete Notification</h3>
        <p>Are you sure you want to delete this notification?</p>
        <div class="modal-buttons">
            <button class="confirm-delete" id="confirmDelete">Delete</button>
            <button class="cancel-delete" id="cancelDelete">Cancel</button>
        </div>
    </div>
</div>


<div id="successMessage" class="success-message"></div>



</body>
</html>
