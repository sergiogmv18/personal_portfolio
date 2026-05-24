<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Privacidad - Puzzle Rush</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href={{ asset("img/logo_puzzle.png") }} />
    <style>
        :root {
            --primary: #8B9DFF;
            --primary-light: #E6EAFF;
            --secondary: #A8E6CF;
            --accent: #FFD3B6;
            --text: #333333;
            --text-light: #666666;
            --background: #FAFBFF;
            --card: #FFFFFF;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text);
            background-color: var(--background);
            padding: 0;
            margin: 0;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        header {
            text-align: center;
            padding: 3rem 0;
            background: linear-gradient(135deg, var(--primary-light), var(--secondary));
            border-radius: 0 0 30px 30px;
            margin-bottom: 2rem;
        }
        
        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text);
        }
        
        .subtitle {
            font-size: 1.2rem;
            color: var(--text-light);
            font-weight: 400;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .card {
            background-color: var(--card);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text);
            display: flex;
            align-items: center;
        }
        
        h2 i {
            margin-right: 10px;
            color: var(--primary);
        }
        
        p {
            margin-bottom: 1rem;
            color: var(--text-light);
        }
        
        ul {
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }
        
        li {
            margin-bottom: 0.5rem;
            color: var(--text-light);
        }
        
        .highlight {
            background-color: var(--primary-light);
            padding: 1.5rem;
            border-radius: 12px;
            margin: 1.5rem 0;
            border-left: 4px solid var(--primary);
        }
        
        footer {
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
            color: var(--text-light);
            font-size: 0.9rem;
            border-top: 1px solid #eee;
        }
        
        .game-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            header {
                padding: 2rem 0;
                border-radius: 0 0 20px 20px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="game-icon">🧩</div>
            <h1>Puzzle Rush</h1>
            <p class="subtitle">Política de Privacidad y Términos de Uso</p>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2><i>📋</i> Introducción</h2>
            <p>Bienvenido a Puzzle Rush, un juego de rompecabezas diseñado para todas las edades. Esta política de privacidad explica cómo manejamos la información en nuestra aplicación.</p>
            <p>Valoramos tu privacidad y estamos comprometidos a proteger tus datos personales mientras disfrutas de nuestro juego.</p>
        </div>
        
        <div class="card">
            <h2><i>🔍</i> Información que Recopilamos</h2>
            <p>Puzzle Rush recopila información limitada para mejorar la experiencia de juego:</p>
            <ul>
                <li><strong>Datos de juego:</strong> Progreso, puntuaciones y preferencias de configuración</li>
                <li><strong>Información del dispositivo:</strong> Tipo de dispositivo, sistema operativo e identificadores anónimos</li>
                <li><strong>Datos de uso:</strong> Cómo interactúas con la aplicación para identificar áreas de mejora</li>
            </ul>
            <div class="highlight">
                <p><strong>No recopilamos información personal identificable como nombre, dirección o correo electrónico.</strong></p>
            </div>
        </div>
        
        <div class="card">
            <h2><i>📊</i> Uso de la Información</h2>
            <p>La información recopilada se utiliza para:</p>
            <ul>
                <li>Personalizar y mejorar tu experiencia de juego</li>
                <li>Proporcionar soporte técnico cuando sea necesario</li>
                <li>Analizar tendencias de uso para futuras actualizaciones</li>
                <li>Mostrar anuncios relevantes que sustentan el desarrollo de la aplicación</li>
            </ul>
        </div>
        
        <div class="card">
            <h2><i>📱</i> Publicidad en Puzzle Rush</h2>
            <p>Puzzle Rush muestra anuncios para mantener la aplicación gratuita y financiar futuras mejoras:</p>
            <ul>
                <li>Utilizamos redes publicitarias que pueden recopilar datos anónimos para mostrar anuncios relevantes</li>
                <li>Los anuncios son apropiados para todas las edades</li>
                <li>No compartimos información personal con los anunciantes</li>
                <li>Ofrecemos la opción de eliminar anuncios mediante compras dentro de la aplicación</li>
            </ul>
        </div>
        
        <div class="card">
            <h2><i>🔒</i> Seguridad de los Datos</h2>
            <p>Implementamos medidas de seguridad para proteger tu información:</p>
            <ul>
                <li>Los datos se almacenan de forma segura en dispositivos locales</li>
                <li>Utilizamos conexiones encriptadas cuando es necesario transferir datos</li>
                <li>Limitamos el acceso a la información solo a lo necesario para el funcionamiento del juego</li>
            </ul>
        </div>
        
        <div class="card">
            <h2><i>👶</i> Para Menores de Edad</h2>
            <p>Puzzle Rush es apropiado para todas las edades:</p>
            <ul>
                <li>No recopilamos intencionadamente información de menores de 13 años</li>
                <li>El contenido y los anuncios son adecuados para niños</li>
                <li>Animamos a los padres a supervisar el uso de aplicaciones por parte de sus hijos</li>
            </ul>
        </div>
        
        <div class="card">
            <h2><i>📞</i> Contacto</h2>
            <p>Si tienes preguntas sobre esta política de privacidad o sobre Puzzle Rush, no dudes en contactarnos:</p>
            <p><strong>Email:</strong> <a href="mailto:u6081997752@gmail.com">u6081997752@gmail.com</a></p>
            <div class="highlight">
                <p><strong>Al usar Puzzle Rush, aceptas los términos descritos en esta política de privacidad.</strong></p>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>© 2023 Puzzle Rush. Todos los derechos reservados.</p>
            <p>Última actualización: Enero 2023</p>
        </div>
    </footer>
</body>
</html>