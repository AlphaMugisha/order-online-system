<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kigali Marriott Hotel | Excellence in Hospitality</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        :root {
            --m-red: #B41F3A;
            --m-gold: #d4af37;
            --m-dark: #121212;
            --m-glass: rgba(255, 255, 255, 0.03);
            --m-border: rgba(255, 255, 255, 0.1);
        }

        body, html {
            height: 100%;
            margin: 0;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            background: #000;
        }

        /* Hero Background with Animation */
        .hero-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.8)), 
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            filter: brightness(0.8);
            transform: scale(1.1);
            animation: zoomOut 20s infinite alternate ease-in-out;
            z-index: -1;
        }

        @keyframes zoomOut {
            from { transform: scale(1.1); }
            to { transform: scale(1); }
        }

        /* Content Centering */
        .wrapper {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1000px;
        }

        .portal-card {
            background: rgba(20, 20, 20, 0.85);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            padding: 4rem 3rem;
            border-radius: 40px;
            border: 1px solid var(--m-border);
            text-align: center;
            width: 90%;
            max-width: 480px;
            box-shadow: 0 40px 100px rgba(0,0,0,0.6);
            opacity: 0;
            transform: translateY(30px) rotateX(10deg);
            animation: cardEntrance 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes cardEntrance {
            to { opacity: 1; transform: translateY(0) rotateX(0); }
        }

        /* Brand Elements */
        .brand-logo {
            font-size: 3.5rem;
            color: var(--m-gold);
            margin-bottom: 1rem;
            display: inline-block;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.3));
            animation: float 4s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        h1 {
            color: #fff;
            font-weight: 200;
            letter-spacing: 8px;
            text-transform: uppercase;
            font-size: 1.2rem;
            margin-bottom: 3.5rem;
            opacity: 0;
            animation: fadeIn 1s 0.5s forwards;
        }

        /* Buttons with Advanced Hover */
        .btn-container {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            opacity: 0;
            animation: fadeIn 1s 0.8s forwards;
        }

        .action-btn {
            position: relative;
            padding: 1.4rem;
            border-radius: 20px;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            border: 1px solid transparent;
        }

        .btn-guest {
            background: var(--m-red);
            color: #fff;
            box-shadow: 0 10px 30px rgba(180, 31, 58, 0.3);
        }

        .btn-guest:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 40px rgba(180, 31, 58, 0.5);
            background: #d32f2f;
        }

        .btn-staff {
            background: rgba(255,255,255,0.03);
            color: var(--m-gold);
            border-color: var(--m-border);
        }

        .btn-staff:hover {
            background: var(--m-gold);
            color: var(--m-dark);
            transform: translateY(-5px) scale(1.02);
        }

        .action-btn i {
            font-size: 1.4rem;
            transition: transform 0.3s;
        }

        .action-btn:hover i {
            transform: scale(1.2) rotate(10deg);
        }

        /* Subtle Light Sweep */
        .action-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: 0.8s;
            opacity: 0;
        }

        .action-btn:hover::after {
            left: 100%;
            opacity: 1;
        }

        /* Decorative Elements */
        .decor {
            position: absolute;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, var(--m-red), transparent 70%);
            opacity: 0.1;
            filter: blur(50px);
            pointer-events: none;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .footer {
            margin-top: 3rem;
            color: rgba(255,255,255,0.3);
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Mobile Adjustments */
        @media (max-width: 480px) {
            .portal-card { padding: 3rem 1.5rem; }
            h1 { font-size: 1rem; letter-spacing: 4px; }
        }
    </style>
</head>
<body>

    <div class="hero-bg"></div>
    
    <div class="decor" style="top: 10%; left: 10%;"></div>
    <div class="decor" style="bottom: 10%; right: 10%;"></div>

    <div class="wrapper">
        <div class="portal-card">
            <div class="brand-logo">
                <i class="ph-fill ph-crown"></i>
            </div>
            <h1>KIGALI MARRIOTT</h1>

            <div class="btn-container">
                <a href="user/index.php" class="action-btn btn-guest">
                    <i class="ph-bold ph-fork-knife"></i>
                    Experience Menu
                </a>

                <a href="admin/login.php" class="action-btn btn-staff">
                    <i class="ph-bold ph-user-gear"></i>
                    Staff Portal
                </a>
            </div>

            <div class="footer">
                Luxurious Hospitality &bull; Kigali, Rwanda
            </div>
        </div>
    </div>

    <script>
        // Subtle Mouse Tilt Interaction
        const card = document.querySelector('.portal-card');
        const wrapper = document.querySelector('.wrapper');

        wrapper.addEventListener('mousemove', (e) => {
            let xAxis = (window.innerWidth / 2 - e.pageX) / 25;
            let yAxis = (window.innerHeight / 2 - e.pageY) / 25;
            card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
        });

        wrapper.addEventListener('mouseenter', (e) => {
            card.style.transition = 'none';
        });

        wrapper.addEventListener('mouseleave', (e) => {
            card.style.transition = 'all 0.5s ease';
            card.style.transform = `rotateY(0deg) rotateX(0deg)`;
        });
    </script>
</body>
</html>