<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoteShare - Capture & Share Your Ideas</title>
    <meta name="description" content="NoteShare is the simplest way to keep your notes organized and share them with the world. Secure, fast, and free.">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<!-- ══════════════════════════════════════
     NAVIGATION
══════════════════════════════════════ -->
<nav class="home-nav">
    <div class="nav-inner">
        <a href="index.php" class="brand">
            <span class="brand-icon">✦</span> NoteShare
        </a>
        <div class="nav-links">
            <a href="public_notes.php">Explore</a>
            <a href="about.php">About</a>
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php" class="nav-dashboard-btn">
                    📋 My Dashboard
                </a>
                <a href="logout.php" class="nav-outline-btn">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php" class="nav-cta-btn">Get Started →</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ -->
<header class="hero-v2">
    <!-- Decorative blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="hero-v2-content">
        <div class="hero-badge">✦ Free &amp; Open to Everyone</div>
        <h1 class="hero-v2-title" id="typing-text"></h1>
        <p class="hero-v2-sub">The simplest way to keep your notes organized and share them with the world. Secure, fast, and beautifully designed.</p>

        <div class="hero-v2-actions">
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php" class="btn-hero-v2">Go to My Dashboard →</a>
                <a href="create_note.php" class="btn-hero-outline-v2">+ Create a Note</a>
            <?php else: ?>
                <a href="signup.php" class="btn-hero-v2">Start for Free →</a>
                <a href="public_notes.php" class="btn-hero-outline-v2">Explore Public Notes</a>
            <?php endif; ?>
        </div>

        <!-- Floating mini-cards -->
        <div class="hero-float-cards">
            <div class="float-card fc1">📝 Meeting Notes</div>
            <div class="float-card fc2">🔒 Private Journal</div>
            <div class="float-card fc3">🌍 Shared with World</div>
        </div>
    </div>
</header>

<!-- ══════════════════════════════════════
     STATS STRIP
══════════════════════════════════════ -->
<section class="stats-strip">
    <div class="stats-inner">
        <div class="stat-item">
            <span class="stat-num">+</span>
            <span class="stat-label">Notes Created</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <span class="stat-num">+</span>
            <span class="stat-label">Active Users</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <span class="stat-num">100%</span>
            <span class="stat-label">Free to Use</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <span class="stat-num">∞</span>
            <span class="stat-label">Storage</span>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     FEATURES
══════════════════════════════════════ -->
<section class="features-v2">
    <div class="section-container">
        <div class="section-label">WHY NOTESHARE</div>
        <h2 class="section-heading">Everything you need to<br><span class="gradient-text">capture great ideas</span></h2>
        <div class="features-v2-grid">
            <div class="feature-v2-card scroll-hidden">
                <div class="fv2-icon">📝</div>
                <h3>Distraction-Free Writing</h3>
                <p>A clean, minimal editor that keeps your focus where it belongs — on your thoughts.</p>
            </div>
            <div class="feature-v2-card scroll-hidden" style="transition-delay:100ms">
                <div class="fv2-icon">🔒</div>
                <h3>Private by Default</h3>
                <p>Your personal notes are fully private. You decide what gets shared and with whom.</p>
            </div>
            <div class="feature-v2-card scroll-hidden" style="transition-delay:200ms">
                <div class="fv2-icon">📎</div>
                <h3>File Attachments</h3>
                <p>Attach PDFs, images, Office docs, and more. Preview them inline — no download needed.</p>
            </div>
            <div class="feature-v2-card scroll-hidden" style="transition-delay:300ms">
                <div class="fv2-icon">🌍</div>
                <h3>Instant Sharing</h3>
                <p>Publish any note publicly with one click and share your knowledge with the community.</p>
            </div>
            <div class="feature-v2-card scroll-hidden" style="transition-delay:400ms">
                <div class="fv2-icon">⚡</div>
                <h3>Blazing Fast</h3>
                <p>Built on a rock-solid PHP & MySQL stack. No heavy frameworks. Just pure speed.</p>
            </div>
            <div class="feature-v2-card scroll-hidden" style="transition-delay:500ms">
                <div class="fv2-icon">🎨</div>
                <h3>Beautiful Design</h3>
                <p>A polished glassmorphism UI that feels premium and is a joy to use every day.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     HOW IT WORKS
══════════════════════════════════════ -->
<section class="how-v2">
    <div class="section-container">
        <div class="section-label">HOW IT WORKS</div>
        <h2 class="section-heading">Up and running in<br><span class="gradient-text">3 simple steps</span></h2>
        <div class="steps-v2-grid">
            <div class="step-v2 scroll-hidden">
                <div class="step-v2-num">01</div>
                <h3>Create an Account</h3>
                <p>Sign up in seconds — no credit card required. Just your name and email.</p>
            </div>
            <div class="step-arrow scroll-hidden" style="transition-delay:100ms">→</div>
            <div class="step-v2 scroll-hidden" style="transition-delay:200ms">
                <div class="step-v2-num">02</div>
                <h3>Write Your Notes</h3>
                <p>Use your personal dashboard to write, organise, and attach files to your notes.</p>
            </div>
            <div class="step-arrow scroll-hidden" style="transition-delay:300ms">→</div>
            <div class="step-v2 scroll-hidden" style="transition-delay:400ms">
                <div class="step-v2-num">03</div>
                <h3>Share or Keep Private</h3>
                <p>Toggle visibility between private and public. Share a link with anyone, anywhere.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════ -->
<section class="testimonials-v2">
    <div class="section-container">
        <div class="section-label">TESTIMONIALS</div>
        <h2 class="section-heading">Loved by note-takers<br><span class="gradient-text">everywhere</span></h2>
        <div class="testi-grid">
            <div class="testi-card scroll-hidden">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"NoteShare replaced my messy Google Docs habit. I love how I can set some notes private and share study materials publicly."</p>
                <div class="testi-author">
                    <div class="testi-avatar">A</div>
                    <div>
                        <div class="testi-name">Rohit shrestha</div>
                        <div class="testi-role">IT Student</div>
                    </div>
                </div>
            </div>
            <div class="testi-card scroll-hidden" style="transition-delay:150ms">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"The file attachment preview is a game changer. I can attach PDFs to my notes and view them without leaving the page!"</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:linear-gradient(135deg,#f59e0b,#ef4444)">P</div>
                    <div>
                        <div class="testi-name">Ninamma rai</div>
                        <div class="testi-role">IT Student</div>
                    </div>
                </div>
            </div>
            <div class="testi-card scroll-hidden" style="transition-delay:300ms">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Super fast, super clean. I use NoteShare for all my meeting notes and share public recaps with my team instantly."</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:linear-gradient(135deg,#10b981,#3b82f6)">R</div>
                    <div>
                        <div class="testi-name">Nikhil Tamang</div>
                        <div class="testi-role">IT Student</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     CTA BANNER
══════════════════════════════════════ -->
<section class="cta-banner scroll-hidden">
    <div class="section-container" style="text-align:center;">
        <h2 style="font-size:40px; font-weight:900; color:#fff; margin-bottom:16px;">Ready to start taking<br>better notes?</h2>
        <p style="color:rgba(255,255,255,0.8); font-size:18px; margin-bottom:40px;">Join our platform for better note-taking experience.</p>
        <?php if ($isLoggedIn): ?>
            <a href="dashboard.php" class="cta-btn">Go to My Dashboard →</a>
        <?php else: ?>
            <a href="signup.php" class="cta-btn">Create Free Account →</a>
        <?php endif; ?>
    </div>
</section>

<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer class="footer-v2">
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="index.php" class="brand" style="font-size:22px;">✦ NoteShare</a>
            <p>Your ideas deserve a beautiful home.</p>
        </div>
        <div class="footer-links">
            <a href="public_notes.php">Explore Notes</a>
            <a href="about.php">About</a>
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php">My Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            <?php endif; ?>
        </div>
        <p class="footer-copy">© <?= date('Y') ?> NoteShare. All rights reserved.</p>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>
