<?php
    require_once APPROOT . '/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Venues</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Venue Management Specific Styles */


/* Fixed Navbar Styles */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000; /* Ensures navbar stays on top of other content */
}

/* Add padding to body to prevent content from hiding behind navbar */
body {
  margin: 0;
  padding-top: 90px; /* Adjust this value to match your navbar height */
  background-color: rgb(0, 0, 0);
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

.input-note {
        display: block;
        font-size: 12px;
        color: #999;
        margin-top: 4px;
        font-style: italic;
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

.popup-message {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 1000;
        padding: 12px 20px;
        border-radius: 5px;
        color: white;
        display: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
        max-width: 350px;
    }
    
    .popup-message.success {
        background-color: rgb(11, 123, 11);
        border-left: 5px solid rgb(12, 80, 12);
    }
    
    .popup-message.error {
        background-color: rgb(149, 2, 2);
        border-left: 5px solid rgb(120, 0, 0);
    }
    
    .popup-message-text {
        display: inline-block;
        margin-right: 15px;
    }
    
    .popup-message-close {
        cursor: pointer;
        float: right;
        font-size: 18px;
        font-weight: bold;
    }
    
    .popup-message-close:hover {
        color: #ddd;
    }
    
    /* Animation for popup */
    @keyframes slideIn {
        from {
            right: -100px;
            opacity: 0;
        }
        to {
            right: 20px;
            opacity: 1;
        }
    }
    
    .popup-message.show {
        display: block;
        animation: slideIn 0.5s forwards;
    }

@media (max-width: 600px) {
  .form-group, .price-input {
    width: 100%;
    flex: none;
  }
}
    </style>
</head>
<body>
<div class="navbar">
        <?php include APPROOT . '/views/components/navbar.php'; ?>
    </div>
<div class="container">
    <br/><br/><br/>


    <h1>Venue Management</h1>
    
    
    
    <!-- Add New Venue Form -->
    <div class="form-section">
        <h2>Add New Venue</h2>
        <div class="form-row">
            <div class="form-group">
                <label for="venue-name">Name of the Venue</label>
                <input 
                    type="text" 
                    id="venue-name" 
                    placeholder="Enter venue name"
                >
                <small class="input-note">For nets, use format 'Net #' (e.g., Net A)</small>
            </div>
            <div class="form-group price-input">
                <label for="venue-price">Price per Hour (Rs.)</label>
                <input 
                    type="number" 
                    id="venue-price" 
                    placeholder="0"
                    min="0"
                    step="0.01"
                >
                <small class="input-note">Enter 0 if no fixed price</small>
            </div>
            <button id="add-venue-btn" style="margin-bottom: 24px;">Add Venue</button>
        </div>
    </div>
    
    <!-- Venues List -->
    <h2>Venues</h2>
    <table id="venues-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price per Hour (Rs.)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="venues-list">
            <!-- Venues will be added here dynamically -->
        </tbody>
    </table>
    <div id="popup-message" class="popup-message">
      <span class="popup-message-text"></span>
      <span class="popup-message-close">&times;</span>
  </div>
    
</div>

<script>
    // DOM Elements
    const venueNameInput = document.getElementById('venue-name');
    const venuePriceInput = document.getElementById('venue-price');
    const addVenueBtn = document.getElementById('add-venue-btn');
    const venuesList = document.getElementById('venues-list');
    
    // Add event listeners
    addVenueBtn.addEventListener('click', addVenue);
    
    // Load venues from database on page load
    document.addEventListener('DOMContentLoaded', loadVenues);
    
    function showPopupMessage(message, type = 'success') {
        const popup = document.getElementById('popup-message');
        const messageText = popup.querySelector('.popup-message-text');
        
        // Set message and type
        messageText.textContent = message;
        popup.className = 'popup-message ' + type;
        popup.classList.add('show');
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            popup.classList.remove('show');
        }, 5000);
    }
    
    // Event listener for close button
    document.querySelector('.popup-message-close').addEventListener('click', () => {
        document.getElementById('popup-message').classList.remove('show');
    });

    // Functions
    async function loadVenues() {
        try {
            const response = await fetch('<?php echo URLROOT; ?>/VenueManagement/getAll');
            const data = await response.json();
            
            if (data.status === 'success') {
                renderVenues(data.venues);
            } else {
                console.error('Error loading venues:', data.message);
            }
        } catch (error) {
            console.error('Error fetching venues:', error);
        }
    }
    
    async function addVenue() {
        const name = venueNameInput.value.trim();
        const price = parseFloat(venuePriceInput.value);
        
        if (!name) {
            showPopupMessage('Please enter a venue name', 'error');
            return;
        }
        
        if (isNaN(price) || price < 0) {
            showPopupMessage('Price must be zero or a positive number', 'error');
            return;
        }
        
        try {
            const response = await fetch('<?php echo URLROOT; ?>/VenueManagement/addAjax', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    price: price
                })
            });
            
            const data = await response.json();
            
            if (data.status === 'success') {
                // Clear form
                venueNameInput.value = '';
                venuePriceInput.value = '';
                
                // Update UI
                renderVenues(data.venues);
                
                // Show success message
                showPopupMessage('Venue added successfully');
            } else {
                // Show error message
                showPopupMessage(data.message || 'Error adding venue', 'error');
            }
        } catch (error) {
            console.error('Error in venue submission:', error);
            showPopupMessage('Failed to add venue', 'error');
        }
    }
    
    async function deleteVenue(id) {
        try {
            const response = await fetch(`<?php echo URLROOT; ?>/VenueManagement/deleteAjax/${id}`, {
                method: 'POST'
            });
            
            const data = await response.json();
            
            if (data.status === 'success') {
                renderVenues(data.venues);
                showPopupMessage('Venue deleted successfully');
            } else {
                showPopupMessage(data.message || 'Error deleting venue', 'error');
            }
        } catch (error) {
            console.error('Error in delete request:', error);
            showPopupMessage('Failed to delete venue', 'error');
        }
    }

    
    function renderVenues(venues) {
        // Clear current list
        venuesList.innerHTML = '';
        
        if (!venues || venues.length === 0) {
            venuesList.innerHTML = `
                <tr>
                    <td colspan="3" class="empty-message">No venues added yet</td>
                </tr>
            `;
            return;
        }
        
        // Add all venues
        venues.forEach(venue => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${venue.name}</td>
                <td>Rs. ${parseFloat(venue.price).toFixed(2)}</td>
                <td>
                    <button class="delete-btn" data-id="${venue.id}">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;
            venuesList.appendChild(row);
        });
        
        // Add event listeners to delete buttons
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = Number(e.target.getAttribute('data-id'));
                deleteVenue(id);
            });
        });
    }
    
    
</script>

    
</body>
</html>