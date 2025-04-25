<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Allocation by Categories</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/coach-allocation.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    
    <div class="main-container">
        <div class="page-header">
            <h1>Coach Allocation by Categories</h1>
            <p>Allocate coaches to different age categories</p>
        </div>
        
        <div class="allocation-container">
            <div class="allocation-form">
                <h2>Add New Allocation</h2>
                <form id="allocation-form">
                    <div class="form-group">
                        <label for="category">Age Category:</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <?php foreach($data['categories'] as $category): ?>
                                <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="coachId">Coach:</label>
                        <select id="coachId" name="coachId" required>
                            <option value="">Select Coach</option>
                            <?php foreach($data['coaches'] as $coach): ?>
                                <option value="<?php echo $coach->coachId; ?>"><?php echo $coach->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Allocate Coach</button>
                </form>
            </div>
            
            <div class="allocation-list">
                <h2>Current Allocations</h2>
                
                <?php foreach($data['categories'] as $category): ?>
                    <div class="category-section">
                        <h3><?php echo $category; ?></h3>
                        <div class="coach-list" id="coach-list-<?php echo str_replace(' ', '-', strtolower($category)); ?>">
                            <?php if(!empty($data['allocationsByCategory'][$category])): ?>
                                <?php foreach($data['allocationsByCategory'][$category] as $allocation): ?>
                                    <div class="coach-card" data-coach-id="<?php echo $allocation->coachId; ?>">
                                        <div class="coach-info">
                                            <h4><?php echo $allocation->coachName; ?></h4>
                                        </div>
                                        <button class="remove-btn" data-category="<?php echo $category; ?>" data-coach-id="<?php echo $allocation->coachId; ?>">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="no-coaches">No coaches allocated to this category yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div id="notification" class="notification">
            <span id="notification-message"></span>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allocationForm = document.getElementById('allocation-form');
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notification-message');
            
            // Function to show notification
            function showNotification(message, isSuccess) {
                notificationMessage.textContent = message;
                notification.className = isSuccess ? 'notification success' : 'notification error';
                notification.style.display = 'block';
                
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            }
            
            // Handle form submission
            allocationForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const category = document.getElementById('category').value;
                const coachId = document.getElementById('coachId').value;
                
                if (!category || !coachId) {
                    showNotification('Please fill in all fields', false);
                    return;
                }
                
                const formData = new FormData();
                formData.append('category', category);
                formData.append('coachId', coachId);
                
                fetch('/GPA-FrontEnd/coachAllocation/add', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, true);
                        
                        // Update the UI
                        const categoryId = category.replace(/\s+/g, '-').toLowerCase();
                        const coachList = document.getElementById(`coach-list-${categoryId}`);
                        
                        // Remove "no coaches" message if it exists
                        const noCoachesMsg = coachList.querySelector('.no-coaches');
                        if (noCoachesMsg) {
                            noCoachesMsg.remove();
                        }
                        
                        // Add the new coach card
                        const coachCard = document.createElement('div');
                        coachCard.className = 'coach-card';
                        coachCard.dataset.coachId = coachId;
                        
                        coachCard.innerHTML = `
                            <div class="coach-info">
                                <h4>${data.coach.name}</h4>
                            </div>
                            <button class="remove-btn" data-category="${category}" data-coach-id="${coachId}">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        
                        coachList.appendChild(coachCard);
                        
                        // Reset the form
                        allocationForm.reset();
                        
                        // Add event listener to the new remove button
                        const removeBtn = coachCard.querySelector('.remove-btn');
                        removeBtn.addEventListener('click', handleRemoveAllocation);
                    } else {
                        showNotification(data.message, false);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('An error occurred. Please try again.', false);
                });
            });
            
            // Handle remove allocation
            function handleRemoveAllocation() {
                const category = this.dataset.category;
                const coachId = this.dataset.coachId;
                const coachCard = this.closest('.coach-card');
                
                if (!confirm('Are you sure you want to remove this coach from this category?')) {
                    return;
                }
                
                const formData = new FormData();
                formData.append('category', category);
                formData.append('coachId', coachId);
                
                fetch('/GPA-FrontEnd/coachAllocation/remove', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, true);
                        
                        // Remove the coach card from UI
                        coachCard.remove();
                        
                        // Check if there are no more coaches in this category
                        const categoryId = category.replace(/\s+/g, '-').toLowerCase();
                        const coachList = document.getElementById(`coach-list-${categoryId}`);
                        
                        if (coachList.children.length === 0) {
                            const noCoachesMsg = document.createElement('p');
                            noCoachesMsg.className = 'no-coaches';
                            noCoachesMsg.textContent = 'No coaches allocated to this category yet.';
                            coachList.appendChild(noCoachesMsg);
                        }
                    } else {
                        showNotification(data.message, false);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('An error occurred. Please try again.', false);
                });
            }
            
            // Add event listeners to all remove buttons
            document.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', handleRemoveAllocation);
            });
        });
    </script>
</body>
</html>
