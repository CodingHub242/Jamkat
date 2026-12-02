<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tuition Enrollment') - Focus Home Based Extra Tuition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #C65D3B;
            --secondary-color: #6F7B3B;
            --accent-color: #D97A4A;
            --success-color: #7A8A43;
            --olive-dark: #556B2F;
            --terracotta-dark: #A84B2F;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #FBF7F2;
            color: #2f3325;
        }

        .navbar {
            background: linear-gradient(135deg, var(--olive-dark), var(--secondary-color)) !important;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--olive-dark), var(--primary-color));
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }

        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(85, 107, 47, 0.12);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .option-card {
            cursor: pointer;
            border: 2px solid transparent;
        }

        .option-card.selected {
            border-color: var(--primary-color);
            background-color: #FFF6F1;
        }

        .option-card:hover {
            border-color: var(--primary-color);
        }

        .price-tag {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .schedule-badge {
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin: 5px;
            display: inline-block;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(198, 93, 59, 0.2);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--terracotta-dark);
            border-color: var(--terracotta-dark);
        }

        footer {
            background: linear-gradient(135deg, var(--olive-dark), #465724);
            color: white;
            padding: 30px 0;
            margin-top: 60px;
        }

        .subject-checkbox {
            margin: 10px 0;
        }

        .subject-checkbox label {
            cursor: pointer;
            padding: 10px 20px;
            border: 2px solid #e7ddd2;
            border-radius: 25px;
            margin: 5px;
            transition: all 0.3s ease;
            background-color: #fff;
        }

        .subject-checkbox input:checked + label {
            background-color: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }

        a {
            color: var(--terracotta-dark);
        }

        a:hover {
            color: var(--primary-color);
        }
        
        .subject-checkbox input {
            display: none;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 40px 0;
            }
            
            .price-tag {
                font-size: 2rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tuition.enrollment') }}">
                <i class="fas fa-graduation-cap me-2"></i>Focus Home Based Extra Tuition
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tuition.enrollment') }}">Enroll Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tuition.terms') }}">Terms & Conditions</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Focus Home Based Extra Tuition</h5>
                    <p>Empowering students to achieve academic excellence through personalized learning.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p><i class="fas fa-phone me-2"></i>+233 543 049 600</p>
                    <p><i class="fas fa-envelope me-2"></i>joeansahjunior@gmail.com</p>
                    <p><i class="fas fa-map-marker me-2"></i>Accra, Ghana</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Focus Home Based Extra Tuition. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
