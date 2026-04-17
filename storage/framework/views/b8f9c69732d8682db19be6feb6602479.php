<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'CRUD de Estudiantes'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, rgba(0, 217, 255, 0.15), transparent 25%),
                        linear-gradient(180deg, #03040a 0%, #090b18 100%);
            color: #e6e6ff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(0,255,255,0.2) 1px, transparent 1px),
                              radial-gradient(circle, rgba(255,0,255,0.1) 1px, transparent 1px);
            background-size: 120px 120px, 200px 200px;
            opacity: 0.2;
            pointer-events: none;
        }

        .navbar {
            background: rgba(5, 8, 20, 0.92);
            border-bottom: 1px solid rgba(0, 217, 255, 0.2);
            backdrop-filter: blur(15px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
            padding: 1rem 1.5rem;
            position: relative;
            z-index: 10;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 900;
            color: #00d9ff;
            letter-spacing: 0.3em;
            text-transform: uppercase;
        }

        .nav-link {
            color: #d3d3ff;
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid rgba(0, 217, 255, 0.35);
            letter-spacing: 0.15em;
            font-weight: 700;
            margin: 0 6px;
            text-transform: uppercase;
            font-size: 0.82rem;
            display: inline-block;
            transition: all 0.25s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #ffffff;
            border-color: #00d9ff;
            box-shadow: 0 0 22px rgba(0, 217, 255, 0.45);
            background: rgba(0, 217, 255, 0.08);
        }

        .container-main {
            background: rgba(8, 12, 28, 0.96);
            border: 1px solid rgba(0, 217, 255, 0.18);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            padding: 2.5rem;
            margin: 2rem auto;
            border-radius: 20px;
            backdrop-filter: blur(12px);
        }

        .panel {
            background: rgba(14, 18, 40, 0.9);
            border: 1px solid rgba(0, 217, 255, 0.15);
            border-radius: 18px;
            box-shadow: inset 0 0 40px rgba(0, 217, 255, 0.04), 0 10px 40px rgba(0, 0, 0, 0.35);
            padding: 2rem;
        }

        .panel-title {
            font-size: 2.5rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }

        .panel-subtitle {
            color: #a2eaff;
            letter-spacing: 0.2em;
            font-size: 0.75rem;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }

        .btn-primary,
        .btn-secondary,
        .btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            border-radius: 999px;
            transition: all 0.25s ease;
            border: 1px solid transparent;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #00d9ff 0%, #ff49d1 100%);
            color: #050816;
            padding: 1rem 1.75rem;
            box-shadow: 0 0 25px rgba(0, 217, 255, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 28px rgba(0, 217, 255, 0.35);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.06);
            color: #d3d3ff;
            border-color: rgba(0, 217, 255, 0.2);
            padding: 0.9rem 1.5rem;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.14);
        }

        .btn-ghost {
            background: transparent;
            color: #d3d3ff;
            border-color: rgba(255, 255, 255, 0.12);
            padding: 0.9rem 1.5rem;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .form-control,
        .input-stellar {
            width: 100%;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(5, 10, 24, 0.8);
            color: #f8fbff;
            padding: 1rem 1rem;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control:focus,
        .input-stellar:focus {
            border-color: #00d9ff;
            box-shadow: 0 0 20px rgba(0, 217, 255, 0.15);
        }

        .table-header th {
            padding: 1rem;
            font-size: 0.75rem;
            color: #a2eaff;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #d3d3ff;
        }

        tbody td {
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            border: 1px solid rgba(0, 217, 255, 0.2);
            color: #d3d3ff;
            background: rgba(0, 217, 255, 0.05);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
        }

        .alert {
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
            border-radius: 16px;
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #9ee7cd;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .alert-error {
            background: rgba(255, 0, 85, 0.12);
            color: #ffbed3;
            border: 1px solid rgba(255, 0, 85, 0.3);
        }

        .info-box {
            background: rgba(2, 5, 19, 0.95);
            border-left: 4px solid #00d9ff;
            padding: 1.5rem;
            border-radius: 18px;
            margin-bottom: 1.5rem;
        }

        footer {
            text-align: center;
            padding: 2rem 1rem;
            color: rgba(163, 198, 255, 0.8);
            border-top: 1px solid rgba(0, 217, 255, 0.1);
            position: relative;
            z-index: 10;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="navbar-brand">█ MENU █</a>
            <div class="flex space-x-4">
                <a href="<?php echo e(route('estudiantes.index')); ?>" 
                   class="nav-link <?php if(Route::is('estudiantes.*')): ?> active <?php endif; ?>">
                    ESTUDIANTES
                </a>
                <a href="<?php echo e(route('carreras.index')); ?>" 
                   class="nav-link <?php if(Route::is('carreras.*')): ?> active <?php endif; ?>">
                    CARRERAS
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto">
        <?php if($message = Session::get('success')): ?>
            <div class="alert alert-success">
                <p>▶ <?php echo e($message); ?></p>
            </div>
        <?php endif; ?>

        <?php if($message = Session::get('error')): ?>
            <div class="alert alert-error">
                <p>▶ <?php echo e($message); ?></p>
            </div>
        <?php endif; ?>

        <div class="container-main">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer>
        <p>[ POWERED BY LARAVEL 12 ]</p>
    </footer>
</body>
</html>
<?php /**PATH C:\Users\elchi\Documents\Actividades\6° semestre\Web\Unidad 3\CRUD de estudiantes\resources\views/layout/app.blade.php ENDPATH**/ ?>