document.addEventListener('DOMContentLoaded', function() {
    const fetchOrders = async (status) => {
        try {
            const response = await fetch(`${URLROOT}/order/filterByStatus/${status}`);
            const orders = await response.json();
            updateOrderDisplay(orders);
        } catch (error) {
            console.error('Error fetching orders:', error);
        }
    };

    const updateOrderDisplay = (orders) => {
        const container = document.getElementById('orderContainer');
        container.innerHTML = '';
        
        let currentOrderId = '';
        orders.forEach(order => {
            // Create and append order cards using the same structure as in the view
            // This will maintain consistency with the HTML structure
        });
    };

    // Initialize with processing orders
    fetchOrders('processing');
});
