<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Library Lending Management System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased dark:bg-gray-900 dark:text-white/50">
        <div class="bg-gray-50 text-black/50 dark:bg-gray-900 dark:text-white/50">
            <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-indigo-500 selection:text-white">
                <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                    <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                        <div class="flex lg:justify-center lg:col-start-2">
                            <h1 class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">LibraryHub</h1>
                        </div>
                        @if (Route::has('login'))
                            <nav class="-mx-3 flex flex-1 justify-end">
                                @auth
                                    <a
                                        href="{{ url('/dashboard') }}"
                                        class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-indigo-600 focus:outline-none focus-visible:ring-indigo-500 dark:text-white dark:hover:text-indigo-400 dark:focus-visible:ring-white"
                                    >
                                        Dashboard
                                    </a>
                                @else
                                    <a
                                        href="{{ route('login') }}"
                                        class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-indigo-600 focus:outline-none focus-visible:ring-indigo-500 dark:text-white dark:hover:text-indigo-400 dark:focus-visible:ring-white"
                                    >
                                        Log in
                                    </a>

                                    @if (Route::has('register'))
                                        <a
                                            href="{{ route('register') }}"
                                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-indigo-600 focus:outline-none focus-visible:ring-indigo-500 dark:text-white dark:hover:text-indigo-400 dark:focus-visible:ring-white"
                                        >
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            </nav>
                        @endif
                    </header>

                    <main class="mt-6">
                        {{-- Hero Section --}}
                        <div class="text-center mb-16">
                            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                                Library Lending Management System
                            </h2>
                            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                                Efficiently manage your library with powerful tools for member management, book tracking, and borrowing oversight.
                            </p>
                        </div>

                        {{-- Features Grid --}}
                        <div class="grid gap-6 lg:grid-cols-2 lg:gap-8 mb-12">
                            <a
                                href="{{ route('members.index') }}"
                                class="flex flex-col items-start gap-6 overflow-hidden rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-indigo-500/50 focus:outline-none focus-visible:ring-indigo-500 md:row-span-2 lg:p-10 lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-indigo-500/50 dark:focus-visible:ring-indigo-500"
                            >
                                <div class="relative flex items-center gap-6 lg:items-end w-full">
                                    <div class="flex items-start gap-6 lg:flex-col flex-1">
                                        <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-indigo-500/10 sm:size-16">
                                            <svg class="size-5 sm:size-6 text-indigo-600 dark:text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                        </div>
                                        <div class="pt-3 sm:pt-5 lg:pt-0">
                                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Member Management</h2>
                                            <p class="mt-4 text-sm/relaxed text-gray-600 dark:text-gray-400">
                                                Manage library members, track borrowing history, and maintain comprehensive records. View all members, add new borrowers, and monitor their loan activities in one centralized location.
                                            </p>
                                        </div>
                                    </div>
                                    <svg class="size-6 shrink-0 stroke-indigo-600 dark:stroke-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/>
                                    </svg>
                                </div>
                            </a>

                            <a
                                href="{{ route('books.index') }}"
                                class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-indigo-500/50 focus:outline-none focus-visible:ring-indigo-500 lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-indigo-500/50 dark:focus-visible:ring-indigo-500"
                            >
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-emerald-500/10 sm:size-16">
                                    <svg class="size-5 sm:size-6 text-emerald-600 dark:text-emerald-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>

                                <div class="pt-3 sm:pt-5 flex-1">
                                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Book Management</h2>
                                    <p class="mt-4 text-sm/relaxed text-gray-600 dark:text-gray-400">
                                        Manage your book inventory with detailed catalog information, track availability, and organize by categories and authors.
                                    </p>
                                </div>

                                <svg class="size-6 shrink-0 self-center stroke-emerald-600 dark:stroke-emerald-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/>
                                </svg>
                            </a>

                            <a
                                href="{{ route('borrowings.index') }}"
                                class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-indigo-500/50 focus:outline-none focus-visible:ring-indigo-500 lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-indigo-500/50 dark:focus-visible:ring-indigo-500"
                            >
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:size-16">
                                    <svg class="size-5 sm:size-6 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div class="pt-3 sm:pt-5 flex-1">
                                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Borrowing Management</h2>
                                    <p class="mt-4 text-sm/relaxed text-gray-600 dark:text-gray-400">
                                        Process book loans, track due dates, manage returns, and calculate overdue fines automatically.
                                    </p>
                                </div>

                                <svg class="size-6 shrink-0 self-center stroke-blue-600 dark:stroke-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/>
                                </svg>
                            </a>

                            <div class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] lg:pb-10 dark:bg-gray-800 dark:ring-gray-700">
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-purple-500/10 sm:size-16">
                                    <svg class="size-5 sm:size-6 text-purple-600 dark:text-purple-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v6m9 2h-6" />
                                    </svg>
                                </div>

                                <div class="pt-3 sm:pt-5">
                                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Reports & Analytics</h2>
                                    <p class="mt-4 text-sm/relaxed text-gray-600 dark:text-gray-400">
                                        Generate detailed PDF reports for borrowing history, inventory status, and overdue books with comprehensive analytics.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- CTA Section --}}
                        @auth
                            <div class="text-center py-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg">
                                <h3 class="text-2xl font-bold text-white mb-4">Ready to Get Started?</h3>
                                <p class="text-indigo-100 mb-6">Access your dashboard to manage your library operations</p>
                                <a href="{{ url('/dashboard') }}" class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-md font-semibold hover:bg-indigo-50 transition duration-300">
                                    Go to Dashboard
                                </a>
                            </div>
                        @else
                            <div class="text-center py-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg">
                                <h3 class="text-2xl font-bold text-white mb-4">Ready to Get Started?</h3>
                                <p class="text-indigo-100 mb-6">Log in to access your library management system</p>
                                <div class="space-x-4">
                                    <a href="{{ route('login') }}" class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-md font-semibold hover:bg-indigo-50 transition duration-300">
                                        Log In
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="inline-block bg-indigo-700 text-white px-6 py-3 rounded-md font-semibold hover:bg-indigo-800 transition duration-300">
                                            Register
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endauth
                    </main>

                    <footer class="py-16 text-center text-sm text-black dark:text-white/70">
                        Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html>
