<?php
/**
 * Our Work Page
 */
require_once __DIR__ . '/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:500px;height:500px;top:-150px;left:-100px;background:radial-gradient(circle,rgba(168,85,247,0.2) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">What We Do</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Our <span style="color:#fde68a;">Work</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:540px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">Transforming lives across Africa, one scholar at a time — through education, training, and community empowerment.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Our Work</span>
    </div>
</div>

<!-- MAIN CONTENT -->
<section style="padding:80px 24px;max-width:1280px;margin:0 auto;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;" class="work-grid">
        <div style="position:relative;" data-aos="fade-right">
            <div style="border-radius:24px;overflow:hidden;box-shadow:0 20px 60px rgba(88,28,135,0.2);">
                <img src="https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=900&q=80" alt="Our Work" style="width:100%;height:420px;object-fit:cover;display:block;" />
            </div>
            <!-- Floating stats badge -->
            <div style="position:absolute;bottom:-20px;right:-20px;background:rgba(255,255,255,0.95);backdrop-filter:blur(16px);border:1px solid rgba(168,85,247,0.2);border-radius:18px;padding:20px 24px;box-shadow:0 12px 40px rgba(88,28,135,0.15);z-index:5;">
                <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:600;color:#7e22ce;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:8px;">Reach</div>
                <div style="display:flex;gap:16px;">
                    <div style="text-align:center;">
                        <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.6rem;font-weight:700;color:#3b0764;" data-counter="4" data-suffix="">0</div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.7rem;color:#9ca3af;">Countries</div>
                    </div>
                    <div style="width:1px;background:#f3e8ff;"></div>
                    <div style="text-align:center;">
                        <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.6rem;font-weight:700;color:#3b0764;" data-counter="50" data-suffix="+">0</div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.7rem;color:#9ca3af;">Scholars</div>
                    </div>
                </div>
            </div>
        </div>

        <div data-aos="fade-left">
            <div class="section-label">From Hope to Action</div>
            <h2 class="heading-lg" style="margin-bottom:20px;">Making a Lasting Difference</h2>
            <div class="gold-divider" style="margin-bottom:24px;"></div>
            <p style="font-family:'Outfit',sans-serif;color:#4b5563;line-height:1.85;font-size:1rem;margin-bottom:32px;">
                RVIF's work spans scholarships, vocational training, community outreach and women's empowerment. We identify promising young people in underserved communities and walk with them through their educational journey — from application to graduation and beyond.
            </p>
            <div style="display:flex;flex-direction:column;gap:16px;">
                <?php
                $points = [
                    ['graduation-cap', 'Scholarship placement in Rwanda, India and Liberia', '#7e22ce', '#f3e8ff'],
                    ['users', 'Mentorship and career guidance programs', '#d97706', '#fef3c7'],
                    ['home', 'Direct family support and community uplift', '#059669', '#d1fae5'],
                    ['star', "Women & girls empowerment programs", '#dc2626', '#fee2e2'],
                ];
                foreach ($points as $pt):
                ?>
                <div style="display:flex;gap:14px;align-items:flex-start;padding:14px 16px;background:rgba(255,255,255,0.7);backdrop-filter:blur(8px);border:1px solid rgba(168,85,247,0.1);border-radius:14px;transition:all 0.25s;" class="work-point">
                    <div style="width:38px;height:38px;border-radius:10px;background:<?php echo $pt[3]; ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i data-lucide="<?php echo $pt[0]; ?>" style="width:18px;height:18px;color:<?php echo $pt[2]; ?>;"></i>
                    </div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.92rem;font-weight:500;color:#3b0764;padding-top:8px;"><?php echo htmlspecialchars($pt[1]); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top:32px;">
                <a href="/ROYALCMS/programs.php" class="btn-primary">
                    View Our Programs <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- AREAS OF FOCUS -->
<section style="background:linear-gradient(135deg,#f3e8ff,#faf5ff);padding:80px 24px;">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">Focus Areas</div>
            <h2 class="heading-lg">Where We Focus</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px;">
            <?php
            $areas = [
                ['graduation-cap', '#7e22ce', 'linear-gradient(135deg,#f3e8ff,#e9d5ff)', 'Education', 'Providing scholarships and academic support to deserving students at top institutions across Africa and Asia.'],
                ['heart', '#dc2626', 'linear-gradient(135deg,#fee2e2,#fecaca)', 'Health', 'Training future nurses, doctors, and health workers to serve their home communities with excellence.'],
                ['trending-up', '#d97706', 'linear-gradient(135deg,#fef3c7,#fde68a)', 'Leadership', 'Cultivating the next generation of African leaders, entrepreneurs, lawyers, and public servants.'],
                ['users', '#059669', 'linear-gradient(135deg,#d1fae5,#a7f3d0)', 'Community', 'Strengthening families and communities through outreach, counselling, and social uplift programs.'],
            ];
            foreach ($areas as $idx => $area):
            ?>
            <div class="card-glass" style="padding:32px;text-align:center;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
                <div style="width:64px;height:64px;border-radius:20px;background:<?php echo $area[2]; ?>;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 6px 20px rgba(0,0,0,0.06);">
                    <i data-lucide="<?php echo $area[0]; ?>" style="width:28px;height:28px;color:<?php echo $area[1]; ?>;"></i>
                </div>
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.4rem;font-weight:700;color:#3b0764;margin-bottom:12px;"><?php echo $area[3]; ?></h3>
                <p style="font-family:'Outfit',sans-serif;font-size:0.87rem;color:#6b7280;line-height:1.75;"><?php echo $area[4]; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PHOTO GALLERY STRIP -->
<section style="padding:60px 0;overflow:hidden;background:#fff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;text-align:center;margin-bottom:32px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Gallery</div>
        <h2 class="heading-lg" style="font-size:2rem;">Life at RVIF</h2>
    </div>
    <div style="display:flex;gap:16px;overflow-x:auto;padding:0 24px;scrollbar-width:none;" id="gallery-strip">
        <?php
        $galleryImgs = [
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=500&q=80',
            'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=500&q=80',
            'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=500&q=80',
            'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=500&q=80',
            'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=500&q=80',
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=500&q=80',
        ];
        foreach ($galleryImgs as $img):
        ?>
        <div style="flex-shrink:0;width:280px;height:200px;border-radius:16px;overflow:hidden;box-shadow:0 8px 25px rgba(88,28,135,0.12);">
            <img src="<?php echo $img; ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;" class="img-zoom" alt="Gallery" />
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87);padding:80px 24px;text-align:center;">
    <div style="max-width:600px;margin:0 auto;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.5rem;font-weight:700;color:#fff;margin-bottom:16px;">Be Part of Our Story</h2>
        <p style="font-family:'Outfit',sans-serif;color:rgba(233,213,255,0.8);margin-bottom:32px;line-height:1.7;">Join hands with us to create a future where no African child is left behind because of a lack of opportunity.</p>
        <div style="display:flex;flex-wrap:wrap;gap:16px;justify-content:center;">
            <a href="/ROYALCMS/donate.php" class="btn-gold"><i data-lucide="heart" style="width:18px;height:18px;"></i> Donate Today</a>
            <a href="/ROYALCMS/beneficiaries.php" class="btn-outline-white">Meet the Scholars <i data-lucide="arrow-right" style="width:18px;height:18px;"></i></a>
        </div>
    </div>
</section>

<style>
@media (max-width: 768px) { .work-grid { grid-template-columns: 1fr !important; } }
.work-point:hover { transform: translateX(4px); border-color: rgba(168,85,247,0.25) !important; background: rgba(255,255,255,0.95) !important; }
#gallery-strip::-webkit-scrollbar { display: none; }
.img-zoom:hover { transform: scale(1.08); }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
