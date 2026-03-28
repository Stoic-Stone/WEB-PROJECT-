<div class="page-header">
    <div class="header-meta">
        <h1>Dashboard</h1>
        <p>Bienvenue, <?= $_SESSION['full_name']; ?> (<?= ucfirst($_SESSION['role']); ?>)</p>
    </div>
    <div class="header-actions">
        <span class="badge badge-ok">En Ligne</span>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card glass fade-in" style="animation-delay: 0.1s">
        <p class="stat-title">Chiffre d'Affaires Global</p>
        <p class="stat-value"><?= number_format($revenue, 2, ',', ' '); ?> €</p>
        <p class="stat-subtitle" style="color: var(--success)">Ventes ce mois: <?= number_format($stats['monthly_revenue'], 2, ',', ' '); ?> €</p>
    </div>
    <div class="stat-card glass fade-in" style="animation-delay: 0.2s">
        <p class="stat-title">Valeur du Stock (Vente)</p>
        <p class="stat-value"><?= number_format($inventory['total_value'] ?? 0, 2, ',', ' '); ?> €</p>
        <p class="stat-subtitle">Profit potentiel: <?= number_format($inventory['potential_profit'] ?? 0, 2, ',', ' '); ?> €</p>
    </div>
    <div class="stat-card glass fade-in" style="animation-delay: 0.3s">
        <p class="stat-title">Performance Aujourd'hui</p>
        <p class="stat-value"><?= number_format($stats['daily_revenue'], 2, ',', ' '); ?> €</p>
        <p class="stat-subtitle"><?= $stats['sales_today_count'] ?> vente(s) réalisée(s)</p>
    </div>
    <div class="stat-card glass fade-in" style="animation-delay: 0.4s">
        <p class="stat-title">Stock & Ruptures</p>
        <p class="stat-value" style="color: <?= count($lowStock) > 0 ? 'var(--danger)' : 'var(--success)' ?>">
            <?= count($lowStock); ?> Alertes
        </p>
        <p class="stat-subtitle"><?= $productCount; ?> produits au total</p>
    </div>
</div>

<div class="dashboard-sections" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem;">
    <div class="left-column" style="display: flex; flex-direction: column; gap: 2rem;">
        <section class="recent-sales glass" style="padding: 2rem; border-radius: 1.2rem;">
            <h3 style="margin-bottom: 2rem;"><i class="fas fa-history"></i> Ventes Récentes</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Vendeur</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($recentSales)): ?>
                            <tr><td colspan="3" style="text-align: center; color: var(--text-muted)">Aucune vente enregistrée.</td></tr>
                        <?php else: ?>
                            <?php foreach($recentSales as $sale): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($sale['created_at'])) ?></td>
                                <td><?= $sale['seller_name'] ?></td>
                                <td><?= number_format($sale['total_price'], 2, ',', ' ') ?> €</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="top-products glass" style="padding: 2rem; border-radius: 1.2rem;">
            <h3 style="margin-bottom: 2rem;"><i class="fas fa-trophy"></i> Produits les plus vendus</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Quantité vendue</th>
                            <th>Revenu généré</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($topProducts)): ?>
                            <tr><td colspan="3" style="text-align: center; color: var(--text-muted)">Pas encore de données de vente.</td></tr>
                        <?php else: ?>
                            <?php foreach($topProducts as $tp): ?>
                            <tr>
                                <td><?= $tp['name'] ?></td>
                                <td><?= $tp['total_sold'] ?></td>
                                <td><?= number_format($tp['total_revenue'], 2, ',', ' ') ?> €</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <section class="low-stock glass" style="padding: 2rem; border-radius: 1.2rem; align-self: start;">
        <h3 style="margin-bottom: 2rem;"><i class="fas fa-triangle-exclamation"></i> Alertes Stock</h3>
        <div class="stock-alerts-list">
            <?php if(empty($lowStock)): ?>
                <p style="color: var(--text-muted)">Aucune alerte pour le moment.</p>
            <?php else: ?>
                <?php foreach($lowStock as $prod): ?>
                    <div style="display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid var(--border-card);">
                        <span><?= $prod['name'] ?></span>
                        <span class="badge badge-low"><?= $prod['stock_quantity'] ?> restants</span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>
