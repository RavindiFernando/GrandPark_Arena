document.addEventListener("DOMContentLoaded", () => {
  // Select all cart items
  const cartItems = document.querySelectorAll(".cart-item");

  // Handle quantity changes
  document.querySelectorAll(".quantity-input").forEach((input) => {
    input.addEventListener("change", async function () {
      const cartItemId =
        this.closest(".cart-item").querySelector(".fa-trash-alt").dataset
          .itemId;
      const quantity = this.value;

      const response = await fetch("/GPA-FrontEnd/Cart/updateQuantity", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `cartItemId=${cartItemId}&quantity=${quantity}`,
      });

      if (response.ok) {
        location.reload();
      }
    });
  });

  // Handle increment/decrement buttons
  document.querySelectorAll(".quantity-btn").forEach((button) => {
    button.addEventListener("click", function () {
      const input = this.parentElement.querySelector(".quantity-input");
      const currentValue = parseInt(input.value);

      if (this.textContent === "+") {
        input.value = currentValue + 1;
      } else if (currentValue > 1) {
        input.value = currentValue - 1;
      }

      input.dispatchEvent(new Event("change"));
    });
  });

  // Handle delete buttons
  document.querySelectorAll(".fa-trash-alt").forEach((deleteBtn) => {
    deleteBtn.addEventListener("click", async function () {
      const cartItemId = this.dataset.itemId;

      if (confirm("Are you sure you want to remove this item?")) {
        const response = await fetch("/GPA-FrontEnd/Cart/deleteItem", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: `cartItemId=${cartItemId}`,
        });

        if (response.ok) {
          window.location.href = "/GPA-FrontEnd/Cart";
        }
      }
    });
  });

  // Handle search functionality
  const searchBar = document.getElementById("search-bar");
  if (searchBar) {
    searchBar.addEventListener("input", () => {
      const searchValue = searchBar.value.toLowerCase();
      cartItems.forEach((item) => {
        const itemName = item
          .querySelector("td:nth-child(2)")
          .innerText.toLowerCase();
        item.style.display = itemName.includes(searchValue) ? "" : "none";
      });
    });
  }

  
// Checkout button handler
// Checkout button handler
const checkoutBtn = document.querySelector('.checkout-btn');
if (checkoutBtn) {
    checkoutBtn.addEventListener('click', () => {
        const modal = document.getElementById('orderSummaryModal');
        const itemsList = document.getElementById('itemsList');
        const modalTotal = document.getElementById('modalTotal');
        let totalAmount = 0;
        
        itemsList.innerHTML = '';
        document.querySelectorAll('.cart-item').forEach(item => {
            const checkbox = item.querySelector('.check_box');
            if (checkbox && checkbox.checked) {
                const name = item.querySelector('td:nth-child(2)').innerText;
                const quantity = parseInt(item.querySelector('.quantity-input').value);
                const unitPrice = parseFloat(item.querySelector('td:nth-child(3)').innerText
                    .replace('Rs.', '')
                    .replace(/,/g, '')
                    .trim());
                const itemTotal = unitPrice * quantity;
                
                totalAmount += itemTotal;
                
                itemsList.innerHTML += `
                    <div class="summary-item">
                        <span>${name} x ${quantity}</span>
                        <span>Rs.${itemTotal.toLocaleString()}</span>
                    </div>
                `;
            }
        });
        
        modalTotal.innerText = `Total: Rs.${totalAmount.toLocaleString()}`;
        modal.style.display = 'block';
    });
}


// Add this debugging code to the confirmCheckout button handler
const confirmCheckoutBtn = document.getElementById("confirmCheckout");
if (confirmCheckoutBtn) {
    confirmCheckoutBtn.addEventListener("click", () => {
        const totalElement = document.querySelector('#modalTotal');
        // Get all selected item IDs
        const selectedItems = [];
        document.querySelectorAll('.cart-item').forEach(item => {
            const checkbox = item.querySelector('.check_box');
            if (checkbox && checkbox.checked) {
                const itemId = item.querySelector('.fa-trash-alt').dataset.itemId;
                selectedItems.push(itemId);
            }
        });
        
        console.log("Selected items:", selectedItems); // Debug log
        
        if (totalElement) {
            const total = totalElement.innerText
                .replace('Total: Rs.', '')
                .replace(/,/g, '');
            console.log("Total amount:", total); // Debug log
            
            // Store the selected items in localStorage as a backup
            localStorage.setItem('selectedCartItems', JSON.stringify(selectedItems));
            
            window.location.href = `/GPA-FrontEnd/Pages/paymentCheckOut?total=${total}&items=${selectedItems.join(',')}`;
        }
    });
}


  // Cancel checkout button handler
  const cancelCheckoutBtn = document.getElementById("cancelCheckout");
  if (cancelCheckoutBtn) {
    cancelCheckoutBtn.addEventListener("click", () => {
      document.getElementById("orderSummaryModal").style.display = "none";
      window.location.href = "/GPA-FrontEnd/Cart";
    });
  }

  // Close modal if clicked outside
  window.addEventListener("click", (event) => {
    const modal = document.getElementById("orderSummaryModal");
    if (event.target === modal) {
      modal.style.display = "none";
    }
  });

  // Handle view orders button
  const viewOrdersBtn = document.getElementById("view-orders-btn");
  if (viewOrdersBtn) {
    viewOrdersBtn.addEventListener("click", () => {
      window.location.href = "/GPA-FrontEnd/AllControllers/orderhistory";
    });
  }
});