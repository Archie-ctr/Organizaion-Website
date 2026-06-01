<?php
/**
 * Our Scholars / Beneficiaries Page
 */
require_once __DIR__ . '/header.php';

// Fetch all visible beneficiaries
$scholars = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM beneficiaries WHERE visible = 1 ORDER BY display_order ASC");
    $stmt->execute();
    $scholars = $stmt->fetchAll();
} catch (Exception $e) {
    // Fail silently
}

// Get unique non-empty programs for filter buttons
$programs = [];
foreach ($scholars as $s) {
    if (!empty($s['program'])) {
        $programs[] = $s['program'];
    }
}
$programs = array_unique($programs);
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:500px;height:500px;top:-150px;right:-150px;background:radial-gradient(circle,rgba(245,158,11,0.18) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">The People We Serve</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Our <span style="color:#fde68a;">Scholars</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:540px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">Meet the remarkable young people whose lives are being transformed through the power of education.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Our Scholars</span>
    </div>
</div>

<!-- MAIN LISTING & INTERACTIVE FILTERING -->
<section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:36px;padding:20px 24px;background:rgba(255,255,255,0.8);backdrop-filter:blur(12px);border:1px solid rgba(168,85,247,0.12);border-radius:16px;" data-aos="fade-up">
        <!-- Program Filters -->
        <div style="display:flex;flex-wrap:wrap;gap:8px;" id="filter-buttons">
            <button data-filter="all" class="filter-btn" style="padding:8px 18px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:0.8rem;font-weight:600;background:linear-gradient(135deg,#7e22ce,#581c87);color:#fff;border:none;cursor:pointer;box-shadow:0 3px 12px rgba(126,34,206,0.3);transition:all 0.25s;">All Scholars</button>
            <?php foreach ($programs as $p): ?>
                <button data-filter="<?php echo htmlspecialchars($p); ?>" class="filter-btn" style="padding:8px 18px;border-radius:50px;font-family:'Outfit',sans-serif;font-size:0.8rem;font-weight:500;background:#f3e8ff;color:#7e22ce;border:1.5px solid #e9d5ff;cursor:pointer;transition:all 0.25s;" class="filter-btn-inactive"><?php echo htmlspecialchars($p); ?></button>
            <?php endforeach; ?>
        </div>
        <!-- Search Input -->
        <div style="position:relative;">
            <i data-lucide="search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#9ca3af;"></i>
            <input type="text" id="search-input" placeholder="Search scholars..." style="padding:10px 16px 10px 36px;border:1.5px solid #e9d5ff;border-radius:50px;font-family:'Outfit',sans-serif;font-size:0.85rem;color:#3b0764;background:#faf5ff;outline:none;width:220px;transition:border-color 0.2s;" class="search-input-field" />
        </div>
    </div>

    <!-- Scholars Grid -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:28px;" id="scholars-grid">
        <?php foreach ($scholars as $idx => $s): ?>
            <div data-id="<?php echo htmlspecialchars($s['id']); ?>" data-program="<?php echo htmlspecialchars($s['program']); ?>" data-name="<?php echo htmlspecialchars(strtolower($s['name'])); ?>" data-hometown="<?php echo htmlspecialchars(strtolower($s['hometown'])); ?>" class="scholar-card card-glass" style="overflow:hidden;cursor:pointer;" data-aos="fade-up" data-aos-delay="<?php echo ($idx % 3) * 80; ?>">
                <div style="position:relative;height:280px;overflow:hidden;">
                    <img src="<?php echo htmlspecialchars($s['photo']); ?>" alt="<?php echo htmlspecialchars($s['name']); ?>" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;" class="scholar-img" />
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.85) 0%,transparent 55%);"></div>
                    <?php if ($s['featured']): ?>
                        <div style="position:absolute;top:12px;left:12px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#3b0764;font-family:'Outfit',sans-serif;font-size:0.68rem;font-weight:700;letter-spacing:0.06em;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;">
                            <i data-lucide="star" style="width:11px;height:11px;"></i> Featured
                        </div>
                    <?php endif; ?>
                    <div style="position:absolute;bottom:14px;left:16px;right:16px;">
                        <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.2rem;font-weight:700;color:#fff;"><?php echo htmlspecialchars($s['name']); ?></div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;color:#fde68a;text-transform:uppercase;letter-spacing:0.06em;margin-top:2px;"><?php echo htmlspecialchars($s['study_field']); ?></div>
                    </div>
                </div>
                <div style="padding:20px;">
                    <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:12px;">
                        <div style="display:flex;align-items:center;gap:8px;font-family:'Outfit',sans-serif;font-size:0.82rem;color:#6b7280;">
                            <i data-lucide="map-pin" style="width:14px;height:14px;color:#7e22ce;flex-shrink:0;"></i><?php echo htmlspecialchars($s['hometown']); ?>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;font-family:'Outfit',sans-serif;font-size:0.82rem;color:#6b7280;">
                            <i data-lucide="graduation-cap" style="width:14px;height:14px;color:#7e22ce;flex-shrink:0;"></i><?php echo htmlspecialchars($s['institution']); ?>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;font-family:'Outfit',sans-serif;font-size:0.82rem;color:#6b7280;">
                            <i data-lucide="calendar" style="width:14px;height:14px;color:#7e22ce;flex-shrink:0;"></i><?php echo htmlspecialchars($s['year_sent']); ?> &middot; <?php echo htmlspecialchars($s['destination']); ?>
                        </div>
                    </div>
                    <p style="font-family:'Outfit',sans-serif;font-size:0.83rem;color:#6b7280;line-height:1.65;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;"><?php echo htmlspecialchars($s['short_story']); ?></p>
                    <div style="margin-top:14px;display:flex;align-items:center;gap:6px;font-family:'Outfit',sans-serif;font-size:0.78rem;font-weight:600;color:#7e22ce;">View Story <i data-lucide="arrow-right" style="width:13px;height:13px;"></i></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty Roster State -->
    <div id="empty-state" style="display:none;text-align:center;padding:60px 0;">
        <i data-lucide="search-x" style="width:48px;height:48px;color:#d1d5db;margin:0 auto 16px;display:block;"></i>
        <p style="font-family:'Outfit',sans-serif;color:#9ca3af;font-size:1rem;">No scholars found matching your criteria.</p>
        <button onclick="document.getElementById('search-input').value='';filterGrid();" style="margin-top:14px;font-family:'Outfit',sans-serif;font-size:0.85rem;color:#7e22ce;background:none;border:none;cursor:pointer;text-decoration:underline;">Clear search</button>
    </div>
</section>

<!-- DONATE CTA -->
<section style="background:linear-gradient(135deg,#3b0764,#581c87);padding:60px 24px;text-align:center;">
    <div style="max-width:600px;margin:0 auto;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2rem;font-weight:700;color:#fff;margin-bottom:14px;">Support a Scholar Today</h2>
        <p style="font-family:'Outfit',sans-serif;color:rgba(233,213,255,0.8);margin-bottom:28px;line-height:1.7;">Your donation directly sponsors a student's education, changing their life and the future of their family.</p>
        <a href="/ROYALCMS/donate.php" class="btn-gold"><i data-lucide="heart" style="width:18px;height:18px;"></i> Donate Now</a>
    </div>
</section>

<!-- DETAILS MODAL -->
<div id="details-modal" style="position:fixed;inset:0;z-index:2000;background:rgba(15,5,35,0.85);backdrop-filter:blur(16px);display:none;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;max-width:800px;width:100%;max-height:90vh;overflow-y:auto;border-radius:32px;box-shadow:0 40px 100px rgba(0,0,0,0.4);position:relative;animation:modalIn 0.4s cubic-bezier(0.34,1.56,0.64,1);border:1px solid rgba(255,255,255,0.1);">
        
        <!-- Modal Header with Photo -->
        <div style="position:relative;overflow:hidden;border-radius:32px 32px 0 0;">
            <img id="modal-photo" src="" alt="" style="width:100%;height:320px;object-fit:cover;display:block;" />
            <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(59,7,100,0.8) 0%,rgba(59,7,100,0.3) 50%,transparent 100%);"></div>
            
            <!-- Close Button -->
            <button id="close-modal-btn" style="position:absolute;top:20px;right:20px;width:44px;height:44px;border-radius:50%;background:rgba(255,255,255,0.95);border:none;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 6px 20px rgba(0,0,0,0.25);transition:all 0.3s;backdrop-filter:blur(8px);" aria-label="Close">
                <i data-lucide="x" style="width:22px;height:22px;color:#3b0764;"></i>
            </button>
            
            <!-- Scholar Name Overlay -->
            <div style="position:absolute;bottom:0;left:0;right:0;padding:32px;">
                <h2 id="modal-name" style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.5rem;font-weight:700;color:#fff;margin:0 0 8px;text-shadow:0 2px 8px rgba(0,0,0,0.3);"></h2>
                <div id="modal-field-inst" style="font-family:'Outfit',sans-serif;font-size:1rem;font-weight:600;color:#fde68a;text-shadow:0 1px 4px rgba(0,0,0,0.3);"></div>
            </div>
        </div>
        
        <!-- Modal Content -->
        <div style="padding:40px;">
            
            <!-- Stats Cards -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:16px;margin-bottom:32px;">
                <div style="background:linear-gradient(135deg,#f3e8ff,#ede9fe);border-radius:20px;padding:20px;text-align:center;border:1px solid #e9d5ff;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:-10px;right:-10px;width:40px;height:40px;background:rgba(126,34,206,0.1);border-radius:50%;"></div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#7e22ce;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:6px;">Age</div>
                    <div id="modal-age" style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.8rem;font-weight:700;color:#3b0764;"></div>
                </div>
                
                <div style="background:linear-gradient(135deg,#fef3c7,#fde68a);border-radius:20px;padding:20px;text-align:center;border:1px solid #f59e0b;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:-10px;right:-10px;width:40px;height:40px;background:rgba(245,158,11,0.1);border-radius:50%;"></div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#d97706;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:6px;">Hometown</div>
                    <div id="modal-hometown" style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.2rem;font-weight:700;color:#92400e;line-height:1.2;"></div>
                </div>
                
                <div style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);border-radius:20px;padding:20px;text-align:center;border:1px solid #34d399;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:-10px;right:-10px;width:40px;height:40px;background:rgba(5,150,105,0.1);border-radius:50%;"></div>
                    <div style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#059669;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:6px;">Year Sent</div>
                    <div id="modal-sent" style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.1rem;font-weight:700;color:#065f46;line-height:1.2;"></div>
                </div>
            </div>

            <!-- Quote Section -->
            <div id="modal-quote-block" style="margin:0 0 32px;padding:24px 28px;border-left:6px solid #f59e0b;background:linear-gradient(135deg,#fefce8,#fef3c7);border-radius:0 20px 20px 0;display:none;position:relative;overflow:hidden;">
                <div style="position:absolute;top:16px;left:16px;font-size:3rem;color:rgba(245,158,11,0.2);font-family:'Cormorant Garamond',Georgia,serif;">"</div>
                <p style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.2rem;font-style:italic;color:#7e22ce;margin:0;position:relative;z-index:1;line-height:1.6;"><span id="modal-quote"></span></p>
                <div style="position:absolute;bottom:16px;right:16px;font-size:3rem;color:rgba(245,158,11,0.2);font-family:'Cormorant Garamond',Georgia,serif;transform:rotate(180deg);">"</div>
            </div>
            
            <!-- Story Section -->
            <div style="background:#fafafa;border-radius:20px;padding:28px;border:1px solid #f0f0f0;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                    <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#7e22ce,#581c87);display:flex;align-items:center;justify-content:center;">
                        <i data-lucide="book-open" style="width:20px;height:20px;color:#fff;"></i>
                    </div>
                    <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.5rem;font-weight:700;color:#3b0764;margin:0;">Their Story</h3>
                </div>
                <p id="modal-story" style="font-family:'Outfit',sans-serif;font-size:1rem;color:#4b5563;line-height:1.8;white-space:pre-line;margin:0;"></p>
            </div>
            
            <!-- Action Buttons -->
            <div style="margin-top:32px;display:flex;gap:16px;justify-content:center;">
                <a href="/ROYALCMS/donate.php" style="background:linear-gradient(135deg,#7e22ce,#581c87);color:#fff;text-decoration:none;padding:14px 28px;border-radius:50px;font-family:'Outfit',sans-serif;font-weight:600;font-size:0.9rem;display:flex;align-items:center;gap:8px;transition:all 0.3s;box-shadow:0 6px 20px rgba(126,34,206,0.3);">
                    <i data-lucide="heart" style="width:18px;height:18px;"></i>
                    Support This Scholar
                </a>
                <button onclick="document.getElementById('details-modal').style.display='none';document.body.style.overflow='';" style="background:#f3f4f6;color:#6b7280;border:none;padding:14px 28px;border-radius:50px;font-family:'Outfit',sans-serif;font-weight:600;font-size:0.9rem;cursor:pointer;transition:all 0.3s;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Raw Scholars JSON Database for JS Lookup -->
<script>
    const scholarsDb = <?php echo json_encode($scholars); ?>;
</script>

<!-- Search and Modal JavaScript Handlers -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let currentFilter = 'all';
        let searchQuery = '';

        const cards = document.querySelectorAll('.scholar-card');
        const emptyState = document.getElementById('empty-state');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const searchInput = document.getElementById('search-input');

        // Modal Elements
        const modal = document.getElementById('details-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const modalPhoto = document.getElementById('modal-photo');
        const modalName = document.getElementById('modal-name');
        const modalFieldInst = document.getElementById('modal-field-inst');
        const modalAge = document.getElementById('modal-age');
        const modalHometown = document.getElementById('modal-hometown');
        const modalSent = document.getElementById('modal-sent');
        const modalQuoteBlock = document.getElementById('modal-quote-block');
        const modalQuote = document.getElementById('modal-quote');
        const modalStory = document.getElementById('modal-story');

        // Filter and Search trigger
        window.filterGrid = function() {
            let visibleCount = 0;
            cards.forEach(card => {
                const program = card.getAttribute('data-program');
                const name = card.getAttribute('data-name');
                const hometown = card.getAttribute('data-hometown');
                const matchesFilter = (currentFilter === 'all' || program === currentFilter);
                const matchesSearch = (!searchQuery || name.includes(searchQuery) || hometown.includes(searchQuery));
                if (matchesFilter && matchesSearch) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            if (emptyState) emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        // Card hover
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => { const img = card.querySelector('.scholar-img'); if (img) img.style.transform = 'scale(1.08)'; });
            card.addEventListener('mouseleave', () => { const img = card.querySelector('.scholar-img'); if (img) img.style.transform = ''; });
        });

        // Filter buttons
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => { b.style.background = '#f3e8ff'; b.style.color = '#7e22ce'; b.style.boxShadow = 'none'; b.style.border = '1.5px solid #e9d5ff'; });
                btn.style.background = 'linear-gradient(135deg,#7e22ce,#581c87)';
                btn.style.color = '#fff';
                btn.style.boxShadow = '0 3px 12px rgba(126,34,206,0.3)';
                btn.style.border = 'none';
                currentFilter = btn.getAttribute('data-filter');
                filterGrid();
            });
        });

        // Search
        if (searchInput) {
            searchInput.addEventListener('focus', () => { searchInput.style.borderColor = '#7e22ce'; searchInput.style.boxShadow = '0 0 0 3px rgba(126,34,206,0.1)'; });
            searchInput.addEventListener('blur', () => { searchInput.style.borderColor = '#e9d5ff'; searchInput.style.boxShadow = ''; });
            searchInput.addEventListener('input', (e) => { searchQuery = e.target.value.toLowerCase().trim(); filterGrid(); });
        }

        // Open modal
        cards.forEach(card => {
            card.addEventListener('click', () => {
                const id = card.getAttribute('data-id');
                const scholar = scholarsDb.find(s => s.id === id);
                if (!scholar) return;
                modalPhoto.src = scholar.photo || '';
                modalName.textContent = scholar.name || '';
                modalFieldInst.textContent = `${scholar.study_field || ''} · ${scholar.institution || ''}`;
                modalAge.textContent = scholar.age || '—';
                modalHometown.textContent = scholar.hometown || '—';
                modalSent.textContent = `${scholar.year_sent || '—'} · ${scholar.destination || '—'}`;
                if (scholar.quote) { modalQuote.textContent = scholar.quote; modalQuoteBlock.style.display = 'block'; }
                else { modalQuoteBlock.style.display = 'none'; }
                modalStory.textContent = scholar.full_story || scholar.short_story || '';
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        // Close modal
        function closeModal() { modal.style.display = 'none'; document.body.style.overflow = ''; }
        if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
    });
</script>

<?php
require_once __DIR__ . '/footer.php';
?>
