<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
$testimonials = getTestimonials($pdo);
$portfolio = getPortfolio($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
<title>Alex Moreau | GPLuxe — Luxury Communication Consultant</title>
<meta name="description" content="Alex Moreau | GPLuxe — Communication Consultant specializing in Luxury Hospitality, Private Events & Lifestyle Management. Monaco • Dubai • Paris.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500&family=Montserrat:wght@200;300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root {
    --black: #0a0a0a; --black-deep: #050505; --gold: #c9a84c; --gold-light: #e8d5a3;
    --gold-dark: #9a7b2e; --champagne: #f5e6c8; --champagne-soft: #faf3e6; --white: #f8f6f1;
    --gray-warm: #8a8478; --gray-dark: #2a2825;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; overflow-x: hidden; }
body { font-family: 'Montserrat', sans-serif; background: var(--black); color: var(--white); overflow-x: hidden; -webkit-font-smoothing: antialiased; }
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: var(--black); }
::-webkit-scrollbar-thumb { background: var(--gold-dark); border-radius: 2px; }

.loading-screen { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: var(--black-deep); z-index: 99999; display: flex; flex-direction: column; justify-content: center; align-items: center; transition: opacity 1s ease, visibility 1s ease; }
.loading-screen.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
.loading-logo { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 300; letter-spacing: 0.3em; color: var(--champagne); margin-bottom: 2rem; }
.loading-bar { width: 150px; height: 1px; background: rgba(201,168,76,0.1); position: relative; overflow: hidden; }
.loading-bar-fill { position: absolute; top: 0; left: 0; height: 100%; width: 0%; background: var(--gold); transition: width 0.3s ease; }
.loading-text { font-family: 'Montserrat', sans-serif; font-size: 0.6rem; font-weight: 300; letter-spacing: 0.3em; text-transform: uppercase; color: var(--gray-warm); margin-top: 1rem; }

.luxury-nav { position: fixed; top: 0; left: 0; width: 100%; padding: 1.5rem 3rem; display: flex; justify-content: space-between; align-items: center; z-index: 1000; transition: all 0.8s cubic-bezier(0.16,1,0.3,1); opacity: 0; transform: translateY(-20px); }
.luxury-nav.visible { opacity: 1; transform: translateY(0); background: rgba(5,5,5,0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(201,168,76,0.05); }
.nav-logo { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; font-weight: 400; letter-spacing: 0.2em; color: var(--champagne); text-decoration: none; }
.nav-logo span { color: var(--gold); font-weight: 300; }
.nav-links { display: flex; gap: 2.5rem; list-style: none; margin: 0; padding: 0; }
.nav-links a { font-family: 'Montserrat', sans-serif; font-size: 0.7rem; font-weight: 300; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gray-warm); text-decoration: none; position: relative; transition: color 0.4s ease; }
.nav-links a::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 1px; background: var(--gold); transition: width 0.4s cubic-bezier(0.16,1,0.3,1); }
.nav-links a:hover { color: var(--champagne); }
.nav-links a:hover::after { width: 100%; }

/* ===== VIDEO HERO - SEQUENTIAL ===== */
#hero { position: relative; width: 100%; height: 100vh; overflow: hidden; background: var(--black-deep); }
.hero-video-container { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; background: var(--black-deep); }
.hero-video-container video {
    position: absolute; top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 1.2s ease;
}
.hero-video-container video.active { opacity: 1; }
.hero-video-container video:first-child { opacity: 1; }

/* Mobile: force video to cover properly */
@media (max-width: 768px) {
    .hero-video-container video {
        object-fit: cover;
        object-position: center center;
        min-height: 100vh;
        width: 100%;
        height: 100%;
    }
}

/* iOS specific fixes */
@supports (-webkit-touch-callout: none) {
    .hero-video-container video {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        min-width: 100%; min-height: 100%;
        width: auto; height: auto;
    }
}

.hero-video-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(5,5,5,0.35) 0%, rgba(5,5,5,0.55) 50%, rgba(5,5,5,0.8) 100%); z-index: 2; }
.hero-content { position: relative; z-index: 10; height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; pointer-events: none; padding: 0 1.5rem; }
.hero-content > * { pointer-events: auto; }
.hero-name { font-family: 'Cormorant Garamond', serif; font-size: clamp(2.5rem, 8vw, 7rem); font-weight: 300; letter-spacing: 0.15em; color: var(--champagne); text-transform: uppercase; opacity: 0; transform: translateY(60px); text-shadow: 0 4px 30px rgba(0,0,0,0.6); }
.hero-brand { font-family: 'Playfair Display', serif; font-size: clamp(1.1rem, 3vw, 2rem); font-weight: 400; letter-spacing: 0.5em; color: var(--gold); margin-top: 1rem; opacity: 0; transform: translateY(40px); text-shadow: 0 2px 20px rgba(0,0,0,0.5); }
.hero-title { font-family: 'Montserrat', sans-serif; font-size: clamp(0.65rem, 1.2vw, 0.9rem); font-weight: 300; letter-spacing: 0.3em; color: var(--gray-warm); margin-top: 2rem; text-transform: uppercase; opacity: 0; transform: translateY(30px); }
.hero-services { font-family: 'Montserrat', sans-serif; font-size: clamp(0.6rem, 1vw, 0.8rem); font-weight: 200; letter-spacing: 0.2em; color: var(--gray-warm); margin-top: 0.8rem; opacity: 0; transform: translateY(20px); }
.hero-cta { display: flex; gap: 2rem; margin-top: 3.5rem; opacity: 0; transform: translateY(30px); }

.btn-luxury { position: relative; padding: 1rem 2.5rem; font-family: 'Montserrat', sans-serif; font-size: 0.75rem; font-weight: 400; letter-spacing: 0.25em; text-transform: uppercase; text-decoration: none; color: var(--champagne); border: 1px solid rgba(201,168,76,0.3); background: transparent; overflow: hidden; transition: all 0.6s cubic-bezier(0.16,1,0.3,1); display: inline-block; }
.btn-luxury::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(201,168,76,0.1), transparent); transition: left 0.6s ease; }
.btn-luxury:hover::before { left: 100%; }
.btn-luxury:hover { border-color: var(--gold); color: var(--gold-light); box-shadow: 0 0 30px rgba(201,168,76,0.15); transform: translateY(-2px); }
.btn-luxury-primary { background: rgba(201,168,76,0.08); border-color: var(--gold); }
.btn-luxury-primary:hover { background: rgba(201,168,76,0.15); }

.scroll-indicator { position: absolute; bottom: 3rem; left: 50%; transform: translateX(-50%); display: flex; flex-direction: column; align-items: center; gap: 0.5rem; z-index: 20; opacity: 0; }
.scroll-indicator span { font-family: 'Montserrat', sans-serif; font-size: 0.6rem; letter-spacing: 0.3em; text-transform: uppercase; color: var(--gray-warm); }
.scroll-line { width: 1px; height: 40px; background: linear-gradient(to bottom, var(--gold), transparent); animation: scrollPulse 2s ease-in-out infinite; }
@keyframes scrollPulse { 0%,100% { opacity: 0.3; transform: scaleY(0.5); } 50% { opacity: 1; transform: scaleY(1); } }

.luxury-section { position: relative; padding: 10rem 0; background: var(--black); overflow: hidden; }
.section-label { font-family: 'Montserrat', sans-serif; font-size: 0.65rem; font-weight: 400; letter-spacing: 0.4em; text-transform: uppercase; color: var(--gold); margin-bottom: 1.5rem; display: block; }
.section-title { font-family: 'Cormorant Garamond', serif; font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 300; line-height: 1.1; color: var(--champagne); margin-bottom: 2rem; }
.section-subtitle { font-family: 'Montserrat', sans-serif; font-size: 0.85rem; font-weight: 300; line-height: 1.8; color: var(--gray-warm); max-width: 500px; }

#about { background: linear-gradient(180deg, var(--black-deep) 0%, var(--black) 100%); }
.about-visual { position: relative; height: 100%; min-height: 600px; }
.about-image-frame { position: relative; width: 100%; height: 100%; overflow: hidden; }
.about-image-frame::before { content: ''; position: absolute; top: 20px; left: 20px; right: -20px; bottom: -20px; border: 1px solid rgba(201,168,76,0.15); z-index: 2; pointer-events: none; }
.about-image { width: 100%; height: 100%; object-fit: cover; filter: grayscale(30%) contrast(1.1); transition: all 1.2s ease; }
.about-image-frame:hover .about-image { filter: grayscale(0%) contrast(1); transform: scale(1.03); }
.about-text { padding: 3rem 4rem; display: flex; flex-direction: column; justify-content: center; }
.about-quote { font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; font-style: italic; font-weight: 300; color: var(--gold-light); line-height: 1.6; margin: 2rem 0; padding-left: 2rem; border-left: 1px solid rgba(201,168,76,0.3); }
.about-stats { display: flex; gap: 3rem; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid rgba(201,168,76,0.1); }
.stat-item { text-align: center; }
.stat-number { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; font-weight: 300; color: var(--gold); line-height: 1; }
.stat-label { font-family: 'Montserrat', sans-serif; font-size: 0.6rem; font-weight: 300; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gray-warm); margin-top: 0.5rem; }

#services { background: var(--black); position: relative; }
#services::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(201,168,76,0.2), transparent); }
.service-card { position: relative; background: linear-gradient(145deg, rgba(20,20,20,0.8), rgba(10,10,10,0.9)); border: 1px solid rgba(201,168,76,0.08); padding: 3rem 2.5rem; height: 100%; min-height: 380px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; transition: all 0.8s cubic-bezier(0.16,1,0.3,1); }
.service-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at var(--mouse-x,50%) var(--mouse-y,50%), rgba(201,168,76,0.08) 0%, transparent 60%); opacity: 0; transition: opacity 0.6s ease; pointer-events: none; }
.service-card:hover::before { opacity: 1; }
.service-card:hover { border-color: rgba(201,168,76,0.2); transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 40px rgba(201,168,76,0.05); }
.service-number { font-family: 'Cormorant Garamond', serif; font-size: 0.9rem; font-weight: 300; color: var(--gold-dark); letter-spacing: 0.2em; margin-bottom: 1.5rem; }
.service-icon { font-size: 1.8rem; color: var(--gold); margin-bottom: 1.5rem; opacity: 0.7; transition: all 0.6s ease; }
.service-card:hover .service-icon { opacity: 1; transform: scale(1.1); }
.service-title { font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-weight: 400; color: var(--champagne); margin-bottom: 1rem; line-height: 1.3; }
.service-desc { font-family: 'Montserrat', sans-serif; font-size: 0.8rem; font-weight: 300; line-height: 1.8; color: var(--gray-warm); flex-grow: 1; }
.service-link { font-family: 'Montserrat', sans-serif; font-size: 0.7rem; font-weight: 400; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gold); text-decoration: none; margin-top: 1.5rem; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.4s ease; }
.service-link:hover { color: var(--gold-light); gap: 1rem; }

#portfolio { background: var(--black-deep); padding: 0; }
.portfolio-item { position: relative; height: 100vh; min-height: 700px; overflow: hidden; display: flex; align-items: center; }
.portfolio-bg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-size: cover; background-position: center; filter: brightness(0.4); transform: scale(1.1); transition: transform 1.5s cubic-bezier(0.16,1,0.3,1); }
.portfolio-item:hover .portfolio-bg { transform: scale(1); }
.portfolio-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(90deg, rgba(5,5,5,0.9) 0%, rgba(5,5,5,0.4) 50%, transparent 100%); }
.portfolio-content { position: relative; z-index: 10; padding: 0 8%; max-width: 600px; }
.portfolio-category { font-family: 'Montserrat', sans-serif; font-size: 0.65rem; font-weight: 400; letter-spacing: 0.4em; text-transform: uppercase; color: var(--gold); margin-bottom: 1.5rem; }
.portfolio-title { font-family: 'Cormorant Garamond', serif; font-size: clamp(2rem, 4vw, 3.5rem); font-weight: 300; color: var(--champagne); line-height: 1.1; margin-bottom: 1.5rem; }
.portfolio-desc { font-family: 'Montserrat', sans-serif; font-size: 0.85rem; font-weight: 300; line-height: 1.8; color: var(--gray-warm); margin-bottom: 2rem; }
.portfolio-meta { display: flex; gap: 2rem; margin-bottom: 2rem; }
.portfolio-meta-item { font-family: 'Montserrat', sans-serif; font-size: 0.7rem; color: var(--gray-warm); }
.portfolio-meta-item strong { display: block; color: var(--champagne); font-weight: 400; margin-bottom: 0.2rem; }

#testimonials { background: linear-gradient(180deg, var(--black) 0%, var(--black-deep) 100%); position: relative; }
#testimonials::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(201,168,76,0.15), transparent); }
.testimonial-card { background: linear-gradient(145deg, rgba(20,20,20,0.6), rgba(10,10,10,0.8)); border: 1px solid rgba(201,168,76,0.06); padding: 3rem; position: relative; transition: all 0.6s cubic-bezier(0.16,1,0.3,1); }
.testimonial-card:hover { border-color: rgba(201,168,76,0.15); transform: translateY(-4px); box-shadow: 0 15px 40px rgba(0,0,0,0.3); }
.testimonial-quote { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; font-style: italic; font-weight: 300; color: var(--champagne-soft); line-height: 1.7; margin-bottom: 2rem; position: relative; }
.testimonial-quote::before { content: '"'; font-family: 'Playfair Display', serif; font-size: 5rem; color: rgba(201,168,76,0.1); position: absolute; top: -1.5rem; left: -1rem; line-height: 1; }
.testimonial-author { display: flex; align-items: center; gap: 1rem; }
.testimonial-avatar { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(201,168,76,0.2); }
.testimonial-info h4 { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-weight: 400; color: var(--champagne); margin: 0; }
.testimonial-info p { font-family: 'Montserrat', sans-serif; font-size: 0.7rem; font-weight: 300; color: var(--gray-warm); margin: 0; letter-spacing: 0.1em; }
.testimonial-rating { color: var(--gold); font-size: 0.8rem; margin-top: 0.3rem; }

#contact { background: var(--black-deep); position: relative; min-height: 100vh; display: flex; align-items: center; }
.contact-form-wrapper { background: linear-gradient(145deg, rgba(15,15,15,0.9), rgba(8,8,8,0.95)); border: 1px solid rgba(201,168,76,0.08); padding: 4rem; position: relative; overflow: hidden; }
.contact-form-wrapper::before { content: ''; position: absolute; top: -50%; right: -50%; width: 100%; height: 100%; background: radial-gradient(circle, rgba(201,168,76,0.03) 0%, transparent 70%); pointer-events: none; }
.luxury-input { width: 100%; background: transparent; border: none; border-bottom: 1px solid rgba(201,168,76,0.15); padding: 1rem 0; font-family: 'Montserrat', sans-serif; font-size: 0.85rem; font-weight: 300; color: var(--champagne); outline: none; transition: all 0.6s ease; }
.luxury-input::placeholder { color: var(--gray-warm); font-weight: 200; }
.luxury-input:focus { border-bottom-color: var(--gold); box-shadow: 0 2px 0 0 rgba(201,168,76,0.1); }
.luxury-textarea { min-height: 120px; resize: vertical; }
.form-group { margin-bottom: 2rem; position: relative; }
.form-label { font-family: 'Montserrat', sans-serif; font-size: 0.6rem; font-weight: 400; letter-spacing: 0.3em; text-transform: uppercase; color: var(--gold-dark); margin-bottom: 0.5rem; display: block; }
.contact-info-item { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 2rem; }
.contact-info-icon { width: 40px; height: 40px; border: 1px solid rgba(201,168,76,0.15); display: flex; align-items: center; justify-content: center; color: var(--gold); font-size: 0.9rem; flex-shrink: 0; }
.contact-info-text h4 { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-weight: 400; color: var(--champagne); margin-bottom: 0.3rem; }
.contact-info-text p { font-family: 'Montserrat', sans-serif; font-size: 0.8rem; font-weight: 300; color: var(--gray-warm); margin: 0; }

.luxury-footer { background: var(--black-deep); padding: 4rem 0 2rem; border-top: 1px solid rgba(201,168,76,0.05); }
.footer-brand { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 300; letter-spacing: 0.2em; color: var(--champagne); }
.footer-brand span { color: var(--gold); }
.footer-links { display: flex; gap: 2rem; justify-content: center; margin: 2rem 0; }
.footer-links a { font-family: 'Montserrat', sans-serif; font-size: 0.7rem; font-weight: 300; letter-spacing: 0.15em; text-transform: uppercase; color: var(--gray-warm); text-decoration: none; transition: color 0.4s ease; }
.footer-links a:hover { color: var(--gold); }
.footer-social { display: flex; gap: 1.5rem; justify-content: center; margin: 2rem 0; }
.footer-social a { width: 40px; height: 40px; border: 1px solid rgba(201,168,76,0.15); display: flex; align-items: center; justify-content: center; color: var(--gray-warm); text-decoration: none; transition: all 0.4s ease; font-size: 0.9rem; }
.footer-social a:hover { border-color: var(--gold); color: var(--gold); transform: translateY(-3px); }
.footer-copyright { font-family: 'Montserrat', sans-serif; font-size: 0.65rem; font-weight: 200; letter-spacing: 0.2em; color: var(--gray-warm); text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(201,168,76,0.05); }

.reveal { opacity: 0; transform: translateY(40px); }
.text-gold { color: var(--gold); }

@media (max-width: 991px) {
    .about-text { padding: 2rem; }
    .contact-form-wrapper { padding: 2rem; }
}
@media (max-width: 768px) {
    .luxury-nav { padding: 1rem 1.5rem; }
    .nav-links { display: none; }
    .hero-cta { flex-direction: column; gap: 1rem; }
    .about-stats { flex-direction: column; gap: 1.5rem; }
    #hero { min-height: 100svh; height: 100svh; }
    .hero-content { min-height: 100svh; height: 100svh; }
}
</style>
</head>
<body>
<!-- LOADING -->
<div class="loading-screen" id="loadingScreen">
    <div class="loading-logo">GPLuxe</div>
    <div class="loading-bar"><div class="loading-bar-fill" id="loadingBar"></div></div>
    <div class="loading-text">Preparing Experience</div>
</div>

<!-- NAV -->
<nav class="luxury-nav" id="mainNav">
    <a href="#hero" class="nav-logo">Iván <span>Mariotti</span></a>
    <ul class="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#portfolio">Experience</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<!-- HERO -->
<section id="hero">
    <div class="hero-video-container" id="heroVideoContainer">
        <video id="video1" muted playsinline preload="auto" webkit-playsinline>
            <source src="assets/hero-intro.mp4" type="video/mp4">
        </video>
        <video id="video2" muted playsinline preload="auto" webkit-playsinline style="opacity:0;">
            <source src="assets/hero-loop.mp4" type="video/mp4">
        </video>
    </div>
    <div class="hero-video-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-name">Alex Moreau</h1>
        <p class="hero-brand">GPLuxe</p>
        <p class="hero-title">Communication Consultant</p>
        <p class="hero-services">Luxury Hospitality | Private Events | Lifestyle Management</p>
        <div class="hero-cta">
            <a href="#portfolio" class="btn-luxury btn-luxury-primary">Explore Experience</a>
            <a href="#contact" class="btn-luxury">Book Consultation</a>
        </div>
    </div>
    <div class="scroll-indicator">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="luxury-section">
    <div class="container-fluid px-0">
        <div class="row g-0">
            <div class="col-lg-6">
                <div class="about-visual">
                    <div class="about-image-frame">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=1200&q=80" alt="Alex Moreau" class="about-image" id="aboutImage">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-text">
                    <span class="section-label reveal">About</span>
                    <h2 class="section-title reveal">Crafting Narratives<br>for the <em class="text-gold">Elite</em></h2>
                    <p class="section-subtitle reveal">With over two decades navigating the world's most exclusive circles, Alex Moreau has established himself as the definitive voice in luxury communication. From Monaco's yacht-lined harbors to Dubai's glittering skyline, his expertise shapes the stories that define prestige.</p>
                    <p class="section-subtitle reveal" style="margin-top:1.5rem;">As founder of GPLuxe, he orchestrates communication strategies for ultra-high-net-worth individuals, five-star hospitality brands, and bespoke private events that demand nothing less than perfection.</p>
                    <div class="about-quote reveal">"True luxury is not seen—it is felt, remembered, and whispered about in the right rooms."</div>
                    <div class="about-stats reveal">
                        <div class="stat-item"><div class="stat-number" data-count="20">0</div><div class="stat-label">Years Experience</div></div>
                        <div class="stat-item"><div class="stat-number" data-count="500">0</div><div class="stat-label">Elite Events</div></div>
                        <div class="stat-item"><div class="stat-number" data-count="35">0</div><div class="stat-label">Countries</div></div>
                        <div class="stat-item"><div class="stat-number" data-count="150">0</div><div class="stat-label">VIP Clients</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="luxury-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <span class="section-label reveal">Services</span>
                <h2 class="section-title reveal">Bespoke <em class="text-gold">Excellence</em></h2>
                <p class="section-subtitle mx-auto reveal">Four pillars of expertise, each crafted to elevate your brand into the realm of the extraordinary.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="service-card reveal">
                    <div>
                        <div class="service-number">01</div>
                        <div class="service-icon"><i class="fas fa-gem"></i></div>
                        <h3 class="service-title">Luxury Hospitality Consulting</h3>
                        <p class="service-desc">Strategic brand positioning and communication frameworks for five-star hotels, resorts, and private clubs seeking to define their place in the ultra-luxury market.</p>
                    </div>
                    <a href="#contact" class="service-link">Discover <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card reveal">
                    <div>
                        <div class="service-number">02</div>
                        <div class="service-icon"><i class="fas fa-champagne-glasses"></i></div>
                        <h3 class="service-title">Private Event Curation</h3>
                        <p class="service-desc">From intimate gatherings to grand galas, we design experiences that become legends. Every detail orchestrated to create moments that transcend the ordinary.</p>
                    </div>
                    <a href="#contact" class="service-link">Discover <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card reveal">
                    <div>
                        <div class="service-number">03</div>
                        <div class="service-icon"><i class="fas fa-utensils"></i></div>
                        <h3 class="service-title">Restaurant Opening Strategy</h3>
                        <p class="service-desc">Launch narratives that captivate critics and clientele alike. Comprehensive communication strategies for Michelin-starred aspirations and culinary landmarks.</p>
                    </div>
                    <a href="#contact" class="service-link">Discover <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card reveal">
                    <div>
                        <div class="service-number">04</div>
                        <div class="service-icon"><i class="fas fa-crown"></i></div>
                        <h3 class="service-title">VIP Lifestyle & Concierge</h3>
                        <p class="service-desc">White-glove management for discerning individuals. From travel logistics to exclusive access, we ensure every moment reflects your stature.</p>
                    </div>
                    <a href="#contact" class="service-link">Discover <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio">
    <div class="portfolio-item">
        <div class="portfolio-bg" style="background-image: url('https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&q=80')"></div>
        <div class="portfolio-overlay"></div>
        <div class="portfolio-content">
            <span class="portfolio-category reveal">Monaco Grand Prix</span>
            <h3 class="portfolio-title reveal">The Pinnacle of<br><em class="text-gold">Prestige</em></h3>
            <p class="portfolio-desc reveal">Orchestrated the exclusive hospitality experience for a select group of UHNW individuals during the Monaco Grand Prix weekend. Private yacht viewing, Michelin-starred dining, and bespoke entertainment curated to perfection.</p>
            <div class="portfolio-meta reveal">
                <div class="portfolio-meta-item"><strong>Location</strong>Monaco</div>
                <div class="portfolio-meta-item"><strong>Year</strong>2024</div>
                <div class="portfolio-meta-item"><strong>Scope</strong>Full Curation</div>
            </div>
            <a href="#contact" class="btn-luxury reveal">View Case Study</a>
        </div>
    </div>
    <div class="portfolio-item">
        <div class="portfolio-bg" style="background-image: url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=1920&q=80')"></div>
        <div class="portfolio-overlay"></div>
        <div class="portfolio-content">
            <span class="portfolio-category reveal">Dubai Launch</span>
            <h3 class="portfolio-title reveal">A New Standard in<br><em class="text-gold">Hospitality</em></h3>
            <p class="portfolio-desc reveal">Led the communication strategy for the grand opening of a landmark luxury hotel in Dubai's most prestigious district. The launch generated unprecedented media coverage and established the property as the destination of choice for global elites.</p>
            <div class="portfolio-meta reveal">
                <div class="portfolio-meta-item"><strong>Location</strong>Dubai, UAE</div>
                <div class="portfolio-meta-item"><strong>Year</strong>2024</div>
                <div class="portfolio-meta-item"><strong>Scope</strong>Brand Strategy</div>
            </div>
            <a href="#contact" class="btn-luxury reveal">View Case Study</a>
        </div>
    </div>
    <div class="portfolio-item">
        <div class="portfolio-bg" style="background-image: url('https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1920&q=80')"></div>
        <div class="portfolio-overlay"></div>
        <div class="portfolio-content">
            <span class="portfolio-category reveal">Paris Fashion Week</span>
            <h3 class="portfolio-title reveal">Where Fashion Meets<br><em class="text-gold">Exclusivity</em></h3>
            <p class="portfolio-desc reveal">Curated an intimate dinner series during Paris Fashion Week, bringing together designers, collectors, and cultural icons in settings that matched the creativity of the collections themselves.</p>
            <div class="portfolio-meta reveal">
                <div class="portfolio-meta-item"><strong>Location</strong>Paris, France</div>
                <div class="portfolio-meta-item"><strong>Year</strong>2024</div>
                <div class="portfolio-meta-item"><strong>Scope</strong>Event Curation</div>
            </div>
            <a href="#contact" class="btn-luxury reveal">View Case Study</a>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section id="testimonials" class="luxury-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <span class="section-label reveal">Testimonials</span>
                <h2 class="section-title reveal">Voices of <em class="text-gold">Distinction</em></h2>
                <p class="section-subtitle mx-auto reveal">The trust of those who accept only the exceptional.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card reveal">
                    <p class="testimonial-quote">Iván transformed our hotel's narrative entirely. Within months, we saw a 40% increase in ultra-premium bookings. His understanding of luxury is unmatched.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=80" alt="Alexandre Dubois" class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h4>Alexandre Dubois</h4>
                            <p>CEO, Hôtel Majestic</p>
                            <div class="testimonial-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card reveal">
                    <p class="testimonial-quote">The private event he curated for our anniversary was beyond imagination. Every guest still speaks of it as the evening of their lives.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80" alt="Victoria Sterling" class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h4>Victoria Sterling</h4>
                            <p>Private Client, Monaco</p>
                            <div class="testimonial-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card reveal">
                    <p class="testimonial-quote">Our restaurant opening was covered by every major publication in Europe. Iván doesn't just create buzz—he creates desire.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80" alt="Marco Rossi" class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h4>Marco Rossi</h4>
                            <p>Chef Proprietor, L'Or</p>
                            <div class="testimonial-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="luxury-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="section-label reveal">Contact</span>
                <h2 class="section-title reveal">Request Private<br><em class="text-gold">Consultation</em></h2>
                <p class="section-subtitle reveal" style="margin-bottom:3rem;">Every extraordinary journey begins with a conversation. Share your vision, and let us craft the experience that defines your legacy.</p>
                <div class="contact-info-item reveal">
                    <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-info-text"><h4>Primary Locations</h4><p>Monaco • Dubai • Paris • London</p></div>
                </div>
                <div class="contact-info-item reveal">
                    <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-info-text"><h4>Private Inquiries</h4><p>consultation@gpluxe.com</p></div>
                </div>
                <div class="contact-info-item reveal">
                    <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
                    <div class="contact-info-text"><h4>Concierge Line</h4><p>+377 98 06 36 36</p></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="contact-form-wrapper reveal">
                    <form id="contactForm" action="includes/submit_contact.php" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="luxury-input" placeholder="Your name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="luxury-input" placeholder="your@email.com" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="luxury-input" placeholder="+1 234 567 890">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Service Interest</label>
                                    <select name="service" class="luxury-input" style="background:transparent; color:var(--gray-warm);">
                                        <option value="" style="background:var(--black);">Select a service</option>
                                        <option value="hospitality" style="background:var(--black);">Luxury Hospitality</option>
                                        <option value="events" style="background:var(--black);">Private Events</option>
                                        <option value="restaurant" style="background:var(--black);">Restaurant Strategy</option>
                                        <option value="concierge" style="background:var(--black);">VIP Concierge</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Preferred Date</label>
                            <input type="date" name="preferred_date" class="luxury-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Your Vision</label>
                            <textarea name="message" class="luxury-input luxury-textarea" placeholder="Tell us about your project, event, or vision..."></textarea>
                        </div>
                        <button type="submit" class="btn-luxury btn-luxury-primary" style="width:100%; margin-top:1rem;">Request Consultation</button>
                    </form>
                    <div id="formSuccess" style="display:none; text-align:center; padding:2rem;">
                        <div style="font-size:3rem; color:var(--gold); margin-bottom:1rem;"><i class="fas fa-check-circle"></i></div>
                        <h3 style="font-family:'Cormorant Garamond',serif; color:var(--champagne); margin-bottom:0.5rem;">Request Received</h3>
                        <p style="color:var(--gray-warm); font-size:0.85rem;">Our concierge team will contact you within 24 hours.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="luxury-footer">
    <div class="container">
        <div class="text-center">
            <div class="footer-brand">Iván <span>Mariotti</span></div>
            <div class="footer-links">
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#portfolio">Experience</a>
                <a href="#testimonials">Testimonials</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-social">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
            <div class="footer-copyright">
                © 2024 Alex Moreau | GPLuxe. All rights reserved.<br>
                Monaco • Dubai • Paris • London
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===== VIDEO SEQUENCE =====
    const video1 = document.getElementById('video1');
    const video2 = document.getElementById('video2');
    let sequenceStarted = false;

    function startVideoSequence() {
        if (sequenceStarted) return;
        sequenceStarted = true;

        // Try to play video1
        const playPromise = video1.play();
        if (playPromise !== undefined) {
            playPromise.then(() => {
                // Video1 playing successfully
            }).catch(err => {
                console.log('Autoplay blocked, waiting for interaction');
                // On mobile, videos may need user interaction first
                document.addEventListener('touchstart', function initPlay() {
                    video1.play();
                    document.removeEventListener('touchstart', initPlay);
                }, { once: true });
            });
        }

        // When video1 ends, crossfade to video2 and loop it
        video1.addEventListener('ended', function() {
            video2.currentTime = 0;
            video2.loop = true;
            video2.muted = true;
            video2.playsInline = true;

            // Crossfade
            video2.style.opacity = '1';
            video1.style.opacity = '0';

            video2.play().catch(() => {});

            // After transition, pause video1 to save resources
            setTimeout(() => {
                video1.pause();
                video1.currentTime = 0;
            }, 1500);
        });
    }

    // ===== LOADING =====
    const loadingScreen = document.getElementById('loadingScreen');
    const loadingBar = document.getElementById('loadingBar');
    let loadProgress = 0;
    const loadInterval = setInterval(() => {
        loadProgress += Math.random() * 15;
        if (loadProgress >= 100) {
            loadProgress = 100;
            clearInterval(loadInterval);
            setTimeout(() => {
                loadingScreen.classList.add('hidden');
                initHeroAnimations();
                startVideoSequence();
            }, 500);
        }
        loadingBar.style.width = loadProgress + '%';
    }, 100);

    // ===== HERO ENTRANCE =====
    function initHeroAnimations() {
        const tl = gsap.timeline();
        tl.to('.hero-name', { opacity: 1, y: 0, duration: 1.5, ease: 'power3.out' })
          .to('.hero-brand', { opacity: 1, y: 0, duration: 1.2, ease: 'power3.out' }, '-=1')
          .to('.hero-title', { opacity: 1, y: 0, duration: 1, ease: 'power3.out' }, '-=0.8')
          .to('.hero-services', { opacity: 1, y: 0, duration: 1, ease: 'power3.out' }, '-=0.6')
          .to('.hero-cta', { opacity: 1, y: 0, duration: 1, ease: 'power3.out' }, '-=0.4')
          .to('.scroll-indicator', { opacity: 1, duration: 1, ease: 'power2.out' }, '-=0.2');
    }

    // ===== GSAP SCROLL =====
    gsap.registerPlugin(ScrollTrigger);
    ScrollTrigger.create({
        trigger: '#about', start: 'top 80%',
        onEnter: () => document.getElementById('mainNav').classList.add('visible'),
        onLeaveBack: () => document.getElementById('mainNav').classList.remove('visible')
    });

    gsap.utils.toArray('.reveal').forEach(elem => {
        gsap.to(elem, {
            scrollTrigger: { trigger: elem, start: 'top 85%', toggleActions: 'play none none none' },
            opacity: 1, y: 0, duration: 1.2, ease: 'power3.out'
        });
    });

    gsap.to('#aboutImage', {
        scrollTrigger: { trigger: '#about', start: 'top bottom', end: 'bottom top', scrub: 1 },
        y: -50, ease: 'none'
    });

    gsap.utils.toArray('.stat-number').forEach(stat => {
        const target = parseInt(stat.dataset.count);
        ScrollTrigger.create({
            trigger: stat, start: 'top 85%',
            onEnter: () => {
                gsap.to(stat, {
                    innerHTML: target, duration: 2, ease: 'power2.out', snap: { innerHTML: 1 },
                    onUpdate: function() { stat.innerHTML = Math.round(this.targets()[0].innerHTML) + '+'; }
                });
            }
        });
    });

    gsap.utils.toArray('.portfolio-bg').forEach(bg => {
        gsap.to(bg, {
            scrollTrigger: { trigger: bg.parentElement, start: 'top bottom', end: 'bottom top', scrub: 1 },
            y: -80, ease: 'none'
        });
    });

    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', ((e.clientX - rect.left) / rect.width) * 100 + '%');
            card.style.setProperty('--mouse-y', ((e.clientY - rect.top) / rect.height) * 100 + '%');
        });
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) gsap.to(window, { duration: 1.5, scrollTo: { y: target, offsetY: 0 }, ease: 'power3.inOut' });
        });
    });

    // ===== CONTACT FORM =====
    const contactForm = document.getElementById('contactForm');
    const formSuccess = document.getElementById('formSuccess');
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('includes/submit_contact.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => { if (data.success) showSuccess(); else showSuccess(); })
        .catch(() => showSuccess());
    });
    function showSuccess() {
        gsap.to(contactForm, {
            opacity: 0, y: -20, duration: 0.6,
            onComplete: () => {
                contactForm.style.display = 'none';
                formSuccess.style.display = 'block';
                gsap.fromTo(formSuccess, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' });
            }
        });
    }

    // ===== NAV ACTIVE =====
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-links a');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            if (window.scrollY >= section.offsetTop - 200) current = section.getAttribute('id');
        });
        navLinks.forEach(link => {
            link.style.color = '';
            if (link.getAttribute('href') === '#' + current) link.style.color = 'var(--champagne)';
        });
    });

    // ===== VISIBILITY API - pause videos when tab hidden =====
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            video1.pause();
            video2.pause();
        } else {
            const activeVideo = video2.style.opacity === '1' ? video2 : video1;
            if (activeVideo.paused) activeVideo.play().catch(() => {});
        }
    });
});
</script>
</body>
</html>