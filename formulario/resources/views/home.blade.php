<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ETEC Zona Leste</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-link {
            transition: color 0.3s ease-in-out, transform 0.2s ease-in-out;
        }
        .nav-link:hover {
            color: #Ff0000;
            transform: scale(1.1);
        }
        .hero {
            background-image: url('{{ asset("imagens/banner.jpg") }}');
            background-size: cover;
            background-position: center;
            height: 60vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero h1 {
            font-size: 48px;
            font-weight: bold;
            text-shadow: 2px 2px 4px #000;
        }
        .info-section {
            padding: 60px 0;
        }
        .info-box {
            text-align: center;
            padding: 30px;
            border: 1px solid #eaeaea;
            border-radius: 12px;
            transition: transform 0.3s ease;
            height: 100%;
        }
        .info-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .info-box i {
            font-size: 40px;
            margin-bottom: 20px;
            color: #dc3545;
        }
        footer {
            background-color: #f8f9fa;
            padding: 30px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('imagens/logo.png') }}" alt="Logo ETEC" height="50">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">LOGIN</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contato') }}">CONTATO</a></li> <!-- Nova opção -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Bem-vindo à ETEC da Zona Leste!!</h1>
        </div>
    </section>

    <!-- Informações -->
    <section class="info-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="info-box h-100">
                        <i class="bi bi-building"></i>
                        <h4>Infraestrutura Moderna</h4>
                        <p>Laboratórios, salas de aula com tecnologia e ambientes preparados para inovação.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box h-100">
                        <i class="bi bi-mortarboard"></i>
                        <h4>Cursos Técnicos</h4>
                        <p>Formações atualizadas com o mercado e professores altamente capacitados.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box h-100">
                        <i class="bi bi-calendar-event"></i>
                        <h4>Eventos & Projetos</h4>
                        <p>Feiras, oficinas e apresentações que valorizam o protagonismo estudantil.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 ETEC Zona Leste | Desenvolvido por Maria Clara Almeida.</p>
    </footer>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
