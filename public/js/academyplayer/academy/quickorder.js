document.addEventListener("DOMContentLoaded", () => {
    // Get modal elements
    const modal = document.getElementById("quickOrderModal");
    const itemContainer = document.getElementById("quickOrderItem");
    const totalElement = document.getElementById("quickOrderTotal");
    const quantityInput = document.getElementById("quick-quantity");
    const increaseBtn = document.getElementById("increase-btn");
    const decreaseBtn = document.getElementById("decrease-btn");
    const confirmBtn = document.getElementById("confirmQuickOrder");
    const cancelBtn = document.getElementById("cancelQuickOrder");
    
    // Store current product data
    let currentProduct = null;
    
    // Add event listeners to all shopping bag icons or buy-now buttons
    document.querySelectorAll(".fa-shopping-bag, .buy-now").forEach(element => {
        element.addEventListener("click", function(e) {
            e.preventDefault();
            
            try {
                // Get product ID directly from the clicked element
                const productId = this.getAttribute("data-id") || this.dataset.id;
                console.log("Product ID:", productId);
                
                if (!productId) {
                    throw new Error("Could not find product ID");
                }
                
                // Find the product container - for your structure, it's a div with class "product-item"
                const productContainer = this.closest(".product-item");
                console.log("Product container:", productContainer);
                
                if (!productContainer) {
                    // If we can't find the container, fetch product details via AJAX
                    fetchProductDetailsAndShowModal(productId);
                    return;
                }
                
                // Let's log the HTML structure to debug
                console.log("Container HTML:", productContainer.innerHTML);
                
                // Find product name - adjust selectors based on your HTML structure
                let productName = "Product " + productId;
                // Try different selectors that might contain the product name
                const possibleNameSelectors = [
                    ".product-name", 
                    ".name", 
                    "h3", 
                    "h4", 
                    ".product-title",
                    ".title"
                ];
                
                for (const selector of possibleNameSelectors) {
                    const element = productContainer.querySelector(selector);
                    if (element) {
                        productName = element.textContent.trim();
                        break;
                    }
                }
                
                // If we still don't have a name, try to find any heading element
                if (productName === "Product " + productId) {
                    const headings = productContainer.querySelectorAll("h1, h2, h3, h4, h5, h6");
                    if (headings.length > 0) {
                        productName = headings[0].textContent.trim();
                    }
                }
                
                console.log("Product name:", productName);
                
                // Find price - adjust selectors based on your HTML structure
                let productPrice = 0;
                // Try different selectors that might contain the price
                const possiblePriceSelectors = [
                    ".product-price", 
                    ".price", 
                    ".amount",
                    ".cost"
                ];
                
                for (const selector of possiblePriceSelectors) {
                    const element = productContainer.querySelector(selector);
                    if (element) {
                        const priceText = element.textContent.trim();
                        // Extract numbers from the price text
                        const priceMatch = priceText.match(/[\d,]+(\.\d+)?/);
                        if (priceMatch) {
                            productPrice = parseFloat(priceMatch[0].replace(/,/g, ''));
                        }
                        break;
                    }
                }
                
                // If we still don't have a price, look for any text containing Rs. or ₹
                if (productPrice === 0) {
                    const allElements = productContainer.querySelectorAll("*");
                    for (const element of allElements) {
                        const text = element.textContent.trim();
                        if (text.includes("Rs.") || text.includes("₹")) {
                            const priceMatch = text.match(/[\d,]+(\.\d+)?/);
                            if (priceMatch) {
                                productPrice = parseFloat(priceMatch[0].replace(/,/g, ''));
                                break;
                            }
                        }
                    }
                }
                
                console.log("Product price:", productPrice);
                
                // Find image
                let productImage = "";
                const imageElement = productContainer.querySelector("img");
                if (imageElement) {
                    productImage = imageElement.src;
                }
                console.log("Product image:", productImage);
                
                // If we couldn't extract essential details, fetch from server
                if (productName === "Product " + productId || productPrice === 0) {
                    fetchProductDetailsAndShowModal(productId);
                    return;
                }
                
                // Show modal with product details
                showProductModal({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    image: productImage
                });
            } catch (error) {
                console.error("Error processing product:", error);
                // Fallback to AJAX if there's an error
                if (this.getAttribute("data-id") || this.dataset.id) {
                    fetchProductDetailsAndShowModal(this.getAttribute("data-id") || this.dataset.id);
                } else {
                    alert("Sorry, there was an error processing this product. Please try again.");
                }
            }
        });
    });
    
    // Function to fetch product details via AJAX and show modal
    async function fetchProductDetailsAndShowModal(productId) {
        try {
            console.log("Fetching product details for ID:", productId);
            const response = await fetch(`/GPA-FrontEnd/AcademyStore/getProductDetails?id=${productId}`);
            if (!response.ok) {
                throw new Error("Failed to fetch product details");
            }
            
            const product = await response.json();
            console.log("Fetched product details:", product);
            showProductModal(product);
        } catch (error) {
            console.error("Error fetching product details:", error);
            alert("Could not load product details. Please try again later.");
        }
    }
    
    // Function to show the modal with product details
    function showProductModal(product) {
        currentProduct = product;
        quantityInput.value = 1;
        updateModalContent();
        modal.style.display = "block";
    }
    
    // Update modal content based on current product and quantity
    function updateModalContent() {
        if (!currentProduct) return;
        
        const quantity = parseInt(quantityInput.value);
        const totalPrice = currentProduct.price * quantity;
        
        // Update item details
        itemContainer.innerHTML = `
            <div class="summary-item">
                ${currentProduct.image ? `<img src="${currentProduct.image}" alt="${currentProduct.name}" class="summary-image">` : ''}
                <div class="summary-details">
                    <h3>${currentProduct.name}</h3>
                    <p>Unit Price: Rs.${currentProduct.price.toLocaleString()}</p>
                </div>
            </div>
        `;
        
        // Update total
        totalElement.innerText = `Total: Rs.${totalPrice.toLocaleString()}`;
    }
    
    // Quantity increment button
    increaseBtn.addEventListener("click", () => {
        quantityInput.value = parseInt(quantityInput.value) + 1;
        updateModalContent();
    });
    
    // Quantity decrement button
    decreaseBtn.addEventListener("click", () => {
        const currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
            updateModalContent();
        }
    });
    
    // Quantity input change
    quantityInput.addEventListener("change", () => {
        // Ensure minimum value is 1
        if (parseInt(quantityInput.value) < 1) {
            quantityInput.value = 1;
        }
        updateModalContent();
    });
    
    // Confirm order button
    confirmBtn.addEventListener("click", async () => {
        if (!currentProduct) return;
        
        const quantity = parseInt(quantityInput.value);
        
        try {
            // First add to cart
            const response = await fetch("/GPA-FrontEnd/AcademyStore/quickCheckout", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: `productId=${currentProduct.id}&quantity=${quantity}`,
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Redirect to payment page with the total amount
                const total = currentProduct.price * quantity;
                window.location.href = `/GPA-FrontEnd/Pages/paymentCheckOut?total=${total}`;
            } else {
                alert("Error: " + (result.message || "Failed to process order"));
            }
        } catch (error) {
            console.error("Error processing order:", error);
            alert("An error occurred while processing your order.");
        }
    });
    
    // Cancel button
    cancelBtn.addEventListener("click", () => {
        modal.style.display = "none";
    });
    
    // Close modal if clicked outside
    window.addEventListener("click", (event) => {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });
});// Get modal elements
const modal = document.getElementById("quickOrderModal");
const itemContainer = document.getElementById("quickOrderItem");
const totalElement = document.getElementById("quickOrderTotal");
const quantityInput = document.getElementById("quick-quantity");
const increaseBtn = document.getElementById("increase-btn");
const decreaseBtn = document.getElementById("decrease-btn");
const confirmBtn = document.getElementById("confirmQuickOrder");
const cancelBtn = document.getElementById("cancelQuickOrder");

// Store current product data
let currentProduct = null;

// Function to get product details from element
function getProductDetails(element) {
    const productId = element.getAttribute("data-id") || element.dataset.id;
    const productContainer = element.closest(".product-item");
    const productName = getProductTitle(productContainer);
    const productPrice = getProductPrice(productContainer);
    const productImage = getProductImage(productContainer);

    return {
        id: productId,
        name: productName,
        price: productPrice,
        image: productImage
    };
}

// Function to get product title
function getProductTitle(container) {
    const possibleNameSelectors = [
        ".product-name",
        ".name",
        "h3",
        "h4",
        ".product-title",
        ".title"
    ];

    for (const selector of possibleNameSelectors) {
        const element = container.querySelector(selector);
        if (element) {
            return element.textContent.trim();
        }
    }

    const headings = container.querySelectorAll("h1, h2, h3, h4, h5, h6");
    if (headings.length > 0) {
        return headings[0].textContent.trim();
    }

    return "Product " + container.getAttribute("data-id") || container.dataset.id;
}

// Function to get product price
function getProductPrice(container) {
    const possiblePriceSelectors = [
        ".product-price",
        ".price",
        ".amount",
        ".cost"
    ];

    for (const selector of possiblePriceSelectors) {
        const element = container.querySelector(selector);
        if (element) {
            const priceText = element.textContent.trim();
            const priceMatch = priceText.match(/[\d,]+(\.\d+)?/);
            if (priceMatch) {
                return parseFloat(priceMatch[0].replace(/,/g, ''));
            }
        }
    }

    const allElements = container.querySelectorAll("*");
    for (const element of allElements) {
        const text = element.textContent.trim();
        if (text.includes("Rs.") || text.includes("₹")) {
            const priceMatch = text.match(/[\d,]+(\.\d+)?/);
            if (priceMatch) {
                return parseFloat(priceMatch[0].replace(/,/g, ''));
            }
        }
    }

    return 0;
}

// Function to get product image
function getProductImage(container) {
    const imageElement = container.querySelector("img");
    if (imageElement) {
        return imageElement.src;
    }

    return "";
}

// Function to fetch product details via AJAX and show modal
async function fetchProductDetailsAndShowModal(productId) {
    try {
        const response = await fetch(`/GPA-FrontEnd/AcademyStore/getProductDetails?id=${productId}`);
        if (!response.ok) {
            throw new Error("Failed to fetch product details");
        }

        const product = await response.json();
        showProductModal(product);
    } catch (error) {
        console.error("Error fetching product details:", error);
        alert("Could not load product details. Please try again later.");
    }
}

// Function to show the modal with product details
function showProductModal(product) {
    currentProduct = product;
    quantityInput.value = 1;
    updateModalContent();
    modal.style.display = "block";
}

// Update modal content based on current product and quantity
function updateModalContent() {
    if (!currentProduct) return;

    const quantity = parseInt(quantityInput.value);
    const totalPrice = currentProduct.price * quantity;

    // Update item details
    itemContainer.innerHTML = `
        <div class="summary-item">
            ${currentProduct.image ? `<img src="${currentProduct.image}" alt="${currentProduct.name}" class="summary-image">` : ''}
            <div class="summary-details">
                <h3>${currentProduct.name}</h3>
                <p>Unit Price: Rs.${currentProduct.price.toLocaleString()}</p>
            </div>
        </div>
    `;

    // Update total
    totalElement.innerText = `Total: Rs.${totalPrice.toLocaleString()}`;
}

// Add event listeners to all shopping bag icons or buy-now buttons
document.querySelectorAll(".fa-shopping-bag, .buy-now").forEach(element => {
    element.addEventListener("click", function(e) {
        e.preventDefault();

        try {
            const product = getProductDetails(this);
            if (product.name === "Product " + product.id || product.price === 0) {
                fetchProductDetailsAndShowModal(product.id);
                return;
            }

            showProductModal(product);
        } catch (error) {
            console.error("Error processing product:", error);
            // Fallback to AJAX if there's an error
            if (this.getAttribute("data-id") || this.dataset.id) {
                fetchProductDetailsAndShowModal(this.getAttribute("data-id") || this.dataset.id);
            } else {
                alert("Sorry, there was an error processing this product. Please try again.");
            }
        }
    });
});

// Quantity increment button
increaseBtn.addEventListener("click", () => {
    quantityInput.value = parseInt(quantityInput.value) + 1;
    updateModalContent();
});

// Quantity decrement button
decreaseBtn.addEventListener("click", () => {
    const currentValue = parseInt(quantityInput.value);
    if (currentValue > 1) {
        quantityInput.value = currentValue - 1;
        updateModalContent();
    }
});

// Quantity input change
quantityInput.addEventListener("change", () => {
    // Ensure minimum value is 1
    if (parseInt(quantityInput.value) < 1) {
        quantityInput.value = 1;
    }
    updateModalContent();
});

// Confirm order button
confirmBtn.addEventListener("click", async () => {
    if (!currentProduct) return;

    const quantity = parseInt(quantityInput.value);

    try {
        // First add to cart
        const response = await fetch("/GPA-FrontEnd/AcademyStore/quickCheckout", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
            },
            body: `productId=${currentProduct.id}&quantity=${quantity}`,
        });

        const result = await response.json();

        if (result.success) {
            // Redirect to payment page with the total amount
            const total = currentProduct.price * quantity;
            window.location.href = `/GPA-FrontEnd/Pages/paymentCheckOut?total=${total}`;
        } else {
            alert("Error: " + (result.message || "Failed to process order"));
        }
    } catch (error) {
        console.error("Error processing order:", error);
        alert("An error occurred while processing your order.");
    }
});

// Cancel button
cancelBtn.addEventListener("click", () => {
    modal.style.display = "none";
});

// Close modal if clicked outside
window.addEventListener("click", (event) => {
    if (event.target === modal) {
        modal.style.display = "none";
    }
});