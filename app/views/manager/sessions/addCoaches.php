<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Coach</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #000;
            color: white;
            padding: 20px;
  
        }

        .form-container {
            width: 400px;
            max-width: 600px;
            margin-top: 100px;
            margin: auto;
            padding: 30px;
            background-color: transparent;
            border-radius: 10px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid rgb(144, 0, 0);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color:rgb(68, 68, 68);
            margin: 15% auto;
            padding: 20px;
            justify-content: center;
            border-radius: 8px;
            width: 80%;
            max-width: 500px;
            color: white;
        }

        .modal-footer {
            text-align: center;
            margin-top: 20px;
        }

        .modal-close {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .form-group input,
        .form-group textarea {
            width: 95%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color:rgb(39, 39, 39);
            color: white;
        }

        .form-group input[type="file"] {
            padding: 5px;
        }

        .form-buttons {
            display: flex;
            justify-content: center;
        }

        .form-buttons button {
            background-color: #555;
            font-weight: 600;
            font-size: 16px;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px;
            transition: 0.3s;
        }

        .form-buttons button:hover {
            background-color: #777;
        }

        .coach-list {
            max-width: 1000px;
            margin: 30px auto;
        }

        .coach-list h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .coach-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .coach-card {
            background-color: #1c1c1c;
            padding: 20px;
            border-radius: 10px;
            width: 220px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
        }

        .coach-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 2px solid #555;
        }

        .coach-card h4 {
            margin: 10px 0 5px;
        }

        .coach-card p {
            font-size: 0.9em;
            color: #ccc;
        }

    
    
    .form-invalid {
        color: #ff4040;
        font-size: 14px;
        display: block;
        margin-top: 5px;
        margin-bottom: 10px;
        padding-left: 5px;
    }

    

    .form-group {
        position: relative;
    }

    .form-group input.error,
    .form-group textarea.error {
        border: 1px solid #ff4040;
    }

    .spinner {
        margin: 20px auto;
        width: 70px;
        text-align: center;
    }

    .spinner > div {
        width: 18px;
        height: 18px;
        background-color: #fff;
        border-radius: 100%;
        display: inline-block;
        animation: sk-bouncedelay 1.4s infinite ease-in-out both;
    }

    .spinner .bounce1 {
        animation-delay: -0.32s;
    }

    .spinner .bounce2 {
        animation-delay: -0.16s;
    }

    @keyframes sk-bouncedelay {
        0%, 80%, 100% { 
            transform: scale(0);
        } 
        40% { 
            transform: scale(1.0);
        }
    }
    </style>
</head>

<body>

    <?php include APPROOT . '/views/components/navbar.php'; ?>
 
<div class="form-container">
    <h2>Add a New Coach</h2>
    <!-- <?php if (isset($data['debugInfo']) && !empty($data['debugInfo'])): ?>
        <div style="background-color: #333; color: #fff; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <h3>Debug Information:</h3>
            <pre><?php echo htmlspecialchars($data['debugInfo']); ?></pre>
        </div>
    <?php endif; ?> -->
    <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>

    <form action="<?php echo URLROOT; ?>/users/addCoach" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo isset($data['name']) ? htmlspecialchars($data['name']) : ''; ?>" maxlength="100" required>
            
        </div>
        <span class="form-invalid"><?php echo isset($data['name_err']) ?  $data['name_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="specialties">Specialties</label>
            <textarea id="specialties" name="specialties" rows="2" required><?php 
        echo isset($data['specialties']) ? htmlspecialchars($data['specialties']) : ''; 
    ?></textarea>
        </div>
        <span class="form-invalid"><?php echo isset($data['specialties_err']) ?  $data['specialties_err'] : ''; ?> </span>
        
        <div class="form-group">
            <label for="credentials">Credentials</label>
            <textarea id="credentials" name="credentials" rows="3"  required><?php 
                echo isset($data['credentials']) ? htmlspecialchars($data['credentials']) : ''; 
            ?></textarea>
        </div>
        <span class="form-invalid"><?php echo isset($data['credentials_err']) ?  $data['credentials_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="chargePerHour">Charge per Hour (Rs.)</label>
            <input type="number" id="chargePerHour" name="chargePerHour" step="0.01" value="<?php echo isset($data['chargePerHour']) ? htmlspecialchars($data['chargePerHour']) : ''; ?>"required>
        </div>
        <span class="form-invalid"><?php echo isset($data['chargePerHour_err']) ?  $data['chargePerHour_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"  required><?php 
        echo isset($data['description']) ? htmlspecialchars($data['description']) : ''; 
    ?></textarea>
        </div>
        <span class="form-invalid"><?php echo isset($data['description_err']) ?  $data['description_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="contactNumber">Contact Number</label>
            <input type="text" id="contactNumber" name="contactNumber" value="<?php echo isset($data['contactNumber']) ? htmlspecialchars($data['contactNumber']) : ''; ?>" maxlength="10" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['contactNumber_err']) ?  $data['contactNumber_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo isset($data['email']) ? htmlspecialchars($data['email']) : ''; ?>" maxlength="100" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['email_err']) ?  $data['email_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['password_err']) ?  $data['password_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="password_confirm">Confirm Password</label>
            <input type="password" id="password_confirm" name="password_confirm" maxlength="100" required>
        </div>
        <span class="form-invalid"><?php echo isset($data['confirmPassword_err']) ?  $data['confirmPassword_err'] : ''; ?> </span>

        <div class="form-group">
            <label for="image">Profile Image</label>
            <input type="file" id="image" name="image" accept="image/*" value="<?php echo isset($data['image']) ? htmlspecialchars($data['image']) : ''; ?>" maxlength="255" required>
        </div>

        <div class="form-buttons">
            <button type="submit">Add Coach</button>
        </div>
    </form>
</div>


<div id="feedbackModal" class="modal">
    <div class="modal-content">
        <!-- Feedback modal content -->
        <div id="feedbackContent">
            <h4 id="modalTitle"></h4>
            <p id="modalMessage"></p>
            <div class="modal-footer">
                <button class="modal-close" onclick="closeModal()">OK</button>
            </div>
        </div>
        
        <!-- Processing modal content -->
        <div id="processingContent" style="display: none; text-align: center;">
            <h4>Processing</h4>
            <div class="spinner">
                <div class="bounce1"></div>
                <div class="bounce2"></div>
                <div class="bounce3"></div>
            </div>
            <p>Please wait while we create the coach account...</p>
        </div>
    </div>
</div>


    
    <script>
        document.addEventListener('DOMContentLoaded', function() {

           // Add event listeners to all form inputs to clear their respective errors when changed
    const formInputs = document.querySelectorAll('form input, form textarea, form select');
    
    formInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            // Find the corresponding error span for this input
            const errorSpan = this.closest('.form-group').nextElementSibling;
            
            if (errorSpan && errorSpan.classList.contains('form-invalid')) {
                // Clear the error text
                errorSpan.textContent = '';
                
                // If this was the email field and the modal is showing an email error, hide it
                if (this.id === 'email' && 
                    document.getElementById('modalTitle').textContent === 'Email Error' ||
                    document.getElementById('modalTitle').textContent === 'Email Already Exists') {
                    document.getElementById('feedbackModal').style.display = 'none';
                }
            }
        });
    });

    // Define a single function to check for errors
    function checkForErrors() {
        const errorElements = document.querySelectorAll('.form-invalid');
        let hasErrors = false;
        
        // Check if any error spans have content
        errorElements.forEach(function(element) {
            if (element.textContent.trim() !== '') {
                hasErrors = true;
                
                // Check specifically for email error
                const prevElement = element.previousElementSibling;
                if (prevElement && prevElement.querySelector('#email')) {
                    // This is an email error - show popup
                    setTimeout(function() {
                        showFeedbackModal('Email Error', element.textContent.trim());
                    }, 100);
                }
            }
        });
        
        // If there are any errors, hide the processing modal
        if (hasErrors) {
            document.getElementById('feedbackModal').style.display = 'none';
        }
        
        return hasErrors;
    }
    
    // Run error check on page load
    checkForErrors();
    
    // Set up form submission handling
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Check for validation errors
            if (!form.checkValidity() || checkForErrors()) {
                e.preventDefault();
            } else {
                showProcessingModal();
            }
        });
    }
    
    // Show modal if feedback exists
    <?php if (isset($data['feedback'])) : ?>
        showFeedbackModal(
            "<?php echo htmlspecialchars($data['feedback']['title']); ?>",
            "<?php echo htmlspecialchars($data['feedback']['message']); ?>"
        );
    <?php endif; ?>
});

// Define feedback modal functions
function showFeedbackModal(title, message) {
    document.getElementById('processingContent').style.display = 'none';
    document.getElementById('feedbackContent').style.display = 'block';
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('feedbackModal').style.display = 'block';
}

// Function to show processing modal
function showProcessingModal() {
    document.getElementById('feedbackContent').style.display = 'none';
    document.getElementById('processingContent').style.display = 'block';
    document.getElementById('feedbackModal').style.display = 'block';
}

// Function to close modal
function closeModal() {
    document.getElementById('feedbackModal').style.display = 'none';
    // Redirect if it was a success message
    if (document.getElementById('modalTitle').textContent === 'Success') {
        window.location.href = '<?php echo URLROOT; ?>/users/addCoach';
    }
}

// Close modal when clicking outside (but not for processing)
window.onclick = function(event) {
    if (event.target == document.getElementById('feedbackModal')) {
        // Only close if not in processing state
        if (document.getElementById('processingContent').style.display === 'none') {
            closeModal();
        }
    }
}

// Add this at the very end
// Force check for email errors specifically
window.addEventListener('load', function() {
    const emailErrElement = document.querySelector('input[id="email"]')
                            ?.closest('.form-group')
                            ?.nextElementSibling;
    
    if (emailErrElement && 
        emailErrElement.classList.contains('form-invalid') && 
        emailErrElement.textContent.trim() !== '') {
        // Hide any processing modal
        document.getElementById('feedbackModal').style.display = 'none';
        
        // Show email error in modal
        setTimeout(function() {
            showFeedbackModal('Email Already Exists', emailErrElement.textContent.trim());
        }, 300);
    }
});
    </script>
</div>
</body>

</html>