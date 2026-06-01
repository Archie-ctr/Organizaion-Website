<?php
/**
 * Contact Us Page
 */
require_once __DIR__ . '/header.php';

$status = 'idle';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $id = 'msg-' . time() . '-' . rand(100, 999);
            $stmt = $pdo->prepare("INSERT INTO contact_messages (id, name, email, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$id, $name, $email, $subject, $message]);

            // CRM webhook
            $crm_data = json_encode(['email' => $email, 'name' => $name, 'source' => 'contact-form', 'tags' => ['contact', 'rvif']]);
            $ch = curl_init('https://famous.ai/api/crm/6a0c49bb3c72563cf7aade77/subscribe');
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => $crm_data, CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_TIMEOUT => 5]);
            curl_exec($ch);
            curl_close($ch);

            $status = 'ok';
        } catch (Exception $e) {
            $status = 'err';
        }
    } else {
        $status = 'err';
    }
}
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-orb" style="width:400px;height:400px;top:-100px;right:-80px;background:radial-gradient(circle,rgba(245,158,11,0.18) 0%,transparent 70%);"></div>
    <div style="max-width:860px;margin:0 auto;padding:0 24px;text-align:center;position:relative;z-index:2;">
        <div class="section-label" style="justify-content:center;color:#fde68a;" data-aos="fade-down">Let's Connect</div>
        <h1 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:#fff;line-height:1.1;margin:16px 0 20px;" data-aos="fade-up">Get in <span style="color:#fde68a;">Touch</span></h1>
        <p style="font-family:'Outfit',sans-serif;font-size:1.1rem;color:rgba(233,213,255,0.8);max-width:500px;margin:0 auto;" data-aos="fade-up" data-aos-delay="100">Questions, partnerships, sponsorships — we'd love to hear from you.</p>
    </div>
</div>

<!-- BREADCRUMB -->
<div style="background:#fff;padding:14px 0;border-bottom:1px solid #f3e8ff;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:8px;align-items:center;font-family:'Outfit',sans-serif;font-size:0.8rem;color:#9ca3af;">
        <a href="/ROYALCMS/" style="color:#7e22ce;text-decoration:none;">Home</a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span style="color:#4c1d95;font-weight:500;">Contact</span>
    </div>
</div>

<!-- CONTACT SECTION -->
<section style="padding:80px 24px;max-width:1100px;margin:0 auto;">
    <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:60px;align-items:start;" class="contact-grid">

        <!-- Info Side -->
        <div data-aos="fade-right">
            <div class="section-label">Reach Us</div>
            <h2 class="heading-lg" style="margin-bottom:16px;">We'd Love to Hear From You</h2>
            <div class="gold-divider" style="margin-bottom:24px;"></div>
            <p style="font-family:'Outfit',sans-serif;color:#6b7280;line-height:1.75;margin-bottom:40px;">Whether you're a potential donor, partner organization, volunteer, or a student seeking support — reach out and our team will get back to you promptly.</p>

            <!-- Contact Cards -->
            <div style="display:flex;flex-direction:column;gap:20px;">
                <?php
                $contactItems = [
                    ['mail', '#f59e0b', '#fef3c7', 'Email Us', $settings['contactEmail'], 'mailto:' . $settings['contactEmail']],
                    ['phone', '#7e22ce', '#f3e8ff', 'Call Us', $settings['contactPhone'], 'tel:' . $settings['contactPhone']],
                    ['map-pin', '#059669', '#d1fae5', 'Visit Us', $settings['address'], null],
                    ['clock', '#dc2626', '#fee2e2', 'Office Hours', 'Mon – Fri, 9:00 AM – 5:00 PM', null],
                ];
                foreach ($contactItems as $ci):
                    $wrap = $ci[5] ? "href=\"{$ci[5]}\"" : '';
                    $tag  = $ci[5] ? 'a' : 'div';
                ?>
                <<?php echo $tag . ($wrap ? " $wrap" : '') . " style=\"display:flex;gap:16px;align-items:center;padding:18px;background:rgba(255,255,255,0.8);backdrop-filter:blur(12px);border:1px solid rgba(168,85,247,0.1);border-radius:16px;transition:all 0.3s;text-decoration:none;\" class=\"contact-card\""; ?>>
                    <div style="width:48px;height:48px;flex-shrink:0;border-radius:14px;background:<?php echo $ci[3]; ?>;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(0,0,0,0.08);">
                        <i data-lucide="<?php echo $ci[0]; ?>" style="width:22px;height:22px;color:<?php echo $ci[1]; ?>;"></i>
                    </div>
                    <div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.7rem;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;"><?php echo $ci[3]; ?></div>
                        <div style="font-family:'Outfit',sans-serif;font-size:0.95rem;font-weight:600;color:#3b0764;"><?php echo htmlspecialchars($ci[4]); ?></div>
                    </div>
                </<?php echo $tag; ?>>
                <?php endforeach; ?>
            </div>

            <!-- Social Links -->
            <div style="margin-top:32px;padding-top:32px;border-top:1px solid #f3e8ff;">
                <div style="font-family:'Outfit',sans-serif;font-size:0.8rem;font-weight:600;color:#7e22ce;margin-bottom:14px;letter-spacing:0.06em;">FOLLOW US ON SOCIAL</div>
                <div style="display:flex;gap:12px;">
                    <?php
                    $socials = [
                        ['facebook', $settings['facebook'] ?? '#', '#1877f2'],
                        ['twitter', $settings['twitter'] ?? '#', '#1da1f2'],
                        ['instagram', $settings['instagram'] ?? '#', '#e1306c'],
                    ];
                    foreach ($socials as $s):
                    ?>
                    <a href="<?php echo htmlspecialchars($s[1]); ?>" target="_blank" rel="noopener" style="width:40px;height:40px;border-radius:50%;border:1.5px solid #e9d5ff;display:flex;align-items:center;justify-content:center;color:#7e22ce;text-decoration:none;transition:all 0.25s;" class="social-btn">
                        <i data-lucide="<?php echo $s[0]; ?>" style="width:17px;height:17px;"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Form Side -->
        <div data-aos="fade-left">
            <?php if ($status === 'ok'): ?>
            <div style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);border:1px solid #6ee7b7;border-radius:20px;padding:48px;text-align:center;" data-aos="zoom-in">
                <div style="width:64px;height:64px;background:#059669;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 6px 20px rgba(5,150,105,0.35);">
                    <i data-lucide="check" style="width:30px;height:30px;color:#fff;"></i>
                </div>
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.8rem;font-weight:700;color:#065f46;margin-bottom:12px;">Message Sent!</h3>
                <p style="font-family:'Outfit',sans-serif;color:#047857;line-height:1.7;">Thank you for reaching out. Our team will get back to you within 24–48 hours.</p>
                <a href="/ROYALCMS/contact.php" style="display:inline-flex;align-items:center;gap:8px;margin-top:24px;background:#059669;color:#fff;font-family:'Outfit',sans-serif;font-weight:600;padding:12px 24px;border-radius:50px;text-decoration:none;font-size:0.9rem;">
                    <i data-lucide="refresh-cw" style="width:16px;height:16px;"></i> Send Another
                </a>
            </div>
            <?php else: ?>
            <div style="background:rgba(255,255,255,0.9);backdrop-filter:blur(20px);border:1px solid rgba(168,85,247,0.15);border-radius:24px;padding:40px;box-shadow:0 20px 60px rgba(88,28,135,0.1);">
                <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.6rem;font-weight:700;color:#3b0764;margin-bottom:6px;">Send a Message</h3>
                <p style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:#9ca3af;margin-bottom:28px;">Fill in the form below and we'll respond promptly.</p>

                <?php if ($status === 'err'): ?>
                <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;gap:10px;align-items:center;">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;color:#dc2626;flex-shrink:0;"></i>
                    <span style="font-family:'Outfit',sans-serif;font-size:0.88rem;color:#991b1b;">Please fill all required fields and try again.</span>
                </div>
                <?php endif; ?>

                <form method="POST" action="/ROYALCMS/contact.php" style="display:flex;flex-direction:column;gap:18px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;" class="form-two-col">
                        <div>
                            <label style="font-family:'Outfit',sans-serif;font-size:0.78rem;font-weight:600;color:#7e22ce;letter-spacing:0.04em;display:block;margin-bottom:6px;">Full Name *</label>
                            <input required type="text" name="name" placeholder="Your full name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" style="width:100%;padding:12px 16px;border:1.5px solid #e9d5ff;border-radius:12px;font-family:'Outfit',sans-serif;font-size:0.9rem;color:#3b0764;background:#faf5ff;outline:none;transition:border-color 0.2s;" class="form-input" />
                        </div>
                        <div>
                            <label style="font-family:'Outfit',sans-serif;font-size:0.78rem;font-weight:600;color:#7e22ce;letter-spacing:0.04em;display:block;margin-bottom:6px;">Email Address *</label>
                            <input required type="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" style="width:100%;padding:12px 16px;border:1.5px solid #e9d5ff;border-radius:12px;font-family:'Outfit',sans-serif;font-size:0.9rem;color:#3b0764;background:#faf5ff;outline:none;transition:border-color 0.2s;" class="form-input" />
                        </div>
                    </div>
                    <div>
                        <label style="font-family:'Outfit',sans-serif;font-size:0.78rem;font-weight:600;color:#7e22ce;letter-spacing:0.04em;display:block;margin-bottom:6px;">Subject</label>
                        <input type="text" name="subject" placeholder="What is this about?" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" style="width:100%;padding:12px 16px;border:1.5px solid #e9d5ff;border-radius:12px;font-family:'Outfit',sans-serif;font-size:0.9rem;color:#3b0764;background:#faf5ff;outline:none;transition:border-color 0.2s;" class="form-input" />
                    </div>
                    <div>
                        <label style="font-family:'Outfit',sans-serif;font-size:0.78rem;font-weight:600;color:#7e22ce;letter-spacing:0.04em;display:block;margin-bottom:6px;">Message *</label>
                        <textarea required name="message" rows="5" placeholder="Tell us how we can help..." style="width:100%;padding:12px 16px;border:1.5px solid #e9d5ff;border-radius:12px;font-family:'Outfit',sans-serif;font-size:0.9rem;color:#3b0764;background:#faf5ff;outline:none;resize:vertical;transition:border-color 0.2s;" class="form-input"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="border:none;cursor:pointer;font-size:1rem;justify-content:center;padding:15px;">
                        <i data-lucide="send" style="width:18px;height:18px;"></i> Send Message
                    </button>
                    <p style="font-family:'Outfit',sans-serif;font-size:0.75rem;color:#9ca3af;text-align:center;">We respect your privacy. Your data will never be shared.</p>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- MAP PLACEHOLDER -->
<section style="background:#f3e8ff;padding:0;">
    <div style="position:relative;height:300px;overflow:hidden;background:linear-gradient(135deg,#3b0764,#581c87);display:flex;align-items:center;justify-content:center;">
        <div style="text-align:center;color:#fff;">
            <i data-lucide="map-pin" style="width:48px;height:48px;color:#fde68a;margin:0 auto 16px;display:block;"></i>
            <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.5rem;font-weight:700;margin-bottom:8px;">Monrovia, Liberia</div>
            <div style="font-family:'Outfit',sans-serif;font-size:0.85rem;color:rgba(233,213,255,0.75);">Royal Village International Foundation Headquarters</div>
        </div>
        <!-- Decorative circles -->
        <div style="position:absolute;width:300px;height:300px;border-radius:50%;border:1px solid rgba(245,158,11,0.15);top:50%;left:50%;transform:translate(-50%,-50%);animation:ping 3s ease infinite;"></div>
        <div style="position:absolute;width:180px;height:180px;border-radius:50%;border:1px solid rgba(245,158,11,0.25);top:50%;left:50%;transform:translate(-50%,-50%);animation:ping 3s 1s ease infinite;"></div>
    </div>
</section>

<style>
@media (max-width: 768px) {
    .contact-grid { grid-template-columns: 1fr !important; }
    .form-two-col { grid-template-columns: 1fr !important; }
}
.form-input:focus { border-color: #7e22ce !important; box-shadow: 0 0 0 3px rgba(126,34,206,0.1); }
.contact-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(88,28,135,0.12); border-color: rgba(168,85,247,0.25) !important; }
.social-btn:hover { background: #f3e8ff; border-color: #7e22ce; transform: translateY(-2px); }
@keyframes ping {
    0% { transform: translate(-50%, -50%) scale(1); opacity: 0.6; }
    100% { transform: translate(-50%, -50%) scale(1.5); opacity: 0; }
}
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
