<?php
/**
 * Shared Footer layout for Royal Village International Foundation
 */
?>
    </main>

    <!-- FOOTER -->
    <footer style="background: linear-gradient(180deg, #2e1065 0%, #1e0a40 100%); color: #e9d5ff; margin-top: auto; position: relative; overflow: hidden;">

        <!-- Decorative orbs -->
        <div style="position:absolute; top:-80px; right:-80px; width:300px; height:300px; background:radial-gradient(circle, rgba(245,158,11,0.08) 0%, transparent 70%); border-radius:50%; pointer-events:none;"></div>
        <div style="position:absolute; bottom:-60px; left:-60px; width:250px; height:250px; background:radial-gradient(circle, rgba(168,85,247,0.1) 0%, transparent 70%); border-radius:50%; pointer-events:none;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="padding-top: 64px; padding-bottom: 32px;">

            <!-- Top grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

                <!-- Branding -->
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-4 mb-6">
                        <div>
                            <img src="<?php echo htmlspecialchars($settings['logo']); ?>" alt="Royal Village International Foundation" style="width:48px; height:48px; object-fit:contain;" />
                        </div>
                        <div>
                            <div style="font-family:'Cormorant Garamond',Georgia,serif; font-weight:700; font-size:1.1rem; color:#fde68a; line-height:1.2;">Royal Village International Foundation</div>
                            <div style="font-family:'Outfit',sans-serif; font-size:0.7rem; color:rgba(233,213,255,0.7); letter-spacing:0.05em; margin-top:2px;">RVIF</div>
                        </div>
                    </div>
                    <p style="font-size:0.85rem; color:rgba(233,213,255,0.8); line-height:1.7; max-width: 280px; margin-bottom:20px;">
                        Empowering African youth through quality education, vocational training, and community development. Building brighter futures across the continent since 2018.
                    </p>
                    <!-- Social Icons -->
                    <div>
                        <div style="font-family:'Outfit',sans-serif; font-size:0.7rem; font-weight:600; color:#fde68a; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:12px;">Follow Our Journey</div>
                        <div class="flex gap-3">
                            <?php if (!empty($settings['facebook'])): ?>
                                <a href="<?php echo htmlspecialchars($settings['facebook']); ?>" target="_blank" rel="noopener" style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;transition:all 0.3s;color:#e9d5ff;text-decoration:none;" class="social-icon">
                                    <i data-lucide="facebook" style="width:16px;height:16px;"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($settings['twitter'])): ?>
                                <a href="<?php echo htmlspecialchars($settings['twitter']); ?>" target="_blank" rel="noopener" style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;transition:all 0.3s;color:#e9d5ff;text-decoration:none;" class="social-icon">
                                    <i data-lucide="twitter" style="width:16px;height:16px;"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($settings['instagram'])): ?>
                                <a href="<?php echo htmlspecialchars($settings['instagram']); ?>" target="_blank" rel="noopener" style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;transition:all 0.3s;color:#e9d5ff;text-decoration:none;" class="social-icon">
                                    <i data-lucide="instagram" style="width:16px;height:16px;"></i>
                                </a>
                            <?php endif; ?>
                            <a href="https://youtube.com" target="_blank" rel="noopener" style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;transition:all 0.3s;color:#e9d5ff;text-decoration:none;" class="social-icon">
                                <i data-lucide="youtube" style="width:16px;height:16px;"></i>
                            </a>
                            <a href="https://linkedin.com" target="_blank" rel="noopener" style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;transition:all 0.3s;color:#e9d5ff;text-decoration:none;" class="social-icon">
                                <i data-lucide="linkedin" style="width:16px;height:16px;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 style="font-family:'Outfit',sans-serif;font-weight:700;font-size:0.7rem;letter-spacing:0.15em;text-transform:uppercase;color:#fde68a;margin-bottom:20px;">Quick Links</h4>
                    <ul style="list-style:none;padding:0;margin:0;space-y:8px;">
                        <?php
                        $footerLinks = [
                            ['About Us', '/ROYALCMS/about.php'],
                            ['Our Work', '/ROYALCMS/our-work.php'],
                            ['Our Scholars', '/ROYALCMS/beneficiaries.php'],
                            ['Programs', '/ROYALCMS/programs.php'],
                            ['Our Impact', '/ROYALCMS/impact.php'],
                            ['Meet the Team', '/ROYALCMS/team.php'],
                        ];
                        foreach ($footerLinks as $fl):
                        ?>
                        <li style="margin-bottom:8px;">
                            <a href="<?php echo $fl[1]; ?>" style="color:rgba(233,213,255,0.7);text-decoration:none;font-size:0.85rem;font-family:'Outfit',sans-serif;display:flex;align-items:center;gap:6px;transition:color 0.2s;" class="footer-link">
                                <i data-lucide="chevron-right" style="width:12px;height:12px;color:#f59e0b;"></i>
                                <?php echo $fl[0]; ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Resources -->
                <div>
                    <h4 style="font-family:'Outfit',sans-serif;font-weight:700;font-size:0.7rem;letter-spacing:0.15em;text-transform:uppercase;color:#fde68a;margin-bottom:20px;">Resources</h4>
                    <ul style="list-style:none;padding:0;margin:0;">
                        <?php
                        $resourceLinks = [
                            ['Blog & Stories', '/ROYALCMS/blog.php'],
                            ['Partners', '/ROYALCMS/partners.php'],
                            ['Contact Us', '/ROYALCMS/contact.php'],
                            ['Donate Now', '/ROYALCMS/donate.php'],
                        ];
                        foreach ($resourceLinks as $rl):
                        ?>
                        <li style="margin-bottom:8px;">
                            <a href="<?php echo $rl[1]; ?>" style="color:rgba(233,213,255,0.7);text-decoration:none;font-size:0.85rem;font-family:'Outfit',sans-serif;display:flex;align-items:center;gap:6px;transition:color 0.2s;" class="footer-link">
                                <i data-lucide="chevron-right" style="width:12px;height:12px;color:#f59e0b;"></i>
                                <?php echo $rl[0]; ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 style="font-family:'Outfit',sans-serif;font-weight:700;font-size:0.7rem;letter-spacing:0.15em;text-transform:uppercase;color:#fde68a;margin-bottom:20px;">Contact Us</h4>
                    <ul style="list-style:none;padding:0;margin:0;">
                        <li style="display:flex;gap:12px;margin-bottom:14px;align-items:flex-start;">
                            <div style="width:32px;height:32px;border-radius:50%;background:rgba(245,158,11,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i data-lucide="mail" style="width:14px;height:14px;color:#fbbf24;"></i>
                            </div>
                            <div>
                                <div style="font-size:0.65rem;color:rgba(233,213,255,0.5);font-family:'Outfit',sans-serif;letter-spacing:0.05em;text-transform:uppercase;">Email</div>
                                <div style="font-size:0.82rem;color:rgba(233,213,255,0.85);font-family:'Outfit',sans-serif;margin-top:2px;"><?php echo htmlspecialchars($settings['contactEmail']); ?></div>
                            </div>
                        </li>
                        <li style="display:flex;gap:12px;margin-bottom:14px;align-items:flex-start;">
                            <div style="width:32px;height:32px;border-radius:50%;background:rgba(245,158,11,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i data-lucide="phone" style="width:14px;height:14px;color:#fbbf24;"></i>
                            </div>
                            <div>
                                <div style="font-size:0.65rem;color:rgba(233,213,255,0.5);font-family:'Outfit',sans-serif;letter-spacing:0.05em;text-transform:uppercase;">Phone</div>
                                <div style="font-size:0.82rem;color:rgba(233,213,255,0.85);font-family:'Outfit',sans-serif;margin-top:2px;"><?php echo htmlspecialchars($settings['contactPhone']); ?></div>
                            </div>
                        </li>
                        <li style="display:flex;gap:12px;align-items:flex-start;">
                            <div style="width:32px;height:32px;border-radius:50%;background:rgba(245,158,11,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i data-lucide="map-pin" style="width:14px;height:14px;color:#fbbf24;"></i>
                            </div>
                            <div>
                                <div style="font-size:0.65rem;color:rgba(233,213,255,0.5);font-family:'Outfit',sans-serif;letter-spacing:0.05em;text-transform:uppercase;">Address</div>
                                <div style="font-size:0.82rem;color:rgba(233,213,255,0.85);font-family:'Outfit',sans-serif;margin-top:2px;"><?php echo htmlspecialchars($settings['address']); ?></div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom bar -->
            <div style="border-top:1px solid rgba(255,255,255,0.08);padding-top:24px;display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between;">
                <div style="font-size:0.78rem;color:rgba(233,213,255,0.5);font-family:'Outfit',sans-serif;">
                    &copy; <?php echo date('Y'); ?> Royal Village International Foundation. All rights reserved. Built with ❤️ for Africa.
                </div>
                <div class="flex gap-4" style="font-size:0.78rem;font-family:'Outfit',sans-serif;">
                    <a href="/ROYALCMS/about.php" style="color:rgba(233,213,255,0.5);text-decoration:none;transition:color 0.2s;" class="footer-link">Privacy Policy</a>
                    <a href="/ROYALCMS/contact.php" style="color:rgba(233,213,255,0.5);text-decoration:none;transition:color 0.2s;" class="footer-link">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- BACKGROUND MUSIC PLAYER -->
    <?php if (!empty($settings['backgroundMusic'])): ?>
    <audio id="bg-audio" src="<?php echo htmlspecialchars($settings['backgroundMusic']); ?>" loop></audio>
    <button id="music-btn" style="position:fixed;bottom:24px;right:24px;z-index:600;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#7e22ce,#f59e0b);color:#fff;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(126,34,206,0.45);transition:all 0.3s;" title="Play background music">
        <i id="music-icon" data-lucide="music" style="width:22px;height:22px;"></i>
    </button>
    <script>
        const audio = document.getElementById('bg-audio');
        const mBtn = document.getElementById('music-btn');
        const mIcon = document.getElementById('music-icon');
        let playing = localStorage.getItem('bg_music_playing') === '1';
        function updateMusicUI() {
            if (playing) {
                audio.play().then(() => {
                    mIcon.setAttribute('data-lucide', 'pause');
                    mBtn.title = 'Pause music';
                    lucide.createIcons();
                }).catch(() => { playing = false; localStorage.setItem('bg_music_playing','0'); });
            } else {
                audio.pause();
                mIcon.setAttribute('data-lucide', 'music');
                mBtn.title = 'Play music';
                lucide.createIcons();
            }
        }
        mBtn.addEventListener('click', () => { playing = !playing; localStorage.setItem('bg_music_playing', playing ? '1' : '0'); updateMusicUI(); });
        document.addEventListener('DOMContentLoaded', updateMusicUI);
    </script>
    <?php endif; ?>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- AOS Animations -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        // ==================== INIT ====================
        lucide.createIcons();
        AOS.init({
            duration: 750,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60,
        });

        // ==================== PROGRESS BAR ====================
        const progressBar = document.getElementById('page-progress');
        window.addEventListener('scroll', () => {
            const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            if (progressBar) progressBar.style.width = scrolled + '%';
        });

        // ==================== HEADER SCROLL BEHAVIOR ====================
        const siteHeader = document.getElementById('site-header');
        const isHeroPage = document.body.classList.contains('has-transparent-header');

        function updateHeader() {
            if (!siteHeader) return;
            if (window.scrollY > 60) {
                siteHeader.classList.remove('top');
                siteHeader.classList.add('scrolled');
            } else {
                siteHeader.classList.add('top');
                siteHeader.classList.remove('scrolled');
            }
        }
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();

        // ==================== MOBILE MENU ====================
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                const isOpen = mobileMenu.classList.contains('open');
                if (isOpen) {
                    mobileMenu.classList.remove('open');
                    hamburgerIcon.setAttribute('data-lucide', 'menu');
                } else {
                    mobileMenu.classList.add('open');
                    hamburgerIcon.setAttribute('data-lucide', 'x');
                }
                lucide.createIcons();
            });
        }

        // ==================== BACK TO TOP ====================
        const backToTop = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            if (backToTop) {
                if (window.scrollY > 400) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            }
        }, { passive: true });
        if (backToTop) {
            backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
        }

        // ==================== FOOTER HOVER EFFECTS ====================
        document.querySelectorAll('.social-icon').forEach(el => {
            el.addEventListener('mouseenter', () => { el.style.background = 'rgba(245,158,11,0.2)'; el.style.borderColor = 'rgba(245,158,11,0.4)'; el.style.color = '#fbbf24'; el.style.transform = 'translateY(-3px)'; });
            el.addEventListener('mouseleave', () => { el.style.background = 'rgba(255,255,255,0.07)'; el.style.borderColor = 'rgba(255,255,255,0.12)'; el.style.color = '#e9d5ff'; el.style.transform = ''; });
        });
        document.querySelectorAll('.footer-link').forEach(el => {
            el.addEventListener('mouseenter', () => { el.style.color = '#fde68a'; });
            el.addEventListener('mouseleave', () => { el.style.color = ''; });
        });
        document.querySelectorAll('.footer-cta-btn').forEach(el => {
            el.addEventListener('mouseenter', () => { el.style.transform = 'translateY(-2px)'; el.style.boxShadow = '0 8px 25px rgba(245,158,11,0.5)'; });
            el.addEventListener('mouseleave', () => { el.style.transform = ''; el.style.boxShadow = '0 4px 15px rgba(245,158,11,0.35)'; });
        });

        // ==================== COUNTER ANIMATION ====================
        function animateCounter(el, target, suffix) {
            const duration = 2000;
            const start = performance.now();
            const startVal = 0;
            function step(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(startVal + (target - startVal) * eased) + suffix;
                if (progress < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }

        // Trigger counter when in view
        const counters = document.querySelectorAll('[data-counter]');
        if (counters.length > 0) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !entry.target.dataset.counted) {
                        entry.target.dataset.counted = '1';
                        const target = parseInt(entry.target.dataset.counter);
                        const suffix = entry.target.dataset.suffix || '';
                        animateCounter(entry.target, target, suffix);
                    }
                });
            }, { threshold: 0.5 });
            counters.forEach(c => observer.observe(c));
        }
    </script>

    <style>
        .footer-link:hover { color: #fde68a !important; }
        .admin-link:hover { background: rgba(255,255,255,0.12) !important; color: #fde68a !important; }
    </style>
</body>
</html>
