<?php
/**
 * Public Homepage - Royal Village International Foundation
 */
require_once __DIR__ . '/header.php';

$programs = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM programs WHERE visible = 1 ORDER BY display_order ASC");
    $stmt->execute();
    $programs = $stmt->fetchAll();
} catch (Exception $e) {}

$featured_scholars = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM beneficiaries WHERE visible = 1 AND featured = 1 ORDER BY display_order ASC LIMIT 3");
    $stmt->execute();
    $featured_scholars = $stmt->fetchAll();
} catch (Exception $e) {}

$iconMap = [
    'GraduationCap' => 'graduation-cap',
    'Heart' => 'heart',
    'Users' => 'users',
    'Globe' => 'globe',
    'Award' => 'award',
    'Sparkles' => 'sparkles',
    'Wrench' => 'wrench'
];

$heroSlides = !empty($settings['heroSlides']) ? $settings['heroSlides'] : [
    [
        'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1920&q=80',
        'tag' => 'Education First',
    ],
    [
        'img' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=1920&q=80',
        'tag' => 'Empowering Scholars',
    ],
    [
        'img' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1920&q=80',
        'tag' => 'Community Growth',
    ],
    [
        'img' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1920&q=80',
        'tag' => 'Brighter Futures',
    ],
];
?>

<!-- ===================== HERO SECTION (Full-Screen Slider) ===================== -->
<section id="hero-section" style="position:relative; min-height:100vh; display:flex; align-items:center; overflow:hidden;">

    <!-- SLIDES -->
    <div id="hero-slides" style="position:absolute;inset:0;z-index:0;">
        <?php foreach ($heroSlides as $i => $slide): ?>
        <div class="hero-slide <?php echo $i === 0 ? 'active' : ''; ?>" style="position:absolute;inset:0;transition:opacity 2s cubic-bezier(0.4, 0, 0.25, 1);<?php echo $i === 0 ? 'opacity:1;' : 'opacity:0;'; ?>">
            <img src="<?php echo $slide['img']; ?>" alt="" style="width:100%;height:100%;object-fit:cover;transform:scale(1.02);" loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>" />
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Gradient Overlay -->
    <div style="position:absolute;inset:0;z-index:1;background:linear-gradient(105deg, rgba(30,10,64,0.95) 0%, rgba(58,20,100,0.85) 45%, rgba(88,28,135,0.55) 75%, rgba(59,7,100,0.3) 100%);"></div>

    <!-- Animated particles -->
    <div id="hero-particles" style="position:absolute;inset:0;z-index:2;pointer-events:none;overflow:hidden;"></div>

    <!-- Slide indicators -->
    <div style="position:absolute;bottom:36px;left:50%;transform:translateX(-50%);z-index:10;display:flex;gap:10px;" id="hero-dots">
        <?php foreach ($heroSlides as $i => $slide): ?>
        <button onclick="goToSlide(<?php echo $i; ?>)" class="hero-dot" style="width:<?php echo $i===0?'32px':'10px';?>;height:10px;border-radius:5px;background:<?php echo $i===0?'#f59e0b':'rgba(255,255,255,0.4)';?>;border:none;cursor:pointer;transition:all 0.4s ease;padding:0;" aria-label="Slide <?php echo $i+1; ?>"></button>
        <?php endforeach; ?>
    </div>

    <!-- Scroll indicator -->
    <div style="position:absolute;bottom:36px;right:40px;z-index:10;display:flex;flex-direction:column;align-items:center;gap:8px;animation: float 3s ease-in-out infinite;">
        <span style="font-family:'Outfit',sans-serif;font-size:0.65rem;letter-spacing:0.15em;text-transform:uppercase;color:rgba(255,255,255,0.5);">Scroll</span>
        <div style="width:1px;height:36px;background:linear-gradient(to bottom,rgba(245,158,11,0.8),transparent);"></div>
    </div>

    <!-- Content -->
    <div style="position:relative;z-index:5;width:100%;max-width:1280px;margin:0 auto;padding:120px 24px 80px;">
        <div style="max-width:700px;">
            <!-- Animated tag -->
            <div id="hero-tag" style="display:inline-flex;align-items:center;gap:8px;background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.35);border-radius:50px;padding:6px 18px;margin-bottom:28px;transition:opacity 0.5s ease;">
                <span style="width:7px;height:7px;border-radius:50%;background:#f59e0b;display:inline-block;animation:pulse 2s infinite;"></span>
                <span style="font-family:'Outfit',sans-serif;font-size:0.78rem;font-weight:600;color:#fde68a;letter-spacing:0.08em;" id="hero-tag-text"><?php echo $heroSlides[0]['tag']; ?></span>
            </div>

            <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,5rem);font-weight:700;color:#fff;line-height:1.08;margin-bottom:24px;">
                <?php echo htmlspecialchars($settings['heroTitle']); ?>
            </h1>

            <p style="font-family:'Outfit',sans-serif;font-size:clamp(1rem,2.5vw,1.2rem);color:rgba(233,213,255,0.85);line-height:1.7;margin-bottom:40px;max-width:560px;">
                <?php echo htmlspecialchars($settings['heroSubtitle']); ?>
            </p>

            <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;">
                <a href="/ROYALCMS/donate.php" class="btn-gold">
                    <i data-lucide="heart" style="width:18px;height:18px;"></i> Donate Now
                </a>
                <a href="/ROYALCMS/beneficiaries.php" class="btn-outline-white">
                    Meet Our Scholars <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
                </a>
            </div>

            <!-- Trust signals -->
            <div style="display:flex;flex-wrap:wrap;gap:24px;margin-top:48px;padding-top:32px;border-top:1px solid rgba(255,255,255,0.1);">
                <?php
                $trust = [
                    [($settings['stats']['scholars'] ?? 50) . '+', 'Scholars Sponsored'],
                    [($settings['stats']['countries'] ?? 4) . '', 'Countries Reached'],
                    [($settings['stats']['years'] ?? 6) . '+', 'Years of Impact'],
                ];
                foreach ($trust as $t):
                ?>
                <div style="text-align:center;">
                    <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.8rem;font-weight:700;color:#fde68a;"><?php echo $t[0]; ?></div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;color:rgba(233,213,255,0.65);letter-spacing:0.05em;margin-top:2px;"><?php echo $t[1]; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ===================== STATS SECTION ===================== -->
<section style="padding: 0; position: relative; z-index: 10; margin-top: -40px;">
    <div style="max-width:1100px;margin:0 auto;padding:0 24px;">
        <div style="background:rgba(255,255,255,0.9);backdrop-filter:blur(20px);border:1px solid rgba(168,85,247,0.15);border-radius:24px;padding:40px 32px;box-shadow:0 20px 60px rgba(88,28,135,0.12);display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:24px;" data-aos="fade-up" data-aos-delay="100">
            <?php
            $statsArray = [
                ['v' => $settings['stats']['scholars'] ?? 50, 'suffix' => '+', 'l' => 'Scholars Sponsored', 'icon' => 'graduation-cap', 'color' => '#7e22ce'],
                ['v' => $settings['stats']['countries'] ?? 4, 'suffix' => '', 'l' => 'Countries Reached', 'icon' => 'globe', 'color' => '#d97706'],
                ['v' => $settings['stats']['programs'] ?? 4, 'suffix' => '', 'l' => 'Active Programs', 'icon' => 'award', 'color' => '#059669'],
                ['v' => $settings['stats']['years'] ?? 6, 'suffix' => '+', 'l' => 'Years of Impact', 'icon' => 'heart', 'color' => '#dc2626'],
            ];
            foreach ($statsArray as $idx => $stat):
            ?>
            <div style="text-align:center;padding:16px 8px;" data-aos="zoom-in" data-aos-delay="<?php echo 150 + ($idx * 80); ?>">
                <div style="width:52px;height:52px;border-radius:14px;background:<?php echo $stat['color']; ?>1a;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i data-lucide="<?php echo $stat['icon']; ?>" style="width:24px;height:24px;color:<?php echo $stat['color']; ?>;"></i>
                </div>
                <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.4rem;font-weight:700;color:#3b0764;line-height:1;" data-counter="<?php echo $stat['v']; ?>" data-suffix="<?php echo $stat['suffix']; ?>">0</div>
                <div style="font-family:'Outfit',sans-serif;font-size:0.78rem;color:#6b7280;margin-top:6px;"><?php echo htmlspecialchars($stat['l']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== ABOUT SECTION ===================== -->
<section style="padding:100px 24px;max-width:1280px;margin:0 auto;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;" class="about-grid">
        <div data-aos="fade-right">
            <div class="section-label"><i data-lucide="info" style="width:14px;height:14px;"></i> Who We Are</div>
            <h2 class="heading-lg" style="margin-bottom:20px;"><?php echo htmlspecialchars($settings['aboutTitle']); ?></h2>
            <div class="gold-divider"></div>
            <p style="font-family:'Outfit',sans-serif;color:#4b5563;line-height:1.85;font-size:1rem;margin-bottom:24px;white-space:pre-line;"><?php echo htmlspecialchars($settings['aboutText']); ?></p>
            <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:32px;">
                <?php
                $pillars = ['Quality Education', 'Vocational Training', 'Community Support', 'Scholarships'];
                foreach ($pillars as $p):
                ?>
                <span style="background:#f3e8ff;color:#7e22ce;font-family:'Outfit',sans-serif;font-size:0.8rem;font-weight:500;padding:6px 14px;border-radius:20px;border:1px solid #e9d5ff;"><?php echo $p; ?></span>
                <?php endforeach; ?>
            </div>
            <a href="/ROYALCMS/about.php" class="btn-primary">
                Learn More About Us <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
            </a>
        </div>

        <div data-aos="fade-left" style="position:relative;">
            <!-- Image collage -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;position:relative;">
                <div style="border-radius:20px;overflow:hidden;height:240px;box-shadow:0 12px 35px rgba(88,28,135,0.18);">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" alt="Scholars" />
                </div>
                <div style="border-radius:20px;overflow:hidden;height:240px;margin-top:32px;box-shadow:0 12px 35px rgba(88,28,135,0.18);">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&q=80" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" alt="Education" />
                </div>
                <div style="border-radius:20px;overflow:hidden;height:240px;margin-top:-24px;box-shadow:0 12px 35px rgba(88,28,135,0.18);">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600&q=80" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" alt="Community" />
                </div>
                <div style="border-radius:20px;overflow:hidden;height:240px;box-shadow:0 12px 35px rgba(88,28,135,0.18);">
                    <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=600&q=80" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" alt="Training" />
                </div>
            </div>
            <!-- Floating badge -->
            <div style="position:absolute;bottom:-20px;left:-20px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#3b0764;border-radius:18px;padding:16px 22px;box-shadow:0 8px 30px rgba(245,158,11,0.45);z-index:5;">
                <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.6rem;font-weight:700;line-height:1;"><?php echo ($settings['stats']['scholars'] ?? 50); ?>+</div>
                <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:600;margin-top:2px;">Lives Changed</div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== PROGRAMS SECTION ===================== -->
<section style="background:linear-gradient(135deg,#f3e8ff 0%,#faf5ff 50%,#ede9fe 100%);padding:100px 24px;">
    <div style="max-width:1280px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:60px;" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">What We Do</div>
            <h2 class="heading-lg" style="margin-bottom:16px;">Our Programs</h2>
            <p style="font-family:'Outfit',sans-serif;color:#6b7280;max-width:520px;margin:0 auto;font-size:1rem;line-height:1.7;">Transformative initiatives designed to unlock potential and create lasting change across Africa.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:28px;">
            <?php foreach ($programs as $idx => $prog):
                $icon = isset($iconMap[$prog['icon']]) ? $iconMap[$prog['icon']] : 'heart';
            ?>
            <div class="card-glass" style="overflow:hidden;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
                <div style="position:relative;height:200px;overflow:hidden;">
                    <img src="<?php echo htmlspecialchars($prog['image']); ?>" alt="<?php echo htmlspecialchars($prog['title']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" />
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.8) 0%,transparent 55%);"></div>
                    <div style="position:absolute;bottom:14px;left:14px;width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(245,158,11,0.45);">
                        <i data-lucide="<?php echo $icon; ?>" style="width:20px;height:20px;color:#3b0764;"></i>
                    </div>
                </div>
                <div style="padding:22px;">
                    <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:700;color:#3b0764;margin-bottom:10px;"><?php echo htmlspecialchars($prog['title']); ?></h3>
                    <p style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:#6b7280;line-height:1.7;"><?php echo htmlspecialchars($prog['description']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($programs)): ?>
            <p style="text-align:center;color:#9ca3af;grid-column:1/-1;font-family:'Outfit',sans-serif;">No active programs found.</p>
            <?php endif; ?>
        </div>
        <div style="text-align:center;margin-top:48px;" data-aos="fade-up">
            <a href="/ROYALCMS/programs.php" class="btn-primary">
                Explore All Programs <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===================== FEATURED SCHOLARS ===================== -->
<section style="padding:100px 24px;max-width:1280px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:60px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Real Stories</div>
        <h2 class="heading-lg" style="margin-bottom:16px;">Featured Scholars</h2>
        <p style="font-family:'Outfit',sans-serif;color:#6b7280;max-width:480px;margin:0 auto;font-size:1rem;line-height:1.7;">Real people whose lives have been transformed through the power of education and opportunity.</p>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:32px;">
        <?php foreach ($featured_scholars as $idx => $scholar): ?>
        <a href="/ROYALCMS/beneficiaries.php" class="card-glass" style="text-decoration:none;display:block;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 100; ?>">
            <div style="height:280px;overflow:hidden;position:relative;">
                <img src="<?php echo htmlspecialchars($scholar['photo']); ?>" alt="<?php echo htmlspecialchars($scholar['name']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" />
                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.7) 0%,transparent 60%);"></div>
                <div style="position:absolute;bottom:16px;left:16px;">
                    <div style="background:rgba(245,158,11,0.9);backdrop-filter:blur(8px);color:#3b0764;font-family:'Outfit',sans-serif;font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;padding:4px 12px;border-radius:20px;display:inline-block;"><?php echo htmlspecialchars($scholar['destination']); ?></div>
                </div>
            </div>
            <div style="padding:24px;">
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.4rem;font-weight:700;color:#3b0764;margin-bottom:10px;"><?php echo htmlspecialchars($scholar['name']); ?></h3>
                <p style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:#6b7280;line-height:1.7;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;"><?php echo htmlspecialchars($scholar['short_story']); ?></p>
                <?php if (!empty($scholar['quote'])): ?>
                <div style="margin-top:14px;padding-left:14px;border-left:3px solid #f59e0b;">
                    <p style="font-family:'Cormorant Garamond',Georgia,serif;font-size:0.95rem;font-style:italic;color:#7e22ce;">"<?php echo htmlspecialchars($scholar['quote']); ?>"</p>
                </div>
                <?php endif; ?>
            </div>
        </a>
        <?php endforeach; ?>
        <?php if (empty($featured_scholars)): ?>
        <p style="text-align:center;color:#9ca3af;grid-column:1/-1;font-family:'Outfit',sans-serif;">No featured scholars found.</p>
        <?php endif; ?>
    </div>
    <div style="text-align:center;margin-top:48px;" data-aos="fade-up">
        <a href="/ROYALCMS/beneficiaries.php" class="btn-primary">
            View All Scholars <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
        </a>
    </div>
</section>

<!-- ===================== TESTIMONIAL / MISSION BANNER ===================== -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87,#4c1d95);padding:80px 24px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-100px;right:-100px;width:400px;height:400px;background:radial-gradient(circle,rgba(245,158,11,0.12) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-80px;left:-80px;width:350px;height:350px;background:radial-gradient(circle,rgba(168,85,247,0.15) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="max-width:900px;margin:0 auto;text-align:center;position:relative;z-index:1;" data-aos="fade-up">
        <blockquote style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:600;color:#fff;line-height:1.4;font-style:italic;margin-bottom:24px;">
            "Education is the most powerful weapon which you can use to change the world."
        </blockquote>
        <div style="font-family:'Outfit',sans-serif;font-size:0.9rem;color:rgba(233,213,255,0.7);">— Nelson Mandela</div>
        <div style="margin-top:40px;padding-top:40px;border-top:1px solid rgba(255,255,255,0.15);">
            <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.9);max-width:520px;margin:0 auto 32px;">At RVIF, we believe this. Every donation, every scholarship, every program is a step toward a brighter Africa.</p>
            <div style="display:flex;flex-wrap:wrap;gap:16px;justify-content:center;">
                <a href="/ROYALCMS/donate.php" class="btn-gold">
                    <i data-lucide="heart" style="width:18px;height:18px;"></i> Donate Today
                </a>
                <a href="/ROYALCMS/impact.php" class="btn-outline-white">
                    See Our Impact <i data-lucide="trending-up" style="width:18px;height:18px;"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    @media (max-width: 768px) {
        .about-grid { grid-template-columns: 1fr !important; }
    }
    .img-zoom:hover { transform: scale(1.08); }
    .partner-logo:hover { color: #7e22ce !important; }
    
    /* Cinematic Continuous Ken Burns Motion */
    @keyframes kenBurnsSlow {
        0% { transform: scale(1.02) translate(0, 0); }
        50% { transform: scale(1.15) translate(-1%, -0.5%); }
        100% { transform: scale(1.02) translate(0, 0); }
    }
    .hero-slide.active img {
        animation: kenBurnsSlow 16s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(0.8); }
    }
</style>

<script>
// ===================== HERO SLIDER =====================
(function() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const tagEl = document.getElementById('hero-tag-text');
    const tags = <?php echo json_encode(array_column($heroSlides, 'tag')); ?>;
    let current = 0;
    let timer;

    function goToSlide(n) {
        // Fade out current
        slides[current].classList.remove('active');
        slides[current].style.opacity = '0';
        dots[current].style.width = '10px';
        dots[current].style.background = 'rgba(255,255,255,0.4)';

        current = (n + slides.length) % slides.length;

        // Fade in new
        slides[current].classList.add('active');
        slides[current].style.opacity = '1';
        dots[current].style.width = '32px';
        dots[current].style.background = '#f59e0b';

        // Update tag
        if (tagEl) {
            tagEl.style.opacity = '0';
            setTimeout(() => {
                tagEl.textContent = tags[current];
                tagEl.style.opacity = '1';
            }, 300);
        }

        resetTimer();
    }

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(() => goToSlide(current + 1), 6000); // 6s duration for premium cinematic feel
    }

    window.goToSlide = goToSlide;

    // Animate first slide immediately
    if (slides[0]) {
        slides[0].classList.add('active');
    }

    resetTimer();

    // ===================== PARTICLES =====================
    const particleContainer = document.getElementById('hero-particles');
    if (particleContainer) {
        for (let i = 0; i < 18; i++) {
            const p = document.createElement('div');
            const size = Math.random() * 5 + 2;
            const x = Math.random() * 100;
            const delay = Math.random() * 5;
            const duration = Math.random() * 10 + 8;
            p.style.cssText = `
                position: absolute;
                left: ${x}%;
                bottom: -10px;
                width: ${size}px;
                height: ${size}px;
                border-radius: 50%;
                background: rgba(245,158,11,${Math.random() * 0.4 + 0.1});
                animation: floatUp ${duration}s ${delay}s ease-in infinite;
            `;
            particleContainer.appendChild(p);
        }
    }
})();
</script>
<style>
@keyframes floatUp {
    0% { transform: translateY(0) scale(1); opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 0.3; }
    100% { transform: translateY(-100vh) scale(0.5); opacity: 0; }
}
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
