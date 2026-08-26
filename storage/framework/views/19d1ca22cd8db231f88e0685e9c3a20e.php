<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LMS - Learning Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 18px 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #305fac;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-menu a {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            color: #374151;
            font-weight: 500;
        }

        .nav-menu a:hover {
            background: #f3f4f6;
        }

        .btn-login {
            border: 1px solid #305fac;
            color: #305fac !important;
        }

        .btn-register {
            background: #305fac;
            color: #ffffff !important;
        }

        .btn-register:hover {
            background: #244d8f !important;
        }

        .hero {
            min-height: calc(100vh - 73px);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 60px 20px;
        }

        .hero-content {
            max-width: 750px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #111827;
        }

        .hero h1 span {
            color: #305fac;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            color: #6b7280;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .hero-buttons a {
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 7px;
            font-weight: 600;
        }

        .primary-btn {
            background: #305fac;
            color: #ffffff;
        }

        .secondary-btn {
            background: #ffffff;
            color: #305fac;
            border: 1px solid #305fac;
        }

        .features {
            margin-top: 55px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .feature {
            background: #ffffff;
            padding: 20px;
            width: 210px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        .feature h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .feature p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .nav-menu a {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">

        <a href="<?php echo e(url('/')); ?>" class="logo">
            LMS
        </a>

        <div class="nav-menu">
            <a href="<?php echo e(route('login')); ?>" class="btn-login">
                Login
            </a>

            <a href="<?php echo e(route('register')); ?>" class="btn-register">
                Register
            </a>
        </div>

    </nav>


    <!-- Hero Section -->
    <main class="hero">

        <div class="hero-content">

            <h1>
                Learn. Grow. <span>Succeed.</span>
            </h1>

            <p>
                Welcome to our Learning Management System.
                Access courses, complete your training, track your progress,
                and build your skills from one place.
            </p>

            <div class="hero-buttons">

                <a href="<?php echo e(route('login')); ?>" class="primary-btn">
                    Login to LMS
                </a>

                <a href="<?php echo e(route('register')); ?>" class="secondary-btn">
                    Create Account
                </a>

            </div>


            <!-- Features -->
            <div class="features">

                <div class="feature">
                    <h3>📚 Courses</h3>
                    <p>
                        Access and learn from available training courses.
                    </p>
                </div>

                <div class="feature">
                    <h3>📊 Track Progress</h3>
                    <p>
                        Monitor your learning and course completion progress.
                    </p>
                </div>

                <div class="feature">
                    <h3>🏆 Certifications</h3>
                    <p>
                        Complete courses and earn your certifications.
                    </p>
                </div>

            </div>

        </div>

    </main>

</body>
</html><?php /**PATH /var/www/html/resources/views/welcome.blade.php ENDPATH**/ ?>