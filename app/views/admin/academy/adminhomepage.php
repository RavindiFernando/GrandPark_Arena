<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA Academy Management System</title>
    <link rel="stylesheet" href="../../../../public/css/admin/academy/adminhomepage.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <img src="../../../../public/images/academy/image.png" alt="Background Image" class="header-image">
            <div class="header-content">
                <h1>Welcome to GPA Academy Management System</h1>
                <p>04/08/2024</p>
                <p>Sunday</p>
                <p>22.03.15 p.m.</p>
            </div>
        </div>

        <div class="menu-container">
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Schedule">
                <button class="btn">Update Schedule</button>
            </div>
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Payments">
                <button class="btn">View Payments</button>
            </div>
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Inventory">
                <button class="btn">Manage Inventory</button>
            </div>
            <div class="menu-item">
                <img src="../../../../public/images/academy/admin1.png" alt="Orders">
                <button class="btn">View Orders</button>
            </div>
        </div>

        <div class="calendar-container">
            <div id="calendar">
                <table>
                    <caption>July 2024</caption>
                    <thead>
                        <tr>
                            <th>Mo</th>
                            <th>Tu</th>
                            <th>We</th>
                            <th>Th</th>
                            <th>Fr</th>
                            <th>Sa</th>
                            <th>Su</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Calendar dates can be filled dynamically -->
                        <tr>
                            <td>01</td>
                            <td>02</td>
                            <td>03</td>
                            <td>04</td>
                            <td>05</td>
                            <td>06</td>
                            <td>07</td>
                        </tr>
                        <tr>
                            <td>08</td>
                            <td>09</td>
                            <td>10</td>
                            <td>11</td>
                            <td>12</td>
                            <td>13</td>
                            <td>14</td>
                        </tr>
                        <tr>
                            <td>15</td>
                            <td>16</td>
                            <td>17</td>
                            <td>18</td>
                            <td>19</td>
                            <td>20</td>
                            <td>21</td>
                        </tr>
                        <tr>
                            <td>22</td>
                            <td>23</td>
                            <td>24</td>
                            <td>25</td>
                            <td>26</td>
                            <td>27</td>
                            <td>28</td>
                        </tr>
                        <tr>
                            <td>29</td>
                            <td>30</td>
                            <td>31</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="../../../../public/js/admin/academy/adminhomepage.js"></script>
</body>
</html>
