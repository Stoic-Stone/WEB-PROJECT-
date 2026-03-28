<div class="auth-container">
    <div class="auth-card glass">
        <h1>STORE PRO</h1>
        <p>Connexion à l'interface de gestion</p>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div style="color: var(--danger); margin-bottom: 1rem;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/login_submit" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" placeholder="Entrez votre nom" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-primary">Se Connecter</button>
        </form>
    </div>
</div>
