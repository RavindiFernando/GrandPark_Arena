<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>updateTournamentAndMatchInfo page</title>
    <link rel="stylesheet" href="../../../../public/css/admin/tournaments/updateTournamentAndMatchInfo.css">
    <link rel="stylesheet" href="../../../../public/css/components/banner.css"> 
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
<?php include '../../components/navbar.php'; ?>     
    <script>
        localStorage.setItem('userRole', 'admin'); 
    </script>

    <div id="banner-section"></div>
        <script src="../../../../public/js/components/banner.js"></script><!-- Link to external JavaScript -->
    <script>
        // Example usage
        const homeBannerItems = [
            { text: "Admin Portal<br/> Update Tournament & Match Info", src: "../../../../public/images/tournament/MSC_Cricket_003.jpg", type: "image" },
            { text: "Admin Portal<br/> Update Tournament & Match Info", src: "../../../../public/images/tournament/poonaclubltd-slider-img-3.jpg", type: "image" }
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

            <!-- Example of the table rows -->
            <div class="table-row">
                <div class="table-cell">26/07 (Mon)</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell">U15</div>
                <div class="table-cell">
                    <button class="update-button">Update</button>
                </div>
            </div>

            <div class="table-row">
                <div class="table-cell">26/07 (Mon)</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell">U15</div>
                <div class="table-cell">
                    <button class="update-button">Update</button>
                </div>
            </div>

            <div class="table-row">
                <div class="table-cell">26/07 (Mon)</div>
                <div class="table-cell name">GPA Super 8's</div>
                <div class="table-cell">U15</div>
                <div class="table-cell">
                    <button class="update-button">Update</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../../../../public/js/components/table.js"></script>
</body>

</html>
