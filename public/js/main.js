let cart = [];

/**
 * Add product to cart
 */
function addToCart(id, name, price, stock) {
    const existing = cart.find(item => item.product_id === id);
    if (existing) {
        if (existing.quantity >= stock) {
            alert("Stock insuffisant !");
            return;
        }
        existing.quantity++;
    } else {
        if (stock <= 0) {
            alert("Stock épuisé !");
            return;
        }
        cart.push({
            product_id: id,
            name: name,
            unit_price: price,
            quantity: 1
        });
    }
    renderCart();
}

/**
 * Remove product from cart
 */
function removeFromCart(id) {
    cart = cart.filter(item => item.product_id !== id);
    renderCart();
}

/**
 * Render cart items and total
 */
function renderCart() {
    const cartContainer = document.getElementById('cartItems');
    const emptyMsg = document.getElementById('emptyCartMsg');
    const totalDisplay = document.getElementById('cartTotal');
    const checkoutBtn = document.getElementById('checkoutBtn');

    if (cart.length === 0) {
        emptyMsg.style.display = 'block';
        cartContainer.innerHTML = '';
        totalDisplay.innerText = '0,00 €';
        checkoutBtn.disabled = true;
        return;
    }

    emptyMsg.style.display = 'none';
    cartContainer.innerHTML = cart.map(item => `
        <div class="cart-item fade-in">
            <div class="item-info">
                <strong>${item.name}</strong><br>
                <small class="text-muted">${item.quantity} x ${item.unit_price.toFixed(2)} €</small>
            </div>
            <div class="item-actions">
                <button onclick="removeFromCart(${item.product_id})" style="border: none; background: transparent; color: var(--danger); cursor: pointer;">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
        </div>
    `).join('');

    const total = cart.reduce((sum, item) => sum + (item.unit_price * item.quantity), 0);
    totalDisplay.innerText = total.toFixed(2).replace('.', ',') + ' €';
    checkoutBtn.disabled = false;
}

/**
 * Validate sale (AJAX)
 */
async function validateSale() {
    if (cart.length === 0) return;

    const checkoutBtn = document.getElementById('checkoutBtn');
    checkoutBtn.innerText = "Traitement...";
    checkoutBtn.disabled = true;

    const total = cart.reduce((sum, item) => sum + (item.unit_price * item.quantity), 0);
    const saleData = {
        items: cart,
        total_price: total
    };

    try {
        const response = await fetch(BASE_URL + '/sales/submit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(saleData)
        });

        const result = await response.json();
        
        if (result.success) {
            alert("Vente validée avec succès !");
            cart = [];
            renderCart();
            // Optional: Reload product list to refresh stock counts
            location.reload(); 
        } else {
            alert("Erreur: " + result.error);
            checkoutBtn.innerText = "Valider la Vente";
            checkoutBtn.disabled = false;
        }
    } catch (err) {
        console.error(err);
        alert("Une erreur technique est survenue.");
        checkoutBtn.innerText = "Valider la Vente";
        checkoutBtn.disabled = false;
    }
}

/**
 * Search functionality
 */
const searchInput = document.getElementById('productSearch');
if (searchInput) {
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('.product-item');
        
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
}
