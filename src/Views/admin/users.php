<div class="page-header">
    <div class="header-meta">
        <h1>Gestion des Utilisateurs</h1>
        <p>Administrez les accès et rôles des membres de l'équipe.</p>
    </div>
    <div class="header-actions">
        <button class="btn-primary" onclick="alert('Fonctionnalité d\'ajout non implémentée dans cette démo.')">
            <i class="fas fa-user-plus"></i> Nouvel Utilisateur
        </button>
    </div>
</div>

<div class="users-container glass" style="padding: 2rem; border-radius: 1.2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Nom Complet</th>
                    <th>Rôle</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td>
                        <strong><?= $user['username'] ?></strong>
                    </td>
                    <td><?= $user['full_name'] ?></td>
                    <td>
                        <span class="badge glass" style="border: 1px solid var(--accent-primary); color: var(--accent-primary);">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="#" class="glass" style="padding: 0.5rem; border-radius: 0.4rem; color: var(--text-muted); pointer-events: none;"><i class="fas fa-edit"></i></a>
                            <?php if ($user['username'] !== 'admin'): ?>
                                <a href="<?= BASE_URL ?>/admin/users/delete?id=<?= $user['id'] ?>" class="glass" onclick="return confirm('Confirmer la suppression ?')" style="padding: 0.5rem; border-radius: 0.4rem; color: var(--danger);"><i class="fas fa-trash"></i></a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
