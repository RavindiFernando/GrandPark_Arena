<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['General-Player','Academy-Player'])
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coaches</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/general-player/sessions/coachesList.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <!-- <script>
        localStorage.setItem('userRole', 'general-player');
    </script> -->
    

    <header class="header-background">
        <img src="/GPA-FrontEnd/public/images/coaches.jpg" alt="Background Image">
        <div class="header-text">
            <h2>COACHES</h2>
            <!-- <p>The Club Cricket Academy have an unrivalled team of dynamic, experienced coaches with a huge amount of relevant and current coaching experience in the game.</p> -->
        </div>
    </header>
    <div class="filter-section">
    <label for="coach-search" style="font-size: 17px; color:rgba(204, 204, 204, 0.7);">Coach:</label>
        <div class="filter-coach">
        
        <input type="text" id="coach-search" name="coach-search" placeholder="Search by Coach Name">
        </div>
        <div class="filter-speciality">
            <div class="filter-speciality">
                <label for="speciality-filter" style="font-size: 17px; color:rgba(204, 204, 204, 0.7);">Speciality:</label>

                <label class="custom-checkbox">
                    <input type="checkbox" name="speciality-filter" value="Batting"> Batting
                </label>
                <label class="custom-checkbox">
                    <input type="checkbox" name="speciality-filter" value="Bowling"> Bowling
                </label>
                <label class="custom-checkbox">
                    <input type="checkbox" name="speciality-filter" value="Wicket Keeping"> Wicket Keeping
                </label>
                <label class="custom-checkbox">
                    <input type="checkbox" name="speciality-filter" value="Fielding"> Fielding
                </label>
            </div>
            
        </div>
            
            <!-- <div class="filter-dropdown">
                <select name="payment-filter" id="payment-filter">
                    <label for="payment-filter">Payment Status</label>
                    <option value="" disabled selected>Payment Status</option>
                    <option value="" disabled selected>Paid</option>
                    <option value="" disabled selected>Unpaid</option>
                    <option value="" disabled selected>Partially Paid</option>
                </select>
            </div> -->
            <button class="clear-all" id="clear-filters">Clear All</button>
        </div>
    <div id="coaches-container" class="coaches-container">
        <?php if(!empty($data['coaches'])): ?>
            <?php foreach($data['coaches'] as $coach): ?>
                <div class="card">
                    <div class="card-header">
                        <h2><?php echo htmlspecialchars($coach->name); ?></h2>
                    </div>
                    <div class="card-body">
                        <div class="image-section">
                            <img src="<?php echo htmlspecialchars($coach->image); ?>" alt="Coach Image">
                            <p class="section"><?php echo htmlspecialchars($coach->description); ?></p>
                        </div>
                        <div class="details-section">
                            <h3>Coaching Specialities:</h3>
                            <p><?php echo htmlspecialchars($coach->specialties); ?></p>
                            <h3>Coaching Credentials:</h3>
                            <ul>
                                <?php foreach(explode(',', $coach->credentials) as $credential): ?>
                                    <li><?php echo htmlspecialchars(trim($credential)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="charges">
                                <p>Charges per hour:</p>
                                <p class="charging">Rs. <?php echo number_format($coach->chargePerHour, 2); ?></p>
                            </div>
                            <div class="button-container">
                                <div class="button-data" data-text="Book Now" data-variant="primary" data-link="/GPA-FrontEnd/privateCoaching"></div>
                                <!-- <div class="button-data" data-text="Enquire Now" data-variant="primary" ></div> -->
                            </div>
                        </div>
                    </div>
<!--                     <div class="card-footer">
                        <a href="#">View Reviews</a>
                    </div> -->
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No coaches available.</p>
        <?php endif; ?>
    </div>

    <script src="/GPA-FrontEnd/public/js/components/buttons.js?v=<?php echo time(); ?>" defer></script>
    <script>
        console.log('Script is running');
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Document loaded');
            initializeButtons();
        });
    </script>        
    <!-- Add this script to handle fetching the data -->
    <script src="../../../../public/js/general-player/sessions/coachesList.js?v=<?php echo time(); ?>"></script>
    
</body>

</html>