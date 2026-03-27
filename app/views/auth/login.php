<div class="container d-flex justify-content-center align-items-center flex-grow-1 py-4">

    <div class="card shadow-lg p-4" 
         style="width: 100%; max-width: 420px; border-radius: 15px; border: none;">

        <!-- LOGO -->
        <div class="text-center mb-3">
            <img src="<?= BASE_URL ?>/public/img/logo.png?v=<?= time() ?>" 
                 alt="Logo POSTRES" 
                 class="img-fluid mb-2"
                 style="max-height: 150px;">
        </div>

        <!-- TITULO -->
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #6A0D25;">Postres Criss 🍰</h3>
            <p class="text-muted">Inicia sesión para continuar</p>
        </div>

        <!-- ERROR -->
        <?php if (!empty($data['error'])): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <!-- FORMULARIO -->
        <form action="<?= BASE_URL ?>/process_login" method="POST">

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" 
                       class="form-control rounded-pill px-4 py-2" 
                       id="email" 
                       name="email" 
                       required
                       placeholder="correo@gmail.com">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input type="password" 
                       class="form-control rounded-pill px-4 py-2" 
                       id="password" 
                       name="password" 
                       required
                       placeholder="••••••••">
            </div>

            <!-- BOTON -->
            <button type="submit" 
                    class="btn w-100 py-2 text-white fw-bold shadow-sm"
                    style="background: linear-gradient(135deg, #ff4d6d, #6A0D25); border-radius: 25px;">
                Entrar 🍓
            </button>

        </form>

        <!-- REGISTRO -->
        <div class="text-center mt-4">
            <p class="mb-0 text-muted">
                ¿No tienes cuenta? 
                <a href="<?= BASE_URL ?>/register"
                   class="fw-bold text-decoration-none"
                   style="color: #ff4d6d;">
                   Regístrate aquí
                </a>
            </p>
        </div>

    </div>
</div>