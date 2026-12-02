<?php /* Sticky call / book bar on phones. Included from footer.php and the older-template pages. */ ?>
<style>
.opa-mcta{display:none}
@media (max-width:768px){
.opa-mcta{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:9990;background:#0F2C3A;box-shadow:0 -4px 16px rgba(0,0,0,.2);padding:8px calc(8px + env(safe-area-inset-right)) calc(8px + env(safe-area-inset-bottom)) calc(8px + env(safe-area-inset-left));gap:8px}
.opa-mcta a{flex:1;display:flex;align-items:center;justify-content:center;gap:8px;min-height:48px;border-radius:40px;font:700 16px/1 system-ui,-apple-system,sans-serif;text-decoration:none}
.opa-mcta .opa-mcta-call{background:#FF7A15;color:#fff}
.opa-mcta .opa-mcta-book{background:#fff;color:#0F2C3A}
body{padding-bottom:72px}
}
</style>
<nav class="opa-mcta" aria-label="Contact Options Psychiatry">
<a class="opa-mcta-call" href="tel:+16107416567"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>Call Now</a>
<a class="opa-mcta-book" href="contact">Book a Visit</a>
</nav>
