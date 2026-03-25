<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Library Management System') }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Font Awesome for icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 25%, #16213e 50%, #1e3a8a 75%, #2d3748 100%);
                min-height: 100vh;
                position: relative;
                overflow-x: hidden;
            }

            .login-container {
                position: relative;
                z-index: 2;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                padding: 2rem;
            }

            .glass-card {
                background: rgba(255, 255, 255, 0.08);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.12);
                border-radius: 16px;
                box-shadow:
                    0 25px 50px rgba(0, 0, 0, 0.4),
                    inset 0 1px 0 rgba(255, 255, 255, 0.1);
            }

            .gradient-text {
                background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .input-glass {
                background: rgba(255, 255, 255, 0.06);
                border: 1px solid rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
                color: #e5e7eb;
            }

            .input-glass:focus {
                background: rgba(255, 255, 255, 0.1);
                border-color: #8b5cf6;
                box-shadow: 0 0 20px rgba(139, 92, 246, 0.2);
                outline: none;
            }

            .input-glass::placeholder {
                color: #9ca3af;
            }

            .btn-gradient {
                background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                border: none;
            }

            .btn-gradient:hover {
                transform: translateY(-2px);
                box-shadow: 0 15px 35px rgba(139, 92, 246, 0.3);
            }

            .btn-gradient::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
                transition: left 0.5s ease;
            }

            .btn-gradient:hover::before {
                left: 100%;
            }

            .text-muted {
                color: #9ca3af;
            }

            .text-bright {
                color: #f1f5f9;
            }

            .border-subtle {
                border-color: rgba(255, 255, 255, 0.1);
            }

            .hover-glow:hover {
                box-shadow: 0 0 15px rgba(139, 92, 246, 0.15);
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="w-full max-w-md">
                <!-- Logo/Brand Section -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full glass-card mb-4">
                        <i class="fas fa-book-open text-2xl gradient-text"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white mb-2">Welcome Back</h1>
                    <p class="text-muted text-sm">Sign in to your account to continue</p>
                </div>

                <!-- Login Form Card -->
                <div class="glass-card p-8">
                    {{ $slot }}
                </div>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-muted text-xs">
                        {{ date('Y') }} Library Management System. Secure access only.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
