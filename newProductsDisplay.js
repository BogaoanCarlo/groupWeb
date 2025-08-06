document.addEventListener("DOMContentLoaded", () => {
    const cardContainer = document.getElementById("cardContainer");
    const addCardBtn = document.getElementById("addCardBtn");
    const savedCards = JSON.parse(localStorage.getItem("cards")) || [];
    const isProductsPage = window.location.pathname.includes('products.php');
    
    // Hide Add Card button on products page
    if (isProductsPage && addCardBtn) {
        addCardBtn.style.display = 'none';
    }

    // Load saved cards
    savedCards.forEach(contents => {
        if (contents.length > 0) {
            addCard(Array.isArray(contents) ? contents : ["", ""]);
        }
    });

    // Only allow adding cards on non-products pages
    if (!isProductsPage && addCardBtn) {
        addCardBtn.addEventListener("click", () => addCard(["", ""]));
    }

    function addCard(contents) {
        const cardDiv = document.createElement("div");
        cardDiv.classList.add("col-md-4", "mb-3");
        
        cardDiv.innerHTML = `
        <div class="card" style="height: 400px; background-color: #2962ff;">
            <div class="card-body">
                <center><p style="color:white;margin:5px">image</p></center>
                ${contents.map(content => `
                    <textarea class="form-control mb-2" ${isProductsPage ? 'readonly' : ''}>${content}</textarea>
                `).join("")}
                <div class="d-flex align-items-center" style="color: gold;">
                    <span>0 ★★★★★</span>
                    <span style="margin-left: 5px; color: white;">0 sold</span>
                </div>
                <div class="d-flex align-items-center mt-2">
                    <div style="color: white; margin-top: 5px;">In stock:
                        <span id="stock-count-tomb-raider">0</span>
                    </div>
                </div>
                <div class="button-container mt-auto d-flex justify-content-center">
                    <button class="btn btn-success buy-now btn-sm" style="font-size: 0.8em; white-space: nowrap;">Buy Now</button>
                    <button class="btn btn-light add-to-cart btn-sm" style="font-size: 0.8em; white-space: nowrap;">Add to Cart</button>
                </div>
                <!-- Admin buttons (hidden on products page) -->
                <div class="admin-buttons" style="display: ${isProductsPage ? 'none' : 'block'}; margin-top: 10px;">
                    <button class="btn btn-primary saveBtn">Save</button>
                    <button class="btn btn-danger removeBtn">Remove</button>
                </div>
            </div>
        </div>
        `;
        
        cardContainer.appendChild(cardDiv);

        // Only set up admin functionality on non-products pages
        if (!isProductsPage) {
            const saveBtn = cardDiv.querySelector(".saveBtn");
            const removeBtn = cardDiv.querySelector(".removeBtn");
            const textAreas = cardDiv.querySelectorAll("textarea");
            
            saveBtn.addEventListener("click", saveCards);
            removeBtn.addEventListener("click", () => {
                let allCards = JSON.parse(localStorage.getItem("cards")) || [];
                const cardIndex = Array.from(document.querySelectorAll(".card")).indexOf(cardDiv);
                allCards.splice(cardIndex, 1);
                localStorage.setItem("cards", JSON.stringify(allCards));
                cardDiv.remove();
            });
            
            textAreas.forEach(textarea => textarea.addEventListener("input", saveCards));
        }
    }

    function saveCards() {
        const allCards = Array.from(document.querySelectorAll(".card")).map(card =>
            Array.from(card.querySelectorAll("textarea")).map(textarea => textarea.value)
        );
        localStorage.setItem("cards", JSON.stringify(allCards));
    }
});