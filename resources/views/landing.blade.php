<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 25%, #16213e 50%, #0f3460 75%, #533483 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(83, 52, 131, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(15, 52, 96, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(46, 213, 115, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }
        
        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(83, 52, 131, 0.1), rgba(46, 213, 115, 0.1));
            animation: float 20s infinite ease-in-out;
        }
        
        .shape1 {
            width: 300px;
            height: 300px;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }
        
        .shape2 {
            width: 200px;
            height: 200px;
            bottom: -100px;
            right: -100px;
            animation-delay: 5s;
        }
        
        .shape3 {
            width: 150px;
            height: 150px;
            top: 50%;
            left: 50%;
            animation-delay: 10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #2ed573, #533483, #0f3460);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #2ed573 0%, #533483 50%, #0f3460 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(46, 213, 115, 0.4);
        }
        
        .btn-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-gradient:hover::before {
            left: 100%;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
            border-color: rgba(46, 213, 115, 0.3);
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
    </div>
    
    <div class="relative z-10 min-h-screen flex items-center justify-center px-4">
        <div class="text-center max-w-4xl mx-auto">
            <!-- Logo Section -->
            <div class="mb-12">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full glass-card mb-6">
                    <i class="fas fa-book-open text-4xl gradient-text"></i>
                </div>
                <h1 class="text-5xl font-bold text-white mb-4">Library Management System</h1>
                <p class="text-xl text-gray-300 mb-8">Modern Library Management for Educational Excellence</p>
            </div>
            
            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <div class="feature-card p-8 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-books text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Book Management</h3>
                    <p class="text-gray-300">Comprehensive catalog management with categories, authors, and detailed book information.</p>
                </div>
                
                <div class="feature-card p-8 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Member Management</h3>
                    <p class="text-gray-300">Complete member profiles with borrowing history and account management.</p>
                </div>
                
                <div class="feature-card p-8 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exchange-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Borrowing System</h3>
                    <p class="text-gray-300">Streamlined borrowing and return process with automated notifications.</p>
                </div>
            </div>
            
            <!-- CTA Section -->
            <div class="glass-card p-12 rounded-3xl max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold text-white mb-6">Ready to Get Started?</h2>
                <p class="text-gray-300 mb-8 text-lg">Access your library dashboard to manage books, members, and borrowings efficiently.</p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="btn-gradient px-8 py-4 rounded-lg text-white font-semibold text-lg shadow-lg transform transition-all duration-300 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 focus:ring-offset-gray-900 inline-flex items-center justify-center">
                        <i class="fas fa-sign-in-alt mr-3"></i>
                        Sign In
                    </a>
                    
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-8 py-4 rounded-lg border-2 border-purple-500 text-purple-400 font-semibold text-lg hover:bg-purple-500 hover:text-white transition-all duration-300 inline-flex items-center justify-center">
                            <i class="fas fa-user-plus mr-3"></i>
                            Register
                        </a>
                    @endif
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-16">
                <p class="text-gray-400 text-sm">
                    © {{ date('Y') }} Library Management System. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
