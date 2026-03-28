<div class="page-header">
    <div class="header-meta">
        <h1>Mon Catalogue (Fournisseur)</h1>
        <p>Suivi en temps réel des stocks de vos produits fournis.</p>
    </div>
</div>

<div class="inventory-container glass" style="padding: 2rem; border-radius: 1.2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Stock Actuel</th>
                    <th>Seuil d'Alerte</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $prod): ?>
                    <?php if ($prod['supplier_id']): ?>
                    <tr>
                        <td><strong><?= $prod['name'] ?></strong></td>
                        <td><?= $prod['category_name'] ?></td>
                        <td>
                             <span class="badge <?= $prod['stock_quantity'] <= $prod['alert_threshold'] ? 'badge-low' : 'badge-ok' ?>">
                                <?= $prod['stock_quantity'] ?>
                             </span>
                        </td>
                        <td><?= $prod['alert_threshold'] ?></td>
                        <td>
                            <?php if($prod['stock_quantity'] <= $prod['alert_threshold']): ?>
                                <span style="color: var(--danger)"><i class="fas fa-exclamation-triangle"></i> Réapprovisionnement Requis</span>
                            <?php else: ?>
                                <span style="color: var(--success)"><i class="fas fa-check-circle"></i> Stock OK</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
