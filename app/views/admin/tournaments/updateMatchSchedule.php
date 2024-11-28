<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>updateMatchSchedule page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/admin/tournaments/updateMatchSchedule.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time(); ?>"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time(); ?>">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'admin');
    </script> -->
</div> 


    <div class="booking-form-container">
        <div class="box">
            <div class="rectangle">
                <form class="team-registration-form">
                    <div class="form-group">
                        <label for="Tournament_name">Tournament Name</label>
                        <input type="text" id="Tournament_name" name="Tournament_name" placeholder="Tournament Name">
                    </div>
    
                    <div class="form-group">
                        <label for="Category">Category</label>
                        <input type="text" id="Category" name="Category" placeholder="Category">
                    </div>
    
                    <div class="form-group">
                        <label for="No_of_Teams">No of Teams</label>
                        <input type="text" id="No_of_Teams" name="No_of_Teams" placeholder="No of Teams">
                    </div>
    
                    <div class="form-group">
                        <label for="Date">Date</label>
                        <input type="text" id="Date" name="Date" placeholder="Date">
                    </div>
    
                    <div class="form-group">
                        <label for="Time">Time</label>
                        <input type="text" id="Time" name="Time" placeholder="Time">
                    </div>
    
                    <!-- Edit Button -->
                    <button type="button" class="edit-button">Edit</button>
    
                    <!-- Submit Button -->
                    <button type="submit" class="form-submitbutton">Update Match Schedule</button>
                </form>
            </div>
        </div>
    </div>   
</body>

</html>

