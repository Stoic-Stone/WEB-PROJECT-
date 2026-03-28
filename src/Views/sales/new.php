<div class="page-header">
    <div class="header-meta">
        <h1>Interface de Vente</h1>
        <p>Composez un panier pour le client.</p>
    </div>
</div>

<div class="sales-grid" style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem;">
    <!-- Product Catalogue -->
    <section class="catalogue glass" style="padding: 2rem; border-radius: 1.2rem;">
        <div class="search-bar" style="margin-bottom: 2rem;">
            <input type="text" id="productSearch" placeholder="Rechercher un produit (Nom, Catégorie...)" class="" style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border-card); padding: 1rem; border-radius: 0.8rem; color: #fff;">
        </div>
        
        <div class="products-list-scrollable" style="height: 500px; overflow-y: auto;">
            <table id="productTable">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $prod): ?>
                    <tr class="product-item">
                        <td>
                            <strong><?= $prod['name'] ?></strong><br>
                            <small class="text-muted"><?= $prod['category_name'] ?></small>
                        </td>
                        <td><?= number_format($prod['selling_price'], 2, ',', ' ') ?> €</td>
                        <td>
                            <span class="badge <?= $prod['stock_quantity'] <= $prod['alert_threshold'] ? 'badge-low' : 'badge-ok' ?>">
                                <?= $prod['stock_quantity'] ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn-add glass" 
                                    onclick="addToCart(<?= $prod['id'] ?>, '<?= htmlspecialchars($prod['name']) ?>', <?= $prod['selling_price'] ?>, <?= $prod['stock_quantity'] ?>)"
                                    style="padding: 0.5rem 1rem; border-radius: 0.5rem; border: none; background: rgba(124, 77,255, 0.2); color: var(--accent-primary); cursor: pointer;">
                                <i class="fas fa-plus"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="cart-section glass" style="padding: 2rem; border-radius: 1.2rem; display: flex; flex-direction: column;">
        <h3 style="margin-bottom: 2rem;"><i class="fas fa-shopping-basket"></i> Panier Client</h3>
        
        <div class="cart-items" id="cartItems" style="flex-grow: 1; overflow-y: auto;">
            <!-- Cart items injected here -->
            <p id="emptyCartMsg" style="text-align: center; color: var(--text-muted); margin-top: 2rem;">Le panier est vide.</p>
        </div>

        <div class="cart-summary" style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border-card);">
            <div style="display: flex; justify-content: space-between; font-size: 1.5rem; font-weight: 700;">
                <span>Total (TTC)</span>
                <span id="cartTotal">0,00 €</span>
            </div>
            
            <button id="checkoutBtn" class="btn-primary" style="margin-top: 2rem;" disabled onclick="validateSale()">
                Valider la Vente
            </button>
        </div>
    </section>
</div>

<style>
.product-item { transition: all 0.3s ease; }
.product-item:hover { background: rgba(255,255,255,0.05); }
.cart-item { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px dotted var(--border-card); }
</style>
