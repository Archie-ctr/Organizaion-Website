<?php
/**
 * Impact Page
 */
require_once __DIR__ . '/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:500px;height:500px;bottom:-100px;right:-120px;background:radial-gradient(circle,rgba(245,158,11,0.15) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">By the Numbers</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Our <span style="color:#fde68a;">Impact</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:500px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">Numbers that represent real lives transformed through education, hope, and opportunity.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Impact</span>
    </div>
</div>

<!-- IMPACT STATS -->
<section style="padding:80px 24px;max-width:1100px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">The Numbers</div>
        <h2 class="heading-lg">Impact at a Glance</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px;">
        <?php
        $statsArray = [
            ['v' => $settings['stats']['scholars'] ?? 50, 'suffix' => '+', 'l' => 'Scholars Sponsored', 'icon' => 'graduation-cap', 'color' => '#7e22ce', 'bg' => 'linear-gradient(135deg,#581c87,#7e22ce)'],
            ['v' => $settings['stats']['countries'] ?? 4, 'suffix' => '', 'l' => 'Countries Reached', 'icon' => 'globe', 'color' => '#d97706', 'bg' => 'linear-gradient(135deg,#92400e,#d97706)'],
            ['v' => $settings['stats']['programs'] ?? 4, 'suffix' => '', 'l' => 'Active Programs', 'icon' => 'award', 'color' => '#059669', 'bg' => 'linear-gradient(135deg,#065f46,#059669)'],
            ['v' => $settings['stats']['years'] ?? 6, 'suffix' => '+', 'l' => 'Years of Service', 'icon' => 'calendar', 'color' => '#dc2626', 'bg' => 'linear-gradient(135deg,#991b1b,#dc2626)'],
            ['v' => $settings['stats']['lives_touched'] ?? 1000, 'suffix' => '+', 'l' => 'Lives Touched', 'icon' => 'heart', 'color' => '#7c3aed', 'bg' => 'linear-gradient(135deg,#4c1d95,#7c3aed)'],
            ['v' => $settings['stats']['employment'] ?? 95, 'suffix' => '%', 'l' => 'Graduate Employment', 'icon' => 'briefcase', 'color' => '#0891b2', 'bg' => 'linear-gradient(135deg,#164e63,#0891b2)'],
            ['v' => $settings['stats']['partner_orgs'] ?? 15, 'suffix' => '', 'l' => 'Partner Organizations', 'icon' => 'handshake', 'color' => '#db2777', 'bg' => 'linear-gradient(135deg,#9d174d,#db2777)'],
            ['v' => $settings['stats']['continents'] ?? 3, 'suffix' => '', 'l' => 'Continents Impacted', 'icon' => 'map', 'color' => '#ea580c', 'bg' => 'linear-gradient(135deg,#7c2d12,#ea580c)'],
        ];
        foreach ($statsArray as $idx => $stat):
        ?>
        <div style="background:<?php echo $stat['bg']; ?>;border-radius:20px;padding:28px;text-align:center;box-shadow:0 8px 30px rgba(0,0,0,0.15);transition:transform 0.3s ease;" class="impact-card" data-aos="zoom-in" data-aos-delay="<?php echo ($idx % 4) * 80; ?>">
            <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i data-lucide="<?php echo $stat['icon']; ?>" style="width:24px;height:24px;color:rgba(255,255,255,0.95);"></i>
            </div>
            <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.8rem;font-weight:700;color:#fff;line-height:1;" data-counter="<?php echo $stat['v']; ?>" data-suffix="<?php echo $stat['suffix']; ?>">0</div>
            <div style="font-family:'Outfit',sans-serif;font-size:0.8rem;color:rgba(255,255,255,0.75);margin-top:8px;font-weight:500;"><?php echo htmlspecialchars($stat['l']); ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- SECTORS -->
<section style="background:linear-gradient(135deg,#f3e8ff,#faf5ff);padding:80px 24px;">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">Sectors</div>
            <h2 class="heading-lg">Where We Make Impact</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:28px;">
            <?php
            $sectors = !empty($settings['sectors']) ? $settings['sectors'] : [
                ['icon'=>'graduation-cap','color'=>'#7e22ce','title'=>'Education',          'desc'=>'Scholars enrolled in top institutions across Africa and Asia.','stat'=>'50+ Scholars Active',   'bar'=>85],
                ['icon'=>'activity',      'color'=>'#d97706','title'=>'Health & Wellness',   'desc'=>'Future nurses, doctors, and health workers trained to serve.', 'stat'=>'12 Healthcare Trainees','bar'=>55],
                ['icon'=>'trending-up',   'color'=>'#059669','title'=>'Leadership & Business','desc'=>'Future leaders, lawyers, and entrepreneurs from our programs.','stat'=>'20+ Future Leaders',    'bar'=>70],
                ['icon'=>'hammer',        'color'=>'#dc2626','title'=>'Vocational Training', 'desc'=>'Practical skills for youth outside the formal education system.','stat'=>'8+ Trades Taught',    'bar'=>40],
            ];
            foreach ($sectors as $idx => $s):
            ?>
            <div class="card-glass" style="padding:28px;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
                <div style="display:flex;gap:14px;align-items:center;margin-bottom:16px;">
                    <div style="width:44px;height:44px;border-radius:12px;background:<?php echo $s['color']; ?>1a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i data-lucide="<?php echo $s['icon']; ?>" style="width:22px;height:22px;color:<?php echo $s['color']; ?>;"></i>
                    </div>
                    <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:700;color:#3b0764;"><?php echo $s['title']; ?></h3>
                </div>
                <p style="font-family:'Outfit',sans-serif;font-size:0.87rem;color:#6b7280;line-height:1.75;margin-bottom:18px;"><?php echo $s['desc']; ?></p>
                <!-- Progress Bar -->
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:600;color:<?php echo $s['color']; ?>;letter-spacing:0.05em;"><?php echo $s['stat']; ?></div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;color:#9ca3af;"><?php echo $s['bar']; ?>%</div>
                    </div>
                    <div style="height:6px;background:#f3e8ff;border-radius:3px;overflow:hidden;">
                        <div style="height:100%;width:<?php echo $s['bar']; ?>%;background:<?php echo $s['color']; ?>;border-radius:3px;transition:width 1.5s ease;" class="progress-bar"></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section style="padding:80px 24px;max-width:1100px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Testimonials</div>
        <h2 class="heading-lg">Words from Our Scholars</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:28px;">
        <?php
        $rawTestis = !empty($settings['testimonials']) ? $settings['testimonials'] : [
            ['quote'=>'RVIF changed my life completely. Without their scholarship I would never have been able to study medicine.','name'=>'Amara K.','role'=>'Medical Student, Rwanda','photo'=>'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=200&q=80'],
            ['quote'=>'The mentorship I received from RVIF went beyond academics. They helped me believe in myself.','name'=>'Emmanuel T.','role'=>'Law Student, Liberia','photo'=>'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80'],
            ['quote'=>'Being an RVIF scholar opened doors I never knew existed. Today I am building the Africa I always dreamed.','name'=>'Fatima J.','role'=>'Engineering Graduate, India','photo'=>'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=200&q=80'],
        ];
        foreach ($rawTestis as $idx => $t):
        ?>
        <div class="card-glass" style="padding:32px;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 100; ?>">
            <div style="font-size:2rem;color:#f59e0b;margin-bottom:12px;line-height:1;">&ldquo;</div>
            <p style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.05rem;font-style:italic;color:#3b0764;line-height:1.65;margin-bottom:20px;"><?php echo htmlspecialchars($t['quote'] ?? $t[0] ?? ''); ?></p>
            <div style="display:flex;gap:12px;align-items:center;padding-top:16px;border-top:1px solid #f3e8ff;">
                <img src="<?php echo htmlspecialchars($t['photo'] ?? $t[3] ?? ''); ?>" alt="<?php echo htmlspecialchars($t['name'] ?? $t[1] ?? ''); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($t['name'] ?? $t[1] ?? 'S'); ?>&background=7c3aed&color=fff&size=80'" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid #e9d5ff;" />
                <div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.88rem;font-weight:700;color:#3b0764;"><?php echo htmlspecialchars($t['name'] ?? $t[1] ?? ''); ?></div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#9ca3af;"><?php echo htmlspecialchars($t['role'] ?? $t[2] ?? ''); ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87);padding:80px 24px;text-align:center;">
    <div style="max-width:600px;margin:0 auto;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.5rem;font-weight:700;color:#fff;margin-bottom:16px;">Help Grow Our Impact</h2>
        <p style="font-family:'Outfit',sans-serif;color:rgba(233,213,255,0.8);margin-bottom:32px;line-height:1.7;">Every dollar donated brings us closer to the next 1,000 lives transformed. Be a part of this incredible journey.</p>
        <a href="/ROYALCMS/donate.php" class="btn-gold"><i data-lucide="heart" style="width:18px;height:18px;"></i> Donate Now</a>
    </div>
</section>

<style>
.impact-card:hover { transform: translateY(-6px) scale(1.02); }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
