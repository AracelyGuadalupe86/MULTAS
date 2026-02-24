<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Registro de usuarios - Sistema de Gestión de Multas UTP">
    <title>Crear Cuenta | Sistema de Multas UTP</title>
    
    <!-- Favicon -->
    <link href="<?= base_url('startbootstrap/img/utp.ico') ?>" rel="icon" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    
    <!-- Estilos personalizados -->
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #818cf8;
            --secondary-color: #06b6d4;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --dark-color: #1f2937;
            --light-color: #f9fafb;
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Partículas de fondo animadas */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(720deg);
                opacity: 0;
            }
        }

        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 600px;
            width: 100%;
            padding: 3rem;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideInUp 0.6s ease-out;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .logo i {
            font-size: 2.5rem;
            color: white;
        }

        .register-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .register-subtitle {
            color: #6b7280;
            font-size: 1rem;
            margin-bottom: 0;
        }

        .form-floating-custom {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control-custom {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e5e7eb;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background: white;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            transition: var(--transition);
            z-index: 1;
        }

        .form-control-custom:focus ~ .input-icon {
            color: var(--primary-color);
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            transition: var(--transition);
            z-index: 1;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .btn-register {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1.1rem;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-register.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .btn-register.loading .spinner {
            display: inline-block;
            margin-right: 0.5rem;
        }

        .alert-custom {
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
            border: none;
            animation: shake 0.5s ease-in-out;
        }

        .alert-danger-custom {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .back-section {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }

        .back-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-link:hover {
            color: var(--primary-dark);
            transform: translateX(-5px);
        }

        .requirements-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-radius: var(--border-radius);
            border-left: 4px solid var(--secondary-color);
        }

        .requirements-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .requirements-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .requirements-list li {
            padding: 0.5rem 0;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .requirements-list i {
            color: var(--success-color);
            font-size: 0.875rem;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .register-container {
                padding: 2rem;
                margin: 1rem;
            }
            
            .register-title {
                font-size: 1.5rem;
            }
        }

        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
    </style>
</head>
<body>
    <!-- Partículas de fondo -->
    <div class="particles" id="particles"></div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Contenedor principal -->
    <div class="register-container animate__animated animate__fadeIn">
        <!-- Logo y título -->
        <div class="header-section">
            <div class="logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1 class="register-title">Crear Cuenta</h1>
            <p class="register-subtitle">Únete al Sistema de Gestión de Multas UTP</p>
        </div>

        <!-- Alerta de error (si existe) -->
        <?php if(isset($msg)): ?>
            <div class="alert-custom alert-danger-custom animate__animated animate__fadeInDown">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <!-- Formulario de registro -->
        <form id="registerForm" action="<?= base_url('login/insert') ?>" method="POST" novalidate class="needs-validation">
            <div class="row">
                <!-- Campo de nombres -->
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input 
                            type="text" 
                            id="nombres" 
                            name="nombres" 
                            class="form-control-custom" 
                            placeholder=" "
                            required
                            autocomplete="given-name"
                        >
                        <i class="fas fa-user input-icon"></i>
                        <label for="nombres" style="position: absolute; left: 3rem; top: 1rem; color: #9ca3af; transition: var(--transition); pointer-events: none;">
                            Nombres
                        </label>
                    </div>
                </div>

                <!-- Campo de apellidos -->
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input 
                            type="text" 
                            id="apellidos" 
                            name="apellidos" 
                            class="form-control-custom" 
                            placeholder=" "
                            required
                            autocomplete="family-name"
                        >
                        <i class="fas fa-users input-icon"></i>
                        <label for="apellidos" style="position: absolute; left: 3rem; top: 1rem; color: #9ca3af; transition: var(--transition); pointer-events: none;">
                            Apellidos
                        </label>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Campo de usuario -->
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="form-control-custom" 
                            placeholder=" "
                            required
                            autocomplete="username"
                        >
                        <i class="fas fa-id-badge input-icon"></i>
                        <label for="username" style="position: absolute; left: 3rem; top: 1rem; color: #9ca3af; transition: var(--transition); pointer-events: none;">
                            Nombre de usuario
                        </label>
                    </div>
                </div>

                <!-- Campo de contraseña -->
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control-custom" 
                            placeholder=" "
                            required
                            autocomplete="new-password"
                        >
                        <i class="fas fa-lock input-icon"></i>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                        <label for="password" style="position: absolute; left: 3rem; top: 1rem; color: #9ca3af; transition: var(--transition); pointer-events: none;">
                            Contraseña
                        </label>
                    </div>
                </div>
            </div>

            <!-- Botón de registro -->
            <button type="submit" id="registerBtn" class="btn-register">
                <span class="spinner"></span>
                <span class="btn-text">Crear Cuenta</span>
            </button>
        </form>

        <!-- Requisitos -->
        <div class="requirements-section">
            <div class="requirements-title">
                <i class="fas fa-info-circle"></i>
                Requisitos de registro
            </div>
            <ul class="requirements-list">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Los nombres y apellidos deben tener al menos 3 caracteres</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>El nombre de usuario debe tener al menos 3 caracteres</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>La contraseña debe tener al menos 8 caracteres</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Usa una contraseña segura con números y letras</span>
                </li>
            </ul>
        </div>

        <!-- Volver al login -->
        <div class="back-section">
            <a href="<?= base_url() ?>" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Volver al inicio de sesión
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('startbootstrap/vendor/jquery/jquery.min.js') ?>"></script>
    
    <script>
        // Generar partículas de fondo
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (15 + Math.random() * 10) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        // Toggle de contraseña
        document.getElementById('passwordToggle').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                eyeIcon.className = 'fas fa-eye';
            }
        });

        // Animación de labels
        document.querySelectorAll('.form-control-custom').forEach(input => {
            const label = input.nextElementSibling.nextElementSibling;
            
            input.addEventListener('focus', () => {
                label.style.top = '-0.5rem';
                label.style.fontSize = '0.875rem';
                label.style.color = '#4f46e5';
            });
            
            input.addEventListener('blur', () => {
                if (!input.value) {
                    label.style.top = '1rem';
                    label.style.fontSize = '1rem';
                    label.style.color = '#9ca3af';
                }
            });
            
            // Mantener label arriba si tiene valor
            if (input.value) {
                label.style.top = '-0.5rem';
                label.style.fontSize = '0.875rem';
            }
        });

        // Validación del formulario
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const registerBtn = document.getElementById('registerBtn');
            const btnText = registerBtn.querySelector('.btn-text');
            const spinner = registerBtn.querySelector('.spinner');
            
            // Validar formulario
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                shakeForm();
                return;
            }

            // Obtener datos
            const nombres = document.getElementById('nombres').value.trim();
            const apellidos = document.getElementById('apellidos').value.trim();
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            // Validaciones adicionales
            if (nombres.length < 3) {
                showError('Los nombres deben tener al menos 3 caracteres');
                return;
            }

            if (apellidos.length < 3) {
                showError('Los apellidos deben tener al menos 3 caracteres');
                return;
            }

            if (username.length < 3) {
                showError('El nombre de usuario debe tener al menos 3 caracteres');
                return;
            }

            if (password.length < 8) {
                showError('La contraseña debe tener al menos 8 caracteres');
                return;
            }

            // Mostrar loading
            registerBtn.classList.add('loading');
            btnText.textContent = 'Creando cuenta...';
            registerBtn.disabled = true;

            // Enviar formulario
            form.submit();
        });

        // Funciones auxiliares
        function shakeForm() {
            const container = document.querySelector('.register-container');
            container.classList.add('animate__animated', 'animate__shakeX');
            setTimeout(() => {
                container.classList.remove('animate__animated', 'animate__shakeX');
            }, 1000);
        }

        function showError(message) {
            // Eliminar alertas anteriores
            const existingAlert = document.querySelector('.alert-custom');
            if (existingAlert) {
                existingAlert.remove();
            }

            // Crear nueva alerta
            const alertHtml = `
                <div class="alert-custom alert-danger-custom animate__animated animate__fadeInDown">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    ${message}
                </div>
            `;
            
            const form = document.getElementById('registerForm');
            form.insertAdjacentHTML('beforebegin', alertHtml);
            
            // Auto-eliminar después de 5 segundos
            setTimeout(() => {
                const alert = document.querySelector('.alert-custom');
                if (alert) {
                    alert.classList.add('animate__fadeOut');
                    setTimeout(() => alert.remove(), 500);
                }
            }, 5000);
        }

        // Enter para submit
        document.querySelectorAll('.form-control-custom').forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('registerForm').dispatchEvent(new Event('submit'));
                }
            });
        });

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Enfocar en el primer campo
            setTimeout(() => {
                document.getElementById('nombres').focus();
            }, 500);
        });
    </script>
</body>
</html>
