<div class="page-header">
    <div class="header-meta">
        <h1>Gestion du Catalogue</h1>
        <p>Gérez vos produits, prix et niveaux de stock.</p>
    </div>
    <div class="header-actions">
        <a href="<?= BASE_URL ?>/products/add" class="btn-primary" style="text-decoration: none; padding: 0.8rem 1.5rem;">
            <i class="fas fa-plus"></i> Nouveau Produit
        </a>
    </div>
</div>

<div class="products-container glass" style="padding: 2rem; border-radius: 1.2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Prix Achat</th>
                    <th>Prix Vente</th>
                    <th>Stock</th>
                    <th>Seuil</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($products)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 3rem;">Aucun produit trouvé.</td>
                </tr>
                <?php else: ?>
                    <?php foreach($products as $prod): ?>
                    <tr>
                        <td>
                            <strong><?= $prod['name'] ?></strong><br>
                            <small class="text-muted"><?= $prod['supplier_name'] ?? 'Sans fournisseur' ?></small>
                        </td>
                        <td><span class="badge glass"><?= $prod['category_name'] ?></span></td>
                        <td><?= number_format($prod['purchase_price'], 2, ',', ' ') ?> €</td>
                        <td><strong><?= number_format($prod['selling_price'], 2, ',', ' ') ?> €</strong></td>
                        <td>
                            <span class="badge <?= $prod['stock_quantity'] <= $prod['alert_threshold'] ? 'badge-low' : 'badge-ok' ?>">
                                <?= $prod['stock_quantity'] ?>
                            </span>
                        </td>
                        <td><?= $prod['alert_threshold'] ?></td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="<?= BASE_URL ?>/products/edit?id=<?= $prod['id'] ?>" class="glass" style="padding: 0.5rem; border-radius: 0.4rem; color: var(--accent-primary);"><i class="fas fa-edit"></i></a>
                                <a href="<?= BASE_URL ?>/products/delete?id=<?= $prod['id'] ?>" class="glass" onclick="return confirm('Supprimer ce produit ?')" style="padding: 0.5rem; border-radius: 0.4rem; color: var(--danger);"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
