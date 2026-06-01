<?php
/**
 * About RVIF Page
 */
require_once __DIR__ . '/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:500px;height:500px;top:-150px;right:-150px;background:radial-gradient(circle,rgba(245,158,11,0.2) 0%,transparent 70%);"></div>
    <div class="page-hero-orb" style="width:350px;height:350px;bottom:-100px;left:-80px;background:radial-gradient(circle,rgba(168,85,247,0.2) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">
            <span style="background:rgba(245,158,11,0.3);width:28px;height:2px;display:inline-block;border-radius:2px;"></span>
            Our Story
        </div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">About <span style="color:#fde68a;">RVIF</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:560px;margin:0 auto;line-height:1.7;" data-aos="fade-up" data-aos-delay="100">Royal Village International Foundation — empowering African youth through education since 2018.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">About Us</span>
    </div>
</div>

<!-- ABOUT TEXT SECTION -->
<section style="padding:80px 24px;max-width:1100px;margin:0 auto;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start;" class="about-two-col">
        <div data-aos="fade-right">
            <div class="section-label">Our Foundation</div>
            <h2 class="heading-lg" style="margin-bottom:20px;"><?php echo htmlspecialchars($settings['aboutTitle']); ?></h2>
            <div class="gold-divider"></div>
            <div style="font-family:'Outfit',sans-serif;color:#4b5563;line-height:1.85;font-size:1rem;white-space:pre-line;margin-top:20px;">
                <?php echo htmlspecialchars($settings['aboutText']); ?>
            </div>
        </div>
        <div data-aos="fade-left" style="position:sticky;top:100px;">
            <div style="border-radius:24px;overflow:hidden;box-shadow:0 20px 60px rgba(88,28,135,0.2);position:relative;">
                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&q=80" alt="RVIF in action" style="width:100%;height:360px;object-fit:cover;display:block;" />
                <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top,rgba(59,7,100,0.9),transparent);padding:28px;">
                    <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.2rem;font-weight:600;color:#fde68a;font-style:italic;">"Transforming Lives, One Scholar at a Time"</div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px;">
                <div style="background:linear-gradient(135deg,#f3e8ff,#ede9fe);border-radius:16px;padding:20px;text-align:center;">
                    <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2rem;font-weight:700;color:#3b0764;" data-counter="<?php echo $settings['stats']['scholars'] ?? 50; ?>" data-suffix="+">0</div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#7e22ce;margin-top:4px;">Scholars Sponsored</div>
                </div>
                <div style="background:linear-gradient(135deg,#fefce8,#fef3c7);border-radius:16px;padding:20px;text-align:center;">
                    <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2rem;font-weight:700;color:#92400e;" data-counter="<?php echo $settings['stats']['years'] ?? 6; ?>" data-suffix="+">0</div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#d97706;margin-top:4px;">Years of Service</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOUNDER SECTION -->
<?php
// Get founder information from database
try {
    // First check if the table exists
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'founder_info'");
    $stmt->execute();
    $tableExists = $stmt->fetch();
    
    if (!$tableExists) {
        // Create the table if it doesn't exist
        $createTable = "
        CREATE TABLE `founder_info` (
          `id` varchar(50) NOT NULL,
          `name` varchar(255) NOT NULL,
          `title` varchar(255) DEFAULT NULL,
          `profession` varchar(255) DEFAULT NULL,
          `photo` varchar(1024) DEFAULT NULL,
          `short_bio` text DEFAULT NULL,
          `full_story` text DEFAULT NULL,
          `quote` text DEFAULT NULL,
          `achievements` text DEFAULT NULL,
          `visible` tinyint(1) NOT NULL DEFAULT 1,
          `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($createTable);
        
        // Insert default founder data
        $stmt = $pdo->prepare("
            INSERT INTO founder_info (id, name, title, profession, photo, short_bio, full_story, quote, achievements, visible)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            'founder-1',
            'Queen Georgia T. Nuahn',
            'Founder & Visionary',
            'Registered Nurse, USA',
            '/ROYALCMS/uploads/founder.jpg',
            'A registered nurse in America who left Liberia at age 8 and founded RVIF to give back to African youth.',
            "Our founder's story is one of resilience, determination, and an unwavering commitment to giving back. At just 8 years old, she left her small village in Liberia, embarking on a journey that would eventually lead her to become a registered nurse in America.\n\nGrowing up in rural Liberia, she witnessed firsthand the challenges that young people face when access to quality education and healthcare is limited. Despite the obstacles, her family's sacrifice and her own determination opened doors to opportunities that seemed impossible.\n\nAfter years of hard work and dedication, she achieved her dream of becoming a registered nurse in the United States. But success didn't make her forget her roots. Instead, it fueled her passion to create pathways for other young Africans to pursue their dreams.\n\nIn 2018, she founded the Royal Village International Foundation with a simple but powerful mission: to ensure that no child's potential is limited by their circumstances. Today, she continues to serve as both a healthcare professional and a champion for African youth education.",
            'Every child deserves the chance I was given. Through RVIF, we\'re not just changing individual lives — we\'re building the future leaders of Africa.',
            "Registered Nurse in the United States\nFounder of Royal Village International Foundation (2018)\nChampion for African Youth Education\nAdvocate for Healthcare Access in Rural Communities",
            1
        ]);
    }
    
    $stmt = $pdo->prepare("SELECT * FROM founder_info WHERE visible = 1 ORDER BY updated_at DESC LIMIT 1");
    $stmt->execute();
    $founder = $stmt->fetch();
} catch (Exception $e) {
    $founder = null;
    // For debugging - remove this in production
    echo "<!-- Debug: " . $e->getMessage() . " -->";
}

if ($founder):
?>
<section style="padding:80px 24px;background:#fff;">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;" class="founder-grid">
            <div data-aos="fade-right">
                <div style="border-radius:24px;overflow:hidden;box-shadow:0 20px 60px rgba(88,28,135,0.2);position:relative;">
                    <img src="<?php echo htmlspecialchars($founder['photo']); ?>" alt="<?php echo htmlspecialchars($founder['name']); ?>" style="width:100%;height:500px;object-fit:cover;display:block;" />
                    <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top,rgba(59,7,100,0.9),transparent);padding:28px;">
                        <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:600;color:#fde68a;"><?php echo htmlspecialchars($founder['title']); ?></div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.9rem;color:rgba(233,213,255,0.8);margin-top:4px;"><?php echo htmlspecialchars($founder['profession']); ?></div>
                    </div>
                </div>
            </div>
            <div data-aos="fade-left">
                <div class="section-label">Meet Our Founder</div>
                <h2 class="heading-lg" style="margin-bottom:20px;"><?php echo htmlspecialchars($founder['name']); ?></h2>
                <div class="gold-divider"></div>
                <div style="font-family:'Outfit',sans-serif;color:#4b5563;line-height:1.85;font-size:1rem;margin-top:20px;">
                    <?php if ($founder['full_story']): ?>
                        <?php 
                        $paragraphs = explode("\n\n", $founder['full_story']);
                        foreach ($paragraphs as $paragraph): 
                            if (trim($paragraph)):
                        ?>
                        <p style="margin-bottom:20px;"><?php echo nl2br(htmlspecialchars(trim($paragraph))); ?></p>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    <?php endif; ?>
                    
                    <?php if ($founder['quote']): ?>
                    <p style="color:#7e22ce;font-style:italic;">"<?php echo htmlspecialchars($founder['quote']); ?>"</p>
                    <?php endif; ?>
                </div>
                
                <?php if ($founder['achievements']): ?>
                <div style="margin-top:32px;padding:24px;background:linear-gradient(135deg,#f3e8ff,#ede9fe);border-radius:16px;border-left:4px solid #7e22ce;">
                    <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.1rem;font-weight:600;color:#3b0764;margin-bottom:8px;">Key Achievements</div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.9rem;color:#6b7280;line-height:1.7;">
                        <?php 
                        $achievements = explode("\n", $founder['achievements']);
                        foreach ($achievements as $achievement): 
                            if (trim($achievement)):
                        ?>
                        <div style="margin-bottom:4px;">• <?php echo htmlspecialchars(trim($achievement)); ?></div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- MISSION, VISION, VALUES -->
<section style="background:linear-gradient(135deg,#f3e8ff,#faf5ff,#ede9fe);padding:80px 24px;">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">Our Core</div>
            <h2 class="heading-lg">Mission, Vision & Values</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:28px;">
            <?php
            $mvv = [
                [
                    'icon' => 'target',
                    'color' => '#f59e0b',
                    'bg' => 'linear-gradient(135deg,#fef3c7,#fde68a)',
                    'title' => 'Our Mission',
                    'text' => 'To empower African youth through quality education, vocational training, and community programs that create lasting positive change.',
                ],
                [
                    'icon' => 'eye',
                    'color' => '#7e22ce',
                    'bg' => 'linear-gradient(135deg,#f3e8ff,#ede9fe)',
                    'title' => 'Our Vision',
                    'text' => 'A continent where every child has equal access to quality education and the opportunity to reach their full God-given potential.',
                ],
                [
                    'icon' => 'heart',
                    'color' => '#059669',
                    'bg' => 'linear-gradient(135deg,#d1fae5,#a7f3d0)',
                    'title' => 'Our Values',
                    'text' => 'We are guided by integrity, dignity, excellence, and compassion — treating every scholar and community with the utmost respect.',
                ],
            ];
            foreach ($mvv as $idx => $item):
            ?>
            <div class="card-glass" style="padding:36px;text-align:center;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 100; ?>">
                <div style="width:64px;height:64px;border-radius:18px;background:<?php echo $item['bg']; ?>;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 6px 20px rgba(0,0,0,0.08);">
                    <i data-lucide="<?php echo $item['icon']; ?>" style="width:28px;height:28px;color:<?php echo $item['color']; ?>;"></i>
                </div>
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.5rem;font-weight:700;color:#3b0764;margin-bottom:14px;"><?php echo htmlspecialchars($item['title']); ?></h3>
                <p style="font-family:'Outfit',sans-serif;font-size:0.9rem;color:#6b7280;line-height:1.75;"><?php echo htmlspecialchars($item['text']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TIMELINE SECTION -->
<section style="padding:80px 24px;max-width:800px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Our Journey</div>
        <h2 class="heading-lg">Key Milestones</h2>
    </div>
    <?php
    $milestones = [
        ['year' => '2018', 'title' => 'Foundation Established', 'desc' => 'RVIF was founded with a mission to serve African youth through education.'],
        ['year' => '2019', 'title' => 'First Scholarship Cohort', 'desc' => 'Awarded our inaugural batch of 10 scholarships to deserving students.'],
        ['year' => '2021', 'title' => 'Expanded to 4 Countries', 'desc' => 'Grew our reach across Liberia, Ghana, Nigeria, and Sierra Leone.'],
        ['year' => '2023', 'title' => '50+ Scholars Supported', 'desc' => 'Crossed the milestone of 50 scholars actively supported through our programs.'],
        ['year' => '2024', 'title' => 'Vocational Training Launched', 'desc' => 'Introduced skill-building programs for youth who are not in formal education.'],
    ];
    foreach ($milestones as $idx => $m):
    ?>
    <div style="display:flex;gap:24px;margin-bottom:36px;align-items:flex-start;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
        <div style="flex-shrink:0;text-align:right;width:60px;">
            <div style="font-family:'Outfit',sans-serif;font-size:0.8rem;font-weight:700;color:#7e22ce;padding-top:6px;"><?php echo $m['year']; ?></div>
        </div>
        <div style="position:relative;flex-shrink:0;width:20px;">
            <div style="width:20px;height:20px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#d97706);border:3px solid #fde68a;position:relative;z-index:1;box-shadow:0 0 0 5px rgba(245,158,11,0.15);"></div>
            <?php if ($idx < count($milestones) - 1): ?>
            <div style="position:absolute;top:20px;left:50%;transform:translateX(-50%);width:2px;height:calc(100% + 36px);background:linear-gradient(to bottom,#f59e0b,rgba(245,158,11,0.15));"></div>
            <?php endif; ?>
        </div>
        <div style="flex:1;padding-bottom:12px;">
            <h4 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.2rem;font-weight:700;color:#3b0764;margin-bottom:6px;"><?php echo htmlspecialchars($m['title']); ?></h4>
            <p style="font-family:'Outfit',sans-serif;font-size:0.88rem;color:#6b7280;line-height:1.65;"><?php echo htmlspecialchars($m['desc']); ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87);padding:80px 24px;text-align:center;">
    <div style="max-width:600px;margin:0 auto;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.5rem;font-weight:700;color:#fff;margin-bottom:16px;">Join Our Mission</h2>
        <p style="font-family:'Outfit',sans-serif;font-size:1rem;color:rgba(233,213,255,0.8);margin-bottom:32px;line-height:1.7;">Whether you donate, volunteer, or partner with us — every contribution makes a real difference in a young person's life.</p>
        <div style="display:flex;flex-wrap:wrap;gap:16px;justify-content:center;">
            <a href="/ROYALCMS/donate.php" class="btn-gold"><i data-lucide="heart" style="width:18px;height:18px;"></i> Donate Now</a>
            <a href="/ROYALCMS/contact.php" class="btn-outline-white">Partner With Us <i data-lucide="arrow-right" style="width:18px;height:18px;"></i></a>
        </div>
    </div>
</section>

<style>
@media (max-width: 768px) {
    .about-two-col { grid-template-columns: 1fr !important; }
    .about-two-col > div:last-child { position: static !important; }
}
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
