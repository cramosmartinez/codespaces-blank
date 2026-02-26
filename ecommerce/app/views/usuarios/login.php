<div class="auth-container">
    <div class="auth-card">
        <h2>Iniciar Sesión</h2>
        <form action="<?= BASE_URL ?>/login" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       required placeholder="tu@email.com" autofocus>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" 
                       required placeholder="Tu contraseña">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
        </form>
        <p class="auth-link">
            ¿No tienes cuenta? <a href="<?= BASE_URL ?>/registro">Regístrate aquí</a>
        </p>
    </div>
</div>
