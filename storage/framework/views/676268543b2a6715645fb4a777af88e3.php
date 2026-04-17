<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Estudiantes - Cyberwave</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #04060f;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: #e6e6ff;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(90deg, rgba(0, 217, 255, 0.04) 1px, transparent 1px),
                linear-gradient(0deg, rgba(255, 0, 255, 0.04) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: 1;
        }

        .container-wrapper {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
        }

        .hero-content {
            animation: glitchIn 1s ease-out;
            max-width: 1000px;
            width: 100%;
        }

        @keyframes glitchIn {
            0% {
                opacity: 0;
                transform: translate(-20px, 20px);
            }
            50% {
                opacity: 0.5;
            }
            100% {
                opacity: 1;
                transform: translate(0, 0);
            }
        }

        @keyframes neonGlow {
            0%, 100% {
                text-shadow: 0 0 10px #00d9ff, 0 0 20px #00d9ff, 0 0 35px #ff4ad1;
            }
            50% {
                text-shadow: 0 0 20px #00d9ff, 0 0 30px #ff4ad1, 0 0 40px #00d9ff;
            }
        }

        .card {
            background: rgba(8, 10, 23, 0.88);
            border: 1px solid rgba(0, 217, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 0 40px rgba(0, 217, 255, 0.15), inset 0 0 30px rgba(255, 0, 255, 0.08);
            transition: all 0.3s ease;
            backdrop-filter: blur(12px);
        }

        .card:hover {
            transform: scale(1.01);
            border-color: #ff4ad1;
        }

        .title {
            font-size: 4rem;
            font-weight: 900;
            letter-spacing: 0.4em;
            margin-bottom: 24px;
            background: linear-gradient(90deg, #00d9ff, #ff4ad1, #00d9ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: neonGlow 3s ease-in-out infinite;
        }

        .subtitle {
            font-size: 1.2rem;
            color: #87e4ff;
            margin-bottom: 32px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .grid-section {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 28px;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .grid-section {
                grid-template-columns: 1fr;
            }
        }

        .module-card {
            background: rgba(16, 13, 36, 0.95);
            border: 1px solid rgba(255, 74, 209, 0.3);
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(255, 74, 209, 0.15);
            overflow: hidden;
        }

        .module-card:hover {
            transform: translateY(-6px);
        }

        .module-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 14px;
            color: #ff4ad1;
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .module-description {
            color: #a8b8d4;
            margin-bottom: 24px;
            font-size: 1rem;
            line-height: 1.75;
        }

        .btn-cyberwave {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 36px;
            border-radius: 999px;
            border: 1px solid #00d9ff;
            background: rgba(0, 217, 255, 0.08);
            color: #00d9ff;
            text-decoration: none;
            font-weight: 800;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            transition: all 0.25s ease;
        }

        .btn-cyberwave:hover {
            background: #00d9ff;
            color: #050816;
            box-shadow: 0 0 25px rgba(0, 217, 255, 0.35);
        }

        .features-section {
            background: rgba(10, 10, 25, 0.85);
            border-left: 4px solid #00d9ff;
            border-right: 4px solid #ff4ad1;
            padding: 28px;
            margin-top: 32px;
            border-radius: 20px;
        }

        .features-title {
            font-size: 1.4rem;
            color: #00d9ff;
            margin-bottom: 20px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .features-list {
            list-style: none;
        }

        .features-list li {
            color: #b2bfe8;
            margin-bottom: 12px;
            font-size: 1rem;
            padding-left: 26px;
            position: relative;
        }

        .features-list li:before {
            content: '•';
            position: absolute;
            left: 0;
            color: #00d9ff;
        }

        .footer-text {
            margin-top: 36px;
            text-align: center;
            font-size: 0.92rem;
            color: #ff4ad1;
            letter-spacing: 0.12em;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #00d9ff, #ff4ad1, transparent);
            margin: 24px 0;
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <div class="hero-content">
            <div class="text-center">
                <p class="subtitle">GG BOYS</p>
                <h1 class="title">PLATANO 🍌 WEB</h1>
                <p class="text-slate-400 mb-12 tracking-widest text-xs uppercase">Academy Database Management System</p>

                <div class="grid-section">
                    <div class="module-card">
                        <div class="module-title text-sm tracking-widest">DATA ARCHIVE</div>
                        <p class="module-description text-xs uppercase opacity-60">Estudiantes</p>
                        <a href="<?php echo e(route('estudiantes.index')); ?>" class="btn-cyberwave">
                            REGISTER
                        </a>
                    </div>

                    <div class="module-card">
                        <div class="module-title text-sm tracking-widest">SECTOR LOGS</div>
                        <p class="module-description text-xs uppercase opacity-60">Carreras</p>
                        <a href="<?php echo e(route('carreras.index')); ?>" class="btn-cyberwave">
                            REGISTER
                        </a>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="features-section">
                    <h3 class="features-title">► CARACTERÍSTICAS DE LA PAGINA</h3>
                    <ul class="features-list">
                        <li>CRUD completo de estudiantes con validación de datos</li>
                        <li>Gestión integral de carreras disponibles</li>
                        <li>Sistema de relaciones de base de datos optimizado</li>
                        <li>Interfaz con diseño en base al juego Stellar blade (o se intento)</li>
                        <li>Motor de base de datos MySQL de alta performance</li>
                    </ul>
                </div>

                <div class="footer-text">
                    <p>[ POWERED BY LARAVEL 12 | TAILWIND CSS | MYSQL 8.4 ]</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\elchi\Documents\Actividades\6° semestre\Web\Unidad 3\CRUD de estudiantes\resources\views/welcome.blade.php ENDPATH**/ ?>