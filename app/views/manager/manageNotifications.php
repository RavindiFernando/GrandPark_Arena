<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>

<style>
body {
    background: #121212;
    color: #f5f5f5;
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0;
    line-height: 1.6;
}

.notification-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 40px 20px;
}

.notification-container h2 {
    font-size: 2.5rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 40px;
    color: #ffffff;
    letter-spacing: 0.5px;
    position: relative;
}

.notification-container h2:after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: linear-gradient(90deg, transparent, #ffffff, transparent);
}

.notification-form {
    background: #1e1e1e;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    margin-bottom: 50px;
    border: 1px solid #333333;
    transition: transform 0.3s ease;
}

.notification-form:hover {
    transform: translateY(-5px);
}

#description {
    background: #262626;
    color: #f5f5f5;
    border: 1px solid #3d3d3d;
    border-radius: 8px;
    font-size: 16px;
    padding: 15px;
    width: 100%;
    transition: all 0.3s ease;
    box-sizing: border-box;
    resize: vertical;
    min-height: 120px;
    margin-bottom: 20px;
}

#description:focus {
    border-color: #ffffff;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    outline: none;
}

#target {
    background: #262626;
    color: #f5f5f5;
    border: 1px solid #3d3d3d;
    border-radius: 8px;
    padding: 12px 15px;
    width: 100%;
    margin-bottom: 20px;
    appearance: none;
    cursor: pointer;
    box-sizing: border-box;
    font-size: 15px;
    transition: all 0.3s ease;
}

#target:focus {
    border-color: #ffffff;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    outline: none;
}

input[type="file"] {
    background: #262626;
    color: #f5f5f5;
    border: 2px dashed #3d3d3d;
    border-radius: 8px;
    padding: 20px;
    width: 100%;
    margin-bottom: 25px;
    cursor: pointer;
    box-sizing: border-box;
    transition: all 0.3s ease;
}

input[type="file"]:hover {
    border-color: #505050;
    background: #2a2a2a;
}

button {
    background: #333333;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    letter-spacing: 0.5px;
    font-size: 15px;
    display: inline-block;
}

button:hover {
    background: #444444;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

button:active {
    transform: translateY(0);
}

.notification {
    background: #1e1e1e;
    border-radius: 12px;
    margin: 20px 0; /* Reduced from 30px 0 */
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
    border: 1px solid #333333;
    position: relative;
    max-width: 800px; /* Added max-width to reduce overall size */
    margin-left: auto; /* Center the box */
    margin-right: auto; /* Center the box */
}

.notification:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
}

.notification-image {
    width: 100%;
    max-height: 200px; /* Reduced from 300px */
    object-fit: cover;
    display: block;
    border-bottom: 1px solid #333333;
}

.notification-content {
    padding: 15px 20px; /* Reduced from 25px 30px */
}


.notification-text {
    color: #e0e0e0;
    font-size: 14px; /* Reduced from 16px */
    line-height: 1.6;
    margin-bottom: 15px; /* Reduced from 20px */
}


.target-info {
    color: #a0a0a0;
    font-size: 12px; /* Reduced from 14px */
    font-weight: 500;
    display: inline-block;
    background: #262626;
    padding: 4px 10px; /* Reduced from 5px 12px */
    border-radius: 20px;
    margin-bottom: 15px; /* Reduced from 20px */
}

.read-more {
    color: #ffffff;
    text-decoration: none;
    font-weight: 500;
    position: relative;
    transition: all 0.3s ease;
    padding-bottom: 2px;
}

.read-more:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 1px;
    background: #ffffff;
    transition: width 0.3s ease;
}

.read-more:hover:after {
    width: 100%;
}


.edit-btn, .delete-btn {
    padding: 8px 15px; /* Reduced from 10px 20px */
    margin: 0 8px 15px 20px; /* Reduced from 0 10px 20px 30px */
    font-size: 14px; /* Added smaller font size */
}

.edit-btn {
    background: #333333;
}

.edit-btn:hover {
    background:rgb(68, 68, 68);
}

.delete-btn {
    background: #3d3d3d;
}

.delete-btn:hover {
    background: #4a4a4a;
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
    animation-delay: calc(var(--index) * 0.1s);
}

@media (max-width: 768px) {
    .notification-container {
        padding: 20px 15px;
    }
    
    .notification-container h2 {
        font-size: 2rem;
    }
    
    .notification-form {
        padding: 25px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    button {
        width: 100%;
        margin-bottom: 10px;
    }
}

.success-message {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color:rgb(27, 193, 36);
    color: white;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(54, 221, 24, 0.3);
    display: none;
    animation: slideIn 0.5s ease-out;
    z-index: 1000;
    border-left: 4px solid #ffffff;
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
    background-color: rgba(0, 0, 0, 0.8);
    z-index: 1000;
    backdrop-filter: blur(5px);
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #1e1e1e;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
    text-align: center;
    min-width: 300px;
    border: 1px solid #333333;
    animation: modalAppear 0.3s ease;
}

@keyframes modalAppear {
    from {
        opacity: 0;
        transform: translate(-50%, -60%);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%);
    }
}

.modal-content h3 {
    margin-top: 0;
    font-size: 1.8rem;
    margin-bottom: 20px;
}

.modal-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
}

.modal-buttons button {
    padding: 12px 25px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    min-width: 120px;
}

.confirm-delete {
    background: #333333;
}

.confirm-delete:hover {
    background: #444444;
}

.cancel-delete {
    background: #262626;
}

.cancel-delete:hover {
    background: #333333;
}

.edit-form textarea {
    background: #262626;
    color: #f5f5f5;
    border: 1px solid #3d3d3d;
    border-radius: 8px;
    font-size: 16px;
    padding: 15px;
    width: 100%;
    transition: all 0.3s ease;
    box-sizing: border-box;
    resize: vertical;
    min-height: 120px;
    margin: 20px 0;
}

.edit-form select {
    background: #262626;
    color: #f5f5f5;
    border: 1px solid #3d3d3d;
    border-radius: 8px;
    padding: 12px 15px;
    width: 100%;
    margin-bottom: 20px;
    appearance: none;
    cursor: pointer;
    box-sizing: border-box;
    font-size: 15px;
}

.edit-form input[type="file"] {
    margin-bottom: 20px;
}

.edit-form button {
    margin-right: 10px;
}

/* Add subtle highlight effects */
::selection {
    background: rgba(255, 255, 255, 0.1);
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
