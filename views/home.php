<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GearLog - IT Asset Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(-45deg, #0d6efd, #0dcaf0, #198754, #6610f2);
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
            min-height: 100vh;
        }

        @keyframes gradientMove {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 60px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hero-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
        }

        .logo-icon {
            font-size: 5rem;
            color: #0d6efd;
            animation: bounce 2s ease infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-15px); }
        }

        .hero-title {
            font-size: 3rem;
            font-weight: bold;
            background: linear-gradient(90deg, #0d6efd, #6610f2, #0dcaf0);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: textGradient 3s ease infinite;
        }

        @keyframes textGradient {
            0%   { background-position: 0% center; }
            50%  { background-position: 100% center; }
            100% { background-position: 0% center; }
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.2) rotate(10deg);
        }

        .btn-cta {
            padding: 15px 40px;
            font-size: 1.2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
        }

        .btn-cta:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(13, 110, 253, 0.6);
        }

        .floating-shape {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            pointer-events: none;
        }

        .shape-1 {
            width: 200px;
            height: 200px;
            background: white;
            top: 10%;
            left: 5%;
            animation: float1 6s ease-in-out infinite;
        }

        .shape-2 {
            width: 150px;
            height: 150px;
            background: white;
            bottom: 10%;
            right: 5%;
            animation: float2 8s ease-in-out infinite;
        }

        .shape-3 {
            width: 100px;
            height: 100px;
            background: white;
            top: 50%;
            right: 15%;
            animation: float3 7s ease-in-out infinite;
        }

        @keyframes float1 {
            0%, 100% { transform: translate(0, 0); }
            50%      { transform: translate(30px, -30px); }
        }

        @keyframes float2 {
            0%, 100% { transform: translate(0, 0); }
            50%      { transform: translate(-20px, 20px); }
        }

        @keyframes float3 {
            0%, 100% { transform: translate(0, 0); }
            50%      { transform: translate(-15px, -25px); }
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #0d6efd;
        }

        .footer {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            color: white;
            text-align: center;
            margin-top: 60px;
        }
    </style>
</head>
<body>

    <!-- Floating Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="hero-card text-center" data-aos="zoom-in" data-aos-duration="1000">
                        <div class="logo-icon">
                            <i class="bi bi-pc-display-horizontal"></i>
                        </div>
                        <h1 class="hero-title mt-3">GearLog</h1>
                        <p class="lead text-muted mt-3" data-aos="fade-up" data-aos-delay="300">
                            Your Company's IT Asset Management System
                        </p>
                        <p class="text-muted" data-aos="fade-up" data-aos-delay="500">
                            Track hardware inventory, assignments, and repair status — all in one place.
                        </p>
                        <div data-aos="fade-up" data-aos-delay="700">
                            <a href="dashboard.php" class="btn btn-primary btn-cta mt-4">
                                <i class="bi bi-speedometer2"></i> Go to Dashboard
                            </a>
                            <a href="login.php" class="btn btn-outline-light btn-cta mt-4 ms-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center text-white mb-5" data-aos="fade-up">What Can GearLog Do?</h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-card">
                        <div class="feature-icon text-primary"><i class="bi bi-laptop"></i></div>
                        <h5>Track Assets</h5>
                        <p class="text-muted">Monitor laptops, monitors, servers, and printers in one dashboard.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon text-success"><i class="bi bi-search"></i></div>
                        <h5>Search & Filter</h5>
                        <p class="text-muted">Find any device instantly by name or serial number.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon text-info"><i class="bi bi-currency-dollar"></i></div>
                        <h5>Financial Summary</h5>
                        <p class="text-muted">See total inventory value and asset counts at a glance.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon text-warning"><i class="bi bi-pencil-square"></i></div>
                        <h5>Easy Editing</h5>
                        <p class="text-muted">Update asset details with a simple click and form.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon text-danger"><i class="bi bi-tools"></i></div>
                        <h5>Repair Tracking</h5>
                        <p class="text-muted">Know which devices are deployed, available, or under repair.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-card">
                        <div class="feature-icon text-secondary"><i class="bi bi-shield-lock"></i></div>
                        <h5>Secure Data</h5>
                        <p class="text-muted">Built with prepared statements and XSS protection.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="0">
                    <div class="feature-card">
                        <div class="stat-number">100%</div>
                        <p class="text-muted mb-0">Secure</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="stat-number">24/7</div>
                        <p class="text-muted mb-0">Access</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="stat-number">Fast</div>
                        <p class="text-muted mb-0">Performance</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5">
        <div class="container text-center" data-aos="fade-up">
            <div class="hero-card">
                <h2 class="mb-3">Ready to Manage Your Assets?</h2>
                <p class="text-muted mb-4">Start tracking your company's IT inventory today.</p>
                <a href="dashboard.php" class="btn btn-primary btn-cta">
                    <i class="bi bi-arrow-right-circle"></i> Open Dashboard
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <div class="footer" data-aos="fade-up">
        <p class="mb-0">GearLog &copy; 2025 — Built with PHP, MySQL & Bootstrap</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 800, once: true });</script>
</body>
</html>