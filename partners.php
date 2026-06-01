<?php
/**
 * Partners Page
 */
require_once __DIR__ . '/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:450px;height:450px;top:-120px;left:-100px;background:radial-gradient(circle,rgba(168,85,247,0.2) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">Together We Thrive</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Our <span style="color:#fde68a;">Partners</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:520px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">None of this work is possible alone. Together with our partners, we multiply our impact across Africa and beyond.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Partners</span>
    </div>
</div>

<!-- PARTNER GRID -->
<section style="padding:80px 24px;max-width:1100px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Institutions & Organizations</div>
        <h2 class="heading-lg">Who We Work With</h2>
        <p style="font-family:'Outfit',sans-serif;color:#6b7280;max-width:480px;margin:16px auto 0;line-height:1.7;">Our partners are leading institutions, governments, and organizations committed to education and youth development.</p>
    </div>
    <?php
    $partners = [];
    try {
        $stmt = $pdo->prepare("SELECT * FROM partners ORDER BY display_order ASC");
        $stmt->execute();
        $partners = $stmt->fetchAll();
    } catch (Exception $e) {}
    ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:24px;">
        <?php foreach ($partners as $idx => $p): ?>
        <div class="card-glass partner-card" style="padding:28px;text-align:center;" data-aos="zoom-in" data-aos-delay="<?php echo ($idx % 4) * 70; ?>">
            <div style="width:60px;height:60px;border-radius:16px;background:<?php echo $p['color']; ?>1a;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;border:2px solid <?php echo $p['color']; ?>22;transition:all 0.3s;" class="partner-icon">
                <i data-lucide="<?php echo htmlspecialchars($p['icon']); ?>" style="width:26px;height:26px;color:<?php echo $p['color']; ?>;"></i>
            </div>
            <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.1rem;font-weight:700;color:#3b0764;margin-bottom:6px;line-height:1.3;"><?php echo htmlspecialchars($p['name']); ?></h3>
            <div style="display:flex;gap:6px;justify-content:center;flex-wrap:wrap;">
                <span style="background:#f3e8ff;color:#7e22ce;font-family:'Outfit',sans-serif;font-size:0.68rem;font-weight:600;padding:3px 10px;border-radius:20px;"><?php echo htmlspecialchars($p['country']); ?></span>
                <span style="background:#fef3c7;color:#92400e;font-family:'Outfit',sans-serif;font-size:0.68rem;font-weight:600;padding:3px 10px;border-radius:20px;"><?php echo htmlspecialchars($p['category']); ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- WHY PARTNER -->
<section style="background:linear-gradient(135deg,#f3e8ff,#faf5ff);padding:80px 24px;">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;" class="partner-two-col">
            <div data-aos="fade-right">
                <div class="section-label">Partnership Benefits</div>
                <h2 class="heading-lg" style="margin-bottom:20px;">Why Partner With Us?</h2>
                <div class="gold-divider" style="margin-bottom:24px;"></div>
                <p style="font-family:'Outfit',sans-serif;color:#4b5563;line-height:1.85;margin-bottom:28px;">Partnering with RVIF is more than a corporate social responsibility checkbox — it's a genuine investment in Africa's human capital and future prosperity. Here's what makes our partnerships unique:</p>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <?php
                    $benefits = [
                        ['check-circle', '#059669', 'Direct Impact — see exactly where your support goes'],
                        ['trending-up', '#7e22ce', 'Measurable outcomes with transparent reporting'],
                        ['globe', '#d97706', 'International reach across Africa and Asia'],
                        ['users', '#0891b2', 'Co-branding and visibility to a growing global community'],
                        ['heart', '#dc2626', 'Join a network of change-makers and thought leaders'],
                    ];
                    foreach ($benefits as $b):
                    ?>
                    <div style="display:flex;gap:12px;align-items:center;">
                        <div style="width:34px;height:34px;border-radius:10px;background:<?php echo $b[1]; ?>1a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i data-lucide="<?php echo $b[0]; ?>" style="width:16px;height:16px;color:<?php echo $b[1]; ?>;"></i>
                        </div>
                        <span style="font-family:'Outfit',sans-serif;font-size:0.9rem;color:#4b5563;"><?php echo $b[2]; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div data-aos="fade-left">
                <div style="background:linear-gradient(135deg,#3b0764,#581c87);border-radius:24px;padding:40px;color:#fff;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;background:radial-gradient(circle,rgba(245,158,11,0.15) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>
                    <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.6rem;font-weight:700;margin-bottom:16px;position:relative;">Become a Partner Today</div>
                    <p style="font-family:'Outfit',sans-serif;font-size:0.9rem;color:rgba(233,213,255,0.8);line-height:1.7;margin-bottom:28px;position:relative;">Whether you're a university, corporation, faith organization, or individual philanthropist — we have a partnership model that works for you.</p>
                    <div style="display:flex;flex-direction:column;gap:12px;position:relative;">
                        <?php
                        $tiers = [
                            ['🌱', 'Community Partner', 'For NGOs, churches, and community groups'],
                            ['🌟', 'Corporate Partner', 'For businesses seeking CSR and visibility'],
                            ['👑', 'Strategic Partner', 'For universities and international organizations'],
                        ];
                        foreach ($tiers as $tier):
                        ?>
                        <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:14px 16px;">
                            <div style="font-family:'Outfit',sans-serif;font-weight:700;font-size:0.9rem;margin-bottom:4px;"><?php echo $tier[0]; ?> <?php echo $tier[1]; ?></div>
                            <div style="font-family:'Outfit',sans-serif;font-size:0.78rem;color:rgba(233,213,255,0.65);"><?php echo $tier[2]; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="/ROYALCMS/contact.php" class="btn-gold" style="margin-top:24px;display:inline-flex;width:100%;justify-content:center;">
                        <i data-lucide="mail" style="width:18px;height:18px;"></i> Reach Out
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87);padding:80px 24px;text-align:center;">
    <div style="max-width:600px;margin:0 auto;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.5rem;font-weight:700;color:#fff;margin-bottom:16px;">Partner With Purpose</h2>
        <p style="font-family:'Outfit',sans-serif;color:rgba(233,213,255,0.8);margin-bottom:32px;line-height:1.7;">Contact us to explore a partnership that aligns with your organization's values and impact goals.</p>
        <a href="/ROYALCMS/contact.php" class="btn-gold"><i data-lucide="handshake" style="width:18px;height:18px;"></i> Start a Conversation</a>
    </div>
</section>

<style>
@media (max-width: 768px) { .partner-two-col { grid-template-columns: 1fr !important; } }
.partner-card:hover .partner-icon { transform: scale(1.1); }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
