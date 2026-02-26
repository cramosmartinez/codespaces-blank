<div class="auth-container">
    <div class="auth-card">
        <h2>Crear Cuenta</h2>
        <form action="<?= BASE_URL ?>/registro" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control" 
                       required placeholder="Tu nombre">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       required placeholder="tu@email.com">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" 
                       required placeholder="Mínimo 6 caracteres" minlength="6">
            </div>
            <div class="form-group">
                <label for="confirmar_password">Confirmar contraseña</label>
                <input type="password" name="confirmar_password" id="confirmar_password" 
                       class="form-control" required placeholder="Repite tu contraseña">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Crear Cuenta</button>
        </form>
        <p class="auth-link">
            ¿Ya tienes cuenta? <a href="<?= BASE_URL ?>/login">Inicia sesión aquí</a>
        </p>
    </div>
</div>
