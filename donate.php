<?php
/**
 * Donations / Gift Selector Page - Premium Enhanced
 */
require_once __DIR__ . '/header.php';

$success = null;
$error = '';

// Check Stripe Session redirects
$status = isset($_GET['status']) ? $_GET['status'] : '';
$session_id = isset($_GET['session_id']) ? $_GET['session_id'] : '';

if ($status === 'success' && !empty($session_id)) {
    $isPaid = false;
    $amount = 0;
    $donorName = '';
    $donorEmail = '';
    $message = '';

    if (defined('STRIPE_SECRET_KEY') && !empty(STRIPE_SECRET_KEY)) {
        $stripe_key = STRIPE_SECRET_KEY;
        $url = 'https://api.stripe.com/v1/checkout/sessions/' . urlencode($session_id);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $stripe_key . ':');
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $res = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code === 200 && !empty($res)) {
            $session = json_decode($res, true);
            if (isset($session['payment_status']) && $session['payment_status'] === 'paid') {
                $isPaid = true;
                $amount = $session['amount_total'] / 100;
                $donorEmail = isset($session['customer_details']['email']) ? $session['customer_details']['email'] : '';
                $donorName = isset($session['metadata']['donor_name']) ? $session['metadata']['donor_name'] : '';
                $message = isset($session['metadata']['message']) ? $session['metadata']['message'] : '';
                $payment_intent = isset($session['payment_intent']) ? $session['payment_intent'] : null;
            }
        }
    } else {
        if (strpos($session_id, 'mock_') === 0) {
            $isPaid = true;
            $parts = explode('__', $session_id);
            $amount = isset($parts[1]) ? floatval($parts[1]) : 50;
            $donorEmail = isset($parts[2]) ? urldecode($parts[2]) : '';
            $donorName = isset($parts[3]) ? urldecode($parts[3]) : 'Anonymous';
            $message = isset($parts[4]) ? urldecode($parts[4]) : '';
            $payment_intent = 'mock_pi_' . time();
        }
    }

    if ($isPaid) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM donations WHERE stripe_session_id = ?");
            $stmt->execute([$session_id]);
            $exists = $stmt->fetchColumn() > 0;

            if (!$exists) {
                $donation_id = 'don-' . time() . '-' . rand(100, 999);
                $created_at = date('Y-m-d H:i:s');
                $completed_at = date('Y-m-d H:i:s');
                $cents = intval($amount * 100);

                $stmt = $pdo->prepare("INSERT INTO donations (id, stripe_session_id, stripe_payment_intent, amount_cents, currency, donor_name, donor_email, message, status, created_at, completed_at) VALUES (?, ?, ?, ?, 'usd', ?, ?, ?, 'completed', ?, ?)");
                $stmt->execute([$donation_id, $session_id, $payment_intent, $cents, $donorName, $donorEmail, $message, $created_at, $completed_at]);

                if (!empty($donorEmail)) {
                    $crm_url = 'https://famous.ai/api/crm/6a0c49bb3c72563cf7aade77/subscribe';
                    $crm_data = json_encode(['email' => $donorEmail, 'name' => $donorName, 'source' => 'donation', 'tags' => ['donor', 'rvif']]);
                    $ch = curl_init($crm_url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $crm_data);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                    curl_exec($ch);
                    curl_close($ch);
                }
            }

            $success = ['amount' => $amount, 'name' => $donorName];
        } catch (Exception $e) {
            $error = 'Failed to register the donation record in our local database.';
        }
    } else {
        $error = 'Payment verification failed.';
    }
} elseif ($status === 'cancelled') {
    $error = 'Your donation was cancelled. You can try again any time.';
}
?>

<?php if ($success): ?>
<!-- ========== THANK YOU PAGE ========== -->
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:60px 24px;background:linear-gradient(135deg,#f3e8ff 0%,#fefce8 50%,#f0fdf4 100%);">
    <div style="text-align:center;max-width:560px;margin:0 auto;" data-aos="zoom-in">
        <!-- Celebration orbs -->
        <div style="position:relative;margin-bottom:40px;">
            <div style="width:120px;height:120px;border-radius:50%;background:linear-gradient(135deg,#7e22ce,#f59e0b);margin:0 auto;display:flex;align-items:center;justify-content:center;box-shadow:0 20px 60px rgba(126,34,206,0.4);animation:successPulse 2s ease-in-out infinite;">
                <i data-lucide="heart" style="width:50px;height:50px;color:#fff;fill:rgba(255,255,255,0.9);"></i>
            </div>
            <!-- Confetti rings -->
            <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:160px;height:160px;border-radius:50%;border:3px solid rgba(245,158,11,0.3);animation:ripple 2s ease-out infinite;"></div>
            <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:200px;height:200px;border-radius:50%;border:2px solid rgba(168,85,247,0.2);animation:ripple 2s ease-out 0.5s infinite;"></div>
        </div>

        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.5rem,6vw,4rem);font-weight:700;color:#3b0764;line-height:1.1;margin-bottom:16px;">
            <?php echo !empty($success['name']) ? 'Thank you, ' . htmlspecialchars($success['name']) . '!' : 'Thank You!'; ?>
        </h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:#6b7280;line-height:1.7;margin-bottom:8px;">Your generous gift of</p>
        <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:3rem;font-weight:700;color:#059669;margin-bottom:16px;">
            $<?php echo number_format($success['amount'], 2); ?>
        </div>
        <p style="font-family:'Outfit',sans-serif;font-size:1rem;color:#6b7280;line-height:1.75;margin-bottom:40px;">has been received and is already changing lives. A confirmation receipt is on its way to your inbox. Together, we are building a brighter Africa.</p>

        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="/ROYALCMS/index.php" class="btn-gold">
                <i data-lucide="home" style="width:18px;height:18px;"></i> Return Home
            </a>
            <a href="/ROYALCMS/beneficiaries.php" style="display:inline-flex;align-items:center;gap:8px;padding:14px 28px;border-radius:50px;border:2px solid #7e22ce;color:#7e22ce;font-family:'Outfit',sans-serif;font-weight:700;font-size:0.9rem;text-decoration:none;transition:all 0.3s;">
                <i data-lucide="users" style="width:18px;height:18px;"></i> Meet Our Scholars
            </a>
        </div>
    </div>
</div>
<style>
@keyframes successPulse {
    0%, 100% { box-shadow: 0 20px 60px rgba(126,34,206,0.4); transform: scale(1); }
    50% { box-shadow: 0 30px 80px rgba(126,34,206,0.6); transform: scale(1.04); }
}
@keyframes ripple {
    0% { opacity: 1; transform: translate(-50%,-50%) scale(0.8); }
    100% { opacity: 0; transform: translate(-50%,-50%) scale(1.4); }
}
</style>

<?php else: ?>

<!-- ========== HERO ========== -->
<div class="page-hero" style="padding:80px 0 100px;">
    <div class="page-hero-orb" style="width:500px;height:500px;top:-100px;right:-120px;background:radial-gradient(circle,rgba(245,158,11,0.22) 0%,transparent 70%);"></div>
    <div class="page-hero-orb" style="width:350px;height:350px;bottom:-80px;left:-80px;background:radial-gradient(circle,rgba(168,85,247,0.18) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">
            <span style="background:rgba(245,158,11,0.3);width:28px;height:2px;display:inline-block;border-radius:2px;"></span>
            Make a Difference
        </div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">
            Give the Gift of <span style="color:#fde68a;">Education</span>
        </h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.85);max-width:560px;margin:0 auto;line-height:1.7;" data-aos="fade-up" data-aos-delay="100">
            Every dollar you contribute opens doors for a young African scholar. Your generosity transforms lives and empowers entire communities.
        </p>

        <!-- Quick stat pills -->
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;margin-top:36px;" data-aos="fade-up" data-aos-delay="200">
            <?php
            $heroPills = [
                ['graduation-cap', $settings['stats']['scholars'] ?? 50, '+ Scholars Funded'],
                ['globe', $settings['stats']['countries'] ?? 4, ' Countries Reached'],
                ['heart', '95', '% Graduate Employment'],
            ];
            foreach ($heroPills as $pill): ?>
            <div style="display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);border-radius:50px;padding:10px 20px;backdrop-filter:blur(10px);">
                <i data-lucide="<?php echo $pill[0]; ?>" style="width:16px;height:16px;color:#f59e0b;"></i>
                <span style="font-family:'Outfit',sans-serif;font-size:0.82rem;color:rgba(255,255,255,0.9);font-weight:600;"><?php echo $pill[1] . $pill[2]; ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Donate</span>
    </div>
</div>

<!-- ========== DONATION TIERS ========== -->
<section style="padding:80px 24px;max-width:1200px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:56px;" data-aos="fade-up">
        <div class="section-label" style="justify-content:center;">Choose Your Impact</div>
        <h2 class="heading-lg" style="margin-bottom:16px;">Every Gift Counts</h2>
        <p style="font-family:'Outfit',sans-serif;color:#6b7280;max-width:480px;margin:0 auto;line-height:1.7;">
            Select a giving level below or enter your own amount. See exactly what your contribution achieves.
        </p>
    </div>

    <!-- Donation Tiers Grid -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:24px;margin-bottom:56px;">
        <?php
        $tiers = [
            ['amount' => 25, 'title' => 'Supporter', 'icon' => 'book-open', 'color' => '#0891b2', 'bg' => 'linear-gradient(135deg,#164e63,#0891b2)', 'impact' => 'Provides textbooks and school supplies for one scholar for a term.', 'badge' => ''],
            ['amount' => 50, 'title' => 'Scholar Friend', 'icon' => 'graduation-cap', 'color' => '#7e22ce', 'bg' => 'linear-gradient(135deg,#4c1d95,#7e22ce)', 'impact' => 'Covers examination registration fees and learning materials.', 'badge' => 'Popular'],
            ['amount' => 100, 'title' => 'Champion', 'icon' => 'award', 'color' => '#d97706', 'bg' => 'linear-gradient(135deg,#92400e,#d97706)', 'impact' => 'Sponsors a full month of meals, accommodation, and learning supplies.', 'badge' => ''],
            ['amount' => 250, 'title' => 'Patron', 'icon' => 'star', 'color' => '#059669', 'bg' => 'linear-gradient(135deg,#065f46,#059669)', 'impact' => 'Contributes to a full semester of tuition fees and living expenses.', 'badge' => ''],
            ['amount' => 500, 'title' => 'Visionary', 'icon' => 'heart', 'color' => '#db2777', 'bg' => 'linear-gradient(135deg,#9d174d,#db2777)', 'impact' => 'Funds an entire semester for one scholar — a life-changing investment.', 'badge' => 'High Impact'],
            ['amount' => 1000, 'title' => 'Founding Guardian', 'icon' => 'crown', 'color' => '#7c3aed', 'bg' => 'linear-gradient(135deg,#3b0764,#7c3aed)', 'impact' => 'Sponsors a full academic year for one scholar — a transformation complete.', 'badge' => 'Premium'],
        ];
        foreach ($tiers as $idx => $tier): ?>
        <div class="donation-tier-card" data-amount="<?php echo $tier['amount']; ?>" data-aos="fade-up" data-aos-delay="<?php echo ($idx % 3) * 80; ?>"
             style="background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);border:2px solid transparent;cursor:pointer;transition:all 0.35s ease;position:relative;">
            <?php if ($tier['badge']): ?>
            <div style="position:absolute;top:14px;right:14px;background:<?php echo $tier['color']; ?>;color:#fff;font-family:'Outfit',sans-serif;font-size:0.65rem;font-weight:800;letter-spacing:0.08em;padding:4px 12px;border-radius:20px;text-transform:uppercase;z-index:2;">
                <?php echo $tier['badge']; ?>
            </div>
            <?php endif; ?>

            <!-- Card Top Gradient -->
            <div style="background:<?php echo $tier['bg']; ?>;padding:28px 24px 24px;position:relative;overflow:hidden;">
                <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.06);"></div>
                <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                    <i data-lucide="<?php echo $tier['icon']; ?>" style="width:24px;height:24px;color:#fff;"></i>
                </div>
                <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.2rem;font-weight:700;color:#fff;line-height:1;">
                    $<?php echo number_format($tier['amount']); ?>
                </div>
                <div style="font-family:'Outfit',sans-serif;font-size:0.75rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:rgba(255,255,255,0.7);margin-top:4px;">
                    <?php echo $tier['title']; ?>
                </div>
            </div>

            <!-- Card Body -->
            <div style="padding:20px 24px 24px;">
                <p style="font-family:'Outfit',sans-serif;font-size:0.88rem;color:#6b7280;line-height:1.65;margin-bottom:20px;">
                    <?php echo $tier['impact']; ?>
                </p>
                <button type="button" class="tier-select-btn" data-amount="<?php echo $tier['amount']; ?>"
                        style="width:100%;padding:11px;border-radius:12px;border:2px solid <?php echo $tier['color']; ?>;background:transparent;color:<?php echo $tier['color']; ?>;font-family:'Outfit',sans-serif;font-weight:700;font-size:0.88rem;cursor:pointer;transition:all 0.3s;">
                    Select $<?php echo number_format($tier['amount']); ?>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- DONATION FORM -->
    <div style="display:grid;grid-template-columns:1.4fr 1fr;gap:48px;align-items:start;" class="donate-form-grid" data-aos="fade-up">

        <!-- Left: Form -->
        <div>
            <div class="card-glass" style="padding:40px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:32px;">
                    <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;">
                        <i data-lucide="heart" style="width:20px;height:20px;color:#3b0764;"></i>
                    </div>
                    <div>
                        <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.4rem;font-weight:700;color:#3b0764;">Complete Your Gift</div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.78rem;color:#9ca3af;">Secure checkout powered by Stripe</div>
                    </div>
                </div>

                <?php if (!empty($error)): ?>
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:14px 18px;margin-bottom:24px;display:flex;gap:10px;align-items:center;">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;color:#dc2626;flex-shrink:0;"></i>
                    <span style="font-family:'Outfit',sans-serif;font-size:0.88rem;color:#dc2626;font-weight:500;"><?php echo htmlspecialchars($error); ?></span>
                </div>
                <?php endif; ?>

                <form id="donation-form" method="POST" action="/ROYALCMS/checkout.php">
                    <!-- Amount Selection -->
                    <div style="margin-bottom:24px;">
                        <label style="display:block;font-family:'Outfit',sans-serif;font-size:0.75rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#6b7280;margin-bottom:12px;">Donation Amount (USD)</label>
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:12px;">
                            <?php foreach ([25, 50, 100, 250] as $val): ?>
                            <button type="button" class="preset-btn" data-val="<?php echo $val; ?>"
                                    style="padding:10px 4px;border-radius:10px;border:2px solid <?php echo $val === 50 ? '#7e22ce' : '#e5e7eb'; ?>;background:<?php echo $val === 50 ? '#7e22ce' : '#fff'; ?>;color:<?php echo $val === 50 ? '#fff' : '#374151'; ?>;font-family:'Outfit',sans-serif;font-weight:700;font-size:0.88rem;cursor:pointer;transition:all 0.25s;">
                                $<?php echo $val; ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                        <div style="position:relative;">
                            <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-family:'Outfit',sans-serif;font-weight:700;color:#9ca3af;">$</span>
                            <input required type="number" min="1" id="amount-input" name="amount" value="50"
                                   style="width:100%;padding:14px 14px 14px 28px;border:2px solid #e5e7eb;border-radius:12px;font-family:'Outfit',sans-serif;font-size:1rem;font-weight:600;color:#1f2937;outline:none;transition:border-color 0.25s;box-sizing:border-box;"
                                   placeholder="Other amount..." />
                        </div>
                    </div>

                    <!-- Personal Info -->
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                        <div>
                            <label style="display:block;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#9ca3af;margin-bottom:6px;">Your Name</label>
                            <input type="text" name="donor_name" placeholder="Optional"
                                   style="width:100%;padding:13px 14px;border:2px solid #e5e7eb;border-radius:12px;font-family:'Outfit',sans-serif;font-size:0.9rem;color:#374151;outline:none;transition:border-color 0.25s;box-sizing:border-box;" />
                        </div>
                        <div>
                            <label style="display:block;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#9ca3af;margin-bottom:6px;">Email *</label>
                            <input required type="email" name="donor_email" placeholder="For receipt"
                                   style="width:100%;padding:13px 14px;border:2px solid #e5e7eb;border-radius:12px;font-family:'Outfit',sans-serif;font-size:0.9rem;color:#374151;outline:none;transition:border-color 0.25s;box-sizing:border-box;" />
                        </div>
                    </div>

                    <div style="margin-bottom:28px;">
                        <label style="display:block;font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#9ca3af;margin-bottom:6px;">Leave a Message</label>
                        <textarea name="message" rows="3" placeholder="Share why you're giving today... (optional)"
                                  style="width:100%;padding:13px 14px;border:2px solid #e5e7eb;border-radius:12px;font-family:'Outfit',sans-serif;font-size:0.9rem;color:#374151;outline:none;transition:border-color 0.25s;resize:none;box-sizing:border-box;"></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit" id="donate-btn" class="btn-gold" style="width:100%;justify-content:center;font-size:1rem;padding:18px 32px;">
                        <i data-lucide="heart" style="width:20px;height:20px;fill:rgba(59,7,100,0.3);"></i>
                        <span id="btn-text">Donate $50 Securely</span>
                        <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
                    </button>

                    <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-top:16px;">
                        <i data-lucide="shield-check" style="width:15px;height:15px;color:#9ca3af;"></i>
                        <span style="font-family:'Outfit',sans-serif;font-size:0.72rem;color:#9ca3af;">Secured by Stripe · 256-bit SSL · PCI Compliant</span>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Why Give / Trust Signals -->
        <div style="position:sticky;top:100px;">
            <!-- Impact Preview -->
            <div class="card-glass" style="padding:32px;margin-bottom:24px;">
                <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.2rem;font-weight:700;color:#3b0764;margin-bottom:20px;">Your Donation Impact</div>
                <div id="impact-preview" style="background:linear-gradient(135deg,#f3e8ff,#fefce8);border-radius:14px;padding:20px;margin-bottom:20px;">
                    <div style="font-family:'Outfit',sans-serif;font-size:0.8rem;color:#7e22ce;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">With $50 you provide:</div>
                    <div id="impact-text" style="font-family:'Outfit',sans-serif;font-size:0.95rem;color:#4c1d95;line-height:1.6;">Examination registration fees and learning materials for one scholar.</div>
                </div>
                <?php
                $trustPoints = [
                    ['check-circle', '#059669', '100% goes to scholars', 'Zero administrative fees on your donation.'],
                    ['shield', '#7e22ce', 'Fully Transparent', 'Annual reports published and audited.'],
                    ['mail', '#d97706', 'Instant Receipt', 'Confirmation sent to your email immediately.'],
                ];
                foreach ($trustPoints as $tp): ?>
                <div style="display:flex;gap:14px;align-items:flex-start;margin-bottom:16px;">
                    <div style="width:36px;height:36px;border-radius:10px;background:<?php echo $tp[1]; ?>15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i data-lucide="<?php echo $tp[0]; ?>" style="width:16px;height:16px;color:<?php echo $tp[1]; ?>;"></i>
                    </div>
                    <div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.85rem;font-weight:700;color:#1f2937;"><?php echo $tp[2]; ?></div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.78rem;color:#9ca3af;margin-top:2px;"><?php echo $tp[3]; ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Scholar Quote -->
            <div style="background:linear-gradient(135deg,#3b0764,#581c87);border-radius:20px;padding:28px;position:relative;overflow:hidden;">
                <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(245,158,11,0.1);"></div>
                <i data-lucide="quote" style="width:28px;height:28px;color:rgba(253,230,138,0.6);margin-bottom:16px;display:block;"></i>
                <p style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.05rem;font-style:italic;color:rgba(233,213,255,0.9);line-height:1.7;margin-bottom:20px;">
                    "Without RVIF's support, I would never have made it to university. Today I'm studying medicine and I will give back to my community."
                </p>
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;">
                        <i data-lucide="user" style="width:18px;height:18px;color:#3b0764;"></i>
                    </div>
                    <div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.85rem;font-weight:700;color:#fde68a;">Amara J., Rwanda</div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;color:rgba(233,213,255,0.6);">RVIF Scholar, Class of 2023</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA STRIP ========== -->
<section style="background:linear-gradient(105deg,#1e0a40 0%,#3b0764 50%,#4c1d95 100%);padding:70px 24px;text-align:center;position:relative;overflow:hidden;">
    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:600px;height:300px;background:radial-gradient(ellipse,rgba(245,158,11,0.08) 0%,transparent 70%);pointer-events:none;"></div>
    <div style="max-width:600px;margin:0 auto;position:relative;z-index:2;" data-aos="fade-up">
        <div style="font-family:'Outfit',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:#f59e0b;margin-bottom:16px;">Other Ways to Help</div>
        <h2 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:2.4rem;font-weight:700;color:#fff;margin-bottom:16px;">Can't Donate? You Can Still Help</h2>
        <p style="font-family:'Outfit',sans-serif;color:rgba(233,213,255,0.8);line-height:1.7;margin-bottom:32px;">Share our mission, volunteer your skills, or connect us with potential donors and partners.</p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="/ROYALCMS/contact.php" class="btn-gold">Partner With Us</a>
            <a href="/ROYALCMS/beneficiaries.php" style="display:inline-flex;align-items:center;gap:8px;padding:14px 28px;border-radius:50px;border:2px solid rgba(255,255,255,0.3);color:#fff;font-family:'Outfit',sans-serif;font-weight:700;font-size:0.9rem;text-decoration:none;transition:all 0.3s;">
                Meet the Scholars
            </a>
        </div>
    </div>
</section>

<style>
.donation-tier-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}
.donation-tier-card.selected {
    border-color: #7e22ce !important;
    box-shadow: 0 0 0 4px rgba(126,34,206,0.1), 0 20px 50px rgba(0,0,0,0.12) !important;
}
.tier-select-btn:hover {
    filter: brightness(1.05);
}
.tier-select-btn.active {
    color: #fff !important;
}
#amount-input:focus {
    border-color: #7e22ce !important;
    box-shadow: 0 0 0 3px rgba(126,34,206,0.1);
}

@media (max-width: 768px) {
    .donate-form-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const presetBtns = document.querySelectorAll('.preset-btn');
    const tierCards  = document.querySelectorAll('.donation-tier-card');
    const tierBtns   = document.querySelectorAll('.tier-select-btn');
    const amountInput = document.getElementById('amount-input');
    const btnText    = document.getElementById('btn-text');
    const impactText = document.getElementById('impact-text');
    const impactPreview = document.getElementById('impact-preview');

    const impactMap = {
        25:   'Textbooks and school supplies for one scholar for an entire term.',
        50:   'Examination registration fees and learning materials for one scholar.',
        100:  'A full month of meals, accommodation, and learning supplies.',
        250:  'Contributes to a full semester of tuition fees and living expenses.',
        500:  'Funds an entire semester for one scholar — a complete life transformation.',
        1000: 'Sponsors a full academic year for one scholar — a future secured.'
    };

    function setActive(val) {
        // Preset buttons
        presetBtns.forEach(b => {
            const isActive = parseInt(b.dataset.val) === val;
            b.style.background = isActive ? '#7e22ce' : '#fff';
            b.style.color = isActive ? '#fff' : '#374151';
            b.style.borderColor = isActive ? '#7e22ce' : '#e5e7eb';
        });

        // Tier cards
        tierCards.forEach(c => {
            const isActive = parseInt(c.dataset.amount) === val;
            c.classList.toggle('selected', isActive);
            const btn = c.querySelector('.tier-select-btn');
            if (btn) {
                if (isActive) {
                    btn.style.background = btn.style.color.includes('rgb') ? btn.style.borderColor : '#7e22ce';
                    btn.style.background = '#7e22ce';
                    btn.style.borderColor = '#7e22ce';
                    btn.style.color = '#fff';
                } else {
                    btn.style.background = 'transparent';
                    btn.style.color = btn.getAttribute('data-orig-color') || btn.style.borderColor;
                }
            }
        });

        // Impact text
        const closest = Object.keys(impactMap).sort((a, b) => Math.abs(a - val) - Math.abs(b - val))[0];
        impactText.textContent = impactMap[closest] || `Your $${val} donation makes a meaningful difference.`;
        impactPreview.querySelector('div').textContent = `With $${val} you provide:`;
        btnText.textContent = `Donate $${val} Securely`;
    }

    // Store original colors for tier buttons
    tierBtns.forEach(btn => {
        btn.setAttribute('data-orig-color', btn.style.color);
    });

    presetBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const val = parseInt(btn.dataset.val);
            amountInput.value = val;
            setActive(val);
        });
    });

    tierBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const val = parseInt(btn.dataset.amount);
            amountInput.value = val;
            setActive(val);
            // Smooth scroll to form
            document.getElementById('donation-form').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    amountInput.addEventListener('input', (e) => {
        const val = parseInt(e.target.value) || 0;
        setActive(val);
    });

    // Init with $50 selected
    setActive(50);
});
</script>

<?php endif; ?>

<?php
require_once __DIR__ . '/footer.php';
?>
