<?php
/**
 * Team Members Page
 */
require_once __DIR__ . '/header.php';

$team = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM team_members WHERE visible = 1 ORDER BY display_order ASC");
    $stmt->execute();
    $team = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:400px;height:400px;top:-100px;right:-80px;background:radial-gradient(circle,rgba(245,158,11,0.18) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">The People</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Meet Our <span style="color:#fde68a;">Team</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:500px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">The passionate, dedicated individuals who bring RVIF's mission to life every single day.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Team</span>
    </div>
</div>

<!-- TEAM LISTING -->
<section style="padding:80px 24px;max-width:1280px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Leadership</div>
        <h2 class="heading-lg">Our Leadership Team</h2>
        <p style="font-family:'Outfit',sans-serif;color:#6b7280;max-width:480px;margin:20px auto 0;line-height:1.7;">Driven by purpose, guided by values, and united by a shared vision for Africa's future.</p>
    </div>

    <?php if (!empty($team)): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:32px;">
        <?php foreach ($team as $idx => $m): ?>
        <div class="card-glass team-card" style="padding:0;text-align:center;overflow:hidden;" data-aos="fade-up" data-aos-delay="<?php echo ($idx % 4) * 80; ?>">
            <!-- Photo Area -->
            <div style="position:relative;height:220px;background:linear-gradient(135deg,#3b0764,#581c87);overflow:hidden;">
                <?php if (!empty($m['photo'])): ?>
                <img src="<?php echo htmlspecialchars($m['photo']); ?>" alt="<?php echo htmlspecialchars($m['name']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;" class="img-zoom" />
                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.5),transparent);"></div>
                <?php else: ?>
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                    <div style="width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;">
                        <i data-lucide="user" style="width:40px;height:40px;color:rgba(255,255,255,0.6);"></i>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <!-- Info -->
            <div style="padding:24px;">
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:700;color:#3b0764;margin-bottom:6px;"><?php echo htmlspecialchars($m['name']); ?></h3>
                <div style="display:inline-block;background:linear-gradient(135deg,#f59e0b,#d97706);color:#3b0764;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.06em;padding:4px 14px;border-radius:20px;margin-bottom:14px;"><?php echo htmlspecialchars($m['role']); ?></div>
                <p style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:#6b7280;line-height:1.7;"><?php echo htmlspecialchars($m['bio']); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <!-- Placeholder team -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:32px;">
        <?php
        $placeholderTeam = [
            ['name' => 'Dr. James Kofi', 'role' => 'Founder & Executive Director', 'bio' => 'Visionary leader with over 15 years of experience in international development and youth empowerment across Africa.', 'photo' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=400&q=80'],
            ['name' => 'Sarah Amara', 'role' => 'Programs Director', 'bio' => 'Passionate educator who oversees all scholarship selection, mentorship programs, and community outreach initiatives.', 'photo' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=400&q=80'],
            ['name' => 'Emmanuel Lartey', 'role' => 'Partnerships & Fundraising', 'bio' => 'Strategic communicator and relationship builder who connects RVIF with donors, corporates, and government partners.', 'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80'],
            ['name' => 'Fatou Diallo', 'role' => 'Finance & Operations', 'bio' => 'Meticulous financial steward ensuring every dollar donated reaches scholars and programs with maximum impact.', 'photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&q=80'],
        ];
        foreach ($placeholderTeam as $idx => $m):
        ?>
        <div class="card-glass team-card" style="padding:0;text-align:center;overflow:hidden;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
            <div style="position:relative;height:220px;overflow:hidden;">
                <img src="<?php echo $m['photo']; ?>" alt="<?php echo $m['name']; ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;" class="img-zoom" />
                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.5),transparent);"></div>
            </div>
            <div style="padding:24px;">
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:700;color:#3b0764;margin-bottom:6px;"><?php echo $m['name']; ?></h3>
                <div style="display:inline-block;background:linear-gradient(135deg,#f59e0b,#d97706);color:#3b0764;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.06em;padding:4px 14px;border-radius:20px;margin-bottom:14px;"><?php echo $m['role']; ?></div>
                <p style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:#6b7280;line-height:1.7;"><?php echo $m['bio']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<!-- CORE VALUES -->
<section style="background:linear-gradient(135deg,#f3e8ff,#faf5ff);padding:60px 24px;">
    <div style="max-width:900px;margin:0 auto;text-align:center;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Culture</div>
        <h2 class="heading-lg" style="margin-bottom:16px;">What Drives Us</h2>
        <p style="font-family:'Outfit',sans-serif;color:#6b7280;max-width:520px;margin:0 auto 40px;line-height:1.7;">Our team is united by a set of core values that guide every decision, every interaction, and every program we build.</p>
        <div style="display:flex;flex-wrap:wrap;gap:14px;justify-content:center;">
            <?php
            $values = [
                ['🎯', 'Excellence', '#7e22ce'],
                ['❤️', 'Compassion', '#dc2626'],
                ['✨', 'Integrity', '#d97706'],
                ['🤝', 'Collaboration', '#059669'],
                ['🌍', 'Pan-Africanism', '#0891b2'],
                ['🌱', 'Sustainability', '#65a30d'],
            ];
            foreach ($values as $v):
            ?>
            <div style="display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,0.8);backdrop-filter:blur(12px);border:1.5px solid rgba(168,85,247,0.15);border-radius:50px;padding:10px 20px;font-family:'Outfit',sans-serif;font-size:0.88rem;font-weight:600;color:<?php echo $v[2]; ?>;transition:all 0.25s;" class="value-chip">
                <span><?php echo $v[0]; ?></span><?php echo $v[1]; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- JOIN US CTA -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87);padding:80px 24px;text-align:center;">
    <div style="max-width:600px;margin:0 auto;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.5rem;font-weight:700;color:#fff;margin-bottom:16px;">Join Our Team</h2>
        <p style="font-family:'Outfit',sans-serif;color:rgba(233,213,255,0.8);margin-bottom:32px;line-height:1.7;">We're always looking for passionate individuals to join our mission as volunteers, interns, or staff. Be part of something meaningful.</p>
        <a href="/ROYALCMS/contact.php" class="btn-gold"><i data-lucide="mail" style="width:18px;height:18px;"></i> Get in Touch</a>
    </div>
</section>

<style>
.team-card:hover .img-zoom { transform: scale(1.08); }
.value-chip:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); border-color: rgba(168,85,247,0.35) !important; background: rgba(255,255,255,0.95) !important; }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
