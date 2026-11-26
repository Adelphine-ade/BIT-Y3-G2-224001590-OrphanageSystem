<?php
declare(strict_types=1);

// Public information only. Do not display private child, staff or donor records here.
$loggedIn = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CareBridge is an orphanage management initiative focused on coordinating care, sponsorship and donations responsibly.">
    <title>CareBridge | Care, hope and opportunity</title>
    <!-- Local fonts are used so the public page does not depend on internet access. -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/public.css?v=carebridge-background-2">
</head>
<body class="public-site">
<header class="public-nav">
    <a class="public-brand" href="<?= e(url('home')) ?>"><span class="brand-mark">♥</span> CareBridge</a>
    <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="public-navigation">☰</button>
    <nav class="public-links" id="public-navigation" aria-label="Main navigation">
        <a href="#about">About</a><a href="#what-we-do">What we do</a><a href="#approach">Our approach</a><a href="#get-involved">Get involved</a><a href="#contact">Contact</a>
        <a class="nav-login" href="<?= e(url('login')) ?>"><?= $loggedIn ? 'Staff workspace' : 'Staff login' ?></a>
    </nav>
</header>
<main>
<section class="hero-public">
    <div class="hero-copy reveal">
        <span class="eyebrow">CARE • DIGNITY • OPPORTUNITY</span>
        <h1>Every child deserves <em>a chance to thrive.</em></h1>
        <p>CareBridge supports the coordination of care, sponsorship and donations so that support can reach the children and programmes that need it.</p>
        <div class="hero-actions"><a class="public-button" href="#what-we-do">Discover our work <span>→</span></a><a class="text-link" href="#get-involved">How to get involved</a></div>
        <div class="hero-note"><span class="note-heart">♥</span><span><strong>Care with purpose</strong><small>Building connections around care and support.</small></span></div>
    </div>
</section>
<section class="trust-strip"><div><strong>01</strong><span>Child-centred care</span></div><div><strong>02</strong><span>Responsible coordination</span></div><div><strong>03</strong><span>Community partnership</span></div></section>
<section class="public-section about-section" id="about">
    <div class="section-intro reveal"><span class="eyebrow">WHO WE ARE</span><h2>Care is more than support. <em>It is a commitment.</em></h2></div>
    <div class="about-copy reveal"><p>CareBridge is an orphanage management system designed to help an organisation coordinate important activities related to children, sponsors and donations.</p><p>Our purpose is to make essential information easier for authorised team members to organise while keeping sensitive records protected.</p></div>
</section>
<section class="public-section work-section" id="what-we-do">
    <div class="center-heading reveal"><span class="eyebrow">WHAT WE DO</span><h2>Connecting care with the people who make it possible.</h2><p>Our work is organised around three important areas.</p></div>
    <div class="work-cards">
        <article class="work-card reveal"><div class="work-icon">♡</div><span class="card-number">01 / CHILDREN</span><h3>Coordinate child care</h3><p>Help authorised staff organise child-related records and coordinate the support each child receives.</p></article>
        <article class="work-card reveal"><div class="work-icon">♧</div><span class="card-number">02 / SPONSORS</span><h3>Build sponsor connections</h3><p>Maintain sponsor information and support clear coordination between sponsors and the organisation.</p></article>
        <article class="work-card reveal"><div class="work-icon">◎</div><span class="card-number">03 / DONATIONS</span><h3>Record contributions</h3><p>Record and manage donation information to help the team keep track of contributions.</p></article>
    </div>
</section>
<section class="approach-section" id="approach">
    <div class="approach-copy reveal"><span class="eyebrow">OUR COMMITMENT</span><h2>Trust begins with <em>responsible care.</em></h2><p>Children's personal information is sensitive. CareBridge separates public information from the private workspace used by authorised administrators and staff.</p><ul><li><span>✓</span> Private records require an authorised account.</li><li><span>✓</span> Access is managed by assigned user roles.</li><li><span>✓</span> Public visitors can learn about the system without viewing confidential records.</li></ul></div>
</section>
<section class="involved-section" id="get-involved">
    <div class="involved-inner reveal"><span class="eyebrow light">BE PART OF THE JOURNEY</span><h2>Good things happen when people care together.</h2><p>Interested in supporting the organisation, making a donation or asking about a child's needs? Contact our team directly. Our authorised staff will guide you through the appropriate process.</p><a class="public-button light-button" href="#contact">Contact our team <span>→</span></a></div>
</section>
<section class="contact-section" id="contact">
    <div class="contact-heading reveal"><span class="eyebrow">WE WOULD LOVE TO HEAR FROM YOU</span><h2>Get in touch. <em>Let's make a difference.</em></h2><p>Have a question, want to make a donation, explore a partnership or ask about child registration? Reach our team using the official contact details below. No account is needed.</p></div>
    <div class="contact-options reveal">
        <a class="contact-option" href="mailto:carebridge@gmail.com"><span class="contact-icon">✉</span><span><strong>Email CareBridge</strong><small>carebridge@gmail.com</small></span><span class="contact-arrow">→</span></a>
        <a class="contact-option" href="tel:+250792549084"><span class="contact-icon">☎</span><span><strong>Call our team</strong><small>0792549084</small></span><span class="contact-arrow">→</span></a>
        <a class="contact-option" href="https://wa.me/250792549084" target="_blank" rel="noopener noreferrer"><span class="contact-icon">☏</span><span><strong>WhatsApp</strong><small>Chat with CareBridge</small></span><span class="contact-arrow">→</span></a>
    </div>
    <p class="contact-note">For child registration and other sensitive matters, please speak directly with authorised CareBridge staff. Do not send confidential child information through public channels.</p>
</section>
</main>
<footer class="public-footer"><a class="public-brand" href="<?= e(url('home')) ?>"><span class="brand-mark">♥</span> CareBridge</a><p>Care with purpose. Every record helps coordinate support and care.</p><span>© <?= date('Y') ?> CareBridge. All rights reserved.</span></footer>
<script src="assets/js/public.js?v=carebridge-home-local-1" defer></script>
</body>
</html>
