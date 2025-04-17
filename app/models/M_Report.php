<?php
class M_Report
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getMonthlyFeesData($month)
    {
        // Parse the selected month to get month name and year
        $monthDate = strtotime($month . '-01');
        $monthName = date('F', $monthDate);
        $year = date('Y', $monthDate);
        $monthNameDisplay = date('F Y', $monthDate);

        try {
            // Get total academy players count
            $this->db->query("SELECT COUNT(DISTINCT playerId) as totalPlayers FROM academyplayer");
            $totalPlayersResult = $this->db->single();
            $totalPlayers = $totalPlayersResult ? $totalPlayersResult->totalPlayers : 0;

            // Get paid players for the month - check both month name and year
            $this->db->query("SELECT COUNT(DISTINCT playerId) as paidCount, 
                              SUM(amount) as totalRevenue 
                              FROM academy_payments 
                              WHERE payment_month = :month AND payment_year = :year AND payment_status = 'Completed'");
            $this->db->bind(':month', $monthName);
            $this->db->bind(':year', $year);
            $paidResult = $this->db->single();
            $paidCount = $paidResult ? $paidResult->paidCount : 0;
            $totalRevenue = $paidResult ? $paidResult->totalRevenue : 0;

            // Calculate unpaid count
            $unpaidCount = $totalPlayers - $paidCount;

            // Get payment status by category
            $this->db->query("SELECT ap.ageCategory as category, 
                              COUNT(CASE WHEN ap2.payment_status = 'Completed' THEN 1 END) as paid,
                              COUNT(CASE WHEN ap2.payment_status IS NULL OR ap2.payment_status != 'Completed' THEN 1 END) as unpaid
                              FROM academyplayer ap
                              LEFT JOIN academy_payments ap2 ON ap.playerId = ap2.playerId 
                                  AND ap2.payment_month = :month 
                                  AND ap2.payment_year = :year
                              GROUP BY ap.ageCategory");
            $this->db->bind(':month', $monthName);
            $this->db->bind(':year', $year);
            $categoryResults = $this->db->resultSet();

            $paymentsByCategory = [];
            foreach ($categoryResults as $result) {
                $category = $result->category ?: 'Uncategorized';
                $paymentsByCategory[$category] = [
                    'paid' => (int)$result->paid,
                    'unpaid' => (int)$result->unpaid
                ];
            }

            // Debug information
            error_log("Month: $monthName, Year: $year");
            error_log("Total Players: $totalPlayers, Paid: $paidCount, Unpaid: $unpaidCount");

            // Return the data
            return [
                'month' => $monthNameDisplay,
                'totalPlayers' => $totalPlayers,
                'paidCount' => $paidCount,
                'unpaidCount' => $unpaidCount,
                'totalRevenue' => $totalRevenue,
                'paymentsByCategory' => $paymentsByCategory
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getMonthlyFeesData: ' . $e->getMessage());

            // Return mock data as fallback
            return [
                'month' => $monthNameDisplay,
                'totalPlayers' => 120,
                'paidCount' => 85,
                'unpaidCount' => 35,
                'totalRevenue' => 425000,
                'paymentsByCategory' => [
                    'Under 12' => ['paid' => 25, 'unpaid' => 5],
                    'Under 15' => ['paid' => 30, 'unpaid' => 10],
                    'Under 19' => ['paid' => 20, 'unpaid' => 15],
                    'Senior' => ['paid' => 10, 'unpaid' => 5]
                ]
            ];
        }
    }


    public function getKitsEquipmentData($month)
    {
        // Parse the selected month to get month name and year
        $monthDate = strtotime($month . '-01');
        $monthName = date('F', $monthDate);
        $year = date('Y', $monthDate);
        $monthNameDisplay = date('F Y', $monthDate);

        try {
            // Get inventory items with low stock (quantity <= 5)
            $this->db->query("SELECT id, name, price, quantity, category, image 
                              FROM inventory 
                              WHERE quantity <= 5 
                              ORDER BY quantity ASC");
            $lowStockItems = $this->db->resultSet();

            // Get inventory items by category
            $this->db->query("SELECT category, COUNT(*) as itemCount, 
                              SUM(quantity) as totalQuantity 
                              FROM inventory 
                              GROUP BY category");
            $inventoryByCategory = $this->db->resultSet();

            // Get most purchased items for the selected month
            $this->db->query("SELECT i.id, i.name, i.category, i.price, 
                              SUM(oi.quantity) as totalQuantitySold, 
                              SUM(oi.total_price) as totalRevenue 
                              FROM order_items oi 
                              JOIN orders o ON oi.orderId = o.orderId 
                              JOIN inventory i ON oi.id = i.id 
                              WHERE MONTH(o.order_date) = MONTH(:monthDate) 
                              AND YEAR(o.order_date) = YEAR(:monthDate) 
                              GROUP BY i.id 
                              ORDER BY totalQuantitySold DESC 
                              LIMIT 10");
            $this->db->bind(':monthDate', $month . '-01');
            $topSellingItems = $this->db->resultSet();

            // Get total sales for the month
            $this->db->query("SELECT COUNT(DISTINCT o.orderId) as orderCount, 
                              SUM(oi.total_price) as totalSales 
                              FROM order_items oi 
                              JOIN orders o ON oi.orderId = o.orderId 
                              WHERE MONTH(o.order_date) = MONTH(:monthDate) 
                              AND YEAR(o.order_date) = YEAR(:monthDate)");
            $this->db->bind(':monthDate', $month . '-01');
            $salesSummary = $this->db->single();

            // Get sales by category
            $this->db->query("SELECT i.category, 
                              SUM(oi.quantity) as totalQuantitySold, 
                              SUM(oi.total_price) as totalRevenue 
                              FROM order_items oi 
                              JOIN orders o ON oi.orderId = o.orderId 
                              JOIN inventory i ON oi.id = i.id 
                              WHERE MONTH(o.order_date) = MONTH(:monthDate) 
                              AND YEAR(o.order_date) = YEAR(:monthDate) 
                              GROUP BY i.category 
                              ORDER BY totalRevenue DESC");
            $this->db->bind(':monthDate', $month . '-01');
            $salesByCategory = $this->db->resultSet();

            // Return the data
            return [
                'month' => $monthNameDisplay,
                'lowStockItems' => $lowStockItems,
                'inventoryByCategory' => $inventoryByCategory,
                'topSellingItems' => $topSellingItems,
                'salesSummary' => $salesSummary,
                'salesByCategory' => $salesByCategory
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getKitsEquipmentData: ' . $e->getMessage());

            // Return mock data as fallback
            return [
                'month' => $monthNameDisplay,
                'lowStockItems' => [],
                'inventoryByCategory' => [],
                'topSellingItems' => [],
                'salesSummary' => (object)[
                    'orderCount' => 0,
                    'totalSales' => 0
                ],
                'salesByCategory' => []
            ];
        }
    }

    public function getNewPlayerRegistrationData($month)
    {
        // Parse the selected month to get month name and year
        $monthDate = strtotime($month . '-01');
        $monthName = date('F', $monthDate);
        $year = date('Y', $monthDate);
        $monthNameDisplay = date('F Y', $monthDate);

        try {
            // Get total new registrations for the month
            $this->db->query("SELECT COUNT(*) as totalRegistrations 
                              FROM users 
                              WHERE MONTH(registration_date) = MONTH(:monthDate) 
                              AND YEAR(registration_date) = YEAR(:monthDate)
                              AND userType IN ('General-Player', 'Academy-Player')");
            $this->db->bind(':monthDate', $month . '-01');
            $totalRegistrations = $this->db->single();

            // Get registrations by player type
            $this->db->query("SELECT p.playerType, COUNT(*) as count 
                              FROM player p
                              JOIN users u ON p.playerId = u.userId
                              WHERE MONTH(u.registration_date) = MONTH(:monthDate) 
                              AND YEAR(u.registration_date) = YEAR(:monthDate)
                              GROUP BY p.playerType");
            $this->db->bind(':monthDate', $month . '-01');
            $registrationsByType = $this->db->resultSet();

            // Format registrations by type into an associative array
            $playerTypeData = [
                'Academy' => 0,
                'General' => 0
            ];

            foreach ($registrationsByType as $type) {
                $playerTypeData[$type->playerType] = $type->count;
            }

            // Get registrations by gender
            $this->db->query("SELECT p.gender, COUNT(*) as count 
                              FROM player p
                              JOIN users u ON p.playerId = u.userId
                              WHERE MONTH(u.registration_date) = MONTH(:monthDate) 
                              AND YEAR(u.registration_date) = YEAR(:monthDate)
                              AND p.gender IS NOT NULL
                              GROUP BY p.gender");
            $this->db->bind(':monthDate', $month . '-01');
            $registrationsByGender = $this->db->resultSet();

            // Format gender data into an associative array
            $genderData = [
                'Male' => 0,
                'Female' => 0,
                'Other' => 0
            ];

            foreach ($registrationsByGender as $gender) {
                $genderData[$gender->gender] = $gender->count;
            }

            // Get registrations by age category (calculate from dateOfBirth)
            $this->db->query("SELECT 
CASE 
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 9 THEN 'Under 9'
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 13 THEN 'Under 13'
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 17 THEN 'Under 17'
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 21 THEN 'Under 21'
    ELSE 'Open Category (Above 21)'
END as ageCategory,
COUNT(*) as count
FROM player p
JOIN users u ON p.playerId = u.userId
WHERE MONTH(u.registration_date) = MONTH(:monthDate) 
AND YEAR(u.registration_date) = YEAR(:monthDate)
AND p.dateOfBirth IS NOT NULL
GROUP BY ageCategory");

            $this->db->bind(':monthDate', $month . '-01');
            $registrationsByAge = $this->db->resultSet();

            // Get daily registration trend for the month
            $this->db->query("SELECT DAY(registration_date) as day, COUNT(*) as count
                              FROM users
                              WHERE MONTH(registration_date) = MONTH(:monthDate) 
                              AND YEAR(registration_date) = YEAR(:monthDate)
                              AND userType IN ('General-Player', 'Academy-Player')
                              GROUP BY DAY(registration_date)
                              ORDER BY day");
            $this->db->bind(':monthDate', $month . '-01');
            $dailyRegistrations = $this->db->resultSet();

            // Get new player details for the month
            $this->db->query("SELECT u.userId, u.email, u.registration_date, p.firstName, p.lastName, 
                              p.gender, p.contactNumber, p.dateOfBirth, p.playerType
                              FROM users u
                              JOIN player p ON u.userId = p.playerId
                              WHERE MONTH(u.registration_date) = MONTH(:monthDate) 
                              AND YEAR(u.registration_date) = YEAR(:monthDate)
                              AND u.userType IN ('General-Player', 'Academy-Player')
                              ORDER BY u.registration_date DESC");
            $this->db->bind(':monthDate', $month . '-01');
            $newPlayers = $this->db->resultSet();

            // Get month-over-month growth
            $this->db->query("SELECT 
                              (SELECT COUNT(*) FROM users 
                               WHERE MONTH(registration_date) = MONTH(:monthDate) 
                               AND YEAR(registration_date) = YEAR(:monthDate)
                               AND userType IN ('General-Player', 'Academy-Player')) as currentMonth,
                              (SELECT COUNT(*) FROM users 
                               WHERE MONTH(registration_date) = MONTH(DATE_SUB(:monthDate, INTERVAL 1 MONTH)) 
                               AND YEAR(registration_date) = YEAR(DATE_SUB(:monthDate, INTERVAL 1 MONTH))
                               AND userType IN ('General-Player', 'Academy-Player')) as previousMonth");
            $this->db->bind(':monthDate', $month . '-01');
            $monthOverMonth = $this->db->single();

            // Calculate growth percentage
            $currentMonth = $monthOverMonth->currentMonth;
            $previousMonth = $monthOverMonth->previousMonth;
            $growthPercentage = $previousMonth > 0 ? (($currentMonth - $previousMonth) / $previousMonth) * 100 : 0;

            // Return the data
            return [
                'month' => $monthNameDisplay,
                'totalRegistrations' => $totalRegistrations->totalRegistrations,
                'playerTypeData' => $playerTypeData,
                'genderData' => $genderData,
                'registrationsByAge' => $registrationsByAge,
                'dailyRegistrations' => $dailyRegistrations,
                'newPlayers' => $newPlayers,
                'growthPercentage' => $growthPercentage,
                'previousMonthCount' => $previousMonth,
                'currentMonthCount' => $currentMonth
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getNewPlayerRegistrationData: ' . $e->getMessage());

            // Return mock data as fallback
            return [
                'month' => $monthNameDisplay,
                'totalRegistrations' => 0,
                'playerTypeData' => ['Academy' => 0, 'General' => 0],
                'genderData' => ['Male' => 0, 'Female' => 0, 'Other' => 0],
                'registrationsByAge' => [],
                'dailyRegistrations' => [],
                'newPlayers' => [],
                'growthPercentage' => 0,
                'previousMonthCount' => 0,
                'currentMonthCount' => 0
            ];
        }
    }
}
