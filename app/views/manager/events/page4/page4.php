<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Layout</title>
    <link rel="stylesheet" href="../../../../../public/css/manager/events/page4/page4.css">
    <link rel="stylesheet" href="../../../../../public/css/components/navbar.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<?php include '../../../components/navbar.php' ?>
<!-- <script>
        localStorage.setItem('userRole', 'guest'); 
    </script> -->
    <P>PAID BOOKINGS</P>
    <div class="container">
        <table>
            <thead>
                <tr>
                    
                    <th>Name</th>
                    <th>Email</th>
                    <th>Event Type</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Contact No</th>
                    <th>Amount</th>
                    <th>status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>kavindu navod</td>
                    <td>example1@example.com</td>
                    <td>Playing Games</td>
                    <td>26/07 (Mon)</td>
                    <td>3:00pm - 4:00pm</td>
                    <td>123-456-7890</td>
                    <td>10000</td>
                    <td>paid</button></td>
                </tr>
                <tr>
                    <td>kavindu samarasinghe</td>
                    <td>example2@example.com</td>
                    <td>Playing Games</td>
                    <td>26/07 (Mon)</td>
                    <td>3:00pm - 4:00pm</td>
                    <td>987-654-3210</td>
                    <td>12000</td>
                    <td>paid</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
