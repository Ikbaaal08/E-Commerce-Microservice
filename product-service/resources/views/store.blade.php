<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obsidian Store - Premium E-Commerce</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 8s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'blob': 'blob 7s infinite',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.95)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        }
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Custom Style for Glow & Blurs -->
    <style>
        .glass-panel {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.3);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .text-gradient {
            background: linear-gradient(135deg, #c084fc 0%, #e879f9 50%, #22d3ee 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-mesh {
            background-color: #030712;
            background-image: 
                radial-gradient(at 0% 0%, rgba(120, 119, 198, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.1) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(6, 182, 212, 0.1) 0px, transparent 50%);
        }
    </style>
</head>
<body class="bg-mesh text-slate-100 font-sans min-h-screen relative overflow-x-hidden selection:bg-purple-500/30"
      x-data="storeApp()" x-init="initStore()">

    <!-- Decorative Glow Blobs (fixed to avoid affecting document height) -->
    <div class="fixed top-[-10%] left-[-10%] w-[500px] h-[500px] rounded-full bg-purple-600/10 blur-[120px] animate-pulse-slow -z-10 pointer-events-none"></div>
    <div class="fixed top-[20%] right-[-10%] w-[600px] h-[600px] rounded-full bg-cyan-600/10 blur-[130px] animate-blob -z-10 pointer-events-none"></div>
    <div class="fixed bottom-[-10%] left-[20%] w-[500px] h-[500px] rounded-full bg-fuchsia-600/10 blur-[120px] animate-pulse-slow -z-10 pointer-events-none"></div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 w-full transition-all duration-300 border-b border-white/5 glass-panel">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="#" @click.prevent="setPage('home')" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 via-fuchsia-500 to-cyan-500 flex items-center justify-center shadow-lg shadow-purple-500/20 group-hover:scale-105 transition-transform duration-300">
                    <span class="font-outfit font-bold text-xl text-white">O</span>
                </div>
                <span class="font-outfit font-bold text-2xl tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">Obsidian</span>
            </a>

            <!-- Desktop Nav Items -->
            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-300">
                <a href="#" @click.prevent="setPage('home')" :class="page === 'home' ? 'text-white' : 'hover:text-white transition-colors'" class="relative py-2">
                    Home
                    <span x-show="page === 'home'" class="absolute bottom-0 left-0 w-full h-[2px] bg-purple-500 rounded-full" x-transition></span>
                </a>
                <a href="#" @click.prevent="setPage('products')" :class="page === 'products' ? 'text-white' : 'hover:text-white transition-colors'" class="relative py-2">
                    Katalog
                    <span x-show="page === 'products'" class="absolute bottom-0 left-0 w-full h-[2px] bg-purple-500 rounded-full" x-transition></span>
                </a>
                <a href="#" @click.prevent="setPage('orders')" :class="page === 'orders' ? 'text-white' : 'hover:text-white transition-colors'" class="relative py-2">
                    Transaksi
                    <span x-show="page === 'orders'" class="absolute bottom-0 left-0 w-full h-[2px] bg-purple-500 rounded-full" x-transition></span>
                </a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center space-x-6">
                <!-- Service Status Badge -->
                <div class="hidden lg:flex items-center space-x-2 px-3 py-1.5 rounded-full border border-white/5 bg-slate-900/50 text-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-slate-400">Connected to APIs</span>
                </div>

                <!-- Cart Icon Button -->
                <button @click="isCartOpen = true" class="relative p-2.5 rounded-xl border border-white/5 hover:bg-white/5 transition-all group">
                    <svg class="w-5 h-5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span x-show="cart.items.length > 0" class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-gradient-to-r from-purple-500 to-fuchsia-500 flex items-center justify-center text-[10px] font-bold text-white" x-text="cartItemCount()"></span>
                </button>

                <!-- Profile Dropdown/Auth Trigger -->
                <div class="relative" x-data="{ open: false }">
                    <template x-if="isLoggedIn">
                        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-400 to-purple-500 flex items-center justify-center text-sm font-semibold text-white shadow-md" x-text="userInitials()"></div>
                        </button>
                    </template>
                    <template x-if="!isLoggedIn">
                        <button @click="authMode = 'login'; showAuthModal = true" class="px-5 py-2.5 rounded-xl text-sm font-medium border border-white/10 hover:border-white/20 hover:bg-white/5 transition-all">
                            Sign In
                        </button>
                    </template>

                    <!-- Dropdown Panel -->
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-3 w-56 rounded-2xl border border-white/10 glass-panel shadow-2xl overflow-hidden py-2" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100">
                        <div class="px-4 py-3 border-b border-white/5">
                            <p class="text-xs text-slate-400">Signed in as</p>
                            <p class="text-sm font-semibold truncate text-white" x-text="user.name"></p>
                            <p class="text-[10px] text-slate-400 truncate mt-0.5" x-text="user.email"></p>
                        </div>
                        <a href="#" @click.prevent="setPage('profile'); open = false" class="flex items-center px-4 py-3 text-sm text-slate-300 hover:bg-white/5 transition-colors">
                            Profil Saya
                        </a>
                        <a href="#" @click.prevent="setPage('orders'); open = false" class="flex items-center px-4 py-3 text-sm text-slate-300 hover:bg-white/5 transition-colors">
                            Riwayat Pesanan
                        </a>
                        <button @click="logout(); open = false" class="w-full text-left flex items-center px-4 py-3 text-sm text-rose-400 hover:bg-rose-500/10 transition-colors">
                            Sign Out
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- ================= PAGE: HOME ================= -->
        <div x-show="page === 'home'" x-transition class="space-y-24">
            <!-- Hero Section (Stripe/Apple Inspired) -->
            <section class="text-center space-y-8 py-12 md:py-20 relative">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full border border-purple-500/20 bg-purple-500/5 text-xs text-purple-300 font-semibold mb-4">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span>
                    </span>
                    <span>Laravel 12 Microservices Showcase</span>
                </div>
                <h1 class="font-outfit font-extrabold text-5xl md:text-7xl tracking-tight leading-[1.15]">
                    Masa Depan Belanja<br>
                    <span class="text-gradient">Lebih Cepat. Lebih Elegan.</span>
                </h1>
                <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto font-light leading-relaxed">
                    Rasakan kehebatan arsitektur terdistribusi mikro dengan desain premium terinspirasi dari standar industri Apple, Stripe, dan Vercel.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                    <button @click="setPage('products')" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-purple-500 via-fuchsia-500 to-cyan-500 hover:opacity-95 transition-all text-white font-semibold text-base shadow-lg shadow-purple-500/20 hover:scale-[1.02]">
                        Mulai Belanja
                    </button>
                    <button @click="showDemoGuide = true" class="w-full sm:w-auto px-8 py-4 rounded-2xl border border-white/10 hover:border-white/20 hover:bg-white/5 transition-all font-medium text-base text-slate-300">
                        Panduan Demo API
                    </button>
                </div>
            </section>

            <!-- Featured Categories Grid -->
            <section class="space-y-8">
                <h2 class="font-outfit font-bold text-3xl text-center">Kategori Unggulan</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Tech Glass Card -->
                    <div class="glass-card rounded-3xl p-8 hover:scale-[1.02] transition-all duration-300 group relative overflow-hidden cursor-pointer" @click="filterByCategory(1)">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-purple-500/10 rounded-full blur-2xl -z-10 group-hover:bg-purple-500/20 transition-all"></div>
                        <div class="w-12 h-12 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="font-outfit font-bold text-2xl mb-2 text-white">Elektronik</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">Gadget premium, komputer, dan perangkat keras dengan spesifikasi masa kini.</p>
                    </div>
                    <!-- Fashion Glass Card -->
                    <div class="glass-card rounded-3xl p-8 hover:scale-[1.02] transition-all duration-300 group relative overflow-hidden cursor-pointer" @click="filterByCategory(2)">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-cyan-500/10 rounded-full blur-2xl -z-10 group-hover:bg-cyan-500/20 transition-all"></div>
                        <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <h3 class="font-outfit font-bold text-2xl mb-2 text-white">Lifestyle & Fashion</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">Rangkaian sandang premium dengan jahitan presisi untuk mendukung performa harian.</p>
                    </div>
                    <!-- Books Glass Card -->
                    <div class="glass-card rounded-3xl p-8 hover:scale-[1.02] transition-all duration-300 group relative overflow-hidden cursor-pointer" @click="filterByCategory(3)">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-fuchsia-500/10 rounded-full blur-2xl -z-10 group-hover:bg-fuchsia-500/20 transition-all"></div>
                        <div class="w-12 h-12 rounded-2xl bg-fuchsia-500/10 flex items-center justify-center text-fuchsia-400 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="font-outfit font-bold text-2xl mb-2 text-white">Literatur & Buku</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">Rujukan pengetahuan dan buku panduan teknologi mendalam untuk mengasah keahlian Anda.</p>
                    </div>
                </div>
            </section>
        </div>

        <!-- ================= PAGE: PRODUCT LIST ================= -->
        <div x-show="page === 'products'" x-transition class="space-y-10">
            <!-- Filter & Search Bar -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-6 border-b border-white/5">
                <h2 class="font-outfit font-bold text-3xl text-white">Katalog Produk</h2>
                <div class="flex flex-col sm:flex-row items-center gap-4 w-full md:w-auto">
                    <!-- Search Input -->
                    <div class="relative w-full sm:w-80">
                        <input type="text" x-model="searchQuery" @input.debounce.300ms="fetchProducts()" placeholder="Cari nama produk..." class="w-full px-4 py-3 rounded-2xl bg-slate-900/40 border border-white/10 text-sm focus:outline-none focus:border-purple-500/50 transition-colors pl-11">
                        <div class="absolute left-4 top-3.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>
                    <!-- Category Filter Dropdown -->
                    <div class="relative w-full sm:w-48">
                        <select x-model="selectedCategory" @change="fetchProducts()" class="w-full appearance-none px-4 py-3 rounded-2xl bg-slate-900/40 border border-white/10 text-sm focus:outline-none focus:border-purple-500/50 transition-colors pr-10">
                            <option value="">Semua Kategori</option>
                            <template x-for="cat in categories" :key="cat.id">
                                <option :value="cat.id" x-text="cat.name"></option>
                            </template>
                        </select>
                        <div class="absolute right-4 top-4 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <template x-for="product in products" :key="product.id">
                    <div class="glass-card rounded-3xl overflow-hidden group hover:scale-[1.01] hover:shadow-2xl hover:shadow-purple-500/5 transition-all duration-300 flex flex-col cursor-pointer" @click="openProductDetail(product)">
                        <!-- Product Visual Gradient -->
                        <div class="h-48 bg-gradient-to-tr flex items-center justify-center p-6 relative overflow-hidden" :class="getRandomGradient(product.id)">
                            <div class="absolute inset-0 bg-black/10"></div>
                            <!-- Styled Product Icon -->
                            <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <span class="font-outfit font-extrabold text-2xl text-white" x-text="product.name.charAt(0)"></span>
                            </div>
                            <!-- Category Badge -->
                            <span class="absolute top-4 left-4 text-[10px] font-bold tracking-wider uppercase bg-black/40 border border-white/10 px-2.5 py-1 rounded-full text-white backdrop-blur-sm" x-text="product.category?.name || 'Katalog'"></span>
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <h3 class="font-outfit font-bold text-lg text-white group-hover:text-purple-400 transition-colors line-clamp-1" x-text="product.name"></h3>
                                <p class="text-xs text-slate-400 line-clamp-2 mt-1" x-text="product.description || 'Tidak ada deskripsi'"></p>
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <div>
                                    <span class="text-[10px] text-slate-400 block font-medium uppercase">Harga</span>
                                    <span class="font-outfit font-bold text-lg text-white" x-text="formatRupiah(product.price)"></span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-slate-400 block font-medium uppercase">Stok</span>
                                    <span class="text-xs font-semibold" :class="product.stock > 0 ? 'text-emerald-400' : 'text-rose-400'" x-text="product.stock > 0 ? product.stock + ' unit' : 'Habis'"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- ================= PAGE: ORDER HISTORY ================= -->
        <div x-show="page === 'orders'" x-transition class="space-y-8">
            <h2 class="font-outfit font-bold text-3xl text-white">Riwayat Transaksi</h2>

            <div class="space-y-6">
                <!-- If Not Logged In -->
                <div x-show="!isLoggedIn" class="glass-card rounded-3xl p-12 text-center max-w-xl mx-auto space-y-6">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-outfit font-bold text-2xl text-white">Butuh Otentikasi</h3>
                        <p class="text-slate-400 text-sm">Silakan Sign In menggunakan akun terdaftar Anda untuk melihat daftar riwayat transaksi pemesanan.</p>
                    </div>
                    <button @click="authMode = 'login'; showAuthModal = true" class="px-6 py-3 rounded-xl bg-purple-500 hover:bg-purple-600 transition-colors text-white text-sm font-semibold">
                        Sign In Sekarang
                    </button>
                </div>

                <!-- If Logged In but No Orders -->
                <div x-show="isLoggedIn && orders.length === 0" class="glass-card rounded-3xl p-12 text-center max-w-xl mx-auto space-y-6">
                    <div class="w-16 h-16 rounded-2xl bg-slate-800 flex items-center justify-center mx-auto text-slate-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-outfit font-bold text-2xl text-white">Tidak Ada Transaksi</h3>
                        <p class="text-slate-400 text-sm">Anda belum pernah melakukan pemesanan. Mulai belanja di Katalog Produk kami untuk membuat transaksi baru.</p>
                    </div>
                    <button @click="setPage('products')" class="px-6 py-3 rounded-xl bg-purple-500 hover:bg-purple-600 transition-colors text-white text-sm font-semibold">
                        Kunjungi Katalog
                    </button>
                </div>

                <!-- Orders List -->
                <template x-if="isLoggedIn && orders.length > 0">
                    <div class="space-y-4">
                        <template x-for="order in orders" :key="order.id">
                            <div class="glass-card rounded-3xl overflow-hidden">
                                <!-- Order Header Details -->
                                <div class="px-6 py-5 border-b border-white/5 bg-slate-900/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                                        <div>
                                            <span class="text-[10px] text-slate-400 block uppercase font-medium">Nomor Transaksi</span>
                                            <span class="font-outfit font-bold text-white text-sm" x-text="order.order_number"></span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-400 block uppercase font-medium">Tanggal Pembelian</span>
                                            <span class="text-slate-300 text-xs" x-text="formatDate(order.created_at)"></span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-400 block uppercase font-medium">Alamat Pengiriman</span>
                                            <span class="text-slate-300 text-xs" x-text="order.shipping_address"></span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <div class="text-right">
                                            <span class="text-[10px] text-slate-400 block uppercase font-medium">Total Tagihan</span>
                                            <span class="font-outfit font-bold text-lg text-white" x-text="formatRupiah(order.total_price)"></span>
                                        </div>
                                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold border"
                                              :class="order.status === 'pending' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'"
                                              x-text="order.status.charAt(0).toUpperCase() + order.status.slice(1)"></span>
                                    </div>
                                </div>
                                <!-- Order Items -->
                                <div class="p-6 divide-y divide-white/5">
                                    <template x-for="item in order.items" :key="item.id">
                                        <div class="flex items-center justify-between py-4 first:pt-0 last:pb-0">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center font-bold text-slate-300" x-text="item.product_name.charAt(0)"></div>
                                                <div>
                                                    <h4 class="font-medium text-white text-sm" x-text="item.product_name"></h4>
                                                    <span class="text-slate-400 text-xs" x-text="item.quantity + ' x ' + formatRupiah(item.price)"></span>
                                                </div>
                                            </div>
                                            <span class="font-outfit font-bold text-white text-sm" x-text="formatRupiah(item.price * item.quantity)"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <!-- ================= PAGE: PROFILE ================= -->
        <div x-show="page === 'profile'" x-transition class="space-y-8 max-w-2xl mx-auto">
            <h2 class="font-outfit font-bold text-3xl text-white">Profil Saya</h2>
            <div class="glass-card rounded-3xl p-8 space-y-6">
                <!-- Avatar & General Info -->
                <div class="flex items-center space-x-6">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-cyan-400 to-purple-500 flex items-center justify-center text-3xl font-bold text-white shadow-lg" x-text="userInitials()"></div>
                    <div>
                        <h3 class="font-outfit font-bold text-2xl text-white" x-text="user.name"></h3>
                        <p class="text-slate-400 text-sm" x-text="user.email"></p>
                    </div>
                </div>
                <!-- Profile Details Table -->
                <div class="border-t border-white/5 pt-6 space-y-4">
                    <div>
                        <span class="text-xs text-slate-400 font-medium uppercase block">Nama Lengkap</span>
                        <span class="text-sm text-slate-200" x-text="user.name || '-'"></span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-medium uppercase block">Alamat Email</span>
                        <span class="text-sm text-slate-200" x-text="user.email || '-'"></span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-medium uppercase block">ID Pengguna</span>
                        <span class="text-sm text-slate-200" x-text="user.id || '-'"></span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-medium uppercase block">Status Akun</span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Aktif</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= PAGE: CHECKOUT ================= -->
        <div x-show="page === 'checkout'" x-transition class="space-y-10">
            <h2 class="font-outfit font-bold text-3xl text-white border-b border-white/5 pb-4">Checkout Pemesanan</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left (Checkout Form - Stripe/Vercel inspired) -->
                <div class="lg:col-span-2 glass-card rounded-3xl p-8 space-y-8">
                    <h3 class="font-outfit font-bold text-xl text-white flex items-center space-x-2">
                        <span class="w-6 h-6 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400 text-sm">1</span>
                        <span>Informasi Pengiriman</span>
                    </h3>

                    <div class="space-y-4">
                        <div class="space-y-1">
                            <label class="text-xs text-slate-400 font-medium">Alamat Lengkap Pengiriman</label>
                            <textarea x-model="checkoutForm.shippingAddress" rows="4" placeholder="Jl. Raya Jenderal Sudirman No. 12, Senayan, Jakarta Pusat, 10270" class="w-full px-4 py-3 rounded-2xl bg-slate-900/40 border border-white/10 text-sm text-white focus:outline-none focus:border-purple-500/50 transition-colors"></textarea>
                        </div>
                    </div>

                    <h3 class="font-outfit font-bold text-xl text-white flex items-center space-x-2 pt-4">
                        <span class="w-6 h-6 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400 text-sm">2</span>
                        <span>Informasi Pembayaran</span>
                    </h3>

                    <div class="p-6 rounded-2xl border border-white/5 bg-slate-900/30 space-y-4">
                        <div class="flex items-center justify-between border-b border-white/5 pb-3">
                            <span class="text-sm font-semibold text-white">Stripe Card Simulator (Sandbox Mode)</span>
                            <div class="flex space-x-2">
                                <span class="w-8 h-5 rounded bg-blue-500 text-[10px] font-bold text-white flex items-center justify-center">VISA</span>
                                <span class="w-8 h-5 rounded bg-amber-500 text-[10px] font-bold text-white flex items-center justify-center">MC</span>
                            </div>
                        </div>
                        <!-- Form layout mockup -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2 space-y-1">
                                <label class="text-[10px] text-slate-400 font-medium uppercase">Card Number</label>
                                <input type="text" value="4242 •••• •••• 4242" disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-800/40 border border-white/5 text-xs text-slate-400 focus:outline-none">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="space-y-1">
                                    <label class="text-[10px] text-slate-400 font-medium uppercase">Expiry</label>
                                    <input type="text" value="12 / 29" disabled class="w-full px-3 py-2.5 rounded-xl bg-slate-800/40 border border-white/5 text-xs text-slate-400 text-center focus:outline-none">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[10px] text-slate-400 font-medium uppercase">CVC</label>
                                    <input type="text" value="•••" disabled class="w-full px-3 py-2.5 rounded-xl bg-slate-800/40 border border-white/5 text-xs text-slate-400 text-center focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="checkoutError" class="text-xs text-rose-400 font-medium bg-rose-500/10 p-3 rounded-xl border border-rose-500/20" x-text="checkoutError"></div>

                    <div class="pt-4 flex flex-col md:flex-row md:items-center justify-between gap-4 border-t border-white/5">
                        <p class="text-xs text-slate-400 max-w-md">Dengan menekan tombol bayar, Anda menyetujui syarat transaksi dan invoice yang dihasilkan akan didata di Order Service database terisolasi (`order_db`).</p>
                        <button @click="processCheckout()" class="w-full md:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-purple-500 via-fuchsia-500 to-cyan-500 text-white font-semibold text-base shadow-lg shadow-purple-500/20 hover:scale-[1.01] transition-all flex items-center justify-center space-x-2">
                            <span>Bayar Sekarang</span>
                            <span x-text="formatRupiah(cart.grand_total)"></span>
                        </button>
                    </div>
                </div>

                <!-- Right (Order Summary) -->
                <div class="glass-card rounded-3xl p-6 h-max space-y-6">
                    <h3 class="font-outfit font-bold text-lg text-white">Ringkasan Belanja</h3>

                    <div class="divide-y divide-white/5 max-h-80 overflow-y-auto pr-2">
                        <template x-for="item in cart.items" :key="item.id">
                            <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                                <div class="flex items-center space-x-3">
                                    <div>
                                        <h4 class="font-medium text-white text-xs line-clamp-1" x-text="item.product_name"></h4>
                                        <div class="flex items-center space-x-3">
                                            <div class="flex items-center space-x-2 bg-slate-900/40 border border-white/10 rounded-xl p-1 text-xs">
                                                <button @click="updateCartQty(item.product_id, item.quantity - 1)" class="w-6 h-6 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center font-bold">-</button>
                                                <span class="w-6 text-center text-white" x-text="item.quantity"></span>
                                                <button @click="updateCartQty(item.product_id, item.quantity + 1)" class="w-6 h-6 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center font-bold">+</button>
                                            </div>
                                            <span class="text-[10px] text-slate-400" x-text="formatRupiah(item.price)"></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="font-outfit font-bold text-white text-xs" x-text="formatRupiah(item.price * item.quantity)"></span>
                            </div>
                        </template>
                    </div>

                    <div class="border-t border-white/5 pt-4 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-400">
                            <span>Subtotal Belanja</span>
                            <span x-text="formatRupiah(cart.grand_total)"></span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Biaya Pengiriman</span>
                            <span class="text-emerald-400">FREE / Gratis</span>
                        </div>
                        <div class="flex justify-between border-t border-white/5 pt-3 text-sm text-white font-bold">
                            <span>Total Tagihan</span>
                            <span x-text="formatRupiah(cart.grand_total)"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-12 mt-20 bg-slate-950/40 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <p class="text-sm text-slate-400">&copy; 2026 Obsidian Store E-Commerce. All rights reserved.</p>
            <div class="flex items-center space-x-6 text-sm text-slate-400">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-white transition-colors">Developer Portal</a>
            </div>
        </div>
    </footer>

    <!-- ================= MODAL: AUTHENTICATION ================= -->
    <div x-show="showAuthModal" class="fixed inset-0 z-50 flex items-center justify-center p-6 overflow-hidden" x-transition>
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showAuthModal = false"></div>
        <div class="glass-panel w-full max-w-md rounded-3xl p-8 relative z-10 space-y-6 hover:shadow-2xl hover:shadow-purple-500/5 transition-all">
            <!-- Modal Header -->
            <div class="text-center">
                <h3 class="font-outfit font-bold text-3xl text-white" x-text="authMode === 'login' ? 'Welcome Back' : 'Create Account'"></h3>
                <p class="text-slate-400 text-sm mt-1" x-text="authMode === 'login' ? 'Sign in to access your cart and invoices' : 'Fill in the credentials to begin'"></p>
            </div>

            <!-- Form -->
            <form @submit.prevent="authMode === 'login' ? loginSubmit() : registerSubmit()" class="space-y-4">
                <div x-show="authMode === 'register'" class="space-y-1">
                    <label class="text-xs text-slate-400 font-medium">Full Name</label>
                    <input type="text" x-model="authForm.name" placeholder="John Doe" class="w-full px-4 py-3 rounded-xl bg-slate-900/40 border border-white/10 text-sm text-white focus:outline-none focus:border-purple-500/50">
                </div>
                <div class="space-y-1">
                    <label class="text-xs text-slate-400 font-medium">Email Address</label>
                    <input type="email" x-model="authForm.email" placeholder="john@example.com" class="w-full px-4 py-3 rounded-xl bg-slate-900/40 border border-white/10 text-sm text-white focus:outline-none focus:border-purple-500/50">
                </div>
                <div class="space-y-1">
                    <label class="text-xs text-slate-400 font-medium">Password</label>
                    <input type="password" x-model="authForm.password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl bg-slate-900/40 border border-white/10 text-sm text-white focus:outline-none focus:border-purple-500/50">
                </div>

                <div x-show="authError" class="text-xs text-rose-400 font-medium bg-rose-500/10 p-3 rounded-xl border border-rose-500/20" x-text="authError"></div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-purple-500 to-fuchsia-500 hover:opacity-95 text-white font-semibold text-sm shadow-md mt-2 flex items-center justify-center space-x-2">
                    <span x-text="authMode === 'login' ? 'Sign In' : 'Sign Up'"></span>
                </button>
            </form>

            <!-- Toggle Auth Mode -->
            <div class="text-center text-xs text-slate-400">
                <span x-text="authMode === 'login' ? 'Don\'t have an account?' : 'Already have an account?'"></span>
                <a href="#" @click.prevent="authMode = authMode === 'login' ? 'register' : 'login'; authError = ''" class="text-purple-400 font-semibold hover:underline" x-text="authMode === 'login' ? 'Sign Up' : 'Sign In'"></a>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: PRODUCT DETAIL ================= -->
    <div x-show="showDetailModal" class="fixed inset-0 z-50 flex items-center justify-center p-6 overflow-hidden" x-transition>
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showDetailModal = false"></div>
        <div class="glass-panel w-full max-w-2xl rounded-3xl overflow-hidden relative z-10 flex flex-col md:flex-row hover:shadow-2xl hover:shadow-purple-500/5 transition-all">
            <!-- Modal Left (Image Gradient) -->
            <div class="w-full md:w-1/2 bg-gradient-to-tr flex items-center justify-center p-8 relative min-h-60" :class="getRandomGradient(activeProduct.id)">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="w-24 h-24 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shadow-2xl">
                    <span class="font-outfit font-extrabold text-4xl text-white" x-text="activeProduct.name?.charAt(0)"></span>
                </div>
            </div>
            <!-- Modal Right (Product Details) -->
            <div class="w-full md:w-1/2 p-8 flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold tracking-wider uppercase bg-purple-500/10 border border-purple-500/20 px-2.5 py-1 rounded-full text-purple-400" x-text="activeProduct.category?.name || 'Katalog'"></span>
                        <button @click="showDetailModal = false" class="text-slate-400 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <h3 class="font-outfit font-bold text-3xl text-white mt-4" x-text="activeProduct.name"></h3>
                    <p class="text-slate-400 text-sm font-light mt-3 leading-relaxed" x-text="activeProduct.description || 'Tidak ada deskripsi'"></p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between border-t border-white/5 pt-4">
                        <div>
                            <span class="text-[10px] text-slate-400 block uppercase font-medium">Harga Satuan</span>
                            <span class="font-outfit font-bold text-2xl text-white" x-text="formatRupiah(activeProduct.price)"></span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 block uppercase font-medium">Ketersediaan</span>
                            <span class="text-sm font-semibold" :class="activeProduct.stock > 0 ? 'text-emerald-400' : 'text-rose-400'" x-text="activeProduct.stock > 0 ? activeProduct.stock + ' unit' : 'Habis'"></span>
                        </div>
                    </div>

                    <!-- Quantity Control -->
                    <div x-show="activeProduct.stock > 0" class="flex items-center space-x-4 bg-slate-900/40 border border-white/10 rounded-2xl p-2.5 w-max">
                        <span class="text-xs text-slate-400 px-2">Quantity</span>
                        <button @click="detailQty = Math.max(1, detailQty - 1)" class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 flex items-center justify-center text-white font-bold transition-colors">-</button>
                        <span class="font-bold text-sm text-white px-2 w-6 text-center" x-text="detailQty"></span>
                        <button @click="detailQty = Math.min(activeProduct.stock, detailQty + 1)" class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 flex items-center justify-center text-white font-bold transition-colors">+</button>
                    </div>

                    <!-- Action Button -->
                    <button @click="addToCart(activeProduct.id, detailQty); showDetailModal = false" :disabled="activeProduct.stock <= 0" class="w-full py-4 rounded-2xl bg-gradient-to-r from-purple-500 to-fuchsia-500 hover:opacity-95 disabled:bg-slate-800 disabled:opacity-50 text-white font-semibold text-base shadow-lg shadow-purple-500/20 hover:scale-[1.01] transition-all flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Add To Cart</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= SLIDE PANEL: CART OVERLAY ================= -->
    <div x-show="isCartOpen" class="fixed inset-0 z-50 overflow-hidden" x-transition>
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="isCartOpen = false"></div>
        <div class="absolute inset-y-0 right-0 max-w-full flex pl-10">
            <div class="w-screen max-w-md border-l border-white/5 glass-panel p-6 flex flex-col justify-between" x-transition:enter="transform transition ease-out duration-300 sm:duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
                <!-- Cart Header -->
                <div class="flex items-center justify-between border-b border-white/5 pb-5">
                    <h3 class="font-outfit font-bold text-2xl text-white">Keranjang Belanja</h3>
                    <button @click="isCartOpen = false" class="text-slate-400 hover:text-white p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Cart List -->
                <div class="flex-1 overflow-y-auto py-6 space-y-4">
                    <template x-show="cart.items.length === 0">
                        <div class="text-center py-20 text-slate-400">
                            <p class="text-sm">Keranjang belanja Anda masih kosong</p>
                        </div>
                    </template>
                    <template x-for="item in cart.items" :key="item.id">
                        <div class="flex items-center justify-between glass-card rounded-2xl p-4 space-x-4 relative">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center font-bold text-slate-300" x-text="item.product_name.charAt(0)"></div>
                                <div>
                                    <h4 class="font-semibold text-white text-sm line-clamp-1" x-text="item.product_name"></h4>
                                    <span class="text-slate-400 text-xs block" x-text="formatRupiah(item.price)"></span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <!-- Quantity controls -->
                                <div class="flex items-center space-x-2 bg-slate-900/40 border border-white/10 rounded-xl p-1 text-xs">
                                    <button @click="updateCartQty(item.product_id, item.quantity - 1)" class="w-6 h-6 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center font-bold">-</button>
                                    <span class="w-5 text-center text-white" x-text="item.quantity"></span>
                                    <button @click="updateCartQty(item.product_id, item.quantity + 1)" class="w-6 h-6 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center font-bold">+</button>
                                </div>
                                <!-- Delete Item -->
                                <button @click="removeCartItem(item.product_id)" class="text-rose-400 hover:text-rose-300 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Cart Footer Summary -->
                <div class="border-t border-white/5 pt-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 text-sm">Total Tagihan</span>
                        <span class="font-outfit font-bold text-2xl text-white" x-text="formatRupiah(cart.grand_total)"></span>
                    </div>
                    <button @click="isCartOpen = false; setPage('checkout')" :disabled="cart.items.length === 0" class="w-full py-4 rounded-2xl bg-gradient-to-r from-purple-500 via-fuchsia-500 to-cyan-500 disabled:opacity-50 hover:opacity-95 text-white font-semibold text-base shadow-lg shadow-purple-500/20 hover:scale-[1.01] transition-all">
                        Checkout Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: DEMO GUIDE ================= -->
    <div x-show="showDemoGuide" class="fixed inset-0 z-50 flex items-center justify-center p-6 overflow-hidden" x-transition>
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showDemoGuide = false"></div>
        <div class="glass-panel w-full max-w-2xl rounded-3xl p-8 relative z-10 space-y-6 hover:shadow-2xl hover:shadow-purple-500/5 transition-all">
            <div class="flex items-center justify-between">
                <h3 class="font-outfit font-bold text-3xl text-white">Panduan Pengujian API</h3>
                <button @click="showDemoGuide = false" class="text-slate-400 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <div class="space-y-4 text-slate-300 text-sm leading-relaxed max-h-96 overflow-y-auto pr-2">
                <p>Obsidian Store berjalan pada arsitektur microservices terdistribusi dengan Laravel 12.</p>
                
                <h4 class="font-outfit font-bold text-white text-base">Port Endpoints Microservice:</h4>
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-white"><th class="pb-2">Layanan</th><th class="pb-2">Port</th><th class="pb-2">Fungsi</th></tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-white/5"><td class="py-2 text-purple-400 font-bold">Auth Service</td><td class="py-2">8001</td><td class="py-2">JWT Sign In, Register & Profile checking</td></tr>
                        <tr class="border-b border-white/5"><td class="py-2 text-purple-400 font-bold">Cart Service</td><td class="py-2">8002</td><td class="py-2">Mengelola list keranjang belanja</td></tr>
                        <tr class="border-b border-white/5"><td class="py-2 text-purple-400 font-bold">Order Service</td><td class="py-2">8003</td><td class="py-2">Checkout & Invoice log</td></tr>
                        <tr><td class="py-2 text-purple-400 font-bold">Product Service</td><td class="py-2">8004</td><td class="py-2">Mengambil data katalog & mengurangi stok</td></tr>
                    </tbody>
                </table>
            </div>

            <button @click="showDemoGuide = false" class="w-full py-3 rounded-xl bg-purple-500 hover:bg-purple-600 transition-colors text-white font-semibold text-sm">
                Mengerti
            </button>
        </div>
    </div>

    <!-- JavaScript App Logic -->
    <script>
        function storeApp() {
            return {
                // Toast notifications
                toasts: [],
                showToast(message, type = 'info', duration = 4000) {
                    const id = Date.now() + Math.random();
                    this.toasts.push({ id, message, type });
                    setTimeout(() => {
                        this.toasts = this.toasts.filter(t => t.id !== id);
                    }, duration);
                },
                clearToasts() { this.toasts = [] },

                // Handle auth expiration centrally
                handleAuthError() {
                    this.showToast('Sesi login telah berakhir. Silakan login kembali.', 'error', 5000);
                    // clear local auth and show login modal
                    localStorage.removeItem('obsidian_user');
                    localStorage.removeItem('obsidian_token');
                    this.user = { id: null, name: '', email: '' };
                    this.token = '';
                    this.isLoggedIn = false;
                    this.authMode = 'login';
                    this.showAuthModal = true;
                },
                // Unified API fetch wrapper (adds auth header and central 401 handling)
                async apiFetch(url, options = {}) {
                    options.headers = options.headers || {};
                    // Attach token if available
                    if (this.token) options.headers['Authorization'] = `Bearer ${this.token}`;
                    if (!options.headers['Accept']) options.headers['Accept'] = 'application/json';
                    // Setup metrics and inflight maps
                    this.requestMetrics = this.requestMetrics || {};
                    this.inflightRequests = this.inflightRequests || {};
                    const method = options.method ? options.method.toUpperCase() : 'GET';
                    const key = `${method}:${url}:${options.body||''}`;
                    if (this.inflightRequests[key]) {
                        // return existing promise to avoid duplicate identical requests
                        return this.inflightRequests[key];
                    }
                    const start = (typeof performance !== 'undefined' && performance.now) ? performance.now() : Date.now();
                    const promise = (async () => {
                        try {
                            const res = await fetch(url, options);
                            if (res.status === 401) {
                                this.handleAuthError();
                                return { res, json: null };
                            }
                            const ct = res.headers.get && res.headers.get('content-type') || '';
                            let json = null;
                            if (ct.includes('application/json')) {
                                try { json = await res.json(); } catch (e) { json = null }
                            }
                            const end = (typeof performance !== 'undefined' && performance.now) ? performance.now() : Date.now();
                            const ms = Math.round(end - start);
                            const mKey = `${method} ${url}`;
                            this.requestMetrics[mKey] = this.requestMetrics[mKey] || { count:0, totalMs:0, lastMs:0 };
                            this.requestMetrics[mKey].count += 1;
                            this.requestMetrics[mKey].totalMs += ms;
                            this.requestMetrics[mKey].lastMs = ms;
                            return { res, json };
                        } finally {
                            delete this.inflightRequests[key];
                        }
                    })();
                    this.inflightRequests[key] = promise;
                    return promise;
                },
                // Request helpers
                inflightRequests: {},
                requestMetrics: {},
                cartFetchDebounce: null,
                isFetchingCart: false,
                cartFetchPending: false,
                addToCartLocks: {},
                updateQtyLocks: {},
                deleteLocks: {},
                page: 'home',
                isCartOpen: false,
                showAuthModal: false,
                showDetailModal: false,
                showDemoGuide: false,
                authMode: 'login',
                
                // Login State
                isLoggedIn: false,
                user: { id: null, name: '', email: '' },
                token: '',

                // Lists
                categories: [],
                products: [],
                orders: [],
                cart: { items: [], grand_total: 0 },
                
                // Active Selectors
                activeProduct: {},
                detailQty: 1,

                // Forms
                authForm: { name: '', email: '', password: '' },
                checkoutForm: { shippingAddress: '' },

                // Errors
                authError: '',
                checkoutError: '',
                searchQuery: '',
                selectedCategory: '',

                initStore() {
                    // Load app state and data
                    this.loadSavedAuth();
                    this.fetchCategories();
                    this.fetchProducts();
                    this.fetchCart();
                    this.fetchOrders();

                    // Route-aware initialization: allow direct links like
                    // /checkout, ?page=checkout or #checkout to open checkout immediately.
                    try {
                        const params = new URLSearchParams(window.location.search);
                        const path = window.location.pathname.replace(/\/$/, '');
                        const hash = window.location.hash.replace('#', '');

                        if (path.endsWith('/checkout') || params.get('page') === 'checkout' || hash === 'checkout') {
                            this.page = 'checkout';
                            // ensure top of page for immediate visibility
                            window.scrollTo({ top: 0, behavior: 'auto' });
                        }
                    } catch (e) {
                        // If URL APIs fail for any reason, silently continue
                        console.warn('storeApp: route parsing failed', e);
                    }
                },

                setPage(pageName) {
                    this.page = pageName;
                    // reflect page in URL for shareable links
                    try {
                        const newPath = pageName === 'home' ? '/' : `/${pageName}`;
                        window.history.replaceState({}, '', newPath);
                    } catch (e) {
                        // ignore history errors (e.g. privacy-restricted environments)
                    }
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                userInitials() {
                    return this.user.name ? this.user.name.split(' ').map(n => n.charAt(0)).join('').toUpperCase().slice(0, 2) : 'U';
                },

                loadSavedAuth() {
                    const savedUser = localStorage.getItem('obsidian_user');
                    const savedToken = localStorage.getItem('obsidian_token');
                    if (savedUser && savedToken) {
                        this.user = JSON.parse(savedUser);
                        this.token = savedToken;
                        this.isLoggedIn = true;
                    }
                },

                async fetchCategories() {
                    try {
                        const { res, json } = await this.apiFetch('http://localhost:8004/api/categories');
                        if (json && json.success) this.categories = json.data;
                    } catch (e) {
                        console.error('API Error: failed to fetch categories', e);
                    }
                },

                async fetchProducts() {
                    try {
                        let url = 'http://localhost:8004/api/products?';
                        if (this.selectedCategory) url += `category_id=${this.selectedCategory}&`;
                        if (this.searchQuery) url += `search=${this.searchQuery}&`;
                        const { res, json } = await this.apiFetch(url);
                        if (json && json.success) this.products = json.data;
                    } catch (e) {
                        console.error('API Error fetching products', e);
                    }
                },

                filterByCategory(id) {
                    this.selectedCategory = id;
                    this.setPage('products');
                    this.fetchProducts();
                },

                openProductDetail(product) {
                    this.activeProduct = product;
                    this.detailQty = 1;
                    this.showDetailModal = true;
                },

                getRandomGradient(id) {
                    const gradients = [
                        'from-purple-600 to-indigo-800',
                        'from-cyan-500 to-blue-700',
                        'from-emerald-500 to-teal-700',
                        'from-rose-500 to-pink-700',
                        'from-violet-600 to-fuchsia-800'
                    ];
                    return gradients[id % gradients.length];
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
                },

                formatDate(dateStr) {
                    return new Date(dateStr).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' });
                },

                // Cart Count
                cartItemCount() {
                    return this.cart.items.reduce((sum, item) => sum + item.quantity, 0);
                },

                // Authentication Actions
                async loginSubmit() {
                    this.authError = '';
                    try {
                        const { res, json } = await this.apiFetch('http://localhost:8001/api/login', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ email: this.authForm.email, password: this.authForm.password })
                        });
                        if (json && json.success) {
                            this.token = json.access_token;
                            // Fetch user details with token (apiFetch will attach token)
                            const { res: meRes, json: meJson } = await this.apiFetch('http://localhost:8001/api/me');
                            if (meJson && meJson.success) {
                                this.user = meJson.user;
                                localStorage.setItem('obsidian_user', JSON.stringify(this.user));
                                localStorage.setItem('obsidian_token', this.token);
                                this.isLoggedIn = true;
                                this.showAuthModal = false;
                                this.fetchCart();
                                this.fetchOrders();
                            }
                        } else {
                            this.authError = json ? (json.message || 'Email atau password salah') : 'Email atau password salah';
                        }
                    } catch (e) {
                        this.authError = 'Gagal menghubungi Auth Service';
                    }
                },

                async registerSubmit() {
                    this.authError = '';
                    try {
                        const { res, json } = await this.apiFetch('http://localhost:8001/api/register', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ name: this.authForm.name, email: this.authForm.email, password: this.authForm.password })
                        });
                        if (json && json.success) {
                            this.authMode = 'login';
                            this.showToast('Pendaftaran berhasil! Silakan sign in menggunakan kredensial baru Anda.', 'success');
                        } else {
                            this.authError = json && json.errors ? Object.values(json.errors)[0][0] : (json ? json.message : 'Gagal mendaftar');
                        }
                    } catch (e) {
                        this.authError = 'Gagal menghubungi Auth Service';
                    }
                },

                async logout() {
                    try {
                        if (this.token) {
                            await this.apiFetch('http://localhost:8001/api/logout', { method: 'POST' });
                        }
                    } catch (e) {
                        console.error('Failed to contact Auth Service for logout', e);
                    }
                    localStorage.removeItem('obsidian_user');
                    localStorage.removeItem('obsidian_token');
                    this.user = { id: null, name: '', email: '' };
                    this.token = '';
                    this.isLoggedIn = false;
                    this.cart = { items: [], grand_total: 0 };
                    this.orders = [];
                    this.setPage('home');
                },

                // Cart Actions
                async scheduleFetchCart(delay = 150) {
                    clearTimeout(this.cartFetchDebounce);
                    this.cartFetchDebounce = setTimeout(() => { this.fetchCart(); }, delay);
                },

                async fetchCart() {
                    if (!this.isLoggedIn) {
                        // Load cart from localStorage for unauthenticated
                        const localCart = localStorage.getItem('obsidian_cart');
                        if (localCart) this.cart = JSON.parse(localCart);
                        return;
                    }

                    if (this.isFetchingCart) {
                        // mark a pending fetch; will run after current finishes
                        this.cartFetchPending = true;
                        return;
                    }

                    this.isFetchingCart = true;
                    try {
                        const { res, json } = await this.apiFetch('http://localhost:8002/api/cart');
                        if (json && json.success) this.cart = json.data;
                    } catch (e) {
                        console.error('API Error loading cart', e);
                    } finally {
                        this.isFetchingCart = false;
                        if (this.cartFetchPending) {
                            this.cartFetchPending = false;
                            // schedule one more run to pick up any updates
                            setTimeout(() => this.fetchCart(), 50);
                        }
                    }
                },

                async addToCart(productId, quantity) {
                    if (!this.isLoggedIn) {
                        // LocalStorage Cart Logic for unauthenticated users
                        const targetProd = this.products.find(p => p.id == productId);
                        if (!targetProd) return;

                        let currentCart = JSON.parse(localStorage.getItem('obsidian_cart')) || { items: [], grand_total: 0 };
                        let existingItem = currentCart.items.find(i => i.product_id == productId);

                        if (existingItem) {
                            existingItem.quantity += quantity;
                            existingItem.subtotal = existingItem.quantity * existingItem.price;
                        } else {
                            currentCart.items.push({
                                id: Date.now(),
                                product_id: productId,
                                product_name: targetProd.name,
                                price: targetProd.price,
                                quantity: quantity,
                                subtotal: targetProd.price * quantity
                            });
                        }

                        currentCart.grand_total = currentCart.items.reduce((sum, item) => sum + item.subtotal, 0);
                        localStorage.setItem('obsidian_cart', JSON.stringify(currentCart));
                        this.cart = currentCart;
                        this.isCartOpen = true;
                        return;
                    }

                    // prevent duplicate clicks for same product
                    this.addToCartLocks = this.addToCartLocks || {};
                    if (this.addToCartLocks[productId]) return;
                    this.addToCartLocks[productId] = true;

                    try {
                        const { res, json } = await this.apiFetch('http://localhost:8002/api/cart', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ product_id: productId, quantity: quantity })
                        });
                        if (json && json.success) {
                            // If API returned cart payload, use it to avoid extra fetch
                            if (json.data) {
                                this.cart = json.data;
                            } else {
                                this.scheduleFetchCart();
                            }
                            this.isCartOpen = true;
                            this.showToast('Produk berhasil ditambahkan ke keranjang', 'success');
                        } else {
                            this.showToast(json ? (json.message || 'Gagal menambahkan ke keranjang') : 'Gagal menambahkan ke keranjang', 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal menghubungi Cart Service', 'error');
                    } finally {
                        delete this.addToCartLocks[productId];
                    }
                },

                async updateCartQty(productId, quantity) {
                    if (quantity < 1) return;

                    // Unauthenticated: localStorage cart
                    if (!this.isLoggedIn) {
                        let currentCart = JSON.parse(localStorage.getItem('obsidian_cart')) || { items: [], grand_total: 0 };
                        let existingItem = currentCart.items.find(i => i.product_id == productId);
                        if (existingItem) {
                            existingItem.quantity = quantity;
                            existingItem.subtotal = quantity * existingItem.price;
                            currentCart.grand_total = currentCart.items.reduce((sum, item) => sum + item.subtotal, 0);
                            localStorage.setItem('obsidian_cart', JSON.stringify(currentCart));
                            this.cart = currentCart;
                        }
                        return;
                    }

                    this.updateQtyLocks = this.updateQtyLocks || {};
                    if (this.updateQtyLocks[productId]) return;
                    this.updateQtyLocks[productId] = true;

                    // Optimistic UI update: apply change locally first
                    const itemIndex = this.cart.items.findIndex(i => i.product_id == productId);
                    let backup = null;
                    if (itemIndex !== -1) {
                        backup = JSON.parse(JSON.stringify(this.cart.items));
                        this.cart.items[itemIndex].quantity = quantity;
                        this.cart.items[itemIndex].subtotal = this.cart.items[itemIndex].price * quantity;
                        this.cart.grand_total = this.cart.items.reduce((sum, item) => sum + (item.subtotal || 0), 0);
                    }

                    try {
                        const { res, json } = await this.apiFetch(`http://localhost:8002/api/cart/${productId}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ quantity: quantity })
                        });
                        if (json && json.success) {
                            if (json.data) {
                                // backend returned updated cart
                                this.cart = json.data;
                            } else {
                                // coalesce refresh
                                this.scheduleFetchCart();
                            }
                        } else {
                            // Revert optimistic change
                            if (backup) {
                                this.cart.items = backup;
                                this.cart.grand_total = this.cart.items.reduce((sum, item) => sum + (item.subtotal || 0), 0);
                            }
                            this.showToast(json ? (json.message || 'Gagal memperbarui kuantitas') : 'Gagal memperbarui kuantitas', 'error');
                        }
                    } catch (e) {
                        if (backup) {
                            this.cart.items = backup;
                            this.cart.grand_total = this.cart.items.reduce((sum, item) => sum + (item.subtotal || 0), 0);
                        }
                        console.error('API Error updating quantity', e);
                        this.showToast('Gagal menghubungi Cart Service', 'error');
                    } finally {
                        delete this.updateQtyLocks[productId];
                    }
                }, 

                async removeCartItem(productId) {
                    if (!this.isLoggedIn) {
                        let currentCart = JSON.parse(localStorage.getItem('obsidian_cart')) || { items: [], grand_total: 0 };
                        currentCart.items = currentCart.items.filter(i => i.product_id != productId);
                        currentCart.grand_total = currentCart.items.reduce((sum, item) => sum + item.subtotal, 0);
                        localStorage.setItem('obsidian_cart', JSON.stringify(currentCart));
                        this.cart = currentCart;
                        return;
                    }

                    this.deleteLocks = this.deleteLocks || {};
                    if (this.deleteLocks[productId]) return;
                    this.deleteLocks[productId] = true;

                    try {
                        const { res, json } = await this.apiFetch(`http://localhost:8002/api/cart/${productId}`, { method: 'DELETE' });
                        if (json && json.success) {
                            if (json.data) {
                                this.cart = json.data;
                            } else {
                                this.scheduleFetchCart();
                            }
                        }
                    } catch (e) {
                        console.error('API Error removing cart item', e);
                    } finally {
                        delete this.deleteLocks[productId];
                    }
                }, 

                // Orders History Actions
                async fetchOrders() {
                    if (!this.isLoggedIn) return;

                    try {
                        const { res, json } = await this.apiFetch('http://localhost:8003/api/orders');
                        if (json && json.success) this.orders = json.data;
                    } catch (e) {
                        console.error('API Error loading orders', e);
                    }
                },

                // Checkout
                async processCheckout() {
                    this.checkoutError = '';
                    // Client-side validation to avoid sending empty payloads
                    if (!this.checkoutForm.shippingAddress || !this.checkoutForm.shippingAddress.toString().trim()) {
                        this.checkoutError = 'Alamat pengiriman harus diisi sebelum melanjutkan checkout.';
                        return;
                    }

                    if (!this.isLoggedIn) {
                        this.authMode = 'login';
                        this.showAuthModal = true;
                        this.showToast('Silakan login terlebih dahulu untuk melakukan transaksi', 'warning');
                        this.authMode = 'login';
                        this.showAuthModal = true;
                        return;
                    }

                    try {
                        const { res, json } = await this.apiFetch('http://localhost:8003/api/orders', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ shipping_address: this.checkoutForm.shippingAddress })
                        });

                        if (res && res.status === 422 && json && json.errors) {
                            // surface validation errors returned by Order Service
                            const messages = Object.values(json.errors).flat().map(v => Array.isArray(v) ? v.join(' ') : v).join(' ');
                            this.checkoutError = messages || 'Validasi gagal saat checkout.';
                            return;
                        }

                        if (json && json.success) {
                            if (json.data) {
                                this.cart = json.data;
                            } else {
                                this.scheduleFetchCart();
                            }
                            this.fetchOrders();
                            this.checkoutForm.shippingAddress = '';
                            this.setPage('orders');
                            this.showToast('Pesanan berhasil dibuat', 'success');
                        } else {
                            this.checkoutError = json ? (json.message || 'Proses checkout gagal') : 'Proses checkout gagal';
                        }
                    } catch (e) {
                        this.checkoutError = 'Gagal menghubungi Order Service';
                    }
                }
            };
        }
    </script>
    <!-- Toast Container -->
    <div class="fixed top-6 right-6 z-50 flex flex-col items-end space-y-3 pointer-events-none" aria-live="polite">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true" x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="pointer-events-auto w-80">
                <div class="glass-card px-4 py-3 rounded-xl shadow-lg border border-white/10 flex items-start gap-3" :class="{
                    'bg-emerald-800/80 border-emerald-500/20': toast.type === 'success',
                    'bg-rose-900/80 border-rose-500/20': toast.type === 'error',
                    'bg-amber-900/80 border-amber-500/20': toast.type === 'warning',
                    'bg-slate-800/80 border-white/10': toast.type === 'info'
                }">
                    <div class="flex-shrink-0 mt-0.5">
                        <template x-if="toast.type === 'success'">
                            <svg class="w-6 h-6 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="toast.type === 'error'">
                            <svg class="w-6 h-6 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </template>
                        <template x-if="toast.type === 'warning'">
                            <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M10.29 3.86l-8 14A1 1 0 003.02 20h17.96a1 1 0 00.87-1.5l-8-14a1 1 0 00-1.56 0z"/></svg>
                        </template>
                        <template x-if="toast.type === 'info'">
                            <svg class="w-6 h-6 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/></svg>
                        </template>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-white" x-text="toast.message"></div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</body>
</html>
