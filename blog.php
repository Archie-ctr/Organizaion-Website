<?php
/**
 * Blog Page
 */
require_once __DIR__ . '/header.php';

$posts = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE published = 1 ORDER BY created_at DESC");
    $stmt->execute();
    $posts = $stmt->fetchAll();
    
    // Fetch gallery images for each post
    foreach ($posts as &$post) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM blog_gallery WHERE blog_post_id = ? ORDER BY display_order ASC, created_at ASC");
            $stmt->execute([$post['id']]);
            $post['gallery'] = $stmt->fetchAll();
        } catch (Exception $e) {
            $post['gallery'] = [];
        }
    }
} catch (Exception $e) {}
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:450px;height:450px;bottom:-100px;right:-100px;background:radial-gradient(circle,rgba(245,158,11,0.15) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">Latest Updates</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Stories & <span style="color:#fde68a;">Updates</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:520px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">News, reflections, and dispatches from our scholars, team, and community across Africa.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Blog</span>
    </div>
</div>

<!-- BLOG LISTING -->
<section style="padding:80px 24px;max-width:1280px;margin:0 auto;">

    <?php if (!empty($posts)): ?>

    <!-- Featured first post -->
    <?php $featured = $posts[0]; ?>
    <div class="card-glass" style="margin-bottom:48px;overflow:hidden;display:grid;grid-template-columns:1.2fr 1fr;" class="blog-featured" data-aos="fade-up">
        <div style="position:relative;height:360px;overflow:hidden;">
            <img src="<?php echo htmlspecialchars($featured['image'] ?? ''); ?>" alt="<?php echo htmlspecialchars($featured['title']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" />
            <div style="position:absolute;inset:0;background:linear-gradient(to right,transparent,transparent);"></div>
        </div>
        <div style="padding:40px;display:flex;flex-direction:column;justify-content:center;">
            <div style="display:inline-block;background:linear-gradient(135deg,#f59e0b,#d97706);color:#3b0764;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.08em;padding:4px 14px;border-radius:20px;margin-bottom:16px;">Featured Story</div>
            <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.8rem;font-weight:700;color:#3b0764;line-height:1.3;margin-bottom:14px;"><?php echo htmlspecialchars($featured['title']); ?></h2>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                <i data-lucide="pen-tool" style="width:14px;height:14px;color:#f59e0b;"></i>
                <span style="font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">by <?php echo htmlspecialchars($featured['author']); ?></span>
                <span style="color:#e9d5ff;">&bull;</span>
                <span style="font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;"><?php echo date('M j, Y', strtotime($featured['created_at'])); ?></span>
            </div>
            <p style="font-family:'Outfit',sans-serif;font-size:0.92rem;color:#6b7280;line-height:1.75;margin-bottom:16px;"><?php echo htmlspecialchars($featured['excerpt']); ?></p>
            
            <!-- Featured Post Gallery Preview -->
            <?php if (!empty($featured['gallery']) && count($featured['gallery']) > 0): ?>
            <div style="margin-bottom:20px;">
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:8px;">
                    <i data-lucide="images" style="width:14px;height:14px;color:#f59e0b;"></i>
                    <span style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#9ca3af;font-weight:600;"><?php echo count($featured['gallery']); ?> Photos</span>
                </div>
                <div style="display:flex;gap:6px;overflow:hidden;">
                    <?php foreach (array_slice($featured['gallery'], 0, 4) as $idx => $img): ?>
                    <div style="width:60px;height:40px;border-radius:6px;overflow:hidden;flex-shrink:0;cursor:pointer;" onclick="openGallery('featured', <?php echo $idx; ?>)">
                        <img src="<?php echo htmlspecialchars($img['image_url']); ?>" alt="<?php echo htmlspecialchars($img['caption']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;" class="gallery-thumb" />
                    </div>
                    <?php endforeach; ?>
                    <?php if (count($featured['gallery']) > 4): ?>
                    <div style="width:60px;height:40px;border-radius:6px;background:rgba(126,34,206,0.1);display:flex;align-items:center;justify-content:center;cursor:pointer;" onclick="openGallery('featured', 4)">
                        <span style="font-family:'Outfit',sans-serif;font-size:0.7rem;color:#7e22ce;font-weight:700;">+<?php echo count($featured['gallery']) - 4; ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <a href="#" style="display:inline-flex;align-items:center;gap:8px;font-family:'Outfit',sans-serif;font-size:0.88rem;font-weight:600;color:#7e22ce;text-decoration:none;transition:gap 0.2s;" class="read-more">
                Read Full Story <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
            </a>
        </div>
    </div>

    <!-- Rest of posts -->
    <?php if (count($posts) > 1): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:28px;">
        <?php foreach (array_slice($posts, 1) as $idx => $post): ?>
        <article class="card-glass" style="overflow:hidden;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
            <div style="height:200px;overflow:hidden;position:relative;">
                <img src="<?php echo htmlspecialchars($post['image'] ?? ''); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" />
                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.6) 0%,transparent 55%);"></div>
            </div>
            <div style="padding:24px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <i data-lucide="user" style="width:13px;height:13px;color:#f59e0b;"></i>
                    <span style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#9ca3af;"><?php echo htmlspecialchars($post['author']); ?></span>
                    <span style="color:#e9d5ff;">&bull;</span>
                    <span style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#9ca3af;"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                </div>
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:700;color:#3b0764;margin-bottom:10px;line-height:1.35;"><?php echo htmlspecialchars($post['title']); ?></h3>
                <p style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:#6b7280;line-height:1.7;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                
                <!-- Gallery Preview for Regular Posts -->
                <?php if (!empty($post['gallery']) && count($post['gallery']) > 0): ?>
                <div style="margin:12px 0;">
                    <div style="display:flex;align-items:center;gap:4px;margin-bottom:6px;">
                        <i data-lucide="images" style="width:12px;height:12px;color:#f59e0b;"></i>
                        <span style="font-family:'Outfit',sans-serif;font-size:0.7rem;color:#9ca3af;font-weight:600;"><?php echo count($post['gallery']); ?> Photos</span>
                    </div>
                    <div style="display:flex;gap:4px;overflow:hidden;">
                        <?php foreach (array_slice($post['gallery'], 0, 3) as $idx => $img): ?>
                        <div style="width:45px;height:30px;border-radius:4px;overflow:hidden;flex-shrink:0;cursor:pointer;" onclick="openGallery('post-<?php echo $post['id']; ?>', <?php echo $idx; ?>)">
                            <img src="<?php echo htmlspecialchars($img['image_url']); ?>" alt="<?php echo htmlspecialchars($img['caption']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;" class="gallery-thumb" />
                        </div>
                        <?php endforeach; ?>
                        <?php if (count($post['gallery']) > 3): ?>
                        <div style="width:45px;height:30px;border-radius:4px;background:rgba(126,34,206,0.1);display:flex;align-items:center;justify-content:center;cursor:pointer;" onclick="openGallery('post-<?php echo $post['id']; ?>', 3)">
                            <span style="font-family:'Outfit',sans-serif;font-size:0.65rem;color:#7e22ce;font-weight:700;">+<?php echo count($post['gallery']) - 3; ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <a href="#" style="display:inline-flex;align-items:center;gap:6px;margin-top:16px;font-family:'Outfit',sans-serif;font-size:0.82rem;font-weight:600;color:#7e22ce;text-decoration:none;" class="read-more">
                    Read More <i data-lucide="arrow-right" style="width:14px;height:14px;"></i>
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>

    <!-- Empty State with placeholder posts -->
    <div style="margin-bottom:48px;" data-aos="fade-up">
        <div style="background:linear-gradient(135deg,#faf5ff,#f3e8ff);border:1px solid rgba(168,85,247,0.15);border-radius:20px;padding:24px;display:flex;gap:12px;align-items:center;margin-bottom:28px;">
            <i data-lucide="info" style="width:18px;height:18px;color:#7e22ce;flex-shrink:0;"></i>
            <span style="font-family:'Outfit',sans-serif;font-size:0.88rem;color:#7e22ce;">No published posts yet. Sample content below shows how it will look.</span>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:28px;">
        <?php
        $samplePosts = [
            ['title' => 'A Scholarship that Changed Everything', 'excerpt' => 'Amara never thought she would go to university. Growing up in a small village with limited resources, her dream of becoming a doctor seemed impossible — until RVIF intervened.', 'author' => 'RVIF Team', 'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80', 'date' => '2024-03-15'],
            ['title' => 'Building Schools in Rural Liberia', 'excerpt' => 'Our community outreach program has completed construction of a new classroom block in Bong County, Liberia. Over 200 students will benefit from this facility.', 'author' => 'Programs Team', 'img' => 'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=600&q=80', 'date' => '2024-02-20'],
            ['title' => 'RVIF at the Pan-African Youth Summit', 'excerpt' => 'Our Executive Director represented RVIF at the 2024 Pan-African Youth Summit in Accra, Ghana, where youth education and empowerment took center stage.', 'author' => 'Dr. James Kofi', 'img' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600&q=80', 'date' => '2024-01-10'],
        ];
        foreach ($samplePosts as $idx => $sp):
        ?>
        <article class="card-glass" style="overflow:hidden;opacity:0.8;" data-aos="fade-up" data-aos-delay="<?php echo $idx * 80; ?>">
            <div style="height:200px;overflow:hidden;position:relative;">
                <img src="<?php echo $sp['img']; ?>" alt="<?php echo $sp['title']; ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="img-zoom" />
                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.6) 0%,transparent 55%);"></div>
                <div style="position:absolute;top:12px;right:12px;background:rgba(245,158,11,0.9);color:#3b0764;font-family:'Outfit',sans-serif;font-size:0.65rem;font-weight:700;padding:3px 10px;border-radius:20px;">Sample</div>
            </div>
            <div style="padding:24px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <i data-lucide="user" style="width:13px;height:13px;color:#f59e0b;"></i>
                    <span style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#9ca3af;"><?php echo $sp['author']; ?></span>
                    <span style="color:#e9d5ff;">&bull;</span>
                    <span style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#9ca3af;"><?php echo date('M j, Y', strtotime($sp['date'])); ?></span>
                </div>
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:700;color:#3b0764;margin-bottom:10px;line-height:1.35;"><?php echo $sp['title']; ?></h3>
                <p style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:#6b7280;line-height:1.7;"><?php echo $sp['excerpt']; ?></p>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<!-- GALLERY MODAL -->
<div id="galleryModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.9);z-index:1000;padding:20px;">
    <div style="position:relative;width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
        <!-- Close Button -->
        <button onclick="closeGallery()" style="position:absolute;top:20px;right:20px;background:rgba(255,255,255,0.2);border:none;color:white;width:40px;height:40px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:20px;z-index:1001;">&times;</button>
        
        <!-- Navigation Buttons -->
        <button id="prevBtn" onclick="prevImage()" style="position:absolute;left:20px;background:rgba(255,255,255,0.2);border:none;color:white;width:40px;height:40px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;z-index:1001;">‹</button>
        <button id="nextBtn" onclick="nextImage()" style="position:absolute;right:80px;background:rgba(255,255,255,0.2);border:none;color:white;width:40px;height:40px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;z-index:1001;">›</button>
        
        <!-- Image Container -->
        <div style="max-width:90%;max-height:90%;display:flex;flex-direction:column;align-items:center;">
            <img id="galleryImage" src="" alt="" style="max-width:100%;max-height:80vh;object-fit:contain;border-radius:8px;" />
            <div id="galleryCaption" style="color:white;font-family:'Outfit',sans-serif;font-size:0.9rem;margin-top:16px;text-align:center;max-width:600px;"></div>
            <div id="galleryCounter" style="color:rgba(255,255,255,0.7);font-family:'Outfit',sans-serif;font-size:0.8rem;margin-top:8px;"></div>
        </div>
    </div>
</div>

<!-- NEWSLETTER CTA -->
<section style="background:linear-gradient(135deg,#f3e8ff,#faf5ff);padding:60px 24px;">
    <div style="max-width:600px;margin:0 auto;text-align:center;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Stay Updated</div>
        <h2 class="heading-lg" style="font-size:2rem;margin-bottom:14px;">Never Miss a Story</h2>
        <p style="font-family:'Outfit',sans-serif;color:#6b7280;margin-bottom:28px;">Get our latest blog posts, impact reports, and scholar stories delivered directly to you.</p>
        <a href="/ROYALCMS/contact.php" class="btn-primary">
            <i data-lucide="bell" style="width:18px;height:18px;"></i> Subscribe for Updates
        </a>
    </div>
</section>

<style>
.img-zoom:hover { transform: scale(1.08); }
.read-more:hover { gap: 14px !important; color: #d97706 !important; }
.blog-featured { display: grid; grid-template-columns: 1.2fr 1fr; }
.gallery-thumb:hover { transform: scale(1.1); }
@media (max-width: 768px) {
    .blog-featured { grid-template-columns: 1fr !important; }
}
</style>

<script>
// Gallery functionality
let currentGallery = [];
let currentIndex = 0;
let currentPostId = '';

// Store gallery data for each post
const galleryData = {
    <?php if (!empty($posts)): ?>
    <?php foreach ($posts as $post): ?>
    <?php if (!empty($post['gallery'])): ?>
    '<?php echo $post['id'] === $posts[0]['id'] ? 'featured' : 'post-' . $post['id']; ?>': <?php echo json_encode($post['gallery']); ?>,
    <?php endif; ?>
    <?php endforeach; ?>
    <?php endif; ?>
};

function openGallery(postId, startIndex = 0) {
    if (!galleryData[postId] || galleryData[postId].length === 0) return;
    
    currentPostId = postId;
    currentGallery = galleryData[postId];
    currentIndex = startIndex;
    
    updateGalleryDisplay();
    document.getElementById('galleryModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeGallery() {
    document.getElementById('galleryModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function nextImage() {
    if (currentIndex < currentGallery.length - 1) {
        currentIndex++;
        updateGalleryDisplay();
    }
}

function prevImage() {
    if (currentIndex > 0) {
        currentIndex--;
        updateGalleryDisplay();
    }
}

function updateGalleryDisplay() {
    const image = document.getElementById('galleryImage');
    const caption = document.getElementById('galleryCaption');
    const counter = document.getElementById('galleryCounter');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    if (currentGallery[currentIndex]) {
        image.src = currentGallery[currentIndex].image_url;
        image.alt = currentGallery[currentIndex].caption || '';
        caption.textContent = currentGallery[currentIndex].caption || '';
        counter.textContent = `${currentIndex + 1} of ${currentGallery.length}`;
        
        // Update navigation button visibility
        prevBtn.style.opacity = currentIndex > 0 ? '1' : '0.3';
        nextBtn.style.opacity = currentIndex < currentGallery.length - 1 ? '1' : '0.3';
        prevBtn.style.cursor = currentIndex > 0 ? 'pointer' : 'not-allowed';
        nextBtn.style.cursor = currentIndex < currentGallery.length - 1 ? 'pointer' : 'not-allowed';
    }
}

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (document.getElementById('galleryModal').style.display === 'block') {
        if (e.key === 'Escape') {
            closeGallery();
        } else if (e.key === 'ArrowLeft') {
            prevImage();
        } else if (e.key === 'ArrowRight') {
            nextImage();
        }
    }
});

// Close modal when clicking outside the image
document.getElementById('galleryModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeGallery();
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
