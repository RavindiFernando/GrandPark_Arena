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
                        <th>Allocated Coaches</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="category-row">
                        <td class="category-name">Under 10 (U10)</td>
                        <td>6 to 10 years</td>
                        <td>
                            <ul>
                                <li>Introduction to cricket fundamentals through interactive games</li>
                                <li>Basic batting stance and grip techniques with soft cricket balls</li>
                                <li>Simple fielding drills focusing on hand-eye coordination</li>
                                <li>Mini-cricket matches with modified rules for beginners</li>
                                <li>Weekly sessions with specialized coaches</li>
                            </ul>
                        </td>
                        <td class="category-coaches">
            <?php if (!empty($data['categoryCoaches']['Under 10'])): ?>
                <ul class="coach-list">
                    <?php foreach ($data['categoryCoaches']['Under 10'] as $coach): ?>
                        <li class="coach-item">
                            <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="no-coaches">No coaches currently allocated</p>
            <?php endif; ?>
        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Under 13 (U13)</td>
                        <td>11 to 13 years</td>
                        <td>
                            <ul>
                                <li>Structured batting techniques with focus on defensive and attacking shots</li>
                                <li>Introduction to different bowling styles (pace and spin)</li>
                                <li>Fielding drills including catching, throwing, and basic positioning</li>
                                <li>Participation in GPA's junior league matches and friendly tournaments</li>
                            </ul>
                        </td>
                        <td class="category-coaches">
            <?php if (!empty($data['categoryCoaches']['Under 13'])): ?>
                <ul class="coach-list">
                    <?php foreach ($data['categoryCoaches']['Under 13'] as $coach): ?>
                        <li class="coach-item">
                            <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="no-coaches">No coaches currently allocated</p>
            <?php endif; ?>
        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Under 15 (U15)</td>
                        <td>13 to 15 years</td>
                        <td>
                            <ul>
                                <li>Advanced batting against various bowling types using bowling machines</li>
                                <li>Specialized bowling clinics with focus on line, length, and variations</li>
                                <li>Dedicated wicket-keeping sessions for interested players</li>
                                <li>Quarterly performance assessments with personalized improvement plans</li>
                            </ul>
                        </td>
                        <td class="category-coaches">
            <?php if (!empty($data['categoryCoaches']['Under 15'])): ?>
                <ul class="coach-list">
                    <?php foreach ($data['categoryCoaches']['Under 15'] as $coach): ?>
                        <li class="coach-item">
                            <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="no-coaches">No coaches currently allocated</p>
            <?php endif; ?>
        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Under 17 (U17)</td>
                        <td>15 to 17 years</td>
                        <td>
                            <ul>
                                <li>High-intensity net sessions with professional coaches</li>
                                <li>Advanced bowling workshops focusing on swing, seam, and spin variations</li>
                                <li>Specialized batting against different bowling styles and match scenarios</li>
                                <li>Comprehensive strength and conditioning programs</li>
                                <li>Mental skills training and match temperament development</li>
                                <li>Participation in regional tournaments and exposure matches</li>
                            </ul>
                        </td>
                        <td class="category-coaches">
            <?php if (!empty($data['categoryCoaches']['Under 17'])): ?>
                <ul class="coach-list">
                    <?php foreach ($data['categoryCoaches']['Under 17'] as $coach): ?>
                        <li class="coach-item">
                            <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="no-coaches">No coaches currently allocated</p>
            <?php endif; ?>
        </td>
                    </tr>

                    <tr class="category-row">
                        <td class="category-name">Under 19 (U19)</td>
                        <td>17 to 19 years</td>
                        <td>
                            <ul>
                                <li>Elite performance training with professional coaches and former players</li>
                                <li>Position-specific specialized training sessions</li>
                                <li>Comprehensive match strategy and game plan development</li>
                                <li>Competitive league matches with scouting opportunities for higher levels</li>
                            </ul>
                        </td>
                        <td class="category-coaches">
            <?php if (!empty($data['categoryCoaches']['Under 19'])): ?>
                <ul class="coach-list">
                    <?php foreach ($data['categoryCoaches']['Under 19'] as $coach): ?>
                        <li class="coach-item">
                            <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="no-coaches">No coaches currently allocated</p>
            <?php endif; ?>
        </td>
                    </tr>
                    <tr class="category-row">
                        <td class="category-name">Open Category (Above 19)</td>
                        <td>19+ and above</td>
                        <td>
                            <ul>
                                <li>Flexible training schedules for working professionals</li>
                                <li>Advanced skill refinement and match practice sessions</li>
                                <li>Corporate cricket team training packages</li>
                                <li>Weekend league competitions and tournament opportunities</li>
                                <li>Access to GPA's premium facilities including indoor nets and gym</li>
                                <li>Optional one-on-one coaching with specialized coaches</li>
                            </ul>
                        </td>
                        <td class="category-coaches">
            <?php if (!empty($data['categoryCoaches']['Open Category(Above 19)'])): ?>
                <ul class="coach-list">
                    <?php foreach ($data['categoryCoaches']['Open Category(Above 19)'] as $coach): ?>
                        <li class="coach-item">
                            <span class="coach-name"><?php echo htmlspecialchars($coach->name); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="no-coaches">No coaches currently allocated</p>
            <?php endif; ?>
        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
