document.addEventListener("DOMContentLoaded", () => {
    const products = document.querySelectorAll(".product");
    const container = document.getElementById("product-container");
    const paginationContainer = document.getElementById("pagination-container");

    const productsPerPage = 6; // Number of products per page
    let currentPage = 1;

    // Function to render pagination buttons
    function renderPagination() {
        const totalPages = Math.ceil(products.length / productsPerPage);
    
        paginationContainer.innerHTML = ""; // Clear previous pagination buttons
    
        for (let i = 1; i <= totalPages; i++) {
            const button = document.createElement("button");
            button.textContent = i;
    
            // Only add the "active" class if the button is the current page
            if (i === currentPage) {
                button.classList.add("active");
            }
    
            button.addEventListener("click", () => {
                currentPage = i; // Update current page on button click
                renderProducts();
                renderPagination();
            });
    
            paginationContainer.appendChild(button);
        }
    }
    

    // Function to render products for the current page
    function renderProducts() {
        container.innerHTML = ""; // Clear current products

        const start = (currentPage - 1) * productsPerPage;
        const end = start + productsPerPage;

        // Slice products based on current page
        const visibleProducts = Array.from(products).slice(start, end);

        // Append products to the container
        visibleProducts.forEach(product => {
            container.appendChild(product);
        });
    }

    // Initial render of products and pagination
    renderProducts();
    renderPagination();
});
