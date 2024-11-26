<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>teamRegistration page</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/guest/tournaments/teamRegistration.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css"> <!-- Link to external CSS -->
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/homecard.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<script>
        localStorage.setItem('userRole', 'guest');
 </script>

<script>
    document.getElementById('Tournament').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        document.getElementById('TournamentName').value = selectedOption.text;
    });
</script>

<style> 
    .error-message {
    color: red;
    font-weight: bold;
    margin-bottom: 10px;
    padding: 1px;
    background-color: black;
    height: 1vh;
    
    border-radius: 5px;
}
</style>
</div>
    
    <div class="booking-form-container">
        <div class="box">
            <div class="rectangle">
                <form class="team-registration-form" action="<?php echo URLROOT;?>/Team/register" method="POST">
                <div class="form-group">
    <label for="Tournament">Tournament</label>
    <select id="Tournament" name="Tournament" required>
        <option value="" disabled selected>Select Tournament</option>
        <option value="102">Winter Tournament</option>
        <option value="101">Summer Championship</option>
        <option value="104">Summer Champ</option>
        <option value="103">Winter Champ</option>
    </select>
    <!-- Hidden input to store the tournament name -->
    <input type="hidden" id="TournamentName" name="TournamentName" />
</div>


                    <div class="form-group">
                        <label for="Team_name" >Team name</label>
                        <input type="text" id="Team_name" name="Team_name" placeholder="Team name" required>
                    </div>

                    <div class="form-group">
                        <label for="Category" >Category</label>
                        <input type="text" id="Category" name="Category" placeholder="Category" required>
                    </div>

                    <div class="form-group">
                        <label for="No_of_Players" >No of Players</label>
                        <input type="text" id="No_of_Players" name="No_of_Players" placeholder="No of Players" required>
                    </div>

                    <div class="form-group">
                        <label for="Captain_Name" >Captain Name</label>
                        <input type="text" id="Captain_Name" name="Captain_Name" placeholder="Captain Name" required>
                    </div>

                    <div class="form-group">
                        <label for="Manager_Name" >Manager Name</label>
                        <input type="text" id="Manager_Name" name="Manager_Name" placeholder="Manager Name" required>
                    </div>

                    <div class="form-group">
                        <label for="Manager_Contact_No" >Manager Contact No</label>
                        <input type="text" id="Manager_Contact_No" name="Manager_Contact_No" placeholder="Manager Contact No" required>

                    </div>
                    <div class="error-message">
    <p><?php echo isset($data['contact_err']) ? $data['contact_err'] : ''; ?></p>
</div>

                    <div class="form-group">
                        <label for="Manager_Email" >Manager Email</label>
                        <input type="email" id="Manager_Email" name="Manager_Email" placeholder="Manager Email" required>
             </div>

                    <button type="submit" class="form-submitbutton">Submit</button>
                </form>
            </div>
            <div class="slider">
                <div class="slides">
                    <div class="slide">
                        <img src="/GPA-FrontEnd/public/images/tournament/WhatsApp Image 2024-08-05 at 00.32.16_95d64f5d.jpg" alt="Slide 1">
                    </div>
                    <div class="slide">
                        <img src="/GPA-FrontEnd/public/images/tournament/WhatsApp Image 2024-08-05 at 00.32.16_bb5262f0.jpg" alt="Slide 2">
                    </div>
                    <div class="slide">
                        <img src="/GPA-FrontEnd/public/images/tournament/WhatsApp Image 2024-08-05 at 00.32.16_eb301f2b.jpg" alt="Slide 3">
                    </div>
                </div>
                <button class="prev" onclick="changeSlide(-1)">&#10094;</button>
                <button class="next" onclick="changeSlide(1)">&#10095;</button>
            </div>
        </div>
    </div>

    <script src="/GPA-FrontEnd/public/js/guest/tournaments/teamRegistration.js"></script>
</body>

</html>
