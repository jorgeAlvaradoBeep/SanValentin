<?php
/**
 * Will You Be My Valentine? - Interactive PHP Website
 * Un sitio romántico e interactivo para pedirle a alguien ser tu San Valentín
 */

// Configuración personalizable
$config = [
    'nombre'          => 'Mi Amor',
    'de'              => 'Con todo mi corazón',
    'mensaje_final'   => '¡Sabía que dirías que sí! Eres lo mejor que me ha pasado. Este 14 de febrero será especial porque lo pasaré contigo.',
    'color_primario'  => '#ff2d55',
    'color_secundario'=> '#ff6b8a',
];

$pagina = isset($_GET['p']) ? $_GET['p'] : 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💝 Una Pregunta Especial Para Ti</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow: hidden;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 30%, #ff9a9e 60%, #ff6b8a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* ===== CORAZONES FLOTANTES DE FONDO ===== */
        .hearts-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .floating-heart {
            position: absolute;
            bottom: -80px;
            opacity: 0;
            animation: floatUp linear infinite;
            font-size: 20px;
            filter: drop-shadow(0 0 6px rgba(255, 100, 130, 0.4));
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg) scale(0.5);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            50% {
                opacity: 0.5;
                transform: translateY(-50vh) translateX(30px) rotate(180deg) scale(1);
            }
            90% {
                opacity: 0.3;
            }
            100% {
                transform: translateY(-110vh) translateX(-20px) rotate(360deg) scale(0.8);
                opacity: 0;
            }
        }

        /* ===== PANTALLA DE INICIO ===== */
        .screen {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 10;
            text-align: center;
            padding: 20px;
            width: 100%;
            max-width: 600px;
        }

        .screen.active {
            display: flex;
        }

        /* Tarjeta Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 40px 35px;
            box-shadow:
                0 8px 32px rgba(255, 45, 85, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.5);
            width: 100%;
            max-width: 480px;
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 40%, rgba(255, 255, 255, 0.15), transparent 60%);
            pointer-events: none;
        }

        /* ===== CORAZÓN ANIMADO (INICIO) ===== */
        .big-heart {
            font-size: 100px;
            animation: heartbeat 1.2s ease-in-out infinite;
            cursor: pointer;
            transition: transform 0.3s;
            filter: drop-shadow(0 0 20px rgba(255, 45, 85, 0.5));
            user-select: none;
        }

        .big-heart:hover {
            transform: scale(1.15);
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            15% { transform: scale(1.15); }
            30% { transform: scale(1); }
            45% { transform: scale(1.1); }
            60% { transform: scale(1); }
        }

        .intro-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2.2rem;
            color: #fff;
            margin: 20px 0 5px;
            text-shadow: 0 2px 10px rgba(180, 40, 70, 0.3);
        }

        .intro-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 25px;
            font-weight: 300;
        }

        .btn-start {
            background: linear-gradient(135deg, #ff2d55, #ff6b8a);
            color: white;
            border: none;
            padding: 14px 40px;
            font-size: 1.1rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 45, 85, 0.4);
            letter-spacing: 0.5px;
        }

        .btn-start:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(255, 45, 85, 0.5);
        }

        .btn-start:active {
            transform: translateY(0);
        }

        /* ===== PANTALLA DE PREGUNTA ===== */
        .question-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #fff;
            margin-bottom: 5px;
            text-shadow: 0 2px 8px rgba(180, 40, 70, 0.3);
        }

        .question-name {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: #fff;
            margin-bottom: 15px;
            text-shadow: 0 2px 12px rgba(180, 40, 70, 0.3);
        }

        .question-main {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #fff;
            margin-bottom: 8px;
            line-height: 1.4;
            text-shadow: 0 2px 8px rgba(180, 40, 70, 0.3);
        }

        .question-emoji {
            font-size: 80px;
            margin-bottom: 15px;
            transition: all 0.5s ease;
            display: block;
        }

        .plea-text {
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
            min-height: 24px;
            font-weight: 300;
            font-style: italic;
            transition: all 0.3s;
        }

        .buttons-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            min-height: 80px;
            position: relative;
        }

        .btn-yes {
            background: linear-gradient(135deg, #28a745, #5dd879);
            color: white;
            border: none;
            padding: 14px 36px;
            font-size: 1.15rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
            z-index: 2;
            letter-spacing: 0.5px;
        }

        .btn-yes:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.5);
        }

        .btn-no {
            background: linear-gradient(135deg, #dc3545, #ff6b6b);
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
            position: relative;
            z-index: 2;
        }

        .btn-no:hover {
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
        }

        .attempt-counter {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 15px;
            font-weight: 300;
        }

        /* ===== PANTALLA DE CELEBRACIÓN ===== */
        .celebration-emoji {
            font-size: 90px;
            animation: celebrationBounce 0.8s ease-in-out infinite alternate;
        }

        @keyframes celebrationBounce {
            0% { transform: scale(1) rotate(-5deg); }
            100% { transform: scale(1.1) rotate(5deg); }
        }

        .celebration-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2.8rem;
            color: #fff;
            margin: 15px 0;
            text-shadow: 0 3px 15px rgba(180, 40, 70, 0.4);
        }

        .celebration-message {
            font-family: 'Poppins', sans-serif;
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.7;
            margin-bottom: 10px;
            font-weight: 300;
            max-width: 400px;
        }

        .celebration-signature {
            font-family: 'Dancing Script', cursive;
            font-size: 1.5rem;
            color: #fff;
            margin-top: 15px;
            text-shadow: 0 2px 8px rgba(180, 40, 70, 0.3);
        }

        .heart-divider {
            margin: 12px 0;
            font-size: 1.3rem;
            letter-spacing: 8px;
            opacity: 0.7;
        }

        .celebration-stats {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 10px;
            font-style: italic;
        }

        /* ===== TYPEWRITER EFFECT ===== */
        .typewriter {
            overflow: hidden;
            border-right: 2px solid rgba(255, 255, 255, 0.7);
            animation: blinkCursor 0.7s step-end infinite;
        }

        @keyframes blinkCursor {
            0%, 100% { border-color: rgba(255, 255, 255, 0.7); }
            50% { border-color: transparent; }
        }

        /* ===== EXPLOSIÓN DE CORAZONES ===== */
        .heart-explosion {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 5;
        }

        .burst-heart {
            position: absolute;
            font-size: 24px;
            animation: burstOut 2s ease-out forwards;
            opacity: 0;
        }

        @keyframes burstOut {
            0% {
                opacity: 1;
                transform: translate(0, 0) scale(0.5) rotate(0deg);
            }
            50% {
                opacity: 0.8;
            }
            100% {
                opacity: 0;
                transform: translate(var(--tx), var(--ty)) scale(1.2) rotate(var(--rot));
            }
        }

        /* ===== SPARKLES ===== */
        .sparkle {
            position: fixed;
            pointer-events: none;
            z-index: 15;
            font-size: 16px;
            animation: sparkleAnim 1s ease-out forwards;
        }

        @keyframes sparkleAnim {
            0% { opacity: 1; transform: scale(0) rotate(0deg); }
            50% { opacity: 1; transform: scale(1.2) rotate(180deg); }
            100% { opacity: 0; transform: scale(0.5) rotate(360deg) translateY(-30px); }
        }

        /* ===== FADE TRANSITIONS ===== */
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .scale-in {
            animation: scaleIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.5); }
            to { opacity: 1; transform: scale(1); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 480px) {
            .glass-card {
                padding: 30px 20px;
                margin: 10px;
                border-radius: 20px;
            }

            .intro-title {
                font-size: 1.8rem;
            }

            .question-title {
                font-size: 1.4rem;
            }

            .question-name {
                font-size: 2rem;
            }

            .question-main {
                font-size: 1.3rem;
            }

            .celebration-title {
                font-size: 2.2rem;
            }

            .celebration-message {
                font-size: 0.95rem;
            }

            .big-heart {
                font-size: 80px;
            }

            .question-emoji {
                font-size: 60px;
            }

            .celebration-emoji {
                font-size: 70px;
            }

            .btn-yes {
                padding: 12px 28px;
                font-size: 1rem;
            }

            .btn-no {
                padding: 10px 24px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

    <!-- Corazones flotantes de fondo -->
    <div class="hearts-bg" id="heartsBg"></div>

    <!-- ===== PANTALLA 1: INICIO ===== -->
    <div class="screen active" id="screenInicio">
        <div class="glass-card fade-in">
            <div class="big-heart" id="bigHeart">💝</div>
            <h1 class="intro-title">Tengo algo que preguntarte...</h1>
            <p class="intro-subtitle">Pero primero, necesito tu atención completa</p>
            <button class="btn-start" onclick="irAPregunta()">
                Estoy list@ ✨
            </button>
        </div>
    </div>

    <!-- ===== PANTALLA 2: PREGUNTA ===== -->
    <div class="screen" id="screenPregunta">
        <div class="glass-card fade-in">
            <span class="question-emoji" id="questionEmoji">🥺</span>
            <h2 class="question-title">Querido/a</h2>
            <h1 class="question-name"><?php echo htmlspecialchars($config['nombre']); ?></h1>
            <p class="question-main">¿Quieres ser mi San Valentín?</p>
            <p class="plea-text" id="pleaText">💕</p>
            <div class="buttons-container" id="buttonsContainer">
                <button class="btn-yes" id="btnYes" onclick="decirSi()">
                    ¡Sí, quiero! 💖
                </button>
                <button class="btn-no" id="btnNo" onmouseover="escaparNo()" onclick="intentarNo()">
                    No 😅
                </button>
            </div>
            <p class="attempt-counter" id="attemptCounter"></p>
        </div>
    </div>

    <!-- ===== PANTALLA 3: CELEBRACIÓN ===== -->
    <div class="screen" id="screenCelebracion">
        <div class="glass-card scale-in">
            <span class="celebration-emoji">💑</span>
            <h1 class="celebration-title">¡¡¡Síííí!!!</h1>
            <div class="heart-divider">💖 💝 💗 💖</div>
            <p class="celebration-message" id="celebrationMessage"></p>
            <div class="heart-divider">💖 💝 💗 💖</div>
            <p class="celebration-signature"><?php echo htmlspecialchars($config['de']); ?> 💌</p>
            <p class="celebration-stats" id="celebrationStats"></p>
        </div>
    </div>

    <!-- Contenedor para explosión de corazones -->
    <div class="heart-explosion" id="heartExplosion"></div>

    <!-- Canvas Confetti CDN -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

    <script>
        // ===== CONFIGURACIÓN =====
        const mensajeFinal = <?php echo json_encode($config['mensaje_final']); ?>;

        // ===== ESTADO =====
        let intentosNo = 0;
        let yesScale = 1;

        // Textos que cambian al intentar decir "No"
        const pleaTexts = [
            "¿Estás seguro/a? 🥺",
            "¡Piénsalo otra vez! 😢",
            "¿De verdad me vas a decir que no? 💔",
            "¡No me hagas esto! 😭",
            "¡Porfi porfi porfi! 🙏",
            "Te prometo que será increíble 🌹",
            "¡Me voy a poner a llorar! 😿",
            "¿Ni siquiera por un chocolatito? 🍫",
            "Mi corazón se está rompiendo... 💔",
            "¡Ya no hay más opciones, di que sí! 😤💕",
            "¡El botón de No se está cansando! 😅",
            "¿Qué tengo que hacer para que digas sí? 🥹",
        ];

        // Emojis del personaje que cambian
        const emojiStages = [
            "🥺", "😢", "😭", "😿", "🥹",
            "😤", "🙏", "💔", "😭", "🥺",
            "😢", "💘"
        ];

        // Textos del botón No que cambian
        const noTexts = [
            "No 😅", "¿Seguro? 🤔", "¡Piénsalo! 😰",
            "¿En serio? 😢", "Reconsidéralo 🥺", "Otro intento 😭",
            "¡Porfi no! 💔", "Piedad 🙏", "Último chance 😿",
            "Ya ríndete 💕", "Di que sí 😤", "¡¡SÍ!! 💖"
        ];

        // ===== CORAZONES FLOTANTES =====
        function crearCorazonesFlotantes() {
            const container = document.getElementById('heartsBg');
            const hearts = ['💕', '💖', '💗', '💝', '❤️', '🩷', '💘', '🌹', '✨', '🩵'];

            for (let i = 0; i < 20; i++) {
                const heart = document.createElement('span');
                heart.className = 'floating-heart';
                heart.textContent = hearts[Math.floor(Math.random() * hearts.length)];
                heart.style.left = Math.random() * 100 + '%';
                heart.style.fontSize = (14 + Math.random() * 20) + 'px';
                heart.style.animationDuration = (8 + Math.random() * 12) + 's';
                heart.style.animationDelay = Math.random() * 15 + 's';
                container.appendChild(heart);
            }
        }

        // ===== NAVEGACIÓN =====
        function mostrarPantalla(id) {
            document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
            document.getElementById(id).classList.add('active');
        }

        function irAPregunta() {
            mostrarPantalla('screenPregunta');
        }

        // ===== LÓGICA DEL BOTÓN "NO" =====
        function escaparNo() {
            const btn = document.getElementById('btnNo');
            const container = document.getElementById('buttonsContainer');
            const rect = container.getBoundingClientRect();

            // Mover a posición aleatoria dentro del contenedor
            const maxX = rect.width - btn.offsetWidth - 20;
            const maxY = 120;
            const randomX = (Math.random() - 0.5) * maxX;
            const randomY = (Math.random() - 0.5) * maxY;

            btn.style.position = 'relative';
            btn.style.left = randomX + 'px';
            btn.style.top = randomY + 'px';
        }

        function intentarNo() {
            intentosNo++;

            const btnNo = document.getElementById('btnNo');
            const btnYes = document.getElementById('btnYes');
            const pleaText = document.getElementById('pleaText');
            const emoji = document.getElementById('questionEmoji');
            const counter = document.getElementById('attemptCounter');

            // Cambiar texto de súplica
            const idx = Math.min(intentosNo - 1, pleaTexts.length - 1);
            pleaText.textContent = pleaTexts[idx];
            pleaText.style.transform = 'scale(1.1)';
            setTimeout(() => pleaText.style.transform = 'scale(1)', 200);

            // Cambiar emoji
            emoji.textContent = emojiStages[Math.min(intentosNo - 1, emojiStages.length - 1)];
            emoji.style.transform = 'scale(1.2)';
            setTimeout(() => emoji.style.transform = 'scale(1)', 300);

            // Cambiar texto del botón No
            btnNo.textContent = noTexts[Math.min(intentosNo, noTexts.length - 1)];

            // Encoger botón No
            const noScale = Math.max(0.4, 1 - (intentosNo * 0.08));
            btnNo.style.transform = `scale(${noScale})`;

            // Agrandar botón Sí
            yesScale += 0.12;
            btnYes.style.transform = `scale(${Math.min(yesScale, 2)})`;
            btnYes.style.padding = `${14 + intentosNo * 2}px ${36 + intentosNo * 4}px`;

            // Contador de intentos
            if (intentosNo >= 3) {
                counter.textContent = `Intentos de decir "No": ${intentosNo} 😅`;
            }

            // Después de muchos intentos, el botón No se convierte en Sí
            if (intentosNo >= noTexts.length - 1) {
                btnNo.textContent = "¡Sí! 💖";
                btnNo.onclick = decirSi;
                btnNo.onmouseover = null;
                btnNo.style.background = 'linear-gradient(135deg, #28a745, #5dd879)';
                btnNo.style.transform = 'scale(1)';
            }

            // Mover el botón No
            escaparNo();

            // Añadir sparkle en click
            crearSparkle(event.clientX, event.clientY);
        }

        // ===== CELEBRACIÓN =====
        function decirSi() {
            mostrarPantalla('screenCelebracion');

            // Mostrar estadísticas
            const stats = document.getElementById('celebrationStats');
            if (intentosNo > 0) {
                stats.textContent = `(Intentaste decir "No" ${intentosNo} ${intentosNo === 1 ? 'vez' : 'veces'} antes de rendirte 😏💕)`;
            } else {
                stats.textContent = '(¡Dijiste que sí al primer intento! 🥰)';
            }

            // Efecto typewriter para el mensaje
            typewriterEffect(mensajeFinal, 'celebrationMessage');

            // Lanzar confeti
            lanzarConfeti();

            // Explosión de corazones
            explosionCorazones();

            // Más confeti continuo
            let confettiInterval = setInterval(() => {
                lanzarMiniConfeti();
            }, 2500);

            setTimeout(() => clearInterval(confettiInterval), 20000);
        }

        function typewriterEffect(text, elementId) {
            const el = document.getElementById(elementId);
            el.classList.add('typewriter');
            let i = 0;
            const speed = 40;

            function escribir() {
                if (i < text.length) {
                    el.textContent += text.charAt(i);
                    i++;
                    setTimeout(escribir, speed);
                } else {
                    el.classList.remove('typewriter');
                }
            }
            escribir();
        }

        function lanzarConfeti() {
            // Ráfaga central
            confetti({
                particleCount: 150,
                spread: 100,
                origin: { y: 0.6 },
                colors: ['#ff2d55', '#ff6b8a', '#ff9eb5', '#ffffff', '#ffb6c1', '#ff69b4'],
                shapes: ['circle', 'square'],
            });

            // Ráfaga izquierda
            setTimeout(() => {
                confetti({
                    particleCount: 80,
                    angle: 60,
                    spread: 55,
                    origin: { x: 0, y: 0.6 },
                    colors: ['#ff2d55', '#ff6b8a', '#ffffff', '#ffb6c1'],
                });
            }, 300);

            // Ráfaga derecha
            setTimeout(() => {
                confetti({
                    particleCount: 80,
                    angle: 120,
                    spread: 55,
                    origin: { x: 1, y: 0.6 },
                    colors: ['#ff2d55', '#ff6b8a', '#ffffff', '#ffb6c1'],
                });
            }, 500);

            // Ráfaga de estrellas
            setTimeout(() => {
                confetti({
                    particleCount: 50,
                    spread: 120,
                    origin: { y: 0.5 },
                    shapes: ['star'],
                    colors: ['#FFD700', '#FFA500', '#ff2d55', '#ff6b8a'],
                    scalar: 1.5,
                });
            }, 800);
        }

        function lanzarMiniConfeti() {
            confetti({
                particleCount: 30,
                spread: 80,
                origin: { x: Math.random(), y: Math.random() * 0.4 },
                colors: ['#ff2d55', '#ff6b8a', '#ff9eb5', '#ffffff', '#ffb6c1'],
                gravity: 0.8,
                scalar: 0.8,
            });
        }

        function explosionCorazones() {
            const container = document.getElementById('heartExplosion');
            const heartEmojis = ['💖', '💝', '💕', '💗', '❤️', '💘', '🩷', '💞', '🌹', '✨'];
            const centerX = window.innerWidth / 2;
            const centerY = window.innerHeight / 2;

            for (let i = 0; i < 30; i++) {
                setTimeout(() => {
                    const heart = document.createElement('span');
                    heart.className = 'burst-heart';
                    heart.textContent = heartEmojis[Math.floor(Math.random() * heartEmojis.length)];

                    const angle = (Math.PI * 2 / 30) * i + (Math.random() - 0.5);
                    const distance = 150 + Math.random() * 300;
                    const tx = Math.cos(angle) * distance;
                    const ty = Math.sin(angle) * distance;
                    const rot = (Math.random() - 0.5) * 720;

                    heart.style.left = centerX + 'px';
                    heart.style.top = centerY + 'px';
                    heart.style.setProperty('--tx', tx + 'px');
                    heart.style.setProperty('--ty', ty + 'px');
                    heart.style.setProperty('--rot', rot + 'deg');
                    heart.style.fontSize = (18 + Math.random() * 20) + 'px';

                    container.appendChild(heart);

                    setTimeout(() => heart.remove(), 2500);
                }, i * 50);
            }
        }

        function crearSparkle(x, y) {
            const sparkles = ['✨', '💫', '⭐', '🌟'];
            for (let i = 0; i < 4; i++) {
                const sparkle = document.createElement('span');
                sparkle.className = 'sparkle';
                sparkle.textContent = sparkles[Math.floor(Math.random() * sparkles.length)];
                sparkle.style.left = (x + (Math.random() - 0.5) * 60) + 'px';
                sparkle.style.top = (y + (Math.random() - 0.5) * 60) + 'px';
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 1000);
            }
        }

        // ===== SPARKLES AL MOVER EL MOUSE =====
        let sparkleThrottle = 0;
        document.addEventListener('mousemove', (e) => {
            const now = Date.now();
            if (now - sparkleThrottle < 150) return;
            sparkleThrottle = now;

            if (Math.random() > 0.7) {
                const sparkle = document.createElement('span');
                sparkle.className = 'sparkle';
                sparkle.textContent = ['✨', '💫', '🩷'][Math.floor(Math.random() * 3)];
                sparkle.style.left = e.clientX + 'px';
                sparkle.style.top = e.clientY + 'px';
                sparkle.style.fontSize = (10 + Math.random() * 10) + 'px';
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 1000);
            }
        });

        // ===== INICIALIZACIÓN =====
        crearCorazonesFlotantes();

        // Latido extra al hacer click en el corazón grande
        document.getElementById('bigHeart').addEventListener('click', function() {
            this.style.animation = 'none';
            this.offsetHeight; // trigger reflow
            this.style.animation = 'heartbeat 0.6s ease-in-out infinite';
        });
    </script>
</body>
</html>
