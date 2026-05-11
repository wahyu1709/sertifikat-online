<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - Sertifikat Online FIK UI</title>
    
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
<body class="bg-gray-100 text-gray-900 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-ui-blue text-white fixed h-full overflow-y-auto shadow-xl z-50">
            <!-- Logo -->
            <div class="bg-ui-dark p-6 border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-ui-yellow rounded-lg flex items-center justify-center">
                        <span class="text-ui-blue font-bold text-lg">FIK</span>
                    </div>
                    <div>
                        <h1 class="text-lg font-heading font-bold text-white">FIK UI Admin</h1>
                        <p class="text-xs text-gray-300">Sertifikat Online</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="mt-6 px-3 pb-20">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Menu Utama</p>
                
                <a href="<?php echo e(route('admin.dashboard')); ?>" 
                   class="flex items-center px-4 py-3 rounded-lg mb-2 transition-all <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-ui-yellow text-ui-blue font-semibold shadow-md' : 'text-gray-200 hover:bg-white/10 hover:text-white'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>
                
                <a href="<?php echo e(route('admin.events.index')); ?>" 
                   class="flex items-center px-4 py-3 rounded-lg mb-2 transition-all <?php echo e(request()->routeIs('admin.events.*') ? 'bg-ui-yellow text-ui-blue font-semibold shadow-md' : 'text-gray-200 hover:bg-white/10 hover:text-white'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Acara
                </a>
                
                <a href="<?php echo e(route('admin.submissions.index')); ?>" 
                   class="flex items-center px-4 py-3 rounded-lg mb-2 transition-all <?php echo e(request()->routeIs('admin.submissions.*') ? 'bg-ui-yellow text-ui-blue font-semibold shadow-md' : 'text-gray-200 hover:bg-white/10 hover:text-white'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Pengajuan
                </a>
                
                <a href="<?php echo e(route('admin.certificates.index')); ?>" 
                   class="flex items-center px-4 py-3 rounded-lg mb-2 transition-all <?php echo e(request()->routeIs('admin.certificates.*') ? 'bg-ui-yellow text-ui-blue font-semibold shadow-md' : 'text-gray-200 hover:bg-white/10 hover:text-white'); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    Sertifikat
                </a>
                
                <div class="border-t border-white/20 my-4"></div>
                
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Lainnya</p>
                
                <a href="<?php echo e(route('home')); ?>" target="_blank" 
                   class="flex items-center px-4 py-3 rounded-lg mb-2 text-gray-200 hover:bg-white/10 hover:text-white transition-all">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Website
                </a>
                
                <div class="border-t border-white/20 my-4"></div>
                
                <!-- Logout -->
                <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center w-full px-4 py-3 rounded-lg mb-2 text-red-300 hover:bg-red-500/20 hover:text-red-200 transition-all">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </nav>
            
            <!-- User Info -->
            <div class="absolute bottom-0 left-0 right-0 p-4 bg-ui-dark/80 backdrop-blur-sm border-t border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-ui-yellow/20 rounded-full flex items-center justify-center">
                        <span class="text-ui-yellow font-bold text-sm"><?php echo e(substr(Auth::user()->name, 0, 1)); ?></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo e(ucfirst(Auth::user()->role)); ?></p>
                    </div>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 ml-64">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b sticky top-0 z-40">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-heading font-semibold text-ui-blue"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h2>
                        <?php if(isset($breadcrumb)): ?>
                            <p class="text-sm text-gray-500 mt-1"><?php echo e($breadcrumb); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-medium text-gray-700"><?php echo e(Auth::user()->name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e(now()->format('d M Y, H:i')); ?> WIB</p>
                        </div>
                        <div class="w-10 h-10 bg-ui-blue/10 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-ui-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <div class="p-6">
                <?php if(session('success')): ?>
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                
                <?php if(session('error')): ?>
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>
                
                <?php if($errors->any()): ?>
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/layouts/admin.blade.php ENDPATH**/ ?>