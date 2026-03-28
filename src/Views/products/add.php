<div class="page-header">
    <div class="header-meta">
        <h1>Ajouter un Produit</h1>
        <p>Enregistrez une nouvelle référence dans le catalogue.</p>
    </div>
    <div class="header-actions">
        <a href="<?= BASE_URL ?>/products" class="glass" style="text-decoration: none; padding: 0.8rem 1.5rem; color: var(--text-muted);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="add-product-container glass" style="padding: 2.5rem; border-radius: 1.5rem; max-width: 900px; margin: 0 auto;">
    <form action="<?= BASE_URL ?>/products/save" method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Section Informations Générales -->
            <div class="form-section">
                <h3 style="margin-bottom: 2rem; color: var(--accent-primary);">Informations Générales</h3>
                <div class="form-group">
                    <label for="name">Nom du Produit</label>
                    <input type="text" id="name" name="name" placeholder="Ex: Souris Gamer MX500" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="..." style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border-card); border-radius: 0.8rem; padding: 1rem; color: #fff; height: 100px;"></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="category_id">Catégorie</label>
                        <select id="category_id" name="category_id" style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border-card); border-radius: 0.8rem; padding: 0.8rem; color: #fff;">
                            <option value="">Sélectionner...</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="supplier_id">Fournisseur</label>
                        <select id="supplier_id" name="supplier_id" style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border-card); border-radius: 0.8rem; padding: 0.8rem; color: #fff;">
                            <option value="">Sélectionner...</option>
                            <?php foreach($suppliers as $sup): ?>
                                <option value="<?= $sup['id'] ?>"><?= $sup['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section Tarification & Stock -->
            <div class="form-section">
                <h3 style="margin-bottom: 2rem; color: var(--accent-primary);">Tarification & Stock</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="purchase_price">Prix d'Achat (€)</label>
                        <input type="number" step="0.01" id="purchase_price" name="purchase_price" required>
                    </div>
                    <div class="form-group">
                        <label for="selling_price">Prix de Vente (€)</label>
                        <input type="number" step="0.01" id="selling_price" name="selling_price" required>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="stock_quantity">Quantité Initiale</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" required>
                    </div>
                    <div class="form-group">
                        <label for="alert_threshold">Seuil d'Alerte</label>
                        <input type="number" id="alert_threshold" name="alert_threshold" value="5" required>
                    </div>
                </div>
                
                <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn-primary" style="padding: 1rem 3rem;">
                        Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
