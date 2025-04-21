<?php
class M_Report
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getMonthlyFeesData($dateData)
    {
        if (is_array($dateData) && isset($dateData['type']) && $dateData['type'] === 'range') {
            return $this->getMonthlyFeesDataRange($dateData['startMonth'], $dateData['endMonth']);
        } else {
            $month = is_array($dateData) && isset($dateData['month']) ? $dateData['month'] : $dateData;
            return $this->getMonthlyFeesDataSingle($month);
        }
    }

    private function getMonthlyFeesDataSingle($month)
    {
        // Parse the selected month to get month name and year
        $monthDate = strtotime($month . '-01');
        $monthName = date('F', $monthDate);
        $year = date('Y', $monthDate);
        $monthNameDisplay = date('F Y', $monthDate);
        
        // Check if the selected month is in the future
        $currentDate = time();
        if ($monthDate > $currentDate) {
            // Return empty data for future months
            return [
                'month' => $monthNameDisplay,
                'totalPlayers' => 0,
                'paidCount' => 0,
                'unpaidCount' => 0,
                'totalRevenue' => 0,
                'paymentsByCategory' => [],
                'unpaidPlayers' => [],
                'dateType' => 'single',
                'isFutureDate' => true
            ];
        }

        try {
            // Get total academy players count
            $this->db->query("SELECT COUNT(DISTINCT ap.playerId) as totalPlayers 
                             FROM academyplayer ap 
                             JOIN player p ON ap.playerId = p.playerId 
                             JOIN users u ON p.playerId = u.userId 
                             WHERE u.userType = 'Academy-Player'");
            $totalPlayersResult = $this->db->single();
            $totalPlayers = $totalPlayersResult ? $totalPlayersResult->totalPlayers : 0;

            // Get paid players for the month - check both month name and year
            $this->db->query("SELECT COUNT(DISTINCT ap.playerId) as paidCount, 
                              SUM(ap.amount) as totalRevenue 
                              FROM academy_payments ap 
                              WHERE ap.payment_month = :month 
                              AND ap.payment_year = :year 
                              AND ap.payment_status = 'Completed'");
            $this->db->bind(':month', $monthName);
            $this->db->bind(':year', $year);
            $paidResult = $this->db->single();
            $paidCount = $paidResult ? $paidResult->paidCount : 0;
            $totalRevenue = $paidResult ? $paidResult->totalRevenue : 0;

            // Calculate unpaid count
            $this->db->query("SELECT COUNT(DISTINCT a.playerId) as unpaidCount
                             FROM academyplayer a
                             JOIN player p ON a.playerId = p.playerId
                             JOIN users u ON p.playerId = u.userId
                             WHERE u.userType = 'Academy-Player'
                             AND a.playerId NOT IN (
                                 SELECT DISTINCT playerId FROM academy_payments
                                 WHERE payment_month = :month
                                 AND payment_year = :year
                                 AND payment_status = 'Completed'
                             )");
            $this->db->bind(':month', $monthName);
            $this->db->bind(':year', $year);
            $unpaidResult = $this->db->single();
            $unpaidCount = $unpaidResult ? $unpaidResult->unpaidCount : 0;

            // Get payment status by category
            $this->db->query("SELECT a.ageCategory as category, 
                              COUNT(DISTINCT CASE WHEN ap.payment_status = 'Completed' THEN a.playerId END) as paid,
                              COUNT(DISTINCT CASE WHEN (ap.payment_status IS NULL OR ap.payment_status != 'Completed') THEN a.playerId END) as unpaid
                              FROM academyplayer a
                              LEFT JOIN academy_payments ap ON a.playerId = ap.playerId 
                                  AND ap.payment_month = :month 
                                  AND ap.payment_year = :year
                              JOIN player p ON a.playerId = p.playerId
                              JOIN users u ON p.playerId = u.userId
                              WHERE u.userType = 'Academy-Player'
                              GROUP BY a.ageCategory");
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
            
            // Get unpaid players details
            $this->db->query("SELECT a.playerId, p.firstName, p.lastName, a.ageCategory, 
                             p.contactNumber, a.parentName as emergencyContact
                             FROM academyplayer a
                             JOIN player p ON a.playerId = p.playerId
                             JOIN users u ON p.playerId = u.userId
                             WHERE u.userType = 'Academy-Player'
                             AND a.playerId NOT IN (
                                 SELECT DISTINCT playerId FROM academy_payments
                                 WHERE payment_month = :month
                                 AND payment_year = :year
                                 AND payment_status = 'Completed'
                             )
                             ORDER BY a.ageCategory, p.firstName");
            $this->db->bind(':month', $monthName);
            $this->db->bind(':year', $year);
            $unpaidPlayers = $this->db->resultSet();

            // Return the data
            return [
                'month' => $monthNameDisplay,
                'totalPlayers' => $totalPlayers,
                'paidCount' => $paidCount,
                'unpaidCount' => $unpaidCount,
                'totalRevenue' => $totalRevenue,
                'paymentsByCategory' => $paymentsByCategory,
                'unpaidPlayers' => $unpaidPlayers,
                'dateType' => 'single',
                'isFutureDate' => false
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getMonthlyFeesData: ' . $e->getMessage());
            
            // Try to get database error info if available
            if (method_exists($this->db, 'errorInfo')) {
                $errorInfo = $this->db->errorInfo();
                if ($errorInfo) {
                    error_log('SQL Error: ' . json_encode($errorInfo));
                }
            }

            // Return error information instead of mock data
            return [
                'month' => $monthNameDisplay,
                'totalPlayers' => 0,
                'paidCount' => 0,
                'unpaidCount' => 0,
                'totalRevenue' => 0,
                'paymentsByCategory' => [],
                'unpaidPlayers' => [],
                'dateType' => 'single',
                'error' => true,
                'errorMessage' => 'Database error: ' . $e->getMessage(),
                'errorDetails' => 'There appears to be an issue with the database. Please contact the system administrator.'
            ];
        }
    }

    private function getMonthlyFeesDataRange($startMonth, $endMonth)
{
    // Parse the selected months to get month names and years
    $startDate = strtotime($startMonth . '-01');
    $endDate = strtotime($endMonth . '-01');
    $displayRange = date('F Y', $startDate) . ' - ' . date('F Y', $endDate);

    try {
        // Get total academy players count
        $this->db->query("SELECT COUNT(DISTINCT ap.playerId) as totalPlayers 
                         FROM academyplayer ap 
                         JOIN player p ON ap.playerId = p.playerId 
                         JOIN users u ON p.playerId = u.userId 
                         WHERE u.userType = 'Academy-Player'");
        $totalPlayersResult = $this->db->single();
        $totalPlayers = $totalPlayersResult ? $totalPlayersResult->totalPlayers : 0;

        // Generate all months in the range
        $monthsInRange = $this->getAllMonthsInRange($startDate, $endDate);
        
        // Initialize arrays to store monthly data
        $monthlyData = [];
        $totalPaidCount = 0;
        $totalRevenue = 0;
        $overallUnpaidPlayers = [];
        
        // For each month in the range, get payment data
        foreach ($monthsInRange as $monthInfo) {
            $monthName = $monthInfo['name'];
            $year = $monthInfo['year'];
            $monthDisplay = $monthInfo['display'];
            $monthKey = $year . '-' . str_pad($monthInfo['number'], 2, '0', STR_PAD_LEFT);
            
            // Get paid players for this month
            $this->db->query("SELECT COUNT(DISTINCT ap.playerId) as paidCount, 
                              SUM(ap.amount) as monthRevenue,
                              GROUP_CONCAT(DISTINCT ap.playerId) as paidPlayerIds
                              FROM academy_payments ap 
                              WHERE ap.payment_month = :month 
                              AND ap.payment_year = :year 
                              AND ap.payment_status = 'Completed'");
            $this->db->bind(':month', $monthName);
            $this->db->bind(':year', $year);
            $paidResult = $this->db->single();
            
            $paidCount = $paidResult && $paidResult->paidCount ? $paidResult->paidCount : 0;
            $monthRevenue = $paidResult && $paidResult->monthRevenue ? $paidResult->monthRevenue : 0;
            $paidPlayerIds = $paidResult && $paidResult->paidPlayerIds ? explode(',', $paidResult->paidPlayerIds) : [];
            
            // Add to totals
            $totalPaidCount += $paidCount;
            $totalRevenue += $monthRevenue;
            
            // Get unpaid players for this month
            $this->db->query("SELECT a.playerId, p.firstName, p.lastName, a.ageCategory, 
                             p.contactNumber, a.parentName as emergencyContact
                             FROM academyplayer a
                             JOIN player p ON a.playerId = p.playerId
                             JOIN users u ON p.playerId = u.userId
                             WHERE u.userType = 'Academy-Player'
                             AND a.playerId NOT IN (
                                 SELECT DISTINCT playerId FROM academy_payments
                                 WHERE payment_month = :month
                                 AND payment_year = :year
                                 AND payment_status = 'Completed'
                             )
                             ORDER BY a.ageCategory, p.firstName");
            $this->db->bind(':month', $monthName);
            $this->db->bind(':year', $year);
            $unpaidPlayers = $this->db->resultSet();
            
            // Calculate unpaid count
            $unpaidCount = count($unpaidPlayers);
            
            // Track overall unpaid players (players who missed at least one payment)
            foreach ($unpaidPlayers as $player) {
                if (!isset($overallUnpaidPlayers[$player->playerId])) {
                    $overallUnpaidPlayers[$player->playerId] = [
                        'playerId' => $player->playerId,
                        'firstName' => $player->firstName,
                        'lastName' => $player->lastName,
                        'ageCategory' => $player->ageCategory,
                        'contactNumber' => $player->contactNumber,
                        'emergencyContact' => $player->emergencyContact,
                        'missedMonths' => []
                    ];
                }
                $overallUnpaidPlayers[$player->playerId]['missedMonths'][] = $monthDisplay;
            }
            
            // Get payment status by category for this month
            $this->db->query("SELECT a.ageCategory as category, 
                              COUNT(DISTINCT CASE WHEN ap.payment_status = 'Completed' THEN a.playerId END) as paid,
                              COUNT(DISTINCT CASE WHEN (ap.payment_status IS NULL OR ap.payment_status != 'Completed') THEN a.playerId END) as unpaid
                              FROM academyplayer a
                              LEFT JOIN academy_payments ap ON a.playerId = ap.playerId 
                                  AND ap.payment_month = :month 
                                  AND ap.payment_year = :year
                              JOIN player p ON a.playerId = p.playerId
                              JOIN users u ON p.playerId = u.userId
                              WHERE u.userType = 'Academy-Player'
                              GROUP BY a.ageCategory");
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
            
            // Store all data for this month
            $monthlyData[$monthKey] = [
                'display' => $monthDisplay,
                'paidCount' => $paidCount,
                'unpaidCount' => $unpaidCount,
                'revenue' => $monthRevenue,
                'paymentsByCategory' => $paymentsByCategory,
                'unpaidPlayers' => $unpaidPlayers,
                'paidPlayerIds' => $paidPlayerIds
            ];
        }
        
        // Calculate average monthly metrics
        $monthCount = count($monthlyData);
        $avgPaidCount = $monthCount > 0 ? $totalPaidCount / $monthCount : 0;
        $avgRevenue = $monthCount > 0 ? $totalRevenue / $monthCount : 0;
        
        // Convert overall unpaid players from associative to indexed array
        $unpaidPlayersArray = array_values($overallUnpaidPlayers);
        
        // Return the data
        return [
            'month' => $displayRange,
            'totalPlayers' => $totalPlayers,
            'totalPaidCount' => $totalPaidCount,
            'avgPaidCount' => $avgPaidCount,
            'totalRevenue' => $totalRevenue,
            'avgRevenue' => $avgRevenue,
            'monthlyData' => $monthlyData,
            'overallUnpaidPlayers' => $unpaidPlayersArray,
            'dateType' => 'range',
            'startMonth' => date('F Y', $startDate),
            'endMonth' => date('F Y', $endDate),
            'monthCount' => $monthCount
        ];
    } catch (Exception $e) {
        // Log the error
        error_log('Error in getMonthlyFeesDataRange: ' . $e->getMessage());
        
        // Try to get database error info if available
        if (method_exists($this->db, 'errorInfo')) {
            $errorInfo = $this->db->errorInfo();
            if ($errorInfo) {
                error_log('SQL Error: ' . json_encode($errorInfo));
            }
        }

        // Return error information instead of mock data
        return [
            'month' => $displayRange,
            'totalPlayers' => 0,
            'totalPaidCount' => 0,
            'avgPaidCount' => 0,
            'totalRevenue' => 0,
            'avgRevenue' => 0,
            'monthlyData' => [],
            'overallUnpaidPlayers' => [],
            'dateType' => 'range',
            'error' => true,
            'errorMessage' => 'Database error: ' . $e->getMessage(),
            'errorDetails' => 'There appears to be an issue with the database. Please contact the system administrator.',
            'startMonth' => date('F Y', $startDate),
            'endMonth' => date('F Y', $endDate),
            'monthCount' => 0
        ];
    }
}

// Helper function to get all months in a date range
private function getAllMonthsInRange($startDate, $endDate) {
    $months = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
    ];
    
    $result = [];
    $currentDate = $startDate;
    
    while ($currentDate <= $endDate) {
        $monthNum = (int)date('n', $currentDate);
        $year = (int)date('Y', $currentDate);
        
        $result[] = [
            'number' => $monthNum,
            'name' => $months[$monthNum],
            'year' => $year,
            'display' => date('F Y', $currentDate)
        ];
        
        // Move to next month
        $currentDate = strtotime('+1 month', $currentDate);
    }
    
    return $result;
}

                
                // Helper function to get months in a date range as SQL-friendly strings
                private function getMonthsInRange($startDate, $endDate, $rangeType) {
                    $months = [
                        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                    ];
                    
                    $startMonth = (int)date('n', $startDate);
                    $endMonth = (int)date('n', $endDate);
                    $startYear = (int)date('Y', $startDate);
                    $endYear = (int)date('Y', $endDate);
                    
                    $monthStrings = [];
                    
                    if ($rangeType === 'start') {
                        // If same year, get months from start to December
                        for ($i = $startMonth; $i <= 12; $i++) {
                            $monthStrings[] = "'" . $months[$i] . "'";
                        }
                    } else if ($rangeType === 'end') {
                        // If end year, get months from January to end month
                        for ($i = 1; $i <= $endMonth; $i++) {
                            $monthStrings[] = "'" . $months[$i] . "'";
                        }
                    }
                    
                    return implode(',', $monthStrings);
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
                
                        // Return error information instead of mock data
                        return [
                            'month' => $monthNameDisplay,
                            'error' => true,
                            'errorMessage' => 'Database error: ' . $e->getMessage(),
                            'errorDetails' => 'There appears to be an issue with the database. Please contact the system administrator.',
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
                
                public function getKitsEquipmentDataRange($startMonth, $endMonth) {
                    // Parse the selected months to get month names and years
                    $startDate = strtotime($startMonth . '-01');
                    $endDate = strtotime($endMonth . '-01');
                    $displayRange = date('F Y', $startDate) . ' - ' . date('F Y', $endDate);
                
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
                
                        // Generate all months in the range
                        $monthsInRange = $this->getAllMonthsInRange($startDate, $endDate);
                        
                        // Initialize arrays to store monthly data
                        $monthlyData = [];
                        $totalOrders = 0;
                        $totalSales = 0;
                        $overallTopSellingItems = [];
                        $overallSalesByCategory = [];
                        $highestSalesMonth = null;
                        $highestSalesAmount = 0;
                        
                        // For each month in the range, get sales data
                        foreach ($monthsInRange as $monthInfo) {
                            $monthNum = $monthInfo['number'];
                            $year = $monthInfo['year'];
                            $monthDisplay = $monthInfo['display'];
                            $monthKey = $year . '-' . str_pad($monthNum, 2, '0', STR_PAD_LEFT);
                            $monthDate = $monthKey . '-01';
                            
                            // Get total sales for the month
                            $this->db->query("SELECT COUNT(DISTINCT o.orderId) as orderCount, 
                                              SUM(oi.total_price) as totalSales 
                                              FROM order_items oi 
                                              JOIN orders o ON oi.orderId = o.orderId 
                                              WHERE MONTH(o.order_date) = MONTH(:monthDate) 
                                              AND YEAR(o.order_date) = YEAR(:monthDate)");
                                        $this->db->bind(':monthDate', $monthDate);
                                        $salesSummary = $this->db->single();
                                        
                                        $orderCount = $salesSummary ? $salesSummary->orderCount : 0;
                                        $monthSales = $salesSummary ? $salesSummary->totalSales : 0;
                                        
                                        // Add to totals
                                        $totalOrders += $orderCount;
                                        $totalSales += $monthSales;
                                        
                                        // Check if this is the highest sales month
                                        if ($monthSales > $highestSalesAmount) {
                                            $highestSalesAmount = $monthSales;
                                            $highestSalesMonth = [
                                                'display' => $monthDisplay,
                                                'totalSales' => $monthSales
                                            ];
                                        }
                                        
                                        // Get most purchased items for the month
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
                                        $this->db->bind(':monthDate', $monthDate);
                                        $topSellingItems = $this->db->resultSet();
                                        
                                        // Get sales by category for the month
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
                                        $this->db->bind(':monthDate', $monthDate);
                                        $salesByCategory = $this->db->resultSet();
                                        
                                        // Store all data for this month
                                        $monthlyData[$monthKey] = [
                                            'display' => $monthDisplay,
                                            'orderCount' => $orderCount,
                                            'totalSales' => $monthSales,
                                            'topSellingItems' => $topSellingItems,
                                            'salesByCategory' => $salesByCategory
                                        ];
                                        
                                        // Aggregate data for overall statistics
                                        // Add top selling items to overall list
                                        foreach ($topSellingItems as $item) {
                                            $found = false;
                                            foreach ($overallTopSellingItems as &$existingItem) {
                                                if ($existingItem->id == $item->id) {
                                                    $existingItem->totalQuantitySold += $item->totalQuantitySold;
                                                    $existingItem->totalRevenue += $item->totalRevenue;
                                                    $found = true;
                                                    break;
                                                }
                                            }
                                            
                                            if (!$found) {
                                                $overallTopSellingItems[] = $item;
                                            }
                                        }
                                        
                                        // Add category sales to overall list
                                        foreach ($salesByCategory as $category) {
                                            $found = false;
                                            foreach ($overallSalesByCategory as &$existingCategory) {
                                                if ($existingCategory->category == $category->category) {
                                                    $existingCategory->totalQuantitySold += $category->totalQuantitySold;
                                                    $existingCategory->totalRevenue += $category->totalRevenue;
                                                    $found = true;
                                                    break;
                                                }
                                            }
                                            
                                            if (!$found) {
                                                $overallSalesByCategory[] = $category;
                                            }
                                        }
                                    }
                                    
                                    // Sort overall top selling items by quantity sold
                                    usort($overallTopSellingItems, function($a, $b) {
                                        return $b->totalQuantitySold - $a->totalQuantitySold;
                                    });
                                    
                                    // Limit to top 10
                                    $overallTopSellingItems = array_slice($overallTopSellingItems, 0, 10);
                                    
                                    // Sort overall sales by category by revenue
                                    usort($overallSalesByCategory, function($a, $b) {
                                        return $b->totalRevenue - $a->totalRevenue;
                                    });
                                    
                                    // Calculate month count
                                    $monthCount = count($monthlyData);
                                    
                                    // If no highest sales month was found, set a default
                                    if (!$highestSalesMonth) {
                                        $highestSalesMonth = [
                                            'display' => 'None',
                                            'totalSales' => 0
                                        ];
                                    }
                                    
                                    // Return the data
                                    return [
                                        'startMonth' => date('F Y', $startDate),
                                        'endMonth' => date('F Y', $endDate),
                                        'monthCount' => $monthCount,
                                        'totalOrders' => $totalOrders,
                                        'totalSales' => $totalSales,
                                        'lowStockItems' => $lowStockItems,
                                        'inventoryByCategory' => $inventoryByCategory,
                                        'monthlyData' => $monthlyData,
                                        'overallTopSellingItems' => $overallTopSellingItems,
                                        'overallSalesByCategory' => $overallSalesByCategory,
                                        'highestSalesMonth' => $highestSalesMonth
                                    ];
                                } catch (Exception $e) {
                                    // Log the error
                                    error_log('Error in getKitsEquipmentDataRange: ' . $e->getMessage());
                                    
                                    // Try to get database error info if available
                                    if (method_exists($this->db, 'errorInfo')) {
                                        $errorInfo = $this->db->errorInfo();
                                        if ($errorInfo) {
                                            error_log('SQL Error: ' . json_encode($errorInfo));
                                        }
                                    }
                            
                                    // Return error information
                                    return [
                                        'startMonth' => date('F Y', $startDate),
                                        'endMonth' => date('F Y', $endDate),
                                        'error' => true,
                                        'errorMessage' => 'Database error: ' . $e->getMessage(),
                                        'errorDetails' => 'There appears to be an issue with the database. Please contact the system administrator.',
                                        'monthCount' => 0,
                                        'totalOrders' => 0,
                                        'totalSales' => 0,
                                        'lowStockItems' => [],
                                        'inventoryByCategory' => [],
                                        'monthlyData' => [],
                                        'overallTopSellingItems' => [],
                                        'overallSalesByCategory' => [],
                                        'highestSalesMonth' => ['display' => 'None', 'totalSales' => 0]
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
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 10 THEN 'Under 10'
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 13 THEN 'Under 13'
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 15 THEN 'Under 15'
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 17 THEN 'Under 17'
    WHEN TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) < 19 THEN 'Under 19'
    ELSE 'Open Category (Above 19)'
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

    public function getNewPlayerRegistrationDataRange($startMonth, $endMonth) {
        // Parse the selected months to get month names and years
        $startDate = strtotime($startMonth . '-01');
        $endDate = strtotime($endMonth . '-01');
        $displayRange = date('F Y', $startDate) . ' - ' . date('F Y', $endDate);
        
        try {
            // Generate all months in the range
            $monthsInRange = $this->getAllMonthsInRange($startDate, $endDate);
            
            // Initialize arrays to store monthly data
            $monthlyData = [];
            $totalRegistrations = 0;
            $playerTypeData = ['Academy' => 0, 'General' => 0];
            $genderData = ['Male' => 0, 'Female' => 0, 'Other' => 0];
            $registrationsByAge = [];
            
            // For each month in the range, get registration data
            foreach ($monthsInRange as $monthInfo) {
                $monthYear = $monthInfo['year'] . '-' . str_pad($monthInfo['number'], 2, '0', STR_PAD_LEFT);
                $monthDate = $monthYear . '-01';
                
                // Get monthly data
                $monthData = $this->getNewPlayerRegistrationData($monthYear);
                
                // Add to totals
                $totalRegistrations += $monthData['totalRegistrations'];
                $playerTypeData['Academy'] += $monthData['playerTypeData']['Academy'];
                $playerTypeData['General'] += $monthData['playerTypeData']['General'];
                $genderData['Male'] += $monthData['genderData']['Male'];
                $genderData['Female'] += $monthData['genderData']['Female'];
                $genderData['Other'] += isset($monthData['genderData']['Other']) ? $monthData['genderData']['Other'] : 0;
                
                // Aggregate age category data
                if (isset($monthData['registrationsByAge']) && is_array($monthData['registrationsByAge'])) {
                    foreach ($monthData['registrationsByAge'] as $ageCategory) {
                        $found = false;
                        
                        // Check if this category already exists in our aggregated data
                        foreach ($registrationsByAge as &$existingCategory) {
                            if ($existingCategory['ageCategory'] === $ageCategory->ageCategory) {
                                $existingCategory['count'] += $ageCategory->count;
                                $found = true;
                                break;
                            }
                        }
                        
                        // If not found, add it
                        if (!$found) {
                            $registrationsByAge[] = [
                                'ageCategory' => $ageCategory->ageCategory,
                                'count' => $ageCategory->count
                            ];
                        }
                    }
                }
                
                // Store all data for this month
                $monthlyData[$monthYear] = [
                    'display' => $monthInfo['display'],
                    'totalRegistrations' => $monthData['totalRegistrations'],
                    'playerTypeData' => $monthData['playerTypeData'],
                    'genderData' => $monthData['genderData'],
                    'registrationsByAge' => $monthData['registrationsByAge'],
                    'newPlayers' => $monthData['newPlayers']
                ];
            }
            
            // Sort age categories by count (descending)
            usort($registrationsByAge, function($a, $b) {
                return $b['count'] - $a['count'];
            });
            
            // Return the data
            return [
                'displayRange' => $displayRange,
                'totalRegistrations' => $totalRegistrations,
                'playerTypeData' => $playerTypeData,
                'genderData' => $genderData,
                'registrationsByAge' => $registrationsByAge,
                'monthlyData' => $monthlyData,
                'monthCount' => count($monthlyData)
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getNewPlayerRegistrationDataRange: ' . $e->getMessage());
            
            // Return error information
            return [
                'displayRange' => $displayRange,
                'error' => true,
                'errorMessage' => 'Database error: ' . $e->getMessage(),
                'errorDetails' => 'There appears to be an issue with the database. Please contact the system administrator.',
                'totalRegistrations' => 0,
                'playerTypeData' => ['Academy' => 0, 'General' => 0],
                'genderData' => ['Male' => 0, 'Female' => 0, 'Other' => 0],
                'registrationsByAge' => [],
                'monthlyData' => [],
                'monthCount' => 0
            ];
        }
    }
    

    

    public function getPrivateSessionsData($month) {
        // Parse the selected month to get month name and year
        $monthDate = strtotime($month . '-01');
        $monthName = date('F', $monthDate);
        $year = date('Y', $monthDate);
        $monthNameDisplay = date('F Y', $monthDate);
        
        try {
            // Debug log
            error_log("Processing private sessions data for month: " . $monthNameDisplay);
            
            // Get total sessions count for the month
            $this->db->query("SELECT COUNT(*) as totalSessions 
                              FROM privatesession 
                              WHERE MONTH(date) = MONTH(:monthDate) 
                              AND YEAR(date) = YEAR(:monthDate)");
            $this->db->bind(':monthDate', $month . '-01');
            $totalSessionsResult = $this->db->single();
            $totalSessions = $totalSessionsResult ? $totalSessionsResult->totalSessions : 0;
            
            // Get total revenue for the month
            $this->db->query("SELECT SUM(totalAmount) as totalRevenue, 
                              SUM(amountPaid) as totalPaid,
                              COUNT(CASE WHEN amountPaid >= totalAmount THEN 1 END) as fullyPaidSessions,
                              COUNT(CASE WHEN amountPaid < totalAmount AND amountPaid > 0 THEN 1 END) as partiallyPaidSessions,
                              COUNT(CASE WHEN amountPaid = 0 OR amountPaid IS NULL THEN 1 END) as unpaidSessions
                              FROM privatesession 
                              WHERE MONTH(date) = MONTH(:monthDate) 
                              AND YEAR(date) = YEAR(:monthDate)");
            $this->db->bind(':monthDate', $month . '-01');
            $revenueResult = $this->db->single();
            
            // Get sessions by venue
            $this->db->query("SELECT venue, COUNT(*) as sessionCount, 
                              SUM(totalAmount) as venueRevenue 
                              FROM privatesession 
                              WHERE MONTH(date) = MONTH(:monthDate) 
                              AND YEAR(date) = YEAR(:monthDate) 
                              GROUP BY venue 
                              ORDER BY sessionCount DESC");
            $this->db->bind(':monthDate', $month . '-01');
            $sessionsByVenue = $this->db->resultSet();
            
            // Get sessions by type
            $this->db->query("SELECT type, COUNT(*) as sessionCount, 
                              SUM(totalAmount) as typeRevenue 
                              FROM privatesession 
                              WHERE MONTH(date) = MONTH(:monthDate) 
                              AND YEAR(date) = YEAR(:monthDate) 
                              GROUP BY type 
                              ORDER BY sessionCount DESC");
            $this->db->bind(':monthDate', $month . '-01');
            $sessionsByType = $this->db->resultSet();
            
            // Get sessions by day of week
            $this->db->query("SELECT DAYNAME(date) as dayOfWeek, 
                              COUNT(*) as sessionCount 
                              FROM privatesession 
                              WHERE MONTH(date) = MONTH(:monthDate) 
                              AND YEAR(date) = YEAR(:monthDate) 
                              GROUP BY dayOfWeek 
                              ORDER BY FIELD(dayOfWeek, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
            $this->db->bind(':monthDate', $month . '-01');
            $sessionsByDay = $this->db->resultSet();
            
            // Get top coaches by session count
            $this->db->query("SELECT c.name, 
                              COUNT(ps.privateSessionId) as sessionCount, 
                              SUM(ps.totalAmount) as totalRevenue 
                              FROM privatesession ps 
                              JOIN coach c ON ps.coachId = c.coachId 
                              WHERE MONTH(ps.date) = MONTH(:monthDate) 
                              AND YEAR(ps.date) = YEAR(:monthDate) 
                              GROUP BY ps.coachId 
                              ORDER BY sessionCount DESC 
                              LIMIT 5");
            $this->db->bind(':monthDate', $month . '-01');
            $topCoaches = $this->db->resultSet();
            
            // Get daily session counts for the month
            $this->db->query("SELECT DAY(date) as day, COUNT(*) as sessionCount 
                              FROM privatesession 
                              WHERE MONTH(date) = MONTH(:monthDate) 
                              AND YEAR(date) = YEAR(:monthDate) 
                              GROUP BY day 
                              ORDER BY day");
            $this->db->bind(':monthDate', $month . '-01');
            $dailySessions = $this->db->resultSet();
            
            $this->db->query("SELECT ps.*, 
                     p.firstName as playerFirstName, p.lastName as playerLastName, 
                     c.name as coachName  
                     FROM privatesession ps
                     JOIN player p ON ps.playerId = p.playerId
                     JOIN coach c ON ps.coachId = c.coachId
                     WHERE MONTH(ps.date) = MONTH(:monthDate) 
                     AND YEAR(ps.date) = YEAR(:monthDate)");
            $this->db->bind(':monthDate', $month . '-01');
            $recentSessions = $this->db->resultSet();
            
            // Calculate month-over-month growth
            $previousMonth = date('Y-m', strtotime($month . '-01 -1 month'));
            $this->db->query("SELECT COUNT(*) as sessionCount, SUM(totalAmount) as totalRevenue
                              FROM privatesession 
                              WHERE MONTH(date) = MONTH(:previousMonth) 
                              AND YEAR(date) = YEAR(:previousMonth)");
            $this->db->bind(':previousMonth', $previousMonth . '-01');
            $previousMonthResult = $this->db->single();
            
            $previousMonthSessions = $previousMonthResult ? $previousMonthResult->sessionCount : 0;
            $previousMonthRevenue = $previousMonthResult ? $previousMonthResult->totalRevenue : 0;
            
            $sessionGrowth = $previousMonthSessions > 0 ? 
                (($totalSessions - $previousMonthSessions) / $previousMonthSessions) * 100 : 0;
            
            $revenueGrowth = $previousMonthRevenue > 0 ? 
                (($revenueResult->totalRevenue - $previousMonthRevenue) / $previousMonthRevenue) * 100 : 0;
            
            // Return the data
            return [
                'month' => $monthNameDisplay,
                'totalSessions' => $totalSessions,
                'totalRevenue' => $revenueResult->totalRevenue,
                'totalPaid' => $revenueResult->totalPaid,
                'outstandingAmount' => $revenueResult->totalRevenue - $revenueResult->totalPaid,
                'paymentStatus' => [
                    'fullyPaid' => $revenueResult->fullyPaidSessions,
                    'partiallyPaid' => $revenueResult->partiallyPaidSessions,
                    'unpaid' => $revenueResult->unpaidSessions
                ],
                'sessionsByVenue' => $sessionsByVenue,
                'sessionsByType' => $sessionsByType,
                'sessionsByDay' => $sessionsByDay,
                'topCoaches' => $topCoaches,
                'dailySessions' => $dailySessions,
                'recentSessions' => $recentSessions,
                'growth' => [
                    'sessions' => [
                        'current' => $totalSessions,
                        'previous' => $previousMonthSessions,
                        'percentage' => round($sessionGrowth, 1)
                    ],
                    'revenue' => [
                        'current' => $revenueResult->totalRevenue,
                        'previous' => $previousMonthRevenue,
                        'percentage' => round($revenueGrowth, 1)
                    ]
                ]
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getPrivateSessionsData: ' . $e->getMessage());
            throw $e; // Re-throw to be caught by the controller
        }
    }
    public function getPrivateSessionsDataRange($startMonth, $endMonth) {
        // Parse the selected months to get month names and years
        $startDate = strtotime($startMonth . '-01');
        $endDate = strtotime($endMonth . '-01');
        
        try {
            // Generate all months in the range
            $monthsInRange = $this->getAllMonthsInRange($startDate, $endDate);
            
            // Initialize arrays to store monthly data
            $monthlyData = [];
            $totalSessions = 0;
            $totalRevenue = 0;
            $totalPaid = 0;
            $totalUnpaidSessions = 0;
            
            // Aggregate data for session types and venues
            $allSessionsByType = [];
            $allSessionsByVenue = [];
            $allTopCoaches = [];
            
            // For each month in the range, get session data
            foreach ($monthsInRange as $monthInfo) {
                $monthYear = $monthInfo['year'] . '-' . str_pad($monthInfo['number'], 2, '0', STR_PAD_LEFT);
                $monthDate = $monthYear . '-01';
                
                // Get monthly data
                $monthData = $this->getPrivateSessionsData($monthYear);
                
                // Add to totals
                $totalSessions += $monthData['totalSessions'];
                $totalRevenue += $monthData['totalRevenue'];
                $totalPaid += $monthData['totalPaid'];
                $totalUnpaidSessions += $monthData['paymentStatus']['unpaid'] + $monthData['paymentStatus']['partiallyPaid'];
                
                // Aggregate session types
                if (isset($monthData['sessionsByType']) && is_array($monthData['sessionsByType'])) {
                    foreach ($monthData['sessionsByType'] as $typeData) {
                        $typeFound = false;
                        foreach ($allSessionsByType as &$existingType) {
                            if ($existingType['type'] === $typeData->type) {
                                $existingType['sessionCount'] += $typeData->sessionCount;
                                $existingType['typeRevenue'] += $typeData->typeRevenue;
                                $typeFound = true;
                                break;
                            }
                        }
                        
                        if (!$typeFound) {
                            $allSessionsByType[] = [
                                'type' => $typeData->type,
                                'sessionCount' => $typeData->sessionCount,
                                'typeRevenue' => $typeData->typeRevenue
                            ];
                        }
                    }
                }
                
                // Aggregate venues
                if (isset($monthData['sessionsByVenue']) && is_array($monthData['sessionsByVenue'])) {
                    foreach ($monthData['sessionsByVenue'] as $venueData) {
                        $venueFound = false;
                        foreach ($allSessionsByVenue as &$existingVenue) {
                            if ($existingVenue['venue'] === $venueData->venue) {
                                $existingVenue['sessionCount'] += $venueData->sessionCount;
                                $existingVenue['venueRevenue'] += $venueData->venueRevenue;
                                $venueFound = true;
                                break;
                            }
                        }
                        
                        if (!$venueFound) {
                            $allSessionsByVenue[] = [
                                'venue' => $venueData->venue,
                                'sessionCount' => $venueData->sessionCount,
                                'venueRevenue' => $venueData->venueRevenue
                            ];
                        }
                    }
                }
                
                // Aggregate coach data
                if (isset($monthData['topCoaches']) && is_array($monthData['topCoaches'])) {
                    foreach ($monthData['topCoaches'] as $coachData) {
                        $coachFound = false;
                        foreach ($allTopCoaches as &$existingCoach) {
                            if ($existingCoach['name'] === $coachData->name) {
                                $existingCoach['sessionCount'] += $coachData->sessionCount;
                                $existingCoach['totalRevenue'] += $coachData->totalRevenue;
                                $coachFound = true;
                                break;
                            }
                        }
                        
                        if (!$coachFound) {
                            $allTopCoaches[] = [
                                'name' => $coachData->name,
                                'sessionCount' => $coachData->sessionCount,
                                'totalRevenue' => $coachData->totalRevenue
                            ];
                        }
                    }
                }
                
                // Store all data for this month
                $monthlyData[$monthYear] = [
                    'display' => $monthInfo['display'],
                    'totalSessions' => $monthData['totalSessions'],
                    'totalRevenue' => $monthData['totalRevenue'],
                    'totalPaid' => $monthData['totalPaid'],
                    'paymentStatus' => $monthData['paymentStatus'],
                    'sessionsByType' => $monthData['sessionsByType'],
                    'sessionsByVenue' => $monthData['sessionsByVenue'],
                    'sessionsByDay' => $monthData['sessionsByDay']
                ];
            }
            
            // Sort coaches by session count
            usort($allTopCoaches, function($a, $b) {
                return $b['sessionCount'] - $a['sessionCount'];
            });
            
            // Sort session types by count
            usort($allSessionsByType, function($a, $b) {
                return $b['sessionCount'] - $a['sessionCount'];
            });
            
            // Sort venues by count
            usort($allSessionsByVenue, function($a, $b) {
                return $b['sessionCount'] - $a['sessionCount'];
            });
            
            // Find the month with the highest number of sessions
            $bestMonth = null;
            $highestSessionCount = 0;
            foreach ($monthlyData as $monthKey => $monthData) {
                if ($monthData['totalSessions'] > $highestSessionCount) {
                    $highestSessionCount = $monthData['totalSessions'];
                    $bestMonth = $monthData;
                }
            }
            
            // Calculate average monthly revenue
            $monthCount = count($monthlyData);
            $avgMonthlyRevenue = $monthCount > 0 ? $totalRevenue / $monthCount : 0;
            
            // Get top session type and venue
            $topSessionType = !empty($allSessionsByType) ? $allSessionsByType[0] : null;
            $topVenue = !empty($allSessionsByVenue) ? $allSessionsByVenue[0] : null;
            
            // Return the data
            return [
                'totalSessions' => $totalSessions,
                'totalRevenue' => $totalRevenue,
                'totalPaid' => $totalPaid,
                'outstandingAmount' => $totalRevenue - $totalPaid,
                'totalUnpaidSessions' => $totalUnpaidSessions,
                'avgMonthlyRevenue' => $avgMonthlyRevenue,
                'monthlyData' => $monthlyData,
                'sessionsByType' => $allSessionsByType,
                'sessionsByVenue' => $allSessionsByVenue,
                'topCoaches' => array_slice($allTopCoaches, 0, 5), // Top 5 coaches
                'monthCount' => $monthCount,
                'topSessionType' => $topSessionType,
                'topVenue' => $topVenue,
                'bestMonth' => $bestMonth
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getPrivateSessionsDataRange: ' . $e->getMessage());
            throw $e; // Re-throw to be caught by the controller
        }
    }
    

    
    public function getEventBookingData($month) {
        // Parse the selected month to get month name and year
        $monthDate = strtotime($month . '-01');
        $monthNum = date('m', $monthDate);
        $year = date('Y', $monthDate);
        
        try {
            // Get total events for the month
            $this->db->query("SELECT COUNT(*) as totalEvents FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $totalEventsResult = $this->db->single();
            $totalEvents = $totalEventsResult ? $totalEventsResult->totalEvents : 0;
            
            // Get total revenue (confirmed and paid events)
            $this->db->query("SELECT SUM(payment) as totalRevenue FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              AND status = 'Confirmed' AND pay_status = 'Paid'");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $revenueResult = $this->db->single();
            $totalRevenue = $revenueResult && $revenueResult->totalRevenue ? $revenueResult->totalRevenue : 0;
            
            // Get potential revenue (confirmed but not paid yet)
            $this->db->query("SELECT SUM(payment) as potentialRevenue FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              AND status = 'Confirmed' AND pay_status = 'Pending'");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $potentialResult = $this->db->single();
            $potentialRevenue = $potentialResult && $potentialResult->potentialRevenue ? $potentialResult->potentialRevenue : 0;
            
            // Get events by status
            $this->db->query("SELECT status, COUNT(*) as count FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              GROUP BY status");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $statusResults = $this->db->resultSet();
            
            $eventsByStatus = [];
            foreach ($statusResults as $result) {
                $eventsByStatus[$result->status] = $result->count;
            }
            
            // Get events by payment status
            $this->db->query("SELECT pay_status, COUNT(*) as count FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              GROUP BY pay_status");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $payStatusResults = $this->db->resultSet();
            
            $eventsByPayStatus = [];
            foreach ($payStatusResults as $result) {
                $eventsByPayStatus[$result->pay_status] = $result->count;
            }
            
            // Get events by type
            $this->db->query("SELECT event_type, COUNT(*) as count, SUM(payment) as revenue 
                              FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              GROUP BY event_type");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $typeResults = $this->db->resultSet();
            
            $eventsByType = [];
            foreach ($typeResults as $result) {
                $eventsByType[] = [
                    'type' => $result->event_type,
                    'count' => $result->count,
                    'revenue' => $result->revenue
                ];
            }
            
            // Get daily event bookings
            $this->db->query("SELECT DAY(date) as day, COUNT(*) as count 
                              FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              GROUP BY DAY(date)");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $dailyResults = $this->db->resultSet();
            
            $dailyBookings = [];
            foreach ($dailyResults as $result) {
                $dailyBookings[] = [
                    'day' => $result->day,
                    'count' => $result->count
                ];
            }
            
            // Get recent events (limit to 10)
            $this->db->query("SELECT * FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              ORDER BY date DESC, time_from DESC 
                              LIMIT 10");
            $this->db->bind(':month', $monthNum);
            $this->db->bind(':year', $year);
            $recentEvents = $this->db->resultSet();
            
            // Get previous month data for comparison
            $prevMonthDate = strtotime('-1 month', $monthDate);
            $prevMonth = date('m', $prevMonthDate);
            $prevYear = date('Y', $prevMonthDate);
            
            $this->db->query("SELECT COUNT(*) as count FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year");
            $this->db->bind(':month', $prevMonth);
            $this->db->bind(':year', $prevYear);
            $prevMonthResult = $this->db->single();
            $prevMonthCount = $prevMonthResult ? $prevMonthResult->count : 0;
            
            $this->db->query("SELECT SUM(payment) as revenue FROM event 
                              WHERE MONTH(date) = :month AND YEAR(date) = :year 
                              AND status = 'Confirmed' AND pay_status = 'Paid'");
            $this->db->bind(':month', $prevMonth);
            $this->db->bind(':year', $prevYear);
            $prevRevenueResult = $this->db->single();
            $prevMonthRevenue = $prevRevenueResult && $prevRevenueResult->revenue ? $prevRevenueResult->revenue : 0;
            
            // Calculate growth percentages
            $bookingGrowth = $prevMonthCount > 0 ? 
                round((($totalEvents - $prevMonthCount) / $prevMonthCount) * 100, 1) : 0;
            
            $revenueGrowth = $prevMonthRevenue > 0 ? 
                round((($totalRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1) : 0;
            
            // Return the data
            return [
                'month' => date('F Y', $monthDate),
                'totalEvents' => $totalEvents,
                'totalRevenue' => $totalRevenue,
                'potentialRevenue' => $potentialRevenue,
                'eventsByStatus' => $eventsByStatus,
                'eventsByPayStatus' => $eventsByPayStatus,
                'eventsByType' => $eventsByType,
                'dailyBookings' => $dailyBookings,
                'recentEvents' => $recentEvents,
                'growth' => [
                    'bookings' => [
                        'current' => $totalEvents,
                        'previous' => $prevMonthCount,
                        'percentage' => $bookingGrowth
                    ],
                    'revenue' => [
                        'current' => $totalRevenue,
                        'previous' => $prevMonthRevenue,
                        'percentage' => $revenueGrowth
                    ]
                ]
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getEventBookingData: ' . $e->getMessage());
            
            // Return empty data structure as fallback
            return [
                'month' => date('F Y', $monthDate),
                'totalEvents' => 0,
                'totalRevenue' => 0,
                'potentialRevenue' => 0,
                'eventsByStatus' => [],
                'eventsByPayStatus' => [],
                'eventsByType' => [],
                'dailyBookings' => [],
                'recentEvents' => [],
                'growth' => [
                    'bookings' => ['current' => 0, 'previous' => 0, 'percentage' => 0],
                    'revenue' => ['current' => 0, 'previous' => 0, 'percentage' => 0]
                ]
            ];
        }
    }

    public function getEventBookingDataRange($startMonth, $endMonth) {
        // Parse the selected months to get month names and years
        $startDate = strtotime($startMonth . '-01');
        $endDate = strtotime($endMonth . '-01');
        
        try {
            // Generate all months in the range
            $monthsInRange = $this->getAllMonthsInRange($startDate, $endDate);
            
            // Initialize arrays to store monthly data
            $monthlyData = [];
            $totalEvents = 0;
            $totalConfirmedEvents = 0;
            $totalPaidEvents = 0;
            $totalRevenue = 0;
            $totalPotentialRevenue = 0;
            
            // Aggregate data for event types, statuses, and payment statuses
            $overallEventsByType = [];
            $overallEventsByStatus = [];
            $overallEventsByPayStatus = [];
            
            // For each month in the range, get event data
            foreach ($monthsInRange as $monthInfo) {
                $monthYear = $monthInfo['year'] . '-' . str_pad($monthInfo['number'], 2, '0', STR_PAD_LEFT);
                $monthDate = $monthYear . '-01';
                
                // Get monthly data
                $monthData = $this->getEventBookingData($monthYear);
                
                // Add to totals
                $totalEvents += $monthData['totalEvents'];
                $totalRevenue += $monthData['totalRevenue'];
                $totalPotentialRevenue += $monthData['potentialRevenue'];
                
                // Count confirmed and paid events
                $confirmedEvents = isset($monthData['eventsByStatus']['Confirmed']) ? $monthData['eventsByStatus']['Confirmed'] : 0;
                $paidEvents = isset($monthData['eventsByPayStatus']['Paid']) ? $monthData['eventsByPayStatus']['Paid'] : 0;
                
                $totalConfirmedEvents += $confirmedEvents;
                $totalPaidEvents += $paidEvents;
                
                // Aggregate event types
                if (isset($monthData['eventsByType']) && is_array($monthData['eventsByType'])) {
                    foreach ($monthData['eventsByType'] as $typeData) {
                        $typeFound = false;
                        foreach ($overallEventsByType as &$existingType) {
                            if ($existingType['type'] === $typeData['type']) {
                                $existingType['count'] += $typeData['count'];
                                $existingType['revenue'] += $typeData['revenue'];
                                $typeFound = true;
                                break;
                            }
                        }
                        
                        if (!$typeFound) {
                            $overallEventsByType[] = [
                                'type' => $typeData['type'],
                                'count' => $typeData['count'],
                                'revenue' => $typeData['revenue']
                            ];
                        }
                    }
                }
                
                // Aggregate event statuses
                if (isset($monthData['eventsByStatus']) && is_array($monthData['eventsByStatus'])) {
                    foreach ($monthData['eventsByStatus'] as $status => $count) {
                        if (!isset($overallEventsByStatus[$status])) {
                            $overallEventsByStatus[$status] = 0;
                        }
                        $overallEventsByStatus[$status] += $count;
                    }
                }
                
                // Aggregate payment statuses
                if (isset($monthData['eventsByPayStatus']) && is_array($monthData['eventsByPayStatus'])) {
                    foreach ($monthData['eventsByPayStatus'] as $status => $count) {
                        if (!isset($overallEventsByPayStatus[$status])) {
                            $overallEventsByPayStatus[$status] = 0;
                        }
                        $overallEventsByPayStatus[$status] += $count;
                    }
                }
                
                // Store all data for this month
                $monthlyData[$monthYear] = [
                    'display' => $monthInfo['display'],
                    'totalEvents' => $monthData['totalEvents'],
                    'totalRevenue' => $monthData['totalRevenue'],
                    'potentialRevenue' => $monthData['potentialRevenue'],
                    'eventsByStatus' => $monthData['eventsByStatus'],
                    'eventsByPayStatus' => $monthData['eventsByPayStatus'],
                    'eventsByType' => $monthData['eventsByType'],
                    'dailyBookings' => $monthData['dailyBookings']
                ];
            }
            
            // Sort event types by count
            usort($overallEventsByType, function($a, $b) {
                return $b['count'] - $a['count'];
            });
            
            // Find the month with the highest number of events
            $bestMonth = null;
            $highestEventCount = 0;
            foreach ($monthlyData as $monthKey => $monthData) {
                if ($monthData['totalEvents'] > $highestEventCount) {
                    $highestEventCount = $monthData['totalEvents'];
                    $bestMonth = $monthData;
                }
            }
            
            // Find the month with the highest revenue
            $bestRevenueMonth = null;
            $highestRevenue = 0;
            foreach ($monthlyData as $monthKey => $monthData) {
                if ($monthData['totalRevenue'] > $highestRevenue) {
                    $highestRevenue = $monthData['totalRevenue'];
                    $bestRevenueMonth = $monthData;
                }
            }
            
            // Calculate average monthly revenue
            $monthCount = count($monthlyData);
            $avgMonthlyRevenue = $monthCount > 0 ? $totalRevenue / $monthCount : 0;
            
            // Get top event type
            $topEventType = !empty($overallEventsByType) ? $overallEventsByType[0] : null;
            
            // Return the data
            return [
                'totalEvents' => $totalEvents,
                'totalConfirmedEvents' => $totalConfirmedEvents,
                'totalPaidEvents' => $totalPaidEvents,
                'totalRevenue' => $totalRevenue,
                'totalPotentialRevenue' => $totalPotentialRevenue,
                'avgMonthlyRevenue' => $avgMonthlyRevenue,
                'monthlyData' => $monthlyData,
                'overallEventsByType' => $overallEventsByType,
                'overallEventsByStatus' => $overallEventsByStatus,
                'overallEventsByPayStatus' => $overallEventsByPayStatus,
                'monthCount' => $monthCount,
                'topEventType' => $topEventType,
                'bestMonth' => $bestMonth,
                'bestRevenueMonth' => $bestRevenueMonth,
                'startMonth' => date('F Y', $startDate),
                'endMonth' => date('F Y', $endDate)
            ];
        } catch (Exception $e) {
            // Log the error
            error_log('Error in getEventBookingDataRange: ' . $e->getMessage());
            
            // Return empty data structure as fallback
            return [
                'totalEvents' => 0,
                'totalConfirmedEvents' => 0,
                'totalPaidEvents' => 0,
                'totalRevenue' => 0,
                'totalPotentialRevenue' => 0,
                'avgMonthlyRevenue' => 0,
                'monthlyData' => [],
                'overallEventsByType' => [],
                'overallEventsByStatus' => [],
                'overallEventsByPayStatus' => [],
                'monthCount' => 0,
                'topEventType' => null,
                'bestMonth' => null,
                'bestRevenueMonth' => null,
                'startMonth' => date('F Y', $startDate),
                'endMonth' => date('F Y', $endDate),
                'error' => true,
                'errorMessage' => 'Database error: ' . $e->getMessage(),
                'errorDetails' => 'There appears to be an issue with the database. Please contact the system administrator.'
            ];
        }
    }
    
    
}