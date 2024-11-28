<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Admin'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Tournament and Match Info</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/admin/tournaments/updateTournamentAndMatchInfo.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css"> 
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<div class="navbar">
<?php include APPROOT . '/views/components/navbar.php'; ?>
<!--     <script>
        localStorage.setItem('userRole', 'admin');
    </script> -->
</div> 

    <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <script>
        const homeBannerItems = [
            { text: "Admin Portal<br/> Update Tournament & Match Info", src: "/GPA-FrontEnd/public/images/tournament/MSC_Cricket_003.jpg", type: "image" },
            { text: "Admin Portal<br/> Update Tournament & Match Info", src: "/GPA-FrontEnd/public/images/tournament/poonaclubltd-slider-img-3.jpg", type: "image" }
        ];
        const bannerElement = createBanner(homeBannerItems, false);
        document.getElementById('banner-section').appendChild(bannerElement);
    </script>

    <div class="tournament-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming Tournaments</button>
        </div>
        <div class="tournament-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Tournament name</div>
                <div class="table-cell head">Category</div>
                <div class="table-cell head">Update</div>
            </div>

            <!-- Table rows will be populated dynamically here -->
        </div>
    </div>

    <script>
        // Function to fetch data (simulate with a JSON file for now)
        async function fetchTournamentData() {
            try {
                const response = await fetch('updateTournamentAndMatchInfo.json');  // Fetching JSON data
                const tournaments = await response.json();

                // Clear existing rows
                const tournamentSection = document.getElementById('upcoming-section');
                tournamentSection.innerHTML = `
                    <div class="table-row">
                        <div class="table-cell head">Date</div>
                        <div class="table-cell head">Tournament name</div>
                        <div class="table-cell head">Category</div>
                        <div class="table-cell head">Update</div>
                    </div>
                `;

                // Loop through the data and add rows
                tournaments.forEach((tournament) => {
                    const row = document.createElement('div');
                    row.classList.add('table-row');
                    row.innerHTML = `
                        <div class="table-cell">${tournament.date}</div>
                        <div class="table-cell name">${tournament.name}</div>
                        <div class="table-cell">${tournament.category}</div>
                        <div class="table-cell">
                            <button class="update-button">Update</button>
                        </div>
                    `;
                    tournamentSection.appendChild(row);
                });

            } catch (error) {
                console.error('Error fetching the tournament data:', error);
            }
        }

        // Call the function on page load to populate the table
        window.onload = fetchTournamentData;
    </script>

</body>
</html>
