
    <style>
        @font-face {
            font-family: metropolis-bold;
            src: url(css/fonts/metropolis.bold.otf) format('opentype');
        }
        #loading-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #020047;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            flex-direction: column;
            gap: 20px;
        }

        .loading-icon {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loading-icon img {
            width: 250px;
            height: auto;
            display: block;
            z-index: 2;
            position: relative;
        }

        /* Blue glow effect */
        .glow-effect {
            position: absolute;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(35, 171, 230, 0.8) 0%, rgba(35, 171, 230, 0) 70%);
            border-radius: 50%;
            filter: blur(20px);
            z-index: 1;
            opacity: 0;
            transform: scale(0.5);
            transition: all 1.5s ease-out;
        }

        .jumping-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .dot {
            width: 12px;
            height: 12px;
            background-color: #F2EC26; /* Blue dots to match glow */
            border-radius: 50%;
            animation: jump 1.2s infinite ease-in-out;
            opacity: 0.8;
        }

        .dot:nth-child(1) {
            animation-delay: 0s;
        }

        .dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes jump {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        .loading-text {
            font-family: metropolis-bold;
            font-size: 1rem;
            color: aliceblue;
            opacity: 0.8;
            margin-top: 10px;
        }

        .progress-text {
            font-family: metropolis-bold;
            font-size: 0.9rem;
            color: #23ABE6; /* Blue progress text */
            margin-top: 5px;
        }

        #content {
            display: none; 
        }
    </style>
</head>
<body>

    <div id="loading-container">
        <div class="loading-icon">
            <div class="glow-effect" id="glow"></div>
            <img src="<?= base_url('public/css/images/loading-icon.gif')?>" type="image/gif" alt="Loading..." id="character-overlay">
        </div>
        
        <div class="jumping-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>

    <?= $this->renderSection('content') ?>

    <script>
        let progress = 0;
        const glow = document.getElementById('glow');
        
        const loadingInterval = setInterval(function() {
            progress += Math.random() * 10;
            if (progress > 100) progress = 100;
                        
            const glowIntensity = progress / 100;
            glow.style.opacity = glowIntensity;
            glow.style.transform = `scale(${0.5 + glowIntensity * 1.5})`;
            glow.style.filter = `blur(${20 + glowIntensity * 30}px)`;
            
            // Updated to use #23ABE6 (RGB: 35, 171, 230)
            const blueIntensity = Math.min(0.8, glowIntensity * 0.8);
            glow.style.background = `radial-gradient(circle, 
                rgba(35, 171, 230, ${blueIntensity}) 0%, 
                rgba(35, 171, 230, 0) 70%)`;
            
            if (progress >= 100) {
                clearInterval(loadingInterval);
                
                // Final blue flash
                glow.style.opacity = 1;
                glow.style.filter = 'blur(60px)';
                glow.style.transform = 'scale(2)';
                glow.style.background = 'radial-gradient(circle, rgba(35, 171, 230, 1) 0%, rgba(35, 171, 230, 0) 70%)';
                
                setTimeout(function() {
                    document.getElementById('loading-container').style.opacity = 0;
                    setTimeout(function() {
                        document.getElementById('loading-container').style.display = 'none';
                        document.getElementById('content').style.display = 'block';
                    }, 500);
                }, 300);
            }
        }, 200);
    </script>
