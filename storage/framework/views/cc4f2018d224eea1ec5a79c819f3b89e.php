<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sertifikat Online FIK UI'); ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ui: {
                            blue: '#003B5C',
                            dark: '#002840',
                            yellow: '#FDB913',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        heading: ['Poppins', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <!-- Header -->
    <header class="bg-ui-blue text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img src="<?php echo e(asset('images/logo-fikui.png')); ?>" alt="Fakultas Ilmu Keperawatan UI" class="h-16">
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="<?php echo e(route('home')); ?>" class="hover:text-ui-yellow transition <?php echo e(request()->routeIs('home') ? 'text-ui-yellow font-semibold' : ''); ?>">
                        Beranda
                    </a>
                    <a href="<?php echo e(route('public.submission.create')); ?>" class="hover:text-ui-yellow transition <?php echo e(request()->routeIs('public.submission.*') ? 'text-ui-yellow font-semibold' : ''); ?>">
                        Ajukan Sertifikat
                    </a>
                    <a href="<?php echo e(route('public.search.index')); ?>" class="hover:text-ui-yellow transition <?php echo e(request()->routeIs('public.search.*') ? 'text-ui-yellow font-semibold' : ''); ?>">
                        Cari Sertifikat
                    </a>
                    <a href="<?php echo e(route('public.verify.index')); ?>" class="hover:text-ui-yellow transition <?php echo e(request()->routeIs('public.verify.*') ? 'text-ui-yellow font-semibold' : ''); ?>">
                        Cek Validitas
                    </a>
                    <a href="<?php echo e(route('public.status.index')); ?>" class="hover:text-ui-yellow transition <?php echo e(request()->routeIs('public.status.*') ? 'text-ui-yellow font-semibold' : ''); ?>">
                        Status
                    </a>
                </nav>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-white hover:text-ui-yellow focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col space-y-2">
                    <a href="<?php echo e(route('home')); ?>" class="px-4 py-2 hover:bg-white/10 rounded-lg <?php echo e(request()->routeIs('home') ? 'bg-ui-yellow text-ui-blue font-semibold' : ''); ?>">Beranda</a>
                    <a href="<?php echo e(route('public.submission.create')); ?>" class="px-4 py-2 hover:bg-white/10 rounded-lg <?php echo e(request()->routeIs('public.submission.*') ? 'bg-ui-yellow text-ui-blue font-semibold' : ''); ?>">Ajukan Sertifikat</a>
                    <a href="<?php echo e(route('public.search.index')); ?>" class="px-4 py-2 hover:bg-white/10 rounded-lg <?php echo e(request()->routeIs('public.search.*') ? 'bg-ui-yellow text-ui-blue font-semibold' : ''); ?>">Cari Sertifikat</a>
                    <a href="<?php echo e(route('public.verify.index')); ?>" class="px-4 py-2 hover:bg-white/10 rounded-lg <?php echo e(request()->routeIs('public.verify.*') ? 'bg-ui-yellow text-ui-blue font-semibold' : ''); ?>">Cek Validitas</a>
                    <a href="<?php echo e(route('public.status.index')); ?>" class="px-4 py-2 hover:bg-white/10 rounded-lg <?php echo e(request()->routeIs('public.status.*') ? 'bg-ui-yellow text-ui-blue font-semibold' : ''); ?>">Status</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="<?php echo e(asset('images/logo-fikui.png')); ?>" alt="Fakultas Ilmu Keperawatan UI" class="h-16">
                    </div>
                    <p class="text-gray-400 text-sm">
                        Sistem manajemen sertifikat online untuk Fakultas Ilmu Keperawatan Universitas Indonesia.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Menu Cepat</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="<?php echo e(route('home')); ?>" class="hover:text-ui-yellow transition">Beranda</a></li>
                        <li><a href="<?php echo e(route('public.submission.create')); ?>" class="hover:text-ui-yellow transition">Ajukan Sertifikat</a></li>
                        <li><a href="<?php echo e(route('public.search.index')); ?>" class="hover:text-ui-yellow transition">Cari Sertifikat</a></li>
                        <li><a href="<?php echo e(route('public.verify.index')); ?>" class="hover:text-ui-yellow transition">Cek Validitas</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Fakultas Ilmu Keperawatan, UI
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            sertifikat@fik.ui.ac.id
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; <?php echo e(date('Y')); ?> Sertifikat Online FIK UI. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/layouts/app.blade.php ENDPATH**/ ?>