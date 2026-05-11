<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeFlow — Blood Bank Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --crimson: #C0152A;
            --crimson-dark: #8B0E1E;
            --crimson-light: #E63950;
            --blood-deep: #1a0305;
            --gold: #E8B84B;
            --cream: #FFF8F0;
            --white: #FFFFFF;
            --gray-soft: #f5f0ee;
            --text-dark: #1a0a0c;
            --text-mid: #5a3a3e;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--blood-deep);
            color: var(--white);
            overflow-x: hidden;
        }

        /* ===== HERO ===== */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            background: radial-gradient(ellipse at 20% 50%, #3d0010 0%, #1a0305 40%, #0d0103 100%);
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(192,21,42,0.25) 0%, transparent 70%);
            top: -100px; right: -100px;
            border-radius: 50%;
            animation: pulse-glow 4s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(192,21,42,0.15) 0%, transparent 70%);
            bottom: 0; left: -50px;
            border-radius: 50%;
            animation: pulse-glow 4s ease-in-out infinite 2s;
        }

        @keyframes pulse-glow {
            0%, 100% { transform: scale(1); opacity: 0.7; }
            50% { transform: scale(1.1); opacity: 1; }
        }

        /* NAVBAR */
        nav {
            position: relative; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 24px 60px;
            border-bottom: 1px solid rgba(192,21,42,0.2);
            backdrop-filter: blur(10px);
        }

        .logo {
            display: flex; align-items: center; gap: 12px;
        }

        .logo-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--crimson), var(--crimson-dark));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 20px rgba(192,21,42,0.5);
            animation: heartbeat 1.5s ease-in-out infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            14% { transform: scale(1.1); }
            28% { transform: scale(1); }
            42% { transform: scale(1.07); }
            56% { transform: scale(1); }
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 26px; font-weight: 900;
            letter-spacing: -0.5px;
        }

        .logo-text span { color: var(--crimson-light); }

        .nav-links {
            display: flex; align-items: center; gap: 8px;
        }

        .nav-btn {
            padding: 10px 22px;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px; font-weight: 500;
            cursor: pointer; transition: all 0.3s;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
        }

        .nav-btn-ghost {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8);
        }

        .nav-btn-ghost:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(255,255,255,0.4);
            color: white;
        }

        .nav-btn-red {
            background: linear-gradient(135deg, var(--crimson), var(--crimson-dark));
            border: none; color: white;
            box-shadow: 0 4px 15px rgba(192,21,42,0.4);
        }

        .nav-btn-red:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(192,21,42,0.6);
        }

        /* HERO CONTENT */
        .hero-content {
            flex: 1;
            display: flex; align-items: center;
            padding: 60px;
            position: relative; z-index: 10;
            gap: 80px;
        }

        .hero-left { flex: 1; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(192,21,42,0.15);
            border: 1px solid rgba(192,21,42,0.4);
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 13px; font-weight: 500;
            color: var(--crimson-light);
            margin-bottom: 28px;
            letter-spacing: 0.5px;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 72px; font-weight: 900;
            line-height: 1.05;
            margin-bottom: 24px;
        }

        .hero-title .line2 {
            color: var(--crimson-light);
            display: block;
        }

        .hero-subtitle {
            font-size: 17px; font-weight: 300;
            color: rgba(255,255,255,0.6);
            line-height: 1.7;
            max-width: 480px;
            margin-bottom: 44px;
        }

        .hero-cta {
            display: flex; gap: 16px; flex-wrap: wrap;
        }

        .cta-btn {
            padding: 16px 36px;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px; font-weight: 600;
            cursor: pointer; transition: all 0.3s;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
        }

        .cta-primary {
            background: linear-gradient(135deg, var(--crimson-light), var(--crimson));
            color: white; border: none;
            box-shadow: 0 8px 30px rgba(192,21,42,0.5);
        }

        .cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(192,21,42,0.65);
        }

        .cta-outline {
            background: transparent;
            color: white;
            border: 1.5px solid rgba(255,255,255,0.3);
        }

        .cta-outline:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.6);
            transform: translateY(-3px);
        }

        /* STATS */
        .hero-stats {
            display: flex; gap: 36px; margin-top: 56px;
        }

        .stat-item { text-align: left; }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 38px; font-weight: 700;
            color: var(--crimson-light);
            display: block;
        }

        .stat-label {
            font-size: 13px; font-weight: 400;
            color: rgba(255,255,255,0.45);
            letter-spacing: 0.5px;
        }

        /* RIGHT SIDE CARDS */
        .hero-right {
            width: 360px; flex-shrink: 0;
            display: flex; flex-direction: column; gap: 16px;
        }

        .portal-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 28px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            position: relative; overflow: hidden;
        }

        .portal-card::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(192,21,42,0.08), transparent);
            opacity: 0; transition: opacity 0.3s;
        }

        .portal-card:hover::before { opacity: 1; }

        .portal-card:hover {
            border-color: rgba(192,21,42,0.4);
            transform: translateX(-6px);
            box-shadow: 6px 0 30px rgba(192,21,42,0.2);
        }

        .portal-card-header {
            display: flex; align-items: center; gap: 14px; margin-bottom: 12px;
        }

        .portal-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }

        .portal-icon.red { background: rgba(192,21,42,0.25); }
        .portal-icon.blue { background: rgba(30,80,200,0.25); }
        .portal-icon.green { background: rgba(20,160,80,0.25); }

        .portal-title {
            font-weight: 600; font-size: 17px;
        }

        .portal-desc {
            font-size: 13px; font-weight: 300;
            color: rgba(255,255,255,0.5);
            line-height: 1.5;
        }

        .portal-arrow {
            position: absolute; right: 24px; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.2);
            transition: all 0.3s;
            font-size: 18px;
        }

        .portal-card:hover .portal-arrow {
            color: var(--crimson-light);
            transform: translateY(-50%) translateX(4px);
        }

        /* EMERGENCY BANNER */
        .emergency-banner {
            background: linear-gradient(90deg, #8B0000, var(--crimson), #8B0000);
            padding: 14px 60px;
            display: flex; align-items: center; justify-content: space-between;
            position: relative; z-index: 20;
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .emergency-left {
            display: flex; align-items: center; gap: 14px;
        }

        .emergency-pulse {
            width: 12px; height: 12px;
            background: white;
            border-radius: 50%;
            animation: blink 1s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(0.7); }
        }

        .emergency-text {
            font-size: 14px; font-weight: 600;
            letter-spacing: 0.3px;
        }

        .emergency-link {
            background: rgba(255,255,255,0.2);
            color: white; padding: 8px 20px;
            border-radius: 50px; font-size: 13px; font-weight: 600;
            text-decoration: none; border: 1px solid rgba(255,255,255,0.4);
            transition: all 0.3s;
        }

        .emergency-link:hover { background: rgba(255,255,255,0.35); }

        /* FEATURES SECTION */
        .features {
            background: var(--cream);
            padding: 90px 60px;
            color: var(--text-dark);
        }

        .section-label {
            font-size: 12px; font-weight: 600;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--crimson);
            margin-bottom: 14px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 46px; font-weight: 900;
            line-height: 1.1;
            margin-bottom: 60px;
            color: var(--text-dark);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 36px 30px;
            border: 1px solid rgba(0,0,0,0.06);
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(192,21,42,0.12);
            border-color: rgba(192,21,42,0.2);
        }

        .feature-icon-wrap {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--crimson-light), var(--crimson-dark));
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: white;
            margin-bottom: 22px;
            box-shadow: 0 6px 20px rgba(192,21,42,0.3);
        }

        .feature-title {
            font-weight: 700; font-size: 18px;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .feature-desc {
            font-size: 14px; color: var(--text-mid);
            line-height: 1.6; font-weight: 300;
        }

        /* BLOOD GROUP SECTION */
        .blood-groups {
            background: #0d0103;
            padding: 70px 60px;
        }

        .blood-groups .section-title { color: white; }

        .blood-grid {
            display: flex; gap: 12px; flex-wrap: wrap;
        }

        .blood-chip {
            background: rgba(192,21,42,0.15);
            border: 1.5px solid rgba(192,21,42,0.3);
            color: var(--crimson-light);
            padding: 12px 24px;
            border-radius: 50px;
            font-family: 'Playfair Display', serif;
            font-size: 20px; font-weight: 700;
            transition: all 0.3s;
            cursor: default;
        }

        .blood-chip:hover {
            background: var(--crimson);
            color: white;
            border-color: var(--crimson);
            transform: scale(1.05);
        }

        /* FOOTER */
        footer {
            background: #0a0102;
            padding: 40px 60px;
            border-top: 1px solid rgba(192,21,42,0.2);
            display: flex; justify-content: space-between; align-items: center;
            color: rgba(255,255,255,0.4);
            font-size: 13px;
        }

        footer .logo-text { font-size: 20px; color: white; }

        @media (max-width: 1024px) {
            .hero-content { flex-direction: column; padding: 40px; gap: 40px; }
            .hero-right { width: 100%; }
            .hero-title { font-size: 52px; }
            nav { padding: 20px 30px; }
            .features-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 640px) {
            .hero-title { font-size: 38px; }
            .features-grid { grid-template-columns: 1fr; }
            .features, .blood-groups { padding: 60px 24px; }
            .emergency-banner { padding: 14px 24px; }
        }
    </style>
</head>
<body>

<!-- EMERGENCY BANNER -->
<div class="emergency-banner">
    <div class="emergency-left">
        <div class="emergency-pulse"></div>
        <span class="emergency-text">🚨 Emergency Blood Alert System Active — Hospitals can post urgent requests instantly</span>
    </div>
    <a href="donor/login.php" class="emergency-link">View Alerts</a>
</div>

<!-- HERO -->
<section class="hero">
    <nav>
        <div class="logo">
            <div class="logo-icon">🩸</div>
            <div class="logo-text">Life<span>Flow</span></div>
        </div>
        <div class="nav-links">
            <a href="donor/login.php" class="nav-btn nav-btn-ghost"><i class="fas fa-tint"></i> Donor Login</a>
            <a href="hospital/login.php" class="nav-btn nav-btn-ghost"><i class="fas fa-hospital"></i> Hospital Login</a>
            <a href="admin/login.php" class="nav-btn nav-btn-red"><i class="fas fa-shield-alt"></i> Admin</a>
        </div>
    </nav>

    <div class="hero-content">
        <div class="hero-left">
            <div class="hero-badge">
                <i class="fas fa-heartbeat"></i>
                Bangladesh's Premier Blood Network
            </div>
            <h1 class="hero-title">
                Every Drop
                <span class="line2">Saves a Life</span>
            </h1>
            <p class="hero-subtitle">
                Connecting blood donors with hospitals across Bangladesh in real-time. 
                Register as a donor, manage requests, and respond to emergencies — all in one place.
            </p>
            <div class="hero-cta">
                <a href="donor/register.php" class="cta-btn cta-primary">
                    <i class="fas fa-user-plus"></i>
                    Become a Donor
                </a>
                <a href="donor/requests.php" class="cta-btn cta-outline">
                    <i class="fas fa-search"></i>
                    Find Blood Requests
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-num">2,400+</span>
                    <span class="stat-label">Registered Donors</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">180+</span>
                    <span class="stat-label">Partner Hospitals</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">98%</span>
                    <span class="stat-label">Request Fulfilled</span>
                </div>
            </div>
        </div>

        <div class="hero-right">
            <a href="admin/login.php" class="portal-card">
                <div class="portal-card-header">
                    <div class="portal-icon red">🛡️</div>
                    <div>
                        <div class="portal-title">Admin Portal</div>
                        <div class="portal-desc">System management & oversight</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right portal-arrow"></i>
            </a>

            <a href="donor/register.php" class="portal-card">
                <div class="portal-card-header">
                    <div class="portal-icon green">💉</div>
                    <div>
                        <div class="portal-title">Donor Registration</div>
                        <div class="portal-desc">Join the life-saving network today</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right portal-arrow"></i>
            </a>

            <a href="hospital/login.php" class="portal-card">
                <div class="portal-card-header">
                    <div class="portal-icon blue">🏥</div>
                    <div>
                        <div class="portal-title">Hospital Portal</div>
                        <div class="portal-desc">Post requests & manage blood supply</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right portal-arrow"></i>
            </a>

            <a href="donor/login.php" class="portal-card">
                <div class="portal-card-header">
                    <div class="portal-icon red">🚨</div>
                    <div>
                        <div class="portal-title">Emergency Blood</div>
                        <div class="portal-desc">Critical shortage alerts near you</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right portal-arrow"></i>
            </a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <p class="section-label">Why LifeFlow</p>
    <h2 class="section-title">Built for Every Role in<br>the Blood Supply Chain</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon-wrap">💉</div>
            <div class="feature-title">Easy Donor Registration</div>
            <p class="feature-desc">Donors register once and stay connected. See real-time hospital requests matching your blood type.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">🏥</div>
            <div class="feature-title">Hospital Blood Requests</div>
            <p class="feature-desc">Hospitals post patient blood needs with urgency levels. Donors are notified automatically.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">🚨</div>
            <div class="feature-title">Emergency Alerts</div>
            <p class="feature-desc">Critical shortage? Hospitals can fire emergency alerts that reach all available donors instantly.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">🛡️</div>
            <div class="feature-title">Admin Control Panel</div>
            <p class="feature-desc">Full system oversight — manage donors, hospitals, requests, and emergency broadcasts.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">📊</div>
            <div class="feature-title">Real-Time Dashboard</div>
            <p class="feature-desc">Live statistics on blood availability, pending requests, and fulfilled donations across Bangladesh.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">🤝</div>
            <div class="feature-title">Donor Response System</div>
            <p class="feature-desc">Donors can accept or decline requests. Hospitals track responses and communicate directly.</p>
        </div>
    </div>
</section>

<!-- BLOOD GROUPS -->
<section class="blood-groups">
    <p class="section-label">Blood Types We Support</p>
    <h2 class="section-title" style="color:white">All 8 Blood Groups<br>Covered</h2>
    <div class="blood-grid">
        <div class="blood-chip">A+</div>
        <div class="blood-chip">A−</div>
        <div class="blood-chip">B+</div>
        <div class="blood-chip">B−</div>
        <div class="blood-chip">AB+</div>
        <div class="blood-chip">AB−</div>
        <div class="blood-chip">O+</div>
        <div class="blood-chip">O−</div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="logo">
        <div class="logo-icon" style="width:36px;height:36px;font-size:16px;">🩸</div>
        <div class="logo-text" style="font-size:20px;">Life<span>Flow</span></div>
    </div>
    <div>© 2025 LifeFlow Blood Bank Management System. All rights reserved.</div>
    <div>Built for Bangladesh 🇧🇩</div>
</footer>

</body>
</html>
