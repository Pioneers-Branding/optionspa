<?php /* "Could TMS Therapy Help You?" quiz strip, shown on every page below the hero
(same design as the homepage strip). Included from includes/footer.php; a small
script moves it to just below the page's first hero/banner section.
Edit THIS file to change the strip site-wide. */
$optQuizStripSkip = ['index.php', 'tms-quiz.php'];
foreach (get_included_files() as $optQuizStripFile) {
    if (in_array(basename($optQuizStripFile), $optQuizStripSkip, true)) {
        return;
    }
}
?>
<style>
    .opt-quiz-strip {
        padding: 30px 0;
        position: relative;
        z-index: 5;
        background: #fafbfc;
        clear: both;
    }

    .opt-quiz-strip *,
    .opt-quiz-strip *::before,
    .opt-quiz-strip *::after {
        box-sizing: border-box;
    }

    .opt-quiz-strip-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .opt-quiz-strip-card {
        background: #fff;
        border-radius: 12px;
        padding: 35px 50px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 30px;
        box-shadow: 0 15px 45px rgba(15, 44, 58, 0.1);
        border-left: 6px solid #ff7a15;
    }

    .opt-quiz-strip .opt-quiz-strip-title {
        font-family: 'DM Serif Display', serif;
        font-size: 1.65rem;
        line-height: 1.2;
        font-weight: 700;
        color: #0f2c3a;
        margin: 0 0 5px;
        padding: 0;
        text-transform: none;
        letter-spacing: normal;
    }

    .opt-quiz-strip .opt-quiz-strip-text {
        font-family: Arial, sans-serif;
        font-size: 1rem;
        line-height: 1.6;
        color: #5a6b7c;
        margin: 0;
        padding: 0;
    }

    .opt-quiz-strip .opt-quiz-strip-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ff7a15;
        color: #fff !important;
        padding: 18px 45px;
        border-radius: 50px;
        font-family: Barlow, sans-serif;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: 0.5px;
        line-height: 1.2;
        text-decoration: none !important;
        white-space: nowrap;
        box-shadow: 0 12px 24px rgba(255, 122, 21, 0.45);
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .opt-quiz-strip .opt-quiz-strip-btn:hover {
        background: #e8650a;
        transform: translateY(-2px);
    }

    @media (max-width: 991px) {
        .opt-quiz-strip {
            padding: 20px 0;
        }

        .opt-quiz-strip-card {
            flex-direction: column;
            text-align: center;
            padding: 40px 30px;
            gap: 25px;
        }

        .opt-quiz-strip .opt-quiz-strip-title {
            font-size: 1.4rem;
        }
    }
</style>
<section class="opt-quiz-strip" id="opt-quiz-strip" aria-label="TMS therapy quiz">
    <div class="opt-quiz-strip-container">
        <div class="opt-quiz-strip-card">
            <div>
                <h3 class="opt-quiz-strip-title">Could TMS Therapy Help You?</h3>
                <p class="opt-quiz-strip-text">Take our quick 2-minute quiz to find out if TMS therapy could be the
                    key to your mental wellness journey.</p>
            </div>
            <div>
                <a class="opt-quiz-strip-btn" href="tms-quiz">Take TMS Quiz</a>
            </div>
        </div>
    </div>
</section>
<script>
    (function () {
        // Move the strip to just below the page's hero/banner (the first full-width
        // block at the top of the page, under the floating header), like the homepage.
        // A page wrapper holds several full-width sections stacked on top of each other;
        // a hero/banner does not. Skip wrappers so the strip lands right after the hero.
        function wrapsSections(el, vw, depth) {
            depth = depth || 0;
            var count = 0, only = null;
            for (var c = el.firstElementChild; c; c = c.nextElementSibling) {
                if (/^(SCRIPT|STYLE|LINK|META|NOSCRIPT|TEMPLATE)$/.test(c.tagName)) continue;
                var cs = getComputedStyle(c);
                if (cs.position === 'absolute' || cs.position === 'fixed' || cs.display === 'none') continue;
                var r = c.getBoundingClientRect();
                if (r.width >= vw * 0.9 && r.height >= 100) { count++; only = c; }
                if (count >= 2) return true;
            }
            // Look through single-child wrappers (e.g. Elementor widget > container > sections)
            return count === 1 && depth < 5 ? wrapsSections(only, vw, depth + 1) : false;
        }

        function place() {
            var strip = document.getElementById('opt-quiz-strip');
            if (!strip) return;
            var header = document.getElementById('masthead');
            var vw = document.documentElement.clientWidth;
            var docH = document.documentElement.scrollHeight;
            var best = null;
            var nodes = document.querySelectorAll('body section, body div, body main, body article');
            for (var i = 0; i < nodes.length; i++) {
                var el = nodes[i];
                if (el === strip || strip.contains(el) || el.contains(strip)) continue;
                if (header && (header.contains(el) || el.contains(header))) continue;
                if (el.closest('footer, #opCookieConsent')) continue;
                var cs = getComputedStyle(el);
                if (cs.position === 'absolute' || cs.position === 'fixed' || cs.display === 'none' || cs.float !== 'none') continue;
                var parentCs = el.parentElement ? getComputedStyle(el.parentElement) : null;
                if (parentCs && (parentCs.display === 'flex' || parentCs.display === 'inline-flex') && parentCs.flexDirection.indexOf('row') === 0) continue;
                if (parentCs && parentCs.display === 'grid') continue;
                var r = el.getBoundingClientRect();
                var top = r.top + window.pageYOffset;
                if (top > 260 || r.width < vw * 0.9 || r.height < 150 || r.height > docH * 0.6) continue;
                if (wrapsSections(el, vw)) continue;
                // Prefer the outermost block (tallest) that still only covers the top area
                if (!best || r.height > best.h || (r.height === best.h && best.el.contains(el) === false && el.contains(best.el))) {
                    best = { el: el, h: r.height };
                }
            }
            if (best) {
                best.el.parentNode.insertBefore(strip, best.el.nextSibling);
            } else if (header) {
                header.parentNode.insertBefore(strip, header.nextSibling);
            }
            // Some sections are designed to overlap the hero (negative top margin, e.g. the
            // contact cards). Don't let them cover the strip: place the strip after them.
            for (var n = 0; n < 3; n++) {
                var next = strip.nextElementSibling;
                while (next && /^(SCRIPT|STYLE|LINK)$/.test(next.tagName)) next = next.nextElementSibling;
                if (!next) break;
                var sr = strip.getBoundingClientRect();
                var nr = next.getBoundingClientRect();
                if (nr.height > 0 && nr.top < sr.bottom - 1) {
                    next.parentNode.insertBefore(strip, next.nextSibling);
                } else {
                    break;
                }
            }
            strip.style.visibility = '';
        }
        var s = document.getElementById('opt-quiz-strip');
        if (s) s.style.visibility = 'hidden';
        if (document.readyState === 'complete') {
            place();
        } else {
            window.addEventListener('load', place);
        }
    })();
</script>
