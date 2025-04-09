<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Age Categories - GPA</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/academy-player/academy/agecategories.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    body {
    background-color: #000;
    font-family: 'Poppins', sans-serif;
    color: #fff;
}

.categories-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

h5 {
    text-align: center;
    font-size: 2em;
    margin-bottom: 10px;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-top: 10px;
}

.table-container {
    background: none;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.categories-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    color: #fff;
    border: 1px solid #fff;
    border-radius: 6px;
}

.categories-table th {
    background-color: none;
    padding: 20px;
    text-align: left;
    font-size: 1.1em;
    text-transform: uppercase;
    letter-spacing: 1px;
    border: 1px solid #fff;
    
}


.category-row {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category-row:hover {
    transform: translateX(10px);
    background: rgba(211, 47, 47, 0.1);
}

.categories-table td {
    padding: 20px;
    border-bottom: 1px solid #333;
}

.category-name {
    font-weight: 600;
    color: #fff;
    font-size: 1.1em;
}

.categories-table ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

.categories-table ul li {
    padding: 5px 0;
    position: relative;
    padding-left: 20px;
}

.categories-table ul li::before {
    content: '•';
    color: #d32f2f;
    position: absolute;
    left: 0;
    font-weight: bold;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.categories-table tr {
    animation: fadeIn 0.5s ease forwards;
    animation-delay: calc(var(--row-index) * 0.1s);
}
</style>
</head>

<body>
    <?php require APPROOT . '/views/components/navbar.php'; ?>
    
    <div class="categories-container">
        <h5>Age Categories & Training Programs</h5>
        <div class="table-container">
            <table class="categories-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Age Range</th>
                        <th>Training Focus</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="category-row">
                        <td class="category-name">Under 9 (U9)</td>
                        <td>6 to 9 years</td>
                        <td>
                            <ul>
                                <li>Beginner level</li>
                                <li>Focus on basic skills</li>
                                <li>Fun drills</li>
                                <li>Introduction to cricket</li>
                            </ul>
                        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Under 13 (U13)</td>
                        <td>10 to 13 years</td>
                        <td>
                            <ul>
                                <li>Skill development</li>
                                <li>Introduction to competitive matches</li>
                                <li>Fundamental techniques</li>
                                <li>Game awareness</li>
                            </ul>
                        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Under 17 (U17)</td>
                        <td>14 to 17 years</td>
                        <td>
                            <ul>
                                <li>Advanced coaching</li>
                                <li>Regular matches and tournaments</li>
                                <li>Strength and endurance training</li>
                            </ul>
                        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Under 21 (U21)</td>
                        <td>18 to 21 years</td>
                        <td>
                            <ul>
                                <li>High-performance training</li>
                                <li>Competitive league matches</li>
                                <li>Tactical and strategic coaching</li>
                            </ul>
                        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Open Category(Above 21)</td>
                        <td>21+ and above</td>
                        <td>
                            <ul>
                                <li>Adult league players</li>
                                <li>Corporate teams and club-level players</li>
                                <li>Competitive or recreational cricket</li>
                            </ul>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
