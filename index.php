<?php
require_once 'functions.php';

// Fetch data
$projects = getProjects($pdo);
$skillsGrouped = getSkillsGrouped($pdo);

// Fallback data if DB is not connected or empty for demonstration
if (empty($projects)) {
    $projects = [
        [
            'title' => 'E-Commerce Platform',
            'description' => 'A fully functional e-commerce platform with React and Node.js.',
            'url' => '#',
            'thumbnail' => 'https://images.unsplash.com/photo-1557821552-17105176677c?auto=format&fit=crop&q=80&w=600',
            'tags' => 'React,Node.js,MongoDB'
        ],
        [
            'title' => 'Real Estate App',
            'description' => 'Real-time property listing and management system.',
            'url' => '#',
            'thumbnail' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&q=80&w=600',
            'tags' => 'Vue.js,Firebase'
        ]
    ];
}

if (empty($skillsGrouped)) {
    $skillsGrouped = [
        'Frontend' => ['HTML', 'CSS', 'JavaScript', 'Tailwind', 'React'],
        'Backend' => ['PHP', 'Node.js', 'Python'],
        'Database' => ['MySQL', 'MongoDB']
    ];
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libra Ayra | Custom Website Solutions</title>
    <meta name="description" content="Professional web development services for your business. Fast, responsive, and modern websites.">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#10B981',
                        dark: '#0F172A',
                        accent: '#F59E0B'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }
        .text-gradient {
            background: linear-gradient(135deg, #3B82F6 0%, #10B981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-10px);
            border-color: rgba(59, 130, 246, 0.5);
            background: rgba(255, 255, 255, 0.06);
        }
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal-on-scroll.active {
            opacity: 1;
            transform: translateY(0);
        }
        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-300 { transition-delay: 300ms; }
        .delay-400 { transition-delay: 400ms; }
        .delay-500 { transition-delay: 500ms; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0F172A; }
        ::-webkit-scrollbar-thumb { 
            background: #1E293B; 
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover { background: #3B82F6; }
    </style>
</head>
<body class="bg-dark text-gray-100 font-sans selection:bg-primary selection:text-white">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 transition-all duration-300 top-0 left-0 border-b border-white/5 bg-transparent" id="main-nav">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-heading font-bold text-gradient tracking-tight">Libra<span class="text-white">Ayra</span></a>
            
            <div class="hidden md:flex space-x-8 items-center font-medium">
                <a href="#hero" class="hover:text-primary transition-colors">Home</a>
                <a href="#about" class="hover:text-primary transition-colors">About</a>
                <a href="#services" class="hover:text-primary transition-colors">Services</a>
                <a href="#skills" class="hover:text-primary transition-colors">Skills</a>
                <a href="#portfolio" class="hover:text-primary transition-colors">Portfolio</a>
                <a href="#contact" class="bg-primary hover:bg-blue-600 px-6 py-2.5 rounded-full font-bold transition-all shadow-lg shadow-primary/25">Get in Touch</a>
            </div>
            
            <button class="md:hidden text-3xl focus:outline-none" id="nav-toggle">
                <ion-icon name="menu-outline" id="nav-icon"></ion-icon>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden absolute w-full glass border-b border-white/10 p-6 flex flex-col space-y-4 animate-in fade-in slide-in-from-top-4 duration-300">
            <a href="#hero" class="text-lg hover:text-primary transition-colors">Home</a>
            <a href="#about" class="text-lg hover:text-primary transition-colors">About</a>
            <a href="#services" class="text-lg hover:text-primary transition-colors">Services</a>
            <a href="#skills" class="text-lg hover:text-primary transition-colors">Skills</a>
            <a href="#portfolio" class="text-lg hover:text-primary transition-colors">Portfolio</a>
            <a href="#contact" class="text-primary font-bold text-lg pt-2 border-t border-white/5">Get in Touch</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="min-h-screen flex items-center pt-24 pb-12 overflow-hidden relative">
        <!-- Animated Background Elements -->
        <div class="absolute top-1/4 -left-20 w-80 h-80 bg-primary/20 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-1/4 -right-20 w-80 h-80 bg-secondary/20 rounded-full blur-[120px] animate-pulse"></div>
        
        <div class="max-w-7xl mx-auto px-6 flex flex-col lg:flex-row items-center relative z-10 gap-12">
            <div class="lg:w-3/5 text-center lg:text-left reveal-on-scroll">
                <div class="inline-flex items-center space-x-2 bg-primary/10 border border-primary/20 px-4 py-2 rounded-full mb-6">
                    <span class="w-2 h-2 bg-primary rounded-full animate-ping"></span>
                    <span class="text-primary font-bold tracking-widest uppercase text-[10px]">Professional Website Developer</span>
                </div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-heading font-extrabold leading-[1.1] mb-6">
                    Membangun <span class="text-gradient">Website Impian</span> Anda Menjadi Nyata
                </h1>
                <p class="text-gray-400 text-base md:text-lg mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Kami menghadirkan solusi teknologi modern untuk pertumbuhan bisnis Anda. Dari web profil elegan hingga platform e-commerce yang kompleks.
                </p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 justify-center lg:justify-start">
                    <a href="#portfolio" class="group bg-primary hover:bg-blue-600 px-8 py-4 rounded-2xl font-bold text-lg transition-all shadow-xl shadow-primary/30 flex items-center justify-center space-x-2">
                        <span>Lihat Portofolio</span>
                        <ion-icon name="arrow-forward-outline" class="group-hover:translate-x-1 transition-transform"></ion-icon>
                    </a>
                    <a href="#contact" class="glass hover:bg-white/10 px-8 py-4 rounded-2xl font-bold text-lg transition-all flex items-center justify-center">Konsultasi Gratis</a>
                </div>
            </div>
            <div class="lg:w-2/5 mt-12 lg:mt-0 flex justify-center reveal-on-scroll delay-300">
                <div class="relative group">
                     <div class="absolute -inset-1 bg-gradient-to-r from-primary to-secondary blur opacity-40 group-hover:opacity-60 transition duration-1000 rounded-2xl"></div>
                     <div class="relative bg-dark rounded-2xl overflow-hidden shadow-2xl border border-white/10">
                        <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&q=80&w=600" alt="Development" class="w-full h-[350px] object-cover transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/80 to-transparent"></div>
                     </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-dark/50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 reveal-on-scroll">
                    <div class="relative">
                        <div class="absolute -inset-2 bg-gradient-to-r from-primary to-secondary blur opacity-20 rounded-2xl"></div>
                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&q=80&w=600" alt="About Me" class="relative rounded-2xl grayscale hover:grayscale-0 transition-all duration-700 shadow-2xl">
                    </div>
                </div>
                <div class="lg:w-1/2 reveal-on-scroll delay-200">
                    <h2 class="text-3xl md:text-4xl font-heading font-bold mb-6">Tentang <span class="text-primary">Kami</span></h2>
                    <p class="text-gray-400 mb-8 leading-relaxed text-base md:text-lg">
                        Kami adalah tim pengembang web yang berdedikasi untuk menciptakan pengalaman digital terbaik. Dengan pengalaman bertahun-tahun dalam industri perangkat lunak, kami mengerti bagaimana teknologi dapat membantu bisnis mencapai targetnya.
                    </p>
                    <div class="grid grid-cols-2 gap-4 sm:gap-6">
                        <div class="p-6 glass rounded-2xl border-white/5 hover:border-primary/20 transition-all group">
                            <h3 class="text-3xl md:text-4xl font-bold text-gradient group-hover:scale-110 transition-transform origin-left">50+</h3>
                            <p class="text-xs md:text-sm text-gray-500 uppercase font-bold tracking-wider mt-1">Proyek Selesai</p>
                        </div>
                        <div class="p-6 glass rounded-2xl border-white/5 hover:border-secondary/20 transition-all group">
                            <h3 class="text-3xl md:text-4xl font-bold text-gradient group-hover:scale-110 transition-transform origin-left">30+</h3>
                            <p class="text-xs md:text-sm text-gray-500 uppercase font-bold tracking-wider mt-1">Klien Puas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4">Layanan <span class="text-primary">Kami</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">Solusi digital menyeluruh untuk membantu bisnis Anda berkembang di era digital.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 glass rounded-3xl transition-all card-hover reveal-on-scroll delay-100">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary text-4xl mb-8">
                        <ion-icon name="desktop-outline"></ion-icon>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4">Web Development</h3>
                    <p class="text-gray-400 text-sm md:text-base leading-relaxed">
                        Pengembangan website custom dengan performa tinggi, desain responsif, dan SEO friendly.
                    </p>
                </div>
                <div class="p-8 glass rounded-3xl transition-all card-hover reveal-on-scroll delay-200">
                    <div class="w-16 h-16 bg-secondary/10 rounded-2xl flex items-center justify-center text-secondary text-4xl mb-8">
                        <ion-icon name="cart-outline"></ion-icon>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4">E-Commerce</h3>
                    <p class="text-gray-400 text-sm md:text-base leading-relaxed">
                        Bangun toko online modern dengan sistem manajemen produk dan pembayaran yang terintegrasi.
                    </p>
                </div>
                <div class="p-8 glass rounded-3xl transition-all card-hover reveal-on-scroll delay-300">
                    <div class="w-16 h-16 bg-accent/10 rounded-2xl flex items-center justify-center text-accent text-4xl mb-8">
                        <ion-icon name="phone-portrait-outline"></ion-icon>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4">UI/UX Design</h3>
                    <p class="text-gray-400 text-sm md:text-base leading-relaxed">
                        Desain antarmuka yang intuitif dan berpusat pada pengguna untuk pengalaman terbaik.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-24 bg-dark/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4">Tech <span class="text-primary">Stack</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">Teknologi terbaru yang kami gunakan untuk membangun produk berkualitas tinggi.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <?php $delay = 100; foreach ($skillsGrouped as $category => $items): ?>
                <div class="glass p-8 rounded-3xl border-white/5 hover:border-primary/30 transition-all reveal-on-scroll" style="transition-delay: <?php echo $delay; ?>ms">
                    <h3 class="text-lg font-bold mb-6 text-primary flex items-center gap-2">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        <?php echo $category; ?>
                    </h3>
                    <div class="flex flex-wrap gap-2.5">
                        <?php foreach ($items as $skill): ?>
                        <span class="bg-white/5 border border-white/10 px-4 py-1.5 rounded-xl text-xs font-medium hover:bg-primary/10 hover:border-primary/30 transition-all cursor-default">
                            <?php echo $skill; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php $delay += 100; endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6 reveal-on-scroll">
                <div>
                    <h2 class="text-3xl md:text-4xl font-heading font-bold">Portofolio <span class="text-primary">Terbaik</span></h2>
                    <p class="text-gray-400 mt-3 text-base md:text-lg">Intip beberapa proyek yang telah kami kerjakan</p>
                </div>
                <a href="#" class="group text-primary hover:text-white transition-all font-bold flex items-center gap-2 bg-primary/10 hover:bg-primary px-6 py-3 rounded-xl border border-primary/20">
                    Lihat Semua <ion-icon name="arrow-forward" class="group-hover:translate-x-1 transition-transform"></ion-icon>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
                <?php $delay = 100; foreach ($projects as $project): ?>
                <div class="glass group rounded-3xl overflow-hidden card-hover reveal-on-scroll" style="transition-delay: <?php echo $delay; ?>ms">
                    <div class="h-64 overflow-hidden relative group">
                        <!-- Browser Header Mockup -->
                        <div class="absolute top-0 left-0 w-full h-7 bg-white/10 backdrop-blur-md border-b border-white/5 flex items-center px-3 z-20 space-x-1.5 transition-colors group-hover:bg-white/20">
                            <div class="w-2 h-2 rounded-full bg-red-400 opacity-60"></div>
                            <div class="w-2 h-2 rounded-full bg-yellow-400 opacity-60"></div>
                            <div class="w-2 h-2 rounded-full bg-green-400 opacity-60"></div>
                        </div>

                        <?php 
                            // Determine project image
                            $imgSrc = $project['thumbnail'] ?? '';
                            if (empty($imgSrc)) {
                                // Fallback to auto-screenshot if URL is available
                                if (!empty($project['url']) && strpos($project['url'], 'http') === 0) {
                                    $imgSrc = "https://s.wordpress.com/mshots/v1/" . urlencode($project['url']) . "?w=600";
                                } else {
                                    $imgSrc = "https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=600";
                                }
                            }
                        ?>
                        <img src="<?php echo $imgSrc; ?>" alt="<?php echo $project['title']; ?>" class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105 pt-7" onerror="this.src='https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=600'">
                        <div class="absolute inset-0 bg-primary/40 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 z-30">
                             <a href="<?php echo $project['url']; ?>" target="_blank" class="bg-white text-primary w-14 h-14 rounded-2xl flex items-center justify-center text-3xl shadow-2xl hover:scale-110 transition-transform">
                                 <ion-icon name="link-outline"></ion-icon>
                             </a>
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <?php 
                            $tags = explode(',', $project['tags']);
                            foreach ($tags as $tag): 
                            ?>
                            <span class="text-[9px] uppercase font-bold tracking-[0.1em] text-primary bg-primary/10 px-2 py-0.5 rounded"><?php echo trim($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-3 group-hover:text-primary transition-colors"><?php echo $project['title']; ?></h3>
                        <p class="text-gray-400 text-sm md:text-base line-clamp-2 leading-relaxed">
                            <?php echo $project['description']; ?>
                        </p>
                    </div>
                </div>
                <?php $delay += 100; endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-primary/5 -z-10"></div>
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="reveal-on-scroll">
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-heading font-extrabold mb-6 leading-tight">Siap Memulai <span class="block sm:inline lg:block text-gradient">Proyek Anda?</span></h2>
                    <p class="text-gray-400 mb-10 text-sm md:text-lg leading-relaxed max-w-lg">
                        Jangan ragu untuk menghubungi kami. Kami siap mendengarkan ide Anda dan membantu mewujudkannya dengan teknologi terbaik.
                    </p>
                    
                    <div class="space-y-6 md:space-y-8">
                        <div class="flex items-center gap-5 group">
                            <div class="w-12 h-12 md:w-14 md:h-14 glass rounded-2xl flex items-center justify-center text-primary text-xl md:text-2xl group-hover:bg-primary group-hover:text-white transition-all duration-500 shrink-0">
                                <ion-icon name="mail-outline"></ion-icon>
                            </div>
                            <div>
                                <p class="text-[9px] md:text-[10px] text-gray-500 uppercase font-black tracking-widest mb-1">Email Kami</p>
                                <p class="text-base md:text-lg font-bold">luaygitaris@gmail.com</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-5 group">
                            <div class="w-12 h-12 md:w-14 md:h-14 glass rounded-2xl flex items-center justify-center text-secondary text-xl md:text-2xl group-hover:bg-secondary group-hover:text-white transition-all duration-500 shrink-0">
                                <ion-icon name="logo-whatsapp"></ion-icon>
                            </div>
                            <div>
                                <p class="text-[9px] md:text-[10px] text-gray-500 uppercase font-black tracking-widest mb-1">WhatsApp</p>
                                <p class="text-base md:text-lg font-bold">+62 896 1934 4767</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="glass p-7 md:p-10 rounded-[2rem] md:rounded-[2.5rem] border-white/10 shadow-2xl reveal-on-scroll delay-200">
                    <form action="#" class="space-y-7">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Nama Lengkap</label>
                                <input type="text" placeholder="John Doe" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-primary focus:bg-white/[0.08] transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Email</label>
                                <input type="email" placeholder="john@example.com" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-primary focus:bg-white/[0.08] transition-all">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Subjek</label>
                            <input type="text" placeholder="Detail Proyek" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-primary focus:bg-white/[0.08] transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Pesan</label>
                            <textarea rows="4" placeholder="Apa yang bisa kami bantu?" class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 focus:outline-none focus:border-primary focus:bg-white/[0.08] transition-all"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary hover:bg-blue-600 text-white font-bold py-5 rounded-2xl transition-all shadow-xl shadow-primary/25 flex items-center justify-center gap-3">
                            <span>Kirim Pesan</span>
                            <ion-icon name="send-outline"></ion-icon>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
            <a href="#" class="text-2xl font-heading font-bold text-gradient">LibraAyra</a>
            <p class="text-gray-500 text-sm">&copy; 2025 LibraAyra. All rights reserved. Made with ❤️ for your business.</p>
            <div class="flex space-x-6 text-xl">
                <a href="https://www.instagram.com/luaybachtiar/" target="_blank" class="hover:text-primary transition-colors"><ion-icon name="logo-instagram"></ion-icon></a>
                <a href="https://www.linkedin.com/in/luay-bachtiar-rifai-80bb88329/" target="_blank" class="hover:text-primary transition-colors"><ion-icon name="logo-linkedin"></ion-icon></a>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        const navToggle = document.getElementById('nav-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const navIcon = document.getElementById('nav-icon');

        navToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            navIcon.setAttribute('name', isHidden ? 'menu-outline' : 'close-outline');
        });

        // Close menu on link click
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                navIcon.setAttribute('name', 'menu-outline');
            });
        });

        // Navbar scroll effect
        const mainNav = document.getElementById('main-nav');
        window.addEventListener('scroll', () => {
             if (window.scrollY > 50) {
                 mainNav.classList.add('glass', 'py-2');
                 mainNav.classList.remove('bg-transparent', 'py-4', 'border-transparent');
                 mainNav.classList.add('border-white/10');
             } else {
                 mainNav.classList.add('bg-transparent', 'py-4', 'border-transparent');
                 mainNav.classList.remove('glass', 'py-2', 'border-white/10');
             }
        });

        // Reveal on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal-on-scroll').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
