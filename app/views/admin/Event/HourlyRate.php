<?php
    require_once APPROOT . '/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>

<style>
        /* Venue Management Specific Styles */


body {
  margin: 0;
  padding: 20px;
  background-color:rgb(0, 0, 0);

}

.container {
  max-width: 800px;
  margin: 0 auto;
  background-color: transparent;
  color: white;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  padding: 20px;
}

h1 {
    text-align: center;
    color: rgb(210, 210, 210);
    margin-top: 30px;
    margin-bottom: 24px;
    font-weight: 500;
    font-size: 24px;
    position: relative;
    padding-bottom: 10px;
}

h1::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 35%;
    right: 35%;
    height: 1px;
    background-color:rgb(177, 18, 0);
}

.form-section {
  background-color:rgb(24, 24, 24);
  padding: 16px;
  border-radius: 6px;
  margin-bottom: 24px;
}

h2 {
    color:rgb(183, 183, 183);
  margin-top: 0;
  margin-bottom: 16px;
  font-weight: 450;
  font-size: 18px;
}

.form-row {
  display: flex;
  flex-wrap: wrap;
  gap: 50px;
  align-items: flex-end;
}

.form-group {
  flex: 1;
  min-width: 200px;
}

.price-input {
  width: 120px;
  flex: 0 0 auto;
}

label {
  display: block;
  font-size: 14px;
  color: #fff;
  margin-bottom: 4px;
}

input {
  width: 100%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  background-color: transparent;
  color:rgb(233, 232, 232);
}

input:focus {
  outline: none;
  border-color:rgb(216, 0, 0);
  box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.2);
  color:rgb(233, 232, 232);
}

button {
  background-color:rgb(98, 98, 98);
  color: white;
  border: none;
  border-radius: 4px;
  padding: 8px 16px;
  cursor: pointer;
  font-size: 14px;
  transition: background-color 0.2s;
}

button:hover {
  background-color:rgb(98, 98, 98);
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 24px;
}

th, td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #606060;
}

th {
  background-color:rgb(39, 39, 39);
  font-weight: bold;
  color: #fff;
}

th:last-child, td:last-child {
  text-align: center;
  width: 80px;
}

td:nth-child(2) {
  text-align: right;
}

tr:hover {
  background-color:rgb(19, 19, 19);
}

.delete-btn {
  background-color:rgb(167, 2, 2);
  color:rgb(246, 246, 246);
  padding: 4px 6px;
}

.delete-btn:hover {
  background-color: rgb(203, 22, 2);
}

.empty-message {
  text-align: center;
  color: #999;
  padding: 16px;
}



/* Flash messages */
.alert {
  padding: 10px 15px;
  margin-bottom: 20px;
  border-radius: 4px;
}

.alert-success, .alert-danger {
  background-color:rgb(62, 62, 62);
  color: #155724;
  border: 1px solid #c3e6cb;
}



@media (max-width: 600px) {
  .form-group, .price-input {
    width: 100%;
    flex: none;
  }
}

    /* Add these styles to your existing CSS */

    
    /* Animation for the alert */
    @keyframes fadeInOut {
        0% { opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { opacity: 0; }
    }
    
    #rate-update-message {
        animation: fadeInOut 5s forwards;
    }

     /* Toast notification styles */
     .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateX(110%);
        transition: transform 0.3s ease-in-out;
        max-width: 300px;
    }
    
    .toast-notification.show {
        transform: translateX(0);
    }
    
    .toast-success {
        background-color: #28a745;
    }
    
    .toast-error {
        background-color: #dc3545;
    }
    
    .toast-notification .toast-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        width: 100%;
        background-color: rgba(255, 255, 255, 0.7);
        animation: toast-progress 3s linear forwards;
    }
    
    @keyframes toast-progress {
        0% { width: 100%; }
        100% { width: 0%; }
    }
</style>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hourly Rates</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Styles remain the same */
    </style>
</head>
<body>
<div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
<div class="container">

    <h1>Hourly Rate For An Outdoor Ground</h1>
    


        <!-- Add a new div for dynamic messages -->
        <div id="rate-update-message" class="alert" style="display: none;"></div>
    
    <!-- Add New Hourly Rate Form -->
    
    <div class="form-section">
    <h2>Add New Price Rate</h2>
    <form id="hourly-rate-form">
        <div class="form-row">
            <div class="form-group">
                <label for="venue-price-day">Price per Hour for(8.00 a.m - 6.00 p.m) (Rs.)</label>
                <input 
                    type="number" 
                    id="venue-price-day" 
                    name="day_rate"
                    placeholder="0"
                    min="0"
                    step="0.01"
                    required
                >
            </div>
            <div class="form-group">
                <label for="venue-price-night">Price per Hour for(6.00 p.m - 10.00 p.m) (Rs.)</label>
                <input 
                    type="number" 
                    id="venue-price-night" 
                    name="night_rate"
                    placeholder="0"
                    min="0"
                    step="0.01"
                    required
                >
            </div>
            <button type="submit" id="add-venue-btn">Update Rates</button>

        </div>
    </form>
</div>
  
    <!-- Hourly Rates List -->
    <h2>Hourly Rates</h2>
    <table id="hourly-rates-table">
        <thead>
            <tr>
                <th>Hourly Rate</th>
                <th>Price per Hour (Rs.)</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="hourly-rates-list">
            <?php if(isset($data['hourlyRates']) && !empty($data['hourlyRates'])) : ?>
                <?php foreach($data['hourlyRates'] as $rate) : ?>
                    <tr>
                        <td><?php echo $rate->rate_name; ?></td>
                        <td><?php echo number_format($rate->price_per_hour, 2); ?></td>
                        <td>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="3" class="empty-message">No hourly rates found. Add one above.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hourlyRateForm = document.getElementById('hourly-rate-form');
    const toastNotification = document.getElementById('toast-notification');
    const toastMessage = document.getElementById('toast-message');
    
    // Function to show toast notification
    function showToast(message, isSuccess) {
        toastMessage.textContent = message;
        toastNotification.className = isSuccess 
            ? 'toast-notification toast-success' 
            : 'toast-notification toast-error';
        
        // Show the toast
        setTimeout(() => {
            toastNotification.classList.add('show');
        }, 100);
        
        // Hide the toast after 3 seconds
        setTimeout(() => {
            toastNotification.classList.remove('show');
        }, 3000);
    }
    
    hourlyRateForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const normalRate = document.getElementById('venue-price-day').value;
        const executiveRate = document.getElementById('venue-price-night').value;
        
        if (!normalRate || !executiveRate) {
            showToast('Please enter both rates', false);
            return;
        }
        
        // Create form data
        const formData = new FormData();
        formData.append('normal_rate', normalRate);
        formData.append('executive_rate', executiveRate);
        
        // Send AJAX request
        fetch('/GPA-FrontEnd/Pages/updateHourlyRates', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                showToast('Hourly rates updated successfully!', true);
                
                // Refresh the page after 3 seconds
                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            } else {
                showToast('Error: ' + (data.message || 'Failed to update rates'), false);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred while updating the rates', false);
        });
    });
});
</script>

<div id="toast-notification" class="toast-notification">
    <div id="toast-message"></div>
    <div class="toast-progress"></div>
</div>

</body>
</html>
