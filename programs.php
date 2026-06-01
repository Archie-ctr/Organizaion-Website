<?php
/**
 * Programs Page
 */
require_once __DIR__ . '/header.php';

$programs = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM programs WHERE visible = 1 ORDER BY display_order ASC");
    $stmt->execute();
    $programs = $stmt->fetchAll();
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
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:450px;height:450px;top:-120px;right:-100px;background:radial-gradient(circle,rgba(245,158,11,0.18) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">Our Initiatives</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Our <span style="color:#fde68a;">Programs</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:540px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">Transformative initiatives that unlock potential and create lasting change across Africa.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Programs</span>
    </div>
</div>

<!-- PROGRAMS GRID -->
<section style="padding:80px 24px;max-width:1280px;margin:0 auto;">
    <?php if (!empty($programs)): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:36px;">
        <?php foreach ($programs as $idx => $p):
            $icon = isset($iconMap[$p['icon']]) ? $iconMap[$p['icon']] : 'heart';
        ?>
        <div class="card-glass" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>" style="overflow:hidden;">
            <!-- Image -->
            <div style="position:relative;height:220px;overflow:hidden;">
                <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.7s ease;" class="img-zoom" />
                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.85) 0%,transparent 55%);"></div>
                <!-- Icon badge -->
                <div style="position:absolute;top:16px;right:16px;width:46px;height:46px;border-radius:14px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(245,158,11,0.5);">
                    <i data-lucide="<?php echo $icon; ?>" style="width:22px;height:22px;color:#3b0764;"></i>
                </div>
                <!-- Number tag -->
                <div style="position:absolute;bottom:16px;left:16px;font-family:'Cormorant Garamond',Georgia,serif;font-size:3.5rem;font-weight:700;color:rgba(253,230,138,0.3);line-height:1;"><?php printf('%02d', $idx + 1); ?></div>
            </div>
            <!-- Content -->
            <div style="padding:28px;">
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.5rem;font-weight:700;color:#3b0764;margin-bottom:12px;"><?php echo htmlspecialchars($p['title']); ?></h3>
                <div class="gold-divider" style="margin:0 0 16px;"></div>
                <p style="font-family:'Outfit',sans-serif;font-size:0.9rem;color:#6b7280;line-height:1.75;"><?php echo htmlspecialchars($p['description']); ?></p>
                <div style="margin-top:20px;display:flex;gap:8px;flex-wrap:wrap;">
                    <span style="background:#f3e8ff;color:#7e22ce;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:600;padding:4px 12px;border-radius:20px;">Active</span>
                    <span style="background:#fef3c7;color:#92400e;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:600;padding:4px 12px;border-radius:20px;">Open Enrollment</span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:60px 0;">
        <i data-lucide="inbox" style="width:48px;height:48px;color:#d1d5db;margin:0 auto 16px;display:block;"></i>
        <p style="font-family:'Outfit',sans-serif;color:#9ca3af;font-size:1rem;">No active programs found. Check back soon!</p>
    </div>
    <?php endif; ?>
</section>

<!-- HOW WE WORK -->
<section style="background:linear-gradient(135deg,#f3e8ff,#faf5ff);padding:80px 24px;">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">The Process</div>
            <h2 class="heading-lg">How We Work</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:32px;">
            <?php
            $steps = [
                ['1', 'Apply', 'Deserving students submit applications through our trusted community network.', 'file-text'],
                ['2', 'Review', 'Our team evaluates academic merit, financial need, and potential impact.', 'search'],
                ['3', 'Select', 'Top candidates are chosen and onboarded into our scholar community.', 'check-circle'],
                ['4', 'Support', 'Scholars receive funding, mentorship, and holistic support throughout.', 'heart'],
                ['5', 'Grow', 'Graduates go on to become leaders and give back to their communities.', 'trending-up'],
            ];
            foreach ($steps as $idx => $step):
            ?>
            <div style="text-align:center;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
                <div style="position:relative;width:64px;height:64px;margin:0 auto 16px;">
                    <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#7e22ce,#581c87);display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(126,34,206,0.35);">
                        <i data-lucide="<?php echo $step[3]; ?>" style="width:26px;height:26px;color:#fff;"></i>
                    </div>
                    <div style="position:absolute;top:-4px;right:-4px;width:22px;height:22px;border-radius:50%;background:#f59e0b;display:flex;align-items:center;justify-content:center;font-family:'Outfit',sans-serif;font-size:0.65rem;font-weight:700;color:#3b0764;"><?php echo $step[0]; ?></div>
                </div>
                <h4 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.1rem;font-weight:700;color:#3b0764;margin-bottom:8px;"><?php echo $step[1]; ?></h4>
                <p style="font-family:'Outfit',sans-serif;font-size:0.82rem;color:#6b7280;line-height:1.65;"><?php echo $step[2]; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87);padding:80px 24px;text-align:center;">
    <div style="max-width:600px;margin:0 auto;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.5rem;font-weight:700;color:#fff;margin-bottom:16px;">Support Our Programs</h2>
        <p style="font-family:'Outfit',sans-serif;color:rgba(233,213,255,0.8);margin-bottom:32px;line-height:1.7;">Your donation directly funds scholarships, vocational training, and community programs across Africa.</p>
        <a href="/ROYALCMS/donate.php" class="btn-gold"><i data-lucide="heart" style="width:18px;height:18px;"></i> Make a Donation</a>
    </div>
</section>

<style>.img-zoom:hover { transform: scale(1.08); }</style>

<?php require_once __DIR__ . '/footer.php'; ?>
