<div class="page-header">
    <div class="header-meta">
        <h1>Historique des Ventes</h1>
        <p>Suivi des transactions effectuées.</p>
    </div>
</div>

<div class="history-container glass" style="padding: 2rem; border-radius: 1.2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Vendeur</th>
                    <th>Montant Total</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($history)): ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 3rem;">Aucun historique disponible.</td>
                </tr>
                <?php else: ?>
                    <?php foreach($history as $sale): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($sale['created_at'])) ?></td>
                        <td><?= $sale['seller_name'] ?></td>
                        <td><strong><?= number_format($sale['total_price'], 2, ',', ' ') ?> €</strong></td>
                        <td>
                            <button class="btn-detail glass" 
                                    style="padding: 0.5rem 1rem; border-radius: 0.5rem; border: none; color: var(--accent-primary); cursor: pointer;">
                                <i class="fas fa-eye"></i> Voir
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
