<!DOCTYPE html>

<html lang="en-US" prefix="og: https://ogp.me/ns#">

<head>
<?php include __DIR__ . '/includes/consent-head.php'; ?><script>(function(){var q=[],fired=false,W=window,D=document;
function fire(){if(fired)return;fired=true;while(q.length){try{q.shift()()}catch(e){}}}
['scroll','click','touchstart','keydown','pointerdown'].forEach(function(e){W.addEventListener(e,fire,{once:true,passive:true})});
W.addEventListener('visibilitychange',function(){if(D.visibilityState==='hidden')fire()});

function isTag(el){return el&&el.tagName==='SCRIPT'&&el.src&&/googletagmanager\.com\/(gtm|gtag)\.js|connect\.facebook\.net|usermaven\.com|leadconnectorhq|link\.msgsndr/.test(el.src)}
var ib=Node.prototype.insertBefore,ac=Node.prototype.appendChild;
Node.prototype.insertBefore=function(el){if(isTag(el)){var s=this,a=arguments;q.push(function(){ib.apply(s,a)});return el}return ib.apply(this,arguments)};
Node.prototype.appendChild=function(el){if(isTag(el)){var s=this,a=arguments;q.push(function(){ac.apply(s,a)});return el}return ac.apply(this,arguments)};
q.push(function(){var s=D.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id=G-E9TV9LJDWM';ac.call(D.head,s)});
})();</script>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1" name="viewport" />
<link href="_external/gmpg.org/xfn/11/index.html" rel="profile" />

<script type="text/javascript">
window.flatStyles = window.flatStyles || ''

window.lightspeedOptimizeStylesheet = function () {
const currentStylesheet = document.querySelector('.tcb-lightspeed-style:not([data-ls-optimized])')

if (currentStylesheet) {
try {
if (currentStylesheet.sheet && currentStylesheet.sheet.cssRules) {
if (window.flatStyles) {
if (this.optimizing) {
setTimeout(window.lightspeedOptimizeStylesheet.bind(this), 24)
} else {
this.optimizing = true;

let rulesIndex = 0;

while (rulesIndex < currentStylesheet.sheet.cssRules.length) {
const rule = currentStylesheet.sheet.cssRules[rulesIndex]
/* remove rules that already exist in the page */
if (rule.type === CSSRule.STYLE_RULE && window.flatStyles.includes(`${rule.selectorText}{`)) {
currentStylesheet.sheet.deleteRule(rulesIndex)
} else {
rulesIndex++
}
}
/* optimize, mark it such, move to the next file, append the styles we have until now */
currentStylesheet.setAttribute('data-ls-optimized', '1')

window.flatStyles += currentStylesheet.innerHTML

this.optimizing = false
}
} else {
window.flatStyles = currentStylesheet.innerHTML
currentStylesheet.setAttribute('data-ls-optimized', '1')
}
}
} catch (error) {
console.warn(error)
}

if (currentStylesheet.parentElement.tagName !== 'HEAD') {
/* always make sure that those styles end up in the head */
const stylesheetID = currentStylesheet.id;
/**
* make sure that there is only one copy of the css
* e.g display CSS
*/
if ((!stylesheetID || (stylesheetID && !document.querySelector(`head #${stylesheetID}`)))) {
document.head.prepend(currentStylesheet)
} else {
currentStylesheet.remove();
}
}
}
}

window.lightspeedOptimizeFlat = function (styleSheetElement) {
if (document.querySelectorAll('link[href*="thrive_flat.css"]').length > 1) {
/* disable this flat if we already have one */
styleSheetElement.setAttribute('disabled', true)
} else {
/* if this is the first one, make sure he's in head */
if (styleSheetElement.parentElement.tagName !== 'HEAD') {
document.head.append(styleSheetElement)
}
}
}
</script>
<style class="tcb-lightspeed-style" id="tcb-style-base-page-4198"
onload="typeof window.lightspeedOptimizeStylesheet === 'function' &amp;&amp; window.lightspeedOptimizeStylesheet()"
type="text/css">
body:not(.tve_editor_page) .thrv_wrapper.thrv_footer,
body:not(.tve_editor_page) .thrv_wrapper.thrv_header {
padding: 0px;
}

.tcb-post-content.thrv_wrapper {
margin-top: 15px;
margin-bottom: 15px;
padding: 0px;
}

#tve_editor .tcb-post-content p {
font-size: 16px;
line-height: 1.6em;
}

.notifications-content-wrapper.tcb-permanently-hidden {
display: none !important;
}

.tcb-permanently-hidden {
display: none !important;
}

.tar-disabled {
cursor: default;
opacity: 0.4;
pointer-events: none;
}

.tve_js_placeholder {
background: none !important;
}

html {
text-rendering: auto !important;
}

html body {
text-rendering: auto !important;
}

.thrv_wrapper {
margin-top: 20px;
margin-bottom: 20px;
padding: 1px;
}

.thrv_wrapper div {
box-sizing: content-box;
}

.tve_shortcode_editor h1 {
padding: 0px;
}

p {
font-size: 1em;
}

:not(#_s):not(#_s) .tcb-conditional-display-placeholder {
min-height: var(--tcb-container-height-d, 100px) !important;
position: relative;
}

:not(#_s):not(#_s) .tcb-conditional-display-placeholder.thrv-page-section {
box-sizing: border-box;
margin: 0px;
}

:not(#_s):not(#_s) .tcb-conditional-display-placeholder.thrv-content-box {
box-sizing: border-box;
}

:not(#_s):not(#_s) .tcb-conditional-display-placeholder .tve-page-section-out,
:not(#_s):not(#_s) .tcb-conditional-display-placeholder .tve-content-box-background {
box-sizing: border-box;
position: absolute;
width: 100%;
height: 100%;
left: 0px;
top: 0px;
overflow: hidden;
}

body:not(.ttb-editor-page) .tcb-post-content::before,
body:not(.ttb-editor-page) .tcb-post-content::after {
display: none;
}

@media (max-width: 1023px) {
:not(#_s):not(#_s) .tcb-conditional-display-placeholder {
min-height: var(--tcb-container-height-t) !important;
}
}

@media (max-width: 767px) {
html {
overflow-x: hidden !important;
}

html,
body {
max-width: 100vw !important;
}

:not(#_s):not(#_s) .tcb-conditional-display-placeholder {
min-height: var(--tcb-container-height-m) !important;
}
}

@media screen and (max-device-width: 480px) {
body {
text-size-adjust: none;
}
}
</style>
<link href="wp-content/uploads/thrive/tcb-base-css-32-1633582922.css" id="tcb-style-base-thrive_template-32"
media="all" rel="stylesheet" type="text/css" />
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_89be45ec.css" rel="stylesheet" type="text/css"/>
<!-- Google Tag Manager for WordPress by gtm4wp.com -->
<script data-cfasync="false" data-pagespeed-no-defer="">
var gtm4wp_datalayer_name = "dataLayer";
var dataLayer = dataLayer || [];
</script>
<!-- End Google Tag Manager for WordPress by gtm4wp.com -->
<!-- Search Engine Optimization by Rank Math - https://rankmath.com/ -->
    <title>Am I a Candidate for TMS Therapy? Free 1-Minute Quiz - Options Psychiatry</title>
<meta
        content="Still depressed after trying medication? Take our free 1-minute quiz to see if FDA-cleared TMS therapy at Options Psychiatry in Reading, PA may be right for you."
name="description" />
<meta content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large" name="robots" />
<link href="https://www.optionspa.com/tms-quiz" rel="canonical" />
<meta content="en_US" property="og:locale" />
<meta content="article" property="og:type" />
    <meta content="Am I a Candidate for TMS Therapy? Free 1-Minute Quiz" property="og:title" />
<meta
        content="Still depressed after trying medication? Take our free 1-minute quiz to see if FDA-cleared TMS therapy at Options Psychiatry in Reading, PA may be right for you."
property="og:description" />
<meta content="https://www.optionspa.com/tms-quiz" property="og:url"/>
<meta content="Options Psychiatry" property="og:site_name" />
<meta content="2026-04-11T04:13:27-04:00" property="og:updated_time" />
<meta content="summary_large_image" name="twitter:card" />
    <meta content="Am I a Candidate for TMS Therapy? Free 1-Minute Quiz" name="twitter:title" />
<meta
        content="Still depressed after trying medication? Take our free 1-minute quiz to see if FDA-cleared TMS therapy at Options Psychiatry in Reading, PA may be right for you."
name="twitter:description" />
<meta content="Time to read" name="twitter:label1" />
    <meta content="1 minute" name="twitter:data1" />
<!-- /Rank Math WordPress SEO plugin -->
<link href="//fonts.googleapis.com" rel="dns-prefetch" />


<style id="wp-img-auto-sizes-contain-inline-css" type="text/css">
img:is([sizes=auto i], [sizes^="auto," i]) {
contain-intrinsic-size: 3000px 1500px
}

/*# sourceURL=wp-img-auto-sizes-contain-inline-css */
</style>
<link href="wp-content/plugins/header-footer-elementor/inc/widgets-css/frontend__qf7ffcae6.css"
id="hfe-widgets-style-css" media="all" rel="stylesheet" type="text/css" />
<style id="wp-emoji-styles-inline-css" type="text/css">
img.wp-smiley,
img.emoji {
display: inline !important;
border: none !important;
box-shadow: none !important;
height: 1em !important;
width: 1em !important;
margin: 0 0.07em !important;
vertical-align: -0.1em !important;
background: none !important;
padding: 0 !important;
}

/*# sourceURL=wp-emoji-styles-inline-css */
</style>
<link href="wp-includes/css/dist/block-library/style.min__q98f937dc.css" id="wp-block-library-css" media="all"
rel="stylesheet" type="text/css" />
<style id="classic-theme-styles-inline-css" type="text/css">
/*! This file is auto-generated */
.wp-block-button__link {
color: #fff;
background-color: #32373c;
border-radius: 9999px;
box-shadow: none;
text-decoration: none;
padding: calc(.667em + 2px) calc(1.333em + 2px);
font-size: 1.125em
}

.wp-block-file__button {
background: #32373c;
color: #fff;
text-decoration: none
}

/*# sourceURL=/wp-includes/css/classic-themes.min.css */
</style>
<link href="wp-content/plugins/wp-blog-post-layouts/includes/assets/css/build__q8daf52c7.css"
id="wpblog-post-layouts-block-style-css" media="all" rel="stylesheet" type="text/css" />
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_24b3d10f.css" rel="stylesheet" type="text/css"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_491ed5a7.css" rel="stylesheet" type="text/css"/>


















<script id="jquery-core-js" src="wp-includes/js/jquery/jquery.min__qf43b551b.js" type="text/javascript" defer></script>
<script id="jquery-migrate-js" src="wp-includes/js/jquery/jquery-migrate.min__q558973c0.js"
type="text/javascript" defer></script>
<script id="jquery-js-after" type="text/javascript">document.addEventListener('DOMContentLoaded',function(){
/* <![CDATA[ */
!function ($) { "use strict"; $(document).ready(function () { $(this).scrollTop() > 100 && $(".hfe-scroll-to-top-wrap").removeClass("hfe-scroll-to-top-hide"), $(window).scroll(function () { $(this).scrollTop() < 100 ? $(".hfe-scroll-to-top-wrap").fadeOut(300) : $(".hfe-scroll-to-top-wrap").fadeIn(300) }), $(".hfe-scroll-to-top-wrap").on("click", function () { $("html, body").animate({ scrollTop: 0 }, 300); return !1 }) }) }(jQuery);
!function ($) { 'use strict'; $(document).ready(function () { var bar = $('.hfe-reading-progress-bar'); if (!bar.length) return; $(window).on('scroll', function () { var s = $(window).scrollTop(), d = $(document).height() - $(window).height(), p = d ? s / d * 100 : 0; bar.css('width', p + '%') }); }); }(jQuery);

/* ]]> */

});</script>
<script id="jquery-ui-core-js" src="wp-includes/js/jquery/ui/core.min__qb37ee774.js"
type="text/javascript" defer></script>
<script id="jquery-ui-menu-js" src="wp-includes/js/jquery/ui/menu.min__qb37ee774.js"
type="text/javascript" defer></script>
<script id="wp-dom-ready-js" src="wp-includes/js/dist/dom-ready.min__q5346137b.js" type="text/javascript" defer></script>
<script id="wp-hooks-js" src="wp-includes/js/dist/hooks.min__qaf5f3db4.js" type="text/javascript" defer></script>
<script id="wp-i18n-js" src="wp-includes/js/dist/i18n.min__q1cde93bb.js" type="text/javascript" defer></script>
<script id="wp-i18n-js-after" type="text/javascript">document.addEventListener('DOMContentLoaded',function(){
/* <![CDATA[ */
wp.i18n.setLocaleData({ 'text direction\u0004ltr': ['ltr'] });

/* ]]> */

});</script>
<script id="wp-a11y-js" src="wp-includes/js/dist/a11y.min__q1b1cf71c.js" type="text/javascript" defer></script>
<script id="jquery-ui-autocomplete-js" src="wp-includes/js/jquery/ui/autocomplete.min__qb37ee774.js"
type="text/javascript" defer></script>
<script id="imagesloaded-js" src="wp-includes/js/imagesloaded.min__qbb938083.js" type="text/javascript" defer></script>
<script id="masonry-js" src="wp-includes/js/masonry.min__q3a0508bb.js" type="text/javascript" defer></script>
<script id="jquery-masonry-js" src="wp-includes/js/jquery/jquery.masonry.min__qef703437.js"
type="text/javascript" defer></script>
<script id="tve_frontend-js-extra" type="text/javascript">
/* <![CDATA[ */
var tve_frontend_options = { "ajaxurl": "https://www.optionspa.com/wp-admin/admin-ajax.php", "is_editor_page": "", "page_events": [], "is_single": "1", "social_fb_app_id": "", "dash_url": "https://www.optionspa.com/wp-content/plugins/thrive-ultimatum/thrive-dashboard", "queried_object": { "ID": 4198, "post_author": "4" }, "query_vars": { "page": "", "pagename": "tms-quiz", "certificate_u": "" }, "$_POST": [], "translations": { "Copy": "Copy", "empty_username": "ERROR: The username field is empty.", "empty_password": "ERROR: The password field is empty.", "empty_login": "ERROR: Enter a username or email address.", "min_chars": "At least %s characters are needed", "no_headings": "No headings found", "registration_err": { "required_field": "\u003Cstrong\u003EError\u003C/strong\u003E: This field is required", "required_email": "\u003Cstrong\u003EError\u003C/strong\u003E: Please type your email address", "invalid_email": "\u003Cstrong\u003EError\u003C/strong\u003E: The email address isn&#8217;t correct", "passwordmismatch": "\u003Cstrong\u003EError\u003C/strong\u003E: Password mismatch" } }, "routes": { "posts": "https://www.optionspa.com/wp-json/tcb/v1/posts", "video_reporting": "https://www.optionspa.com/wp-json/tcb/v1/video-reporting", "courses": "https://www.optionspa.com/wp-json/tva/v1/course_list_element", "certificate_search": "https://www.optionspa.com/wp-json/tva/v1/certificate/search", "assessments": "https://www.optionspa.com/wp-json/tva/v1/user/assessment", "testimonials": "https://www.optionspa.com/wp-json/tcb/v1/testimonials" }, "nonce": "52d3aee43c", "allow_video_src": "", "google_client_id": null, "google_api_key": null, "facebook_app_id": null, "lead_generation_custom_tag_apis": ["activecampaign", "aweber", "convertkit", "drip", "klicktipp", "mailchimp", "sendlane", "zapier"], "post_request_data": [], "user_profile_nonce": "4c5041a2b9", "ip": "14.195.188.138", "current_user": [], "post_id": "4198", "post_title": "Quiz", "post_type": "page", "post_url": "https://www.optionspa.com/tms-quiz/", "is_lp": "", "conditional_display": { "is_tooltip_dismissed": false } };
//# sourceURL=tve_frontend-js-extra
/* ]]> */
</script>
<script id="tve_frontend-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/general.min__qe79741bf.js"
type="text/javascript" defer></script>
<script id="theme-frontend-js-extra" type="text/javascript">
/* <![CDATA[ */
        var thrive_front_localize = { "comments_form": { "error_defaults": { "email": "Email address invalid", "url": "Website address invalid", "required": "Required field missing" } }, "routes": { "posts": "https://www.optionspa.com/wp-json/tcb/v1/posts", "frontend": "https://www.optionspa.com/wp-json/ttb/v1/frontend" }, "tar_post_url": "?tve=true&action=architect&from_theme=1", "is_editor": "", "ID": "32", "template_url": "?tve=true&action=architect&from_tar=4198", "pagination_url": { "template": "https://www.optionspa.com/tms-quiz", "base": "https://www.optionspa.com/tms-quiz" }, "sidebar_visibility": [], "is_singular": "1", "is_user_logged_in": "" };
//# sourceURL=theme-frontend-js-extra
/* ]]> */
</script>
<script id="theme-frontend-js" src="wp-content/themes/thrive-theme/inc/assets/dist/frontend.min__q784709ed.js"
type="text/javascript" defer></script>
<script id="display-testimonials-tcb-js"
src="wp-content/plugins/thrive-ovation/tcb-bridge/frontend/js/display-testimonials-tcb.min__qe79741bf.js"
type="text/javascript" defer></script>


<meta content="IQ1dcuJ47hx3D0nkl5e3QOOCEIZ_UU7NBBkRGBNuLN4" name="google-site-verification" />
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_e8c549ae.css" rel="stylesheet" type="text/css"/>


<!-- start Simple Custom CSS and JS -->
<!-- Add HTML code to the header or the footer.

For example, you can use the following code for loading the jQuery library from Google CDN:


or the following one for loading the Bootstrap library from jsDelivr:
<link rel="stylesheet" href="assets-ext/cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<!-- Google Fonts -->

<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
<link href="_external/fonts.googleapis.com/css2/index__q179b911d.html" rel="stylesheet" />
<!-- Font Awesome -->
<link href="_external/cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" media="print" onload="this.media='all'" />
<!-- End of the comment -->
<!-- end Simple Custom CSS and JS -->
<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
/* Default comment here */

</script>
<!-- end Simple Custom CSS and JS -->
<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">


/* Default comment here */

</script>
<!-- end Simple Custom CSS and JS -->
<link href="_external/cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
rel="stylesheet" media="print" onload="this.media='all'" />
<!-- Meta Pixel Code -->
<script>
!function (f, b, e, v, n, t, s) {
if (f.fbq) return; n = f.fbq = function () {
n.callMethod ?
n.callMethod.apply(n, arguments) : n.queue.push(arguments)
};
if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
n.queue = []; t = b.createElement(e); t.async = !0;
t.src = v; s = b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t, s)
}(window, document, 'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1018652800573698');
fbq('track', 'PageView');
</script>
<!-- End Meta Pixel Code -->
<script type="text/javascript">
window.opConsent && opConsent.onGrant(function () {
window.usermaven = window.usermaven || (function () { (window.usermavenQ = window.usermavenQ || []).push(arguments); })
var t = document.createElement('script'),
s = document.getElementsByTagName('script')[0];
t.defer = true;
t.id = 'um-tracker';
t.setAttribute('data-tracking-host', "https://events.usermaven.com")
t.setAttribute('data-key', 'UMn2O1MhLr');
t.setAttribute('data-autocapture', 'true');
t.src = 'https://t.usermaven.com/lib.js';
s.parentNode.insertBefore(t, s);
});
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->


<!-- Google Tag Manager -->

<!-- Google tag (gtag.js) -->

<script>
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
gtag('js', new Date());

gtag('config', 'AW-16883360986');
</script>
    <!-- Google Ads "Submit lead form" conversion moved to TMS quiz form submit -->
<!-- Google tag (gtag.js) -->

<script>
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
gtag('js', new Date());

gtag('config', 'G-E9TV9LJDWM');
</script>
<style>
/* for unique landing page accent color values,  put any new css added here inside tcb-bridge/js/editor */

/* accent color */
#thrive-comments .tcm-color-ac,
#thrive-comments .tcm-color-ac span {
color: #03a9f4;
}

/* accent color background */
#thrive-comments .tcm-background-color-ac,
#thrive-comments .tcm-background-color-ac-h:hover span,
#thrive-comments .tcm-background-color-ac-active:active {
background-color: #03a9f4
}

/* accent color border */
#thrive-comments .tcm-border-color-ac {
border-color: #03a9f4;
outline: none;
}

#thrive-comments .tcm-border-color-ac-h:hover {
border-color: #03a9f4;
}

#thrive-comments .tcm-border-bottom-color-ac {
border-bottom-color: #03a9f4;
}

/* accent color fill*/
#thrive-comments .tcm-svg-fill-ac {
fill: #03a9f4;
}

/* accent color for general elements */

/* inputs */
#thrive-comments textarea:focus,
#thrive-comments input:focus {
border-color: #03a9f4;
box-shadow: inset 0 0 3px#03a9f4;
}

/* links */
#thrive-comments a {
color: #03a9f4;
}

/*
* buttons and login links
* using id to override the default css border-bottom
*/
#thrive-comments button,
#thrive-comments #tcm-login-up,
#thrive-comments #tcm-login-down {
color: #03a9f4;
border-color: #03a9f4;
}

/* general buttons hover and active functionality */
#thrive-comments button:hover,
#thrive-comments button:focus,
#thrive-comments button:active {
background-color: #03a9f4
}
</style>
<!-- Google Tag Manager -->
<script>(function (w, d, s, l, i) {
w[l] = w[l] || []; w[l].push({
'gtm.start':
new Date().getTime(), event: 'gtm.js'
}); var f = d.getElementsByTagName(s)[0],
j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
})(window, document, 'script', 'dataLayer', 'GTM-T79WRWW');</script>
<!-- End Google Tag Manager -->
<!-- Google Tag Manager for WordPress by gtm4wp.com -->
<!-- GTM Container placement set to off -->
<script data-cfasync="false" data-pagespeed-no-defer="">
var dataLayer_content = { "pagePostType": "page", "pagePostType2": "single-page", "pagePostAuthor": "Dr. Cyntrell Crawford" };
dataLayer.push(dataLayer_content);
</script>
<script data-cfasync="false" data-pagespeed-no-defer="">
console.warn && console.warn("[GTM4WP] Google Tag Manager container code placement set to OFF !!!");
console.warn && console.warn("[GTM4WP] Data layer codes are active but GTM container must be loaded using custom coding !!!");
</script>
<!-- End Google Tag Manager for WordPress by gtm4wp.com --><!-- Google Tag Manager -->

<!-- End Google Tag Manager -->
<style id="thrive-theme-layout-css" type="text/css">
@media (min-width: 300px) {
.thrive-layout-19 .main-container .sidebar-section {
width: 28.51%;
}

.thrive-layout-19 .main-container .content-section {
width: calc(71.49% - 80px);
}
}

@media (max-width: 1023px) {
.thrive-layout-19 .main-container {
flex-wrap: wrap;
}

.thrive-layout-19 #wrapper .main-content-background,
.thrive-layout-19 #wrapper .layout-background-width .section-background,
.thrive-layout-19 #wrapper .layout-background-width .symbol-section-out {
width: 100%;
}

.thrive-layout-19 .layout-content-width.main-container {
width: 100%;
}

.thrive-layout-19 .layout-content-width>.section-content {
width: 100%;
}

.thrive-layout-19 .layout-content-width .symbol-section-in {
width: 100%;
}
}
</style>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_d933be2c.css" rel="stylesheet" type="text/css"/>
<meta
content="Elementor 3.35.3; features: e_font_icon_svg, additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-swap"
name="generator" />
<style>
.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
background-image: none !important;
}

@media screen and (max-height: 1024px) {

.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
background-image: none !important;
}
}

@media screen and (max-height: 640px) {

.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
background-image: none !important;
}
}
</style>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_5780d69e.css" rel="stylesheet" type="text/css"/>


<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_534e4bce.css" rel="stylesheet" type="text/css"/>
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="icon" sizes="32x32" />
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="icon" sizes="192x192" />
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="apple-touch-icon" />
<meta content="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" name="msapplication-TileImage" />
<style id="wp-custom-css" type="text/css">
#testi button,
input[type="button"],
input[type="reset"],
input[type="submit"] {
background: #ff7a14 !important;
color: #fff;

}




@media (min-width: 300px) {
.tve-theme-2972 .top-section {
margin-top: 1px !important;
}
}

#top-headerbaar {
margin-top: -125px !important;
}
</style>
<script type="text/javascript">
(function(c,l,a,r,i,t,y){
c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
})(window, document, "clarity", "script", "z7p78zkuz9");
</script>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-58G8N9XX"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
</script>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/06/Options_Psychiatry_hero_poster.webp" property="og:image"/>
<meta content="1280" property="og:image:width"/>
<meta content="720" property="og:image:height"/>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/06/Options_Psychiatry_hero_poster.webp" name="twitter:image"/>
<script type="application/ld+json">{"@context": "https://schema.org", "@graph": [{"@type": "WebPage", "@id": "https://www.optionspa.com/tms-quiz#webpage", "url": "https://www.optionspa.com/tms-quiz", "name": "Quiz - Options Psychiatry", "description": "", "inLanguage": "en-US", "isPartOf": {"@id": "https://www.optionspa.com/#website"}, "breadcrumb": {"@id": "https://www.optionspa.com/tms-quiz#breadcrumb"}, "primaryImageOfPage": {"@type": "ImageObject", "url": "https://www.optionspa.com/wp-content/uploads/2026/06/Options_Psychiatry_hero_poster.webp"}}, {"@type": "WebSite", "@id": "https://www.optionspa.com/#website", "url": "https://www.optionspa.com/", "name": "Options Psychiatry", "publisher": {"@id": "https://www.optionspa.com/#clinic"}}, {"@type": ["MedicalClinic", "MedicalBusiness"], "@id": "https://www.optionspa.com/#clinic", "name": "Options Psychiatry", "url": "https://www.optionspa.com/", "logo": "https://www.optionspa.com/wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY.png", "image": "https://www.optionspa.com/wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp", "telephone": "+1-610-741-6567", "faxNumber": "+1-800-948-0640", "email": "help@optionspsychiatry.com", "address": {"@type": "PostalAddress", "streetAddress": "2211 Quarry Drive, Suite E56", "addressLocality": "Reading", "addressRegion": "PA", "postalCode": "19609", "addressCountry": "US"}, "geo": {"@type": "GeoCoordinates", "latitude": 40.2832, "longitude": -75.8752}, "hasMap": "https://www.google.com/maps/search/?api=1&query=2211+Quarry+Dr+%2356e+Reading+PA+19609", "openingHoursSpecification": [{"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"], "opens": "09:00", "closes": "17:00"}], "medicalSpecialty": "Psychiatric", "availableService": [{"@type": "MedicalTherapy", "name": "TMS Therapy", "url": "https://www.optionspa.com/tms-therapy-reading"}, {"@type": "MedicalTherapy", "name": "Spravato (esketamine) Treatment", "url": "https://www.optionspa.com/spravato-therapy"}, {"@type": "MedicalTherapy", "name": "Psychiatric Medication Management", "url": "https://www.optionspa.com/medication-management-options"}, {"@type": "MedicalProcedure", "name": "Psychiatric Evaluation", "url": "https://www.optionspa.com/psychiatric-evaluation-reading-pa"}, {"@type": "MedicalTherapy", "name": "Telepsychiatry", "url": "https://www.optionspa.com/telepsychiatry-pennsylvania"}], "areaServed": [{"@type": "State", "name": "Pennsylvania"}, {"@type": "AdministrativeArea", "name": "Berks County, PA"}], "founder": {"@type": "Person", "name": "Dr. Cyntrell Crawford", "url": "https://www.optionspa.com/dr-crawford"}, "sameAs": ["https://www.facebook.com/OptionsAddiction", "https://tmslist.com/clinic/options-reading/"]}, {"@type": "BreadcrumbList", "@id": "https://www.optionspa.com/tms-quiz#breadcrumb", "itemListElement": [{"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.optionspa.com/"}, {"@type": "ListItem", "position": 2, "name": "Mental Health Assessment", "item": "https://www.optionspa.com/tms-quiz"}]}]}</script>
</head>

<body
class="wp-singular page-template-default page page-id-4198 wp-theme-thrive-theme ehf-header ehf-footer ehf-template-thrive-theme ehf-stylesheet-thrive-theme tve-theme-32 thrive-layout-19 thrive-no-prev-post-in-category thrive-no-next-post-in-category elementor-default elementor-kit-4716">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe loading="lazy" height="0" src="https://www.googletagmanager.com/ns.html?id=GTM-T79WRWW"
style="display:none;visibility:hidden" width="0"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="hfeed site" id="page">
<?php include __DIR__ . '/includes/header.php'; ?>
<!-- Google Tag Manager (noscript) -->

<!-- End Google Tag Manager (noscript) --><!-- Google Tag Manager (noscript) -->
<noscript><iframe loading="lazy" height="0" src="https://www.googletagmanager.com/ns.html?id=GTM-T79WRWW"
style="display:none;visibility:hidden" width="0"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_8cbed290.css" rel="stylesheet" type="text/css"/>
<div class="tcb-style-wrap" id="wrapper">
<header class="thrv_wrapper thrv_symbol thrv_header thrv_symbol_65 tve-default-state" id="thrive-header"
role="banner">
<div class="thrive-shortcode-html thrive-symbol-shortcode tve-default-state" data-symbol-id="65">
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_34f2dd49.css" rel="stylesheet" type="text/css"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_564e7fe1.css" rel="stylesheet" type="text/css"/>
<div class="symbol-section-out tve-default-state" data-selector=".symbol-section-out"
data-tcb_hover_state_parent="" style=""></div>
<div class="symbol-section-in tve-default-state" data-selector=".symbol-section-in" style="">
<div class="thrv_wrapper thrv-columns resqurstoapp" data-css="tve-u-17c5a985619"
style="--tcb-col-el-width: 165.203;">
<div class="tcb-flex-row v-2 tcb--cols--1" data-css="tve-u-17c5a96578d" style="">
<div class="tcb-flex-col" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_custom_html_shortcode"
data-css="tve-u-17c5a9a8d32" style="">
<div class="mobile-booking">
<div class="col-sm-4 col-xs-4">
<div class="book-ap book-ap-bg"><a href="contact">REQUEST
A<br />CONSULTATION</a></div>
</div>
<div class="col-sm-4 col-xs-4">
<div class="book-ap book-ap-icon"> <a href="" target="_blank"
tcxhref="tel:+16107416567" title="Call 6107416567 via 3CX">CALL <i
aria-hidden="true" class="fa fa-phone"></i></a> </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16eff064345"
style="--tcb-col-el-width: 1280;">
<div class="tcb-flex-row v-2 m-edit tcb-medium-no-wrap tcb-resized tcb-mobile-wrap tcb--cols--2"
data-css="tve-u-16eff063edc" style="padding: 0px !important;">
<div class="tcb-flex-col" data-css="tve-u-16eff067282" style="">
<div class="tcb-col" style=""><a class="tcb-logo thrv_wrapper"
data-css="tve-u-17076c6b956" data-img-style="width: 100%;" href="./"
target="_blank">
<picture>
<source media="(min-width:1024px)"
srcset="wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY-300x112.png 300w, wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY.png 463w" />
<img decoding="async" alt="options logo" height="173" loading="lazy"
src="wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY.png"
style="width: 100%;" width="463" />
</picture>
</a></div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16eff067395" style="">
<div class="tcb-col" data-css="tve-u-17c5a1f9ea9" style="">
<div class="tcb-clear" data-css="tve-u-177c90d50a6">
<div class="thrv_wrapper thrv_widget_menu tve-custom-menu-upgrade tve-menu-template-light-tmp-first da-fold tcb-local-vars-root tve-mobile-side-right tve-regular tve_ea_thrive_lightbox"
data-css="tve-u-177c90ace6c" data-tve-switch-icon="tablet,mobile"
style="">
<div class="thrive-shortcode-config" style="display: none !important">
</div>
<div
class="thrive-shortcode-html thrive-shortcode-html-editable tve_clearfix">
<a class="tve-m-trigger t_tve_horizontal" href="javascript:void(0)">
<div class="thrv_wrapper thrv_icon tcb-icon-open"><svg
class="tcb-icon" data-name="align-justify"
viewbox="0 0 32 32">
<path class="st0"
d="M0,0v32h32V0H0z M23.5,23.1h-15c-0.7,0-1.3-0.6-1.3-1.3s0.6-1.3,1.3-1.3h15c0.7,0,1.3,0.6,1.3,1.3 S24.2,23.1,23.5,23.1z M23.5,17.3h-15c-0.7,0-1.3-0.6-1.3-1.3s0.6-1.3,1.3-1.3h15c0.7,0,1.3,0.6,1.3,1.3S24.2,17.3,23.5,17.3z M23.5,11.4h-15c-0.7,0-1.3-0.6-1.3-1.3s0.6-1.3,1.3-1.3h15c0.7,0,1.3,0.6,1.3,1.3S24.2,11.4,23.5,11.4z">
</path>
</svg></div>
<div class="thrv_wrapper thrv_icon tcb-icon-close"><svg
class="tcb-icon" data-name="close" viewbox="0 0 32 32">
<path class="st0"
d="M0,0v32h32V0H0z M22.2,20.4c0.5,0.5,0.5,1.3,0,1.8c-0.2,0.2-0.6,0.4-0.9,0.4s-0.6-0.1-0.9-0.4L16,17.8l-4.4,4.4 c-0.2,0.2-0.6,0.4-0.9,0.4s-0.6-0.1-0.9-0.4c-0.5-0.5-0.5-1.3,0-1.8l4.4-4.4l-4.4-4.4c-0.5-0.5-0.5-1.3,0-1.8s1.3-0.5,1.8,0l4.4,4.4 l4.4-4.4c0.5-0.5,1.3-0.5,1.8,0s0.5,1.3,0,1.8L17.8,16L22.2,20.4z">
</path>
</svg></div>
</a>
<ul class="tve_w_menu tve_horizontal" id="m-177c90ace6b">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-74 lvl-0 tcb-excluded-from-group-item"
data-id="74" data-item-display-desktop="text"
id="menu-item-74"><a
class="tcb-menu-item-container tcb--row"
href="./"><span
class="tcb-menu-item-image menu-item-74-img tve_editable tcb-elem-placeholder">
<span
class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image">
<use xlink:href="#tcb-icon-image"></use>
</svg> </span>
</span>
<span class="tve-disabled-text-inner">HOME</span></a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-3052 lvl-0"
data-id="3052" data-item-display-desktop="text"
id="menu-item-3052"><a
class="tcb-menu-item-container tcb--row"
href="about-us"><span
class="tcb-menu-item-image menu-item-3052-img tve_editable tcb-elem-placeholder">
<span
class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image">
<use xlink:href="#tcb-icon-image"></use>
</svg> </span>
</span>
<span class="tve-disabled-text-inner">About
Us</span><span
class="tve-item-dropdown-trigger"><svg
class="tve-dropdown-icon-up"
viewbox="0 0 320 512">
<path
d="M151.5 347.8L3.5 201c-4.7-4.7-4.7-12.3 0-17l19.8-19.8c4.7-4.7 12.3-4.7 17 0L160 282.7l119.7-118.5c4.7-4.7 12.3-4.7 17 0l19.8 19.8c4.7 4.7 4.7 12.3 0 17l-148 146.8c-4.7 4.7-12.3 4.7-17 0z">
</path>
</svg></span></a>
<ul class="sub-menu menu-item-3052-ul">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2983 lvl-1"
data-id="2983" data-item-display-desktop="text"
id="menu-item-2983"><a href="dr-crawford"><span
class="tve-disabled-text-inner">Meet Dr.
Crawford Old</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3386 lvl-1"
data-id="3386" data-item-display-desktop="text"
id="menu-item-3386"><a href="media"><span
class="tve-disabled-text-inner">Media</span></a>
</li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-3036 lvl-0"
data-id="3036" data-item-display-desktop="text"
id="menu-item-3036"><a
class="tcb-menu-item-container tcb--row" href="#"><span
class="tcb-menu-item-image menu-item-3036-img tve_editable tcb-elem-placeholder">
<span
class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image">
<use xlink:href="#tcb-icon-image"></use>
</svg> </span>
</span>
<span
class="tve-disabled-text-inner">Services</span><span
class="tve-item-dropdown-trigger"><svg
class="tve-dropdown-icon-up"
viewbox="0 0 320 512">
<path
d="M151.5 347.8L3.5 201c-4.7-4.7-4.7-12.3 0-17l19.8-19.8c4.7-4.7 12.3-4.7 17 0L160 282.7l119.7-118.5c4.7-4.7 12.3-4.7 17 0l19.8 19.8c4.7 4.7 4.7 12.3 0 17l-148 146.8c-4.7 4.7-12.3 4.7-17 0z">
</path>
</svg></span></a>
<ul class="sub-menu menu-item-3036-ul">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3039 lvl-1"
data-id="3039" data-item-display-desktop="text"
id="menu-item-3039"><a
href="tms-therapy-reading"><span
class="tve-disabled-text-inner">TMS Therapy
at Options Old</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3038 lvl-1"
data-id="3038" data-item-display-desktop="text"
id="menu-item-3038"><a
href="medication-management-options"><span
class="tve-disabled-text-inner">Medication
Management at Options Old</span></a></li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-3756 lvl-0"
data-id="3756" data-item-display-desktop="text"
id="menu-item-3756"><a
class="tcb-menu-item-container tcb--row" href="#"><span
class="tcb-menu-item-image menu-item-3756-img tve_editable tcb-elem-placeholder">
<span
class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image">
<use xlink:href="#tcb-icon-image"></use>
</svg> </span>
</span>
<span
class="tve-disabled-text-inner">Patients</span><span
class="tve-item-dropdown-trigger"><svg
class="tve-dropdown-icon-up"
viewbox="0 0 320 512">
<path
d="M151.5 347.8L3.5 201c-4.7-4.7-4.7-12.3 0-17l19.8-19.8c4.7-4.7 12.3-4.7 17 0L160 282.7l119.7-118.5c4.7-4.7 12.3-4.7 17 0l19.8 19.8c4.7 4.7 4.7 12.3 0 17l-148 146.8c-4.7 4.7-12.3 4.7-17 0z">
</path>
</svg></span></a>
<ul class="sub-menu menu-item-3756-ul">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3751 lvl-1"
data-id="3751" data-item-display-desktop="text"
id="menu-item-3751"><a href="getstarted"><span
class="tve-disabled-text-inner">Get
Started</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3755 lvl-1"
data-id="3755" data-item-display-desktop="text"
id="menu-item-3755"><a
href="insurances-accepted"><span
class="tve-disabled-text-inner">Insurances
Accepted</span></a></li>
</ul>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2982 lvl-0"
data-id="2982" data-item-display-desktop="text"
id="menu-item-2982"><a
class="tcb-menu-item-container tcb--row"
href="blog"><span
class="tcb-menu-item-image menu-item-2982-img tve_editable tcb-elem-placeholder">
<span
class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image">
<use xlink:href="#tcb-icon-image"></use>
</svg> </span>
</span>
<span class="tve-disabled-text-inner">Blog
Old</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2984 lvl-0"
data-id="2984" data-item-display-desktop="text"
id="menu-item-2984"><a
class="tcb-menu-item-container tcb--row"
href="contact"><span
class="tcb-menu-item-image menu-item-2984-img tve_editable tcb-elem-placeholder">
<span
class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image">
<use xlink:href="#tcb-icon-image"></use>
</svg> </span>
</span>
<span class="tve-disabled-text-inner">Contact
Old</span></a></li>
<li class="popmake-3346 menu-item menu-item-type-custom menu-item-object-custom menu-item-80 lvl-0 tcb-excluded-from-group-item"
data-id="80" data-item-display-desktop="text"
id="menu-item-80"><a
class="tcb-menu-item-container tcb--row tve_evt_manager_listen tve_et_click"
data-tcb-events='__TCB_EVENT_[{"config":{"l_anim":"instant","l_id":"3952"},"a":"thrive_lightbox","t":"click"}]_TNEVE_BCT__'><span
class="tcb-menu-item-image menu-item-80-img tve_editable tcb-elem-placeholder">
<span
class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image">
<use xlink:href="#tcb-icon-image"></use>
</svg> </span>
</span>
<span class="tve-disabled-text-inner">REQUEST A
CONSULTATION</span></a></li>
</ul>
<div class="tcb-menu-overlay"></div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</header>
<div class="theme-section top-section" id="theme-top-section">
<div class="section-background"></div>
<div class="section-content">
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-1705cdb4152" style="">
<div class="" data-css="tve-u-17178510bfc" style=""><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="0" data-css="tve-u-1707753ab8f"
data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_title"
                                data-shortcode-name="Post title">TMS Candidate Quiz</span></div>
</div>
</div>
</div>
<div id="content">
<div class="main-container thrv_wrapper">
<div class="theme-section content-section content-full-width" id="theme-content-section">
<div class="section-background"></div>
<div class="section-content">
<section class="tcb-post-content tcb-shortcode thrv_wrapper" data-css="tve-u-1711c8af402">
<div class="tve_flt tcb-style-wrap" id="tve_flt">
<div class="tve_shortcode_editor tar-main-content" data-post-id="4198"
id="tve_editor">
<div class="thrv_wrapper thrv_custom_html_shortcode">
<style>
                                                .mhq-container {
                                                    --mhq-primary: #2b6cb0;
                                                    --mhq-primary-dark: #1f4f85;
                                                    --mhq-accent: #2f855a;
                                                    --mhq-accent-dark: #276749;
                                                    --mhq-bg: #f7fafc;
                                                    --mhq-border: #e2e8f0;
                                                    --mhq-text: #1a202c;
                                                    --mhq-muted: #4a5568;
                                                    --mhq-radius: 10px;
                                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                                    max-width: 640px;
                                                    margin: 24px auto;
                                                    padding: 28px;
                                                    background: #fff;
                                                    border-radius: 14px;
                                                    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
                                                    color: var(--mhq-text);
                                                    line-height: 1.5;
                                                    scroll-margin-top: 110px;
}

                                                .mhq-container *,
                                                .mhq-container *::before,
                                                .mhq-container *::after {
box-sizing: border-box;
}

                                                .mhq-container h1,
                                                .mhq-container h2,
                                                .mhq-container h3,
                                                .mhq-container p {
                                                    margin: 0;
                                                    padding: 0;
}

.mhq-header {
text-align: center;
                                                    margin-bottom: 22px;
                                                }

                                                .mhq-eyebrow {
                                                    display: inline-block;
                                                    font-size: 0.78rem;
                                                    font-weight: 600;
                                                    letter-spacing: 0.06em;
                                                    text-transform: uppercase;
                                                    color: var(--mhq-primary);
                                                    background: #ebf4ff;
                                                    padding: 4px 12px;
                                                    border-radius: 999px;
                                                    margin-bottom: 12px;
}

.mhq-title {
                                                    font-size: 1.75rem;
                                                    font-weight: 700;
                                                    line-height: 1.25;
                                                    color: var(--mhq-text);
                                                    margin-bottom: 10px !important;
}

.mhq-subtitle {
                                                    font-size: 0.98rem;
                                                    color: var(--mhq-muted);
                                                }

                                                .mhq-trust {
                                                    display: flex;
                                                    flex-wrap: wrap;
                                                    justify-content: center;
                                                    gap: 8px 16px;
                                                    margin-top: 14px;
                                                    font-size: 0.85rem;
                                                    color: var(--mhq-muted);
                                                }

                                                .mhq-trust span::before {
                                                    content: "\2713";
                                                    color: var(--mhq-accent);
                                                    font-weight: 700;
                                                    margin-right: 6px;
}

.mhq-progress-container {
                                                    margin-bottom: 20px;
}

.mhq-progress-bar {
width: 100%;
                                                    height: 8px;
                                                    background: #edf2f7;
                                                    border-radius: 4px;
overflow: hidden;
}

.mhq-progress-fill {
height: 100%;
                                                    width: 0;
                                                    background: linear-gradient(90deg, var(--mhq-primary), #63b3ed);
transition: width 0.3s ease;
}

.mhq-progress-text {
text-align: center;
font-size: 0.85rem;
                                                    color: var(--mhq-muted);
                                                    margin-top: 6px;
}

                                                .mhq-step {
display: none;
                                                    animation: mhq-fadeIn 0.35s ease;
}

                                                .mhq-step.mhq-active {
display: block;
}

.mhq-question-text {
                                                    font-size: 1.2rem;
                                                    font-weight: 600;
                                                    margin-bottom: 16px !important;
                                                    color: var(--mhq-text);
}

.mhq-options-container {
display: flex;
flex-direction: column;
                                                    gap: 10px;
}

.mhq-option {
                                                    display: block;
                                                    width: 100%;
                                                    background: #fff;
                                                    border: 2px solid var(--mhq-border);
                                                    border-radius: var(--mhq-radius);
                                                    padding: 14px 16px;
cursor: pointer;
                                                    transition: border-color 0.15s ease, background 0.15s ease;
                                                    font-size: 1rem;
                                                    font-family: inherit;
                                                    color: var(--mhq-text);
                                                    text-align: left;
}

                                                .mhq-option:hover,
                                                .mhq-option:focus-visible {
                                                    border-color: var(--mhq-primary);
                                                    background: #ebf4ff;
                                                    outline: none;
}

.mhq-option.mhq-selected {
                                                    border-color: var(--mhq-primary);
                                                    background: var(--mhq-primary);
                                                    color: #fff;
}

.mhq-navigation {
display: flex;
justify-content: space-between;
                                                    gap: 12px;
                                                    margin-top: 20px;
}

                                                .mhq-nav-btn {
                                                    flex: 1 1 0;
                                                    padding: 13px 18px;
                                                    border-radius: var(--mhq-radius);
                                                    font-size: 1rem;
                                                    font-weight: 600;
                                                    font-family: inherit;
cursor: pointer;
                                                    transition: background 0.15s ease, opacity 0.15s ease;
}

                                                .mhq-nav-prev {
                                                    background: #fff;
                                                    color: var(--mhq-text);
                                                    border: 2px solid var(--mhq-border);
}

                                                .mhq-nav-prev:hover:not(:disabled) {
                                                    border-color: var(--mhq-primary);
                                                    color: var(--mhq-primary);
}

                                                .mhq-nav-next {
                                                    background: var(--mhq-primary);
                                                    color: #fff;
                                                    border: 2px solid var(--mhq-primary);
}

                                                .mhq-nav-next:hover:not(:disabled) {
                                                    background: var(--mhq-primary-dark);
                                                    border-color: var(--mhq-primary-dark);
}

                                                .mhq-nav-btn:disabled {
                                                    opacity: 0.45;
cursor: not-allowed;
}

                                                .mhq-form-nav {
                                                    margin-top: 12px;
                                                }

                                                .mhq-form-lead {
text-align: center;
                                                    margin-bottom: 18px;
}

                                                .mhq-form-lead .mhq-question-text {
                                                    margin-bottom: 6px !important;
}

                                                .mhq-form-lead p {
                                                    color: var(--mhq-muted);
font-size: 0.95rem;
}

.mhq-form-group {
                                                    margin-bottom: 14px;
}

.mhq-form-label {
display: block;
font-size: 0.9rem;
                                                    font-weight: 600;
                                                    margin-bottom: 4px;
}

.mhq-form-input {
width: 100%;
                                                    padding: 12px 14px;
                                                    border: 1px solid #cbd5e0;
                                                    border-radius: var(--mhq-radius);
                                                    font-size: 1rem;
                                                    font-family: inherit;
                                                    background: #fff;
                                                    color: var(--mhq-text);
}

.mhq-form-input:focus {
outline: none;
                                                    border-color: var(--mhq-primary);
                                                    box-shadow: 0 0 0 3px rgba(43, 108, 176, 0.15);
}

                                                .mhq-consent {
                                                    display: flex;
                                                    gap: 10px;
                                                    align-items: flex-start;
                                                    font-size: 0.82rem;
                                                    color: var(--mhq-muted);
                                                    font-weight: 400;
}

                                                .mhq-consent input {
                                                    margin-top: 3px;
                                                    width: 18px;
                                                    height: 18px;
                                                    flex: 0 0 auto;
                                                }

                                                .mhq-submit-btn,
                                                .mhq-cta {
                                                    display: block;
width: 100%;
                                                    text-align: center;
                                                    padding: 15px 20px;
                                                    border: none;
                                                    border-radius: var(--mhq-radius);
                                                    font-size: 1.05rem;
                                                    font-weight: 600;
                                                    font-family: inherit;
                                                    cursor: pointer;
                                                    text-decoration: none !important;
                                                    transition: background 0.15s ease;
}

                                                .mhq-submit-btn,
                                                .mhq-cta-primary {
                                                    background: var(--mhq-accent);
                                                    color: #fff !important;
                                                }

                                                .mhq-submit-btn:hover,
                                                .mhq-cta-primary:hover {
                                                    background: var(--mhq-accent-dark);
                                                }

                                                .mhq-submit-btn:disabled {
                                                    opacity: 0.6;
                                                    cursor: wait;
                                                }

                                                .mhq-cta-secondary {
                                                    background: #fff;
                                                    color: var(--mhq-primary) !important;
                                                    border: 2px solid var(--mhq-primary);
                                                    margin-top: 10px;
                                                }

                                                .mhq-cta-secondary:hover {
                                                    background: #ebf4ff;
                                                }

                                                .mhq-privacy {
                                                    text-align: center;
                                                    font-size: 0.8rem;
                                                    color: var(--mhq-muted);
                                                    margin-top: 10px !important;
                                                }

                                                .mhq-error {
                                                    color: #c53030;
                                                    font-size: 0.85rem;
                                                    margin-top: 8px !important;
                                                    text-align: center;
                                                }

                                                .mhq-result-card {
                                                    background: var(--mhq-bg);
                                                    border: 1px solid var(--mhq-border);
                                                    border-radius: var(--mhq-radius);
                                                    padding: 24px;
                                                    margin-bottom: 18px;
                                                    text-align: center;
                                                }

                                                .mhq-result-badge {
                                                    display: inline-block;
                                                    font-size: 0.8rem;
                                                    font-weight: 700;
                                                    text-transform: uppercase;
                                                    letter-spacing: 0.05em;
                                                    padding: 4px 12px;
                                                    border-radius: 999px;
                                                    margin-bottom: 12px;
                                                    color: #fff;
                                                    background: var(--mhq-accent);
                                                }

                                                .mhq-result-badge.mhq-badge-possible {
                                                    background: var(--mhq-primary);
                                                }

                                                .mhq-result-title {
                                                    font-size: 1.4rem;
                                                    font-weight: 700;
                                                    margin-bottom: 10px !important;
                                                }

                                                .mhq-result-description {
                                                    font-size: 0.98rem;
                                                    color: var(--mhq-muted);
                                                }

                                                .mhq-container #mhq-result-card .mhq-result-points {
                                                    list-style: none !important;
                                                    text-align: left !important;
                                                    margin: 16px 0 0 !important;
                                                    padding: 0 !important;
                                                    color: var(--mhq-text);
                                                    font-size: 0.95rem;
                                                }

                                                .mhq-container #mhq-result-card .mhq-result-points li {
                                                    position: relative;
                                                    margin: 0 0 8px !important;
                                                    padding: 0 0 0 24px !important;
                                                    text-align: left !important;
                                                    list-style: none !important;
                                                }

                                                .mhq-container #mhq-result-card .mhq-result-points li::before {
                                                    content: "\2713";
                                                    position: absolute;
                                                    left: 0;
                                                    top: 0;
                                                    color: var(--mhq-accent);
                                                    font-weight: 700;
                                                }

                                                .mhq-container .mhq-title,
                                                .mhq-container .mhq-question-text,
                                                .mhq-container .mhq-result-title {
                                                    font-weight: 700 !important;
                                                }

                                                .mhq-container #mhq-quiz-container .mhq-question-text {
                                                    text-align: left;
                                                }

                                                .mhq-crisis {
                                                    margin-top: 18px !important;
                                                    font-size: 0.82rem;
                                                    color: var(--mhq-muted);
                                                    text-align: center;
                                                }

                                                .mhq-disclaimer {
                                                    margin-top: 18px !important;
                                                    font-size: 0.78rem;
                                                    color: #718096;
                                                    text-align: center;
}

.mhq-hidden {
display: none !important;
}

@keyframes mhq-fadeIn {
from {
opacity: 0;
                                                        transform: translateY(8px);
}

to {
opacity: 1;
transform: translateY(0);
}
}

@media (max-width: 768px) {
.mhq-container {
                                                        margin: 12px;
                                                        padding: 18px;
}

.mhq-title {
                                                        font-size: 1.4rem;
}

.mhq-question-text {
                                                        font-size: 1.08rem;
                                                    }
}

                                                /* ===== Match Options Psychiatry site typography & colors ===== */
                                                .mhq-container {
                                                    --mhq-primary: #163c63;
                                                    --mhq-primary-dark: #0F2C3A;
                                                    --mhq-accent: #ff7a15;
                                                    --mhq-accent-dark: #e8650a;
                                                    --mhq-text: #0F2C3A;
                                                    --mhq-muted: #5a6b7c;
                                                    --mhq-bg: #f5f8fb;
                                                    font-family: Arial, sans-serif !important;
                                                    font-size: 16px;
                                                    color: var(--mhq-text);
                                                }

                                                .mhq-container p,
                                                .mhq-container span,
                                                .mhq-container li,
                                                .mhq-container label,
                                                .mhq-container input,
                                                .mhq-container a,
                                                .mhq-container .mhq-option {
                                                    font-family: Arial, sans-serif !important;
                                                }

                                                .mhq-container .mhq-title {
                                                    font-family: 'DM Serif Display', serif !important;
                                                    font-weight: 400 !important;
                                                    font-size: 40px !important;
                                                    line-height: 1.2 !important;
                                                    color: var(--mhq-text) !important;
                                                }

                                                .mhq-container .mhq-question-text,
                                                .mhq-container .mhq-result-title {
                                                    font-family: Barlow, sans-serif !important;
                                                    font-weight: 600 !important;
                                                    font-size: 24px !important;
                                                    line-height: 1.25 !important;
                                                    color: var(--mhq-text) !important;
                                                }

                                                .mhq-container .mhq-subtitle,
                                                .mhq-container .mhq-form-lead p,
                                                .mhq-container .mhq-result-description {
                                                    font-size: 16px !important;
                                                    line-height: 1.6 !important;
                                                    color: var(--mhq-muted) !important;
                                                }

                                                .mhq-container .mhq-option {
                                                    font-size: 16px !important;
                                                    color: var(--mhq-text);
                                                }

                                                .mhq-container .mhq-option.mhq-selected {
                                                    color: #fff;
                                                }

                                                .mhq-container .mhq-result-points li {
                                                    font-size: 16px !important;
                                                    line-height: 1.6 !important;
                                                    color: var(--mhq-text) !important;
                                                }

                                                .mhq-container .mhq-form-label {
                                                    font-family: Barlow, sans-serif !important;
                                                    font-weight: 600;
                                                    font-size: 15px;
                                                    color: var(--mhq-text);
                                                }

                                                .mhq-container .mhq-consent,
                                                .mhq-container .mhq-consent span {
                                                    font-family: Arial, sans-serif !important;
                                                    font-weight: 400 !important;
                                                    font-size: 13px !important;
                                                    color: var(--mhq-muted);
                                                }

                                                .mhq-container .mhq-trust span,
                                                .mhq-container .mhq-progress-text,
                                                .mhq-container .mhq-privacy,
                                                .mhq-container .mhq-crisis,
                                                .mhq-container .mhq-disclaimer {
                                                    font-size: 14px !important;
                                                    color: var(--mhq-muted) !important;
                                                }

                                                .mhq-container .mhq-crisis a {
                                                    font-size: inherit !important;
                                                    color: var(--mhq-primary) !important;
                                                    font-weight: 700;
                                                }

                                                .mhq-container .mhq-eyebrow {
                                                    font-family: Barlow, sans-serif !important;
                                                    color: var(--mhq-accent);
                                                    background: #fff1e6;
                                                }

                                                .mhq-container .mhq-nav-btn,
                                                .mhq-container .mhq-submit-btn,
                                                .mhq-container .mhq-cta {
                                                    font-family: Barlow, sans-serif !important;
                                                    font-weight: 700 !important;
                                                    font-size: 17px !important;
                                                    letter-spacing: 0.5px;
                                                    border-radius: 50px !important;
                                                }

                                                .mhq-container .mhq-nav-next,
                                                .mhq-container .mhq-submit-btn,
                                                .mhq-container .mhq-cta-primary {
                                                    background: var(--mhq-accent);
                                                    border-color: var(--mhq-accent);
                                                    color: #fff !important;
                                                    box-shadow: 0 8px 18px rgba(255, 122, 21, 0.3);
                                                }

                                                .mhq-container .mhq-nav-next:hover:not(:disabled),
                                                .mhq-container .mhq-submit-btn:hover,
                                                .mhq-container .mhq-cta-primary:hover {
                                                    background: var(--mhq-accent-dark);
                                                    border-color: var(--mhq-accent-dark);
                                                }

                                                .mhq-container .mhq-nav-btn:disabled {
                                                    box-shadow: none;
                                                }

                                                .mhq-container .mhq-cta-secondary {
                                                    color: var(--mhq-primary) !important;
                                                    border-color: var(--mhq-primary);
                                                }

                                                .mhq-container .mhq-progress-fill {
                                                    background: linear-gradient(90deg, var(--mhq-primary), var(--mhq-accent));
                                                }

                                                .mhq-container .mhq-result-badge {
                                                    font-family: Barlow, sans-serif !important;
                                                    background: var(--mhq-accent);
                                                }

                                                .mhq-container .mhq-result-badge.mhq-badge-possible {
                                                    background: var(--mhq-primary);
                                                }

                                                .mhq-container .mhq-result-points li::before {
                                                    color: var(--mhq-accent) !important;
                                                }

                                                .mhq-container .mhq-trust span::before {
                                                    color: var(--mhq-accent);
                                                }

                                                @media (max-width: 768px) {
                                                    .mhq-container .mhq-title {
                                                        font-size: 30px !important;
                                                    }

                                                    .mhq-container .mhq-question-text,
                                                    .mhq-container .mhq-result-title {
                                                        font-size: 20px !important;
                                                    }

                                                    .mhq-container .mhq-nav-btn {
                                                        font-size: 16px !important;
                                                        padding: 12px 14px;
}
}
</style>
                                            <div class="mhq-container" id="mhq-quiz">
<!-- Header -->
                                                <div class="mhq-header" id="mhq-header">
                                                    <span class="mhq-eyebrow">Free 1-minute quiz</span>
                                                    <h1 class="mhq-title">Am I a Candidate for TMS Therapy?</h1>
                                                    <p class="mhq-subtitle">Still struggling with depression after
                                                        trying medication? TMS (Transcranial Magnetic Stimulation) is an
                                                        FDA-cleared, non-drug treatment. Answer 7 quick questions to see
                                                        if it may be right for you.</p>
                                                    <div class="mhq-trust">
                                                        <span>FDA-cleared</span>
                                                        <span>No medication side effects</span>
                                                        <span>Covered by most insurance plans</span>
                                                    </div>
</div>
<!-- Progress Bar -->
                                                <div class="mhq-progress-container" id="mhq-progress">
<div class="mhq-progress-bar">
<div class="mhq-progress-fill" id="mhq-progress-fill"></div>
</div>
                                                    <div class="mhq-progress-text" id="mhq-progress-text">Question 1 of 7
</div>
</div>

                                                <!-- Quiz Questions (rendered from MHQ.questions) -->
                                                <div id="mhq-quiz-container"></div>

                                                <!-- Contact step: shown before the result -->
                                                <div class="mhq-step" id="mhq-form-step">
                                                    <div class="mhq-form-lead">
                                                        <h3 class="mhq-question-text">Your results are ready</h3>
                                                        <p>Where should we send them? A TMS care coordinator can also
                                                            check your insurance coverage for free.</p>
</div>
<form accept-charset="UTF-8"
action="https://app.formester.com/forms/gUVOExiup/submissions"
                                                        autocomplete="on" id="mhq-contact-form" method="POST" novalidate>
                                                        <input id="mhq-quiz-result-input" name="quiz_result" type="hidden" />
                                                        <input id="mhq-quiz-score-input" name="quiz_score" type="hidden" />
                                                        <input id="mhq-quiz-answers-input" name="quiz_answers_json" type="hidden" />
                                                        <input id="mhq-question-1-answer" name="question_1_answer" type="hidden" />
                                                        <input id="mhq-question-2-answer" name="question_2_answer" type="hidden" />
                                                        <input id="mhq-question-3-answer" name="question_3_answer" type="hidden" />
                                                        <input id="mhq-question-4-answer" name="question_4_answer" type="hidden" />
                                                        <input id="mhq-question-5-answer" name="question_5_answer" type="hidden" />
                                                        <input id="mhq-question-6-answer" name="question_6_answer" type="hidden" />
                                                        <input id="mhq-question-7-answer" name="question_7_answer" type="hidden" />
                                                        <input id="mhq-source-input" name="source_page" type="hidden" />
<div class="mhq-form-group">
                                                            <label class="mhq-form-label" for="mhq-name">First name</label>
                                                            <input autocomplete="given-name" class="mhq-form-input"
                                                                id="mhq-name" name="name" required type="text" />
</div>
<div class="mhq-form-group">
                                                            <label class="mhq-form-label" for="mhq-phone">Mobile phone</label>
                                                            <input autocomplete="tel" class="mhq-form-input" id="mhq-phone"
                                                                inputmode="tel" name="phone" placeholder="(610) 555-0123"
                                                                required type="tel" />
</div>
<div class="mhq-form-group">
                                                            <label class="mhq-form-label" for="mhq-email">Email</label>
                                                            <input autocomplete="email" class="mhq-form-input" id="mhq-email"
                                                                inputmode="email" name="email" required type="email" />
</div>
<div class="mhq-form-group">
                                                            <label class="mhq-form-label mhq-consent">
                                                                <input id="mhq-consent" name="consent" required
                                                                    type="checkbox" value="yes" />
                                                                <span>I agree to be contacted by Options Psychiatry by
                                                                    phone, text or email about my results. My information
                                                                    is kept private and used only for clinic
                                                                    communication.</span>
</label>
</div>
                                                        <button class="mhq-submit-btn" type="submit">See My Results</button>
                                                        <p class="mhq-error mhq-hidden" id="mhq-form-error"></p>
                                                        <p class="mhq-privacy">&#128274; Private and secure. We never share
                                                            your information.</p>
</form>
                                                    <div class="mhq-navigation mhq-form-nav">
                                                        <button class="mhq-nav-btn mhq-nav-prev" data-mhq-prev=""
                                                            type="button">&larr; Previous</button>
</div>
</div>

                                                <!-- Results -->
                                                <div class="mhq-step" id="mhq-results-section">
                                                    <div class="mhq-result-card" id="mhq-result-card"></div>
                                                    <a class="mhq-cta mhq-cta-primary" href="tel:6107416567"
                                                        id="mhq-call-cta">&#128222; Call Now: (610) 741-6567</a>
                                                    <a class="mhq-cta mhq-cta-secondary" href="contact"
                                                        id="mhq-book-cta">Request a Free Consultation</a>
                                                    <p class="mhq-crisis">If you are in crisis or thinking about
                                                        harming yourself, call or text <a href="tel:988">988</a>
                                                        (Suicide &amp; Crisis Lifeline) or call 911.</p>
                                                </div>

                                                <p class="mhq-disclaimer">This quiz is not a diagnosis. A licensed
                                                    provider at Options Psychiatry will confirm whether TMS is right for
                                                    you.</p>
</div>
<code class="tve_js_placeholder"><script>
                                                // TMS Candidate Quiz
(function () {
'use strict';

                                                    var CONVERSIONS = [
                                                        'AW-16883360986/kOsaCIuwsqAaENrJzvI-',
                                                        'AW-16883360986/uzzhCOnSnZ0bENrJzvI-'
                                                    ];

                                                    var MHQ = {
                                                        questions: [
                                                            {
                                                                id: 'diagnosis',
                                                                text: 'Have you been diagnosed with depression?',
                                                                options: [
                                                                    ['yes', 'Yes'],
                                                                    ['no', 'No'],
                                                                    ['unsure', 'I\u2019m unsure']
                                                                ]
},
                                                            {
                                                                id: 'therapy',
                                                                text: 'Have you seen a therapist for your symptoms of depression?',
                                                                options: [
                                                                    ['yes-current', 'Yes, I am seeing someone'],
                                                                    ['yes-past', 'Yes, but not recently'],
                                                                    ['no', 'No']
                                                                ]
                                                            },
                                                            {
                                                                id: 'medication',
                                                                text: 'Have you taken medication for your symptoms of depression?',
                                                                options: [
                                                                    ['2-plus', 'Yes, 2 or more different medications'],
                                                                    ['1', 'Yes, 1 medication'],
                                                                    ['no', 'No']
                                                                ]
                                                            },
                                                            {
                                                                id: 'still_depressed',
                                                                text: 'Are you still depressed despite your medication and/or therapy?',
                                                                skipIf: function (a) { return a.therapy === 'no' && a.medication === 'no'; },
                                                                options: [
                                                                    ['yes', 'Yes'],
                                                                    ['sometimes', 'Sometimes'],
                                                                    ['no', 'No']
                                                                ]
                                                            },
                                                            {
                                                                id: 'side_effects',
                                                                text: 'Have you experienced negative side effects from medication?',
                                                                skipIf: function (a) { return a.medication === 'no'; },
                                                                options: [
                                                                    ['yes-significant', 'Yes, significantly'],
                                                                    ['occasionally', 'Occasionally'],
                                                                    ['no', 'No']
                                                                ]
                                                            },
                                                            {
                                                                id: 'impact',
                                                                text: 'Are depression symptoms having an effect on your ability to earn a living, enjoy leisure activities, or spend time with family and friends?',
                                                                options: [
                                                                    ['yes', 'Yes'],
                                                                    ['some-days', 'Some days'],
                                                                    ['occasionally', 'Occasionally'],
                                                                    ['no', 'No']
                                                                ]
                                                            },
                                                            {
                                                                id: 'insurance',
                                                                text: 'What type of insurance do you have?',
                                                                options: [
                                                                    ['medicare', 'Medicare'],
                                                                    ['private', 'Private insurance (Aetna, BCBS, Cigna, UnitedHealthcare, etc.)'],
                                                                    ['medicaid', 'Medicaid'],
                                                                    ['tricare', 'TRICARE'],
                                                                    ['none', 'No insurance / self-pay'],
                                                                    ['not-sure', 'I\u2019m not sure']
                                                                ]
                                                            }
                                                        ],

                                                        answers: {},
                                                        history: [],
                                                        current: 0,
                                                        submitted: false,

                                                        el: function (id) { return document.getElementById(id); },

init: function () {
                                                            this.render();
                                                            this.bind();
                                                            this.showQuestion(0);
},

                                                        render: function () {
                                                            var container = this.el('mhq-quiz-container');
                                                            var html = '';
                                                            this.questions.forEach(function (q, i) {
                                                                html += '<div class="mhq-step" data-question="' + i + '">' +
                                                                    '<h3 class="mhq-question-text">' + q.text + '</h3>' +
                                                                    '<div class="mhq-options-container">';
                                                                q.options.forEach(function (o) {
                                                                    html += '<button type="button" class="mhq-option" data-value="' + o[0] + '">' + o[1] + '</button>';
});
                                                                html += '</div>' +
                                                                    '<div class="mhq-navigation">' +
                                                                    '<button type="button" class="mhq-nav-btn mhq-nav-prev" data-mhq-prev' + (i === 0 ? ' disabled' : '') + '>&larr; Previous</button>' +
                                                                    '<button type="button" class="mhq-nav-btn mhq-nav-next" data-mhq-next disabled>Next &rarr;</button>' +
                                                                    '</div>' +
                                                                    '</div>';
});
                                                            container.innerHTML = html;
                                                        },

                                                        bind: function () {
                                                            var self = this;
                                                            var root = this.el('mhq-quiz');
                                                            root.addEventListener('click', function (e) {
                                                                var opt = e.target.closest('.mhq-option');
                                                                if (opt) { self.choose(opt); return; }
                                                                var nextBtn = e.target.closest('[data-mhq-next]');
                                                                if (nextBtn) { if (!nextBtn.disabled) self.next(); return; }
                                                                var prevBtn = e.target.closest('[data-mhq-prev]');
                                                                if (prevBtn && !prevBtn.disabled) { self.back(); }
                                                            });
                                                            this.el('mhq-contact-form').addEventListener('submit', function (e) {
                                                                self.submit(e);
                                                            });
                                                            this.el('mhq-call-cta').addEventListener('click', function () {
                                                                self.track('tms_quiz_call_click');
});
},

                                                        visibleCount: function () {
                                                            var a = this.answers;
                                                            return this.questions.filter(function (q) {
                                                                return !(q.skipIf && q.skipIf(a));
                                                            }).length;
},

                                                        hideAll: function () {
                                                            var steps = this.el('mhq-quiz').querySelectorAll('.mhq-step');
                                                            for (var i = 0; i < steps.length; i++) steps[i].classList.remove('mhq-active');
                                                        },

                                                        showQuestion: function (i) {
                                                            this.current = i;
                                                            this.hideAll();
                                                            var step = this.el('mhq-quiz-container').querySelector('[data-question="' + i + '"]');
                                                            step.classList.add('mhq-active');
                                                            var saved = this.answers[this.questions[i].id];
                                                            var opts = step.querySelectorAll('.mhq-option');
                                                            for (var k = 0; k < opts.length; k++) {
                                                                opts[k].classList.toggle('mhq-selected', opts[k].getAttribute('data-value') === saved);
}
                                                            step.querySelector('[data-mhq-next]').disabled = !saved;
                                                            step.querySelector('[data-mhq-prev]').disabled = this.history.length === 0;
                                                            var n = this.history.length + 1;
                                                            var total = this.visibleCount();
                                                            this.el('mhq-progress-fill').style.width = ((n - 1) / total * 100) + '%';
                                                            this.el('mhq-progress-text').textContent = 'Question ' + n + ' of ' + total;
},

                                                        choose: function (opt) {
                                                            var q = this.questions[this.current];
                                                            var siblings = opt.parentNode.querySelectorAll('.mhq-option');
                                                            for (var k = 0; k < siblings.length; k++) siblings[k].classList.remove('mhq-selected');
                                                            opt.classList.add('mhq-selected');
                                                            this.answers[q.id] = opt.getAttribute('data-value');
                                                            if (!this.started) { this.started = true; this.track('tms_quiz_start'); }

                                                            // Enable Next once an answer is picked
                                                            opt.closest('.mhq-step').querySelector('[data-mhq-next]').disabled = false;
                                                        },

                                                        next: function () {
                                                            this.history.push(this.current);
                                                            var i = this.current + 1;
                                                            while (i < this.questions.length && this.questions[i].skipIf && this.questions[i].skipIf(this.answers)) {
                                                                delete this.answers[this.questions[i].id];
                                                                i++;
}
                                                            if (i < this.questions.length) {
                                                                this.showQuestion(i);
} else {
                                                                this.showForm();
                                                            }
                                                        },

                                                        back: function () {
                                                            if (!this.history.length) return;
                                                            this.showQuestion(this.history.pop());
                                                        },

                                                        showForm: function () {
                                                            this.hideAll();
                                                            this.el('mhq-form-step').classList.add('mhq-active');
                                                            this.el('mhq-progress-fill').style.width = '100%';
                                                            this.el('mhq-progress-text').textContent = 'Last step';
                                                            this.track('tms_quiz_completed');
                                                            this.el('mhq-quiz').scrollIntoView({ behavior: 'smooth', block: 'start' });
                                                        },

                                                        calculate: function () {
                                                            var a = this.answers;
                                                            var score = 0;
                                                            score += { 'yes': 1, 'unsure': 0, 'no': 0 }[a.diagnosis] || 0;
                                                            score += { 'yes-current': 1, 'yes-past': 1, 'no': 0 }[a.therapy] || 0;
                                                            score += { '2-plus': 3, '1': 1, 'no': 0 }[a.medication] || 0;
                                                            score += { 'yes': 2, 'sometimes': 1, 'no': 0 }[a.still_depressed] || 0;
                                                            score += { 'yes-significant': 2, 'occasionally': 1, 'no': 0 }[a.side_effects] || 0;
                                                            score += { 'yes': 2, 'some-days': 1, 'occasionally': 0, 'no': 0 }[a.impact] || 0;

                                                            // Typical TMS candidate: 2+ medications tried and still depressed, or medication side effects too hard
                                                            var medsFailed = (a.medication === '2-plus' && (a.still_depressed === 'yes' || a.still_depressed === 'sometimes')) ||
                                                                (a.medication !== 'no' && a.side_effects === 'yes-significant');
                                                            // TMS needs a confirmed depression diagnosis, so only "No" rules out the strong result
                                                            var strong = (medsFailed || score >= 7) && a.diagnosis !== 'no';
                                                            var evaluationNote = a.diagnosis === 'yes' ? null :
                                                                'Our providers can do a full evaluation to confirm a diagnosis and recommend the right treatment.';

                                                            var insuranceNote = {
                                                                'medicare': 'Medicare commonly covers TMS for depression when medications haven’t worked.',
                                                                'private': 'Most major private insurance plans cover TMS for depression when medications haven’t worked.',
                                                                'medicaid': 'Coverage under Medicaid varies. Our team can check your plan for you.',
                                                                'tricare': 'TRICARE may cover TMS. Our team can check your plan for you.',
                                                                'none': 'We can walk you through self-pay options and costs.',
                                                                'not-sure': 'Our team can check your insurance coverage for you at no cost.'
                                                            }[a.insurance] || 'Our team can check your insurance coverage for you at no cost.';

                                                            if (strong) {
return {
                                                                    type: 'strong-candidate',
                                                                    score: score,
                                                                    badge: 'Strong candidate',
                                                                    badgeClass: '',
                                                                    title: 'You may be a good candidate for TMS',
                                                                    description: 'Based on your answers, TMS therapy could be a strong option for you. TMS is an FDA-cleared, non-drug treatment for depression that has not responded to medication.',
                                                                    points: [
                                                                        evaluationNote,
                                                                        insuranceNote,
                                                                        'Treatment is done in our Reading, PA office. You stay awake and can drive yourself home.',
                                                                        'A care coordinator will contact you shortly to answer questions and confirm next steps.'
                                                                    ].filter(Boolean)
};
}
                                                            return {
                                                                type: 'possible-candidate',
                                                                score: score,
                                                                badge: 'Let’s talk',
                                                                badgeClass: 'mhq-badge-possible',
                                                                title: 'You have options, and we can help',
                                                                description: 'Your answers suggest a conversation with one of our providers would be a helpful next step. Options Psychiatry offers TMS, Spravato, medication management and therapy, so we can find the right fit for you.',
                                                                points: [
                                                                    evaluationNote,
                                                                    insuranceNote,
                                                                    'A care coordinator will contact you shortly to talk through your options.'
                                                                ].filter(Boolean)
                                                            };
},

                                                        fillHidden: function (result) {
                                                            var self = this;
                                                            this.el('mhq-quiz-result-input').value = result.type;
                                                            this.el('mhq-quiz-score-input').value = result.score;
                                                            this.el('mhq-quiz-answers-input').value = JSON.stringify(this.answers);
                                                            this.el('mhq-source-input').value = window.location.href;
                                                            this.questions.forEach(function (q, i) {
                                                                var input = self.el('mhq-question-' + (i + 1) + '-answer');
                                                                var val = self.answers[q.id];
                                                                var label = '';
                                                                if (val) {
                                                                    q.options.forEach(function (o) { if (o[0] === val) label = o[1]; });
                                                                } else {
                                                                    label = 'skipped';
}
                                                                if (input) input.value = q.text + ' => ' + label;
                                                            });
},

                                                        validate: function (form) {
                                                            var name = form.querySelector('#mhq-name').value.trim();
                                                            var phone = form.querySelector('#mhq-phone').value.replace(/\D/g, '');
                                                            var email = form.querySelector('#mhq-email').value.trim();
                                                            if (!name) return 'Please enter your first name.';
                                                            if (phone.length < 10) return 'Please enter a valid 10-digit phone number.';
                                                            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return 'Please enter a valid email address.';
                                                            if (!form.querySelector('#mhq-consent').checked) return 'Please check the box to agree to be contacted.';
                                                            return '';
                                                        },

                                                        submit: function (e) {
                                                            e.preventDefault();
                                                            if (this.submitted) return;
                                                            var form = e.target;
                                                            var errorEl = this.el('mhq-form-error');
                                                            var error = this.validate(form);
                                                            if (error) {
                                                                errorEl.textContent = error;
                                                                errorEl.classList.remove('mhq-hidden');
                                                                return;
                                                            }
                                                            errorEl.classList.add('mhq-hidden');

                                                            var result = this.calculate();
                                                            this.fillHidden(result);

                                                            var btn = form.querySelector('.mhq-submit-btn');
                                                            btn.disabled = true;
                                                            btn.textContent = 'Getting your results…';
                                                            this.submitted = true;

                                                            var self = this;
                                                            var done = function () {
                                                                self.trackLead(result);
                                                                self.showResult(result);
                                                            };

                                                            // Send to Formester in the background so the visitor stays on the page.
                                                            try {
                                                                fetch(form.action, {
                                                                    method: 'POST',
                                                                    mode: 'no-cors',
                                                                    body: new FormData(form)
                                                                }).then(done, done);
                                                            } catch (err) {
                                                                done();
                                                            }
                                                        },

                                                        showResult: function (r) {
                                                            var pts = r.points.map(function (p) { return '<li>' + p + '</li>'; }).join('');
                                                            this.el('mhq-result-card').innerHTML =
                                                                '<span class="mhq-result-badge ' + r.badgeClass + '">' + r.badge + '</span>' +
                                                                '<h3 class="mhq-result-title">' + r.title + '</h3>' +
                                                                '<p class="mhq-result-description">' + r.description + '</p>' +
                                                                '<ul class="mhq-result-points">' + pts + '</ul>';
                                                            this.hideAll();
                                                            this.el('mhq-progress').classList.add('mhq-hidden');
                                                            this.el('mhq-header').classList.add('mhq-hidden');
                                                            this.el('mhq-results-section').classList.add('mhq-active');
                                                            this.el('mhq-quiz').scrollIntoView({ behavior: 'smooth', block: 'start' });
                                                        },

                                                        track: function (eventName, data) {
                                                            window.dataLayer = window.dataLayer || [];
                                                            var payload = { event: eventName };
                                                            if (data) for (var k in data) payload[k] = data[k];
                                                            window.dataLayer.push(payload);
                                                        },

                                                        // Conversions fire only on a real form submission, never on page load.
                                                        trackLead: function (result) {
                                                            this.track('tms_quiz_lead', { quiz_result: result.type, quiz_score: result.score });
                                                            if (typeof window.gtag === 'function') {
                                                                CONVERSIONS.forEach(function (sendTo) {
                                                                    window.gtag('event', 'conversion', { send_to: sendTo });
                                                                });
                                                            }
                                                            if (typeof window.fbq === 'function') {
                                                                window.fbq('track', 'Lead', { content_name: 'TMS Quiz', content_category: result.type });
                                                            }
}
};

if (document.readyState === 'loading') {
                                                        document.addEventListener('DOMContentLoaded', function () { MHQ.init(); });
} else {
MHQ.init();
}
})();
</script></code>
</div>
</div>
</div>
<div class="tcb_flag" style="display: none"></div>
<span class="tve-leads-two-step-trigger tl-2step-trigger-0"></span><span
class="tve-leads-two-step-trigger tl-2step-trigger-0"></span>
</section>
</div>
</div>
</div>
<div class="main-content-background"></div>
</div>
<footer class="thrv_wrapper thrv_symbol thrv_footer thrv_symbol_68" id="thrive-footer" role="contentinfo">
<div class="thrive-shortcode-html thrive-symbol-shortcode" data-symbol-id="68">
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_efce47d7.css" rel="stylesheet" type="text/css"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_0fe36246.css" rel="stylesheet" type="text/css"/>
<div class="symbol-section-out" data-tcb_hover_state_parent="" style=""></div>
<div class="symbol-section-in" style="">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-17c5a1c4ec1"
style="--tcb-col-el-width: 1178.8;">
<div class="tcb-flex-row v-2 tcb-resized tcb--cols--4" data-css="tve-u-17c5a1cb239"
style="">
<div class="tcb-flex-col" data-css="tve-u-17c5a123d1b" style="">
<div class="tcb-col">
<div class="thrv_wrapper tve_image_caption" data-css="tve-u-17c5a0d61bd"
style=""><span class="tve_image_frame"><a href="./"><img decoding="async" alt="Options Psychiatry logo"
class="tve_image wp-image-3085" data-css="tve-u-17c5a0d7558"
data-height="66" data-id="3085" data-init-height="159"
data-init-width="420" data-link-wrap="true" data-width="175"
height="66" loading="lazy"
src="wp-content/uploads/2022/04/OPTI.png"
style="aspect-ratio: auto 420 / 159;" title="OPTI"
width="175" /></a></span></div>
<div class="thrv_wrapper thrv_text_element">
<p data-css="tve-u-180179dac0f" style="text-align: center;">Options provides
education, support, and therapeutic options to those who are suffering
from mental health disorders and symptoms. Our focus on TMS Therapy,
Medications &amp; Counseling helps us provide comprehensive and quality
care. </p>
</div>
<div class="thrv_wrapper thrive_author_links thrv_social_custom thrv_social_follow tcb-local-vars-root tcb-custom-branding-social tve_links_style_3"
data-css="tve-u-180173c80f6" data-custom-networks="{}"
data-icons-identifiers='{"fb":"&lt;svg class=\"tcb-icon\" viewBox=\"0 0 264 512\" data-id=\"facebook\" data-name=\"\"&gt; &lt;path d=\"M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229\"&gt;&lt;/path&gt; &lt;/svg&gt;","yt":"&lt;svg class=\"tcb-icon\" viewBox=\"0 0 576 512\" data-id=\"youtube\" data-name=\"\"&gt;\n &lt;path d=\"M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z\"&gt;&lt;/path&gt;\n &lt;/svg&gt;","t":"&lt;svg class=\"tcb-icon\" viewBox=\"0 0 512 512\" data-id=\"twitter\" data-name=\"twitter\"&gt;\n &lt;path d=\"M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z\"&gt;&lt;/path&gt;\n &lt;/svg&gt;"}'
style="">
<div class="thrive-colors-palette-config" style="display: none !important">
</div>
<div class="tve_social_items tve_social_custom tcb-social-follow tve-prevent-content-edit tve_links_style_3 tve_social_itb tcb-local-vars-root"
style="">
<div class="tve_s_item tve_s_fb_share thrv_wrapper"
data-css="tve-u-18ab921fa2e"
data-href="https://www.facebook.com/OptionsPsychiatry"
data-name="Facebook page" data-network="fb" data-s="fb_share"> <a
class="" data-id="icon-facebook"
href="https://www.facebook.com/OptionsPsychiatry" rel="nofollow"
target="_blank"> <span class="tve_s_icon"
data-css="tve-u-18ab921fa32"> <svg class="tcb-icon"
data-id="facebook" data-name="" viewbox="0 0 264 512">
<path
d="M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229">
</path>
</svg> </span> </a> </div>
</div>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-17c5a12567f" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5a12abb1"
style="">
<h4 class="" data-css="tve-u-17c5a12801d" style=""><strong>QUICK
LINKS</strong></h4>
</div>
<div class="thrv_wrapper thrv-styled_list" data-css="tve-u-17c5a144078"
data-icon-code="icon-check" style="">
<ul class="tcb-styled-list">
<li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-local-vars-root"
data-css="tve-u-19419cc1988" style=""><svg
class="tcb-icon tcb-local-vars-root"
data-id="icon-check" data-name="" viewbox="0 0 32 32">
<path
d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17c5a13235d" style=""><a class=""
data-css="tve-u-1801809aa7f" data-tcb_hover_state_parent=""
href="./" style="outline: none;">Home</a></span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-1997fadbea5" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style"
data-css="tve-u-19419cc1988" style=""><svg
class="tcb-icon tcb-local-vars-root"
data-id="icon-check" data-name="" viewbox="0 0 32 32">
<path
d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17c5a13235d" style=""><a class=""
data-css="tve-u-1801809aa7f" data-tcb_hover_state_parent=""
href="about-us" style="outline: none;">About Us</a></span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style"
data-css="tve-u-19419cc1988" style=""><svg
class="tcb-icon tcb-local-vars-root"
data-id="icon-check" data-name="" viewbox="0 0 32 32">
<path
d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17c5a13235d" style=""><a class=""
data-css="tve-u-1801809aa7f" data-tcb_hover_state_parent=""
href="blog" style="outline: none;">Blog</a></span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-local-vars-root"
data-css="tve-u-19419cc1988" style=""><svg
class="tcb-icon tcb-local-vars-root"
data-id="icon-check" data-name="" viewbox="0 0 32 32">
<path
d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17c5a13235d" style=""><a class=""
data-css="tve-u-1801809c59d" data-tcb_hover_state_parent=""
href="tms-therapy-reading" style="outline: none;">TMS
Therapy in Reading </a></span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style"
data-css="tve-u-19419cc1988" style=""><svg
class="tcb-icon tcb-local-vars-root"
data-id="icon-check" data-name="" viewbox="0 0 32 32">
<path
d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17c5a13235d" style=""><a class=""
data-css="tve-u-17fb66e61df" data-tcb_hover_state_parent=""
href="medication-management-options"
style="outline: none;">﻿﻿Medication Management in
Reading</a></span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style"
data-css="tve-u-19419cc1988" style=""><svg
class="tcb-icon tcb-local-vars-root"
data-id="icon-check" data-name="" viewbox="0 0 32 32">
<path
d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17c5a13235d" style=""><a class=""
data-css="tve-u-17fb66d52a6" data-tcb_hover_state_parent=""
href="contact" style="outline: none;">Contact Us</a></span>
</li>
</ul>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-17c5a18c072" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5a12abb1"
style="">
<h4 class="" data-css="tve-u-17c5a12801d" style=""><strong>CONTACT
INFO</strong></h4>
</div>
<div class="thrv_wrapper thrv-styled_list" data-css="tve-u-17fb674bed5"
data-icon-code="icon-check" style="">
<ul class="tcb-styled-list">
<li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display"
data-css="tve-u-17fb67427c8" style=""><svg class="tcb-icon"
data-id="icon-location-arrow-solid" data-name=""
style="" viewbox="0 0 512 512">
<path
d="M444.52 3.52L28.74 195.42c-47.97 22.39-31.98 92.75 19.19 92.75h175.91v175.91c0 51.17 70.36 67.17 92.75 19.19l191.9-415.78c15.99-38.39-25.59-79.97-63.97-63.97z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17fb6740657" data-tcb_hover_state_parent=""
style="">2211 Quarry Drive, Suite E56 Reading PA 19609 United
States</span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display"
data-css="tve-u-180173b4c83" style=""><svg class="tcb-icon"
data-id="icon-phone-solid" data-name=""
viewbox="0 0 24 24">
<path
d="M6.62,10.79C8.06,13.62 10.38,15.94 13.21,17.38L15.41,15.18C15.69,14.9 16.08,14.82 16.43,14.93C17.55,15.3 18.75,15.5 20,15.5A1,1 0 0,1 21,16.5V20A1,1 0 0,1 20,21A17,17 0 0,1 3,4A1,1 0 0,1 4,3H7.5A1,1 0 0,1 8.5,4C8.5,5.25 8.7,6.45 9.07,7.57C9.18,7.92 9.1,8.31 8.82,8.59L6.62,10.79Z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17fb6740657" data-tcb_hover_state_parent=""
style=""><a class="" data-css="tve-u-17ff8c060ef"
data-tcb_hover_state_parent="" href="tel:6107416567"
style="outline: none;" target="_blank" tcxhref="tel:+16107416567"
title="Call 6107416567 via 3CX">(610) 741-6567</a></span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display"
data-css="tve-u-17fb6745797" style=""><svg class="tcb-icon"
data-id="icon-fax-solid" data-name=""
viewbox="0 0 512 512">
<path
d="M480 160V77.25a32 32 0 0 0-9.38-22.63L425.37 9.37A32 32 0 0 0 402.75 0H160a32 32 0 0 0-32 32v448a32 32 0 0 0 32 32h320a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32zM288 432a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm128 128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-112H192V64h160v48a16 16 0 0 0 16 16h48zM64 128H32a32 32 0 0 0-32 32v320a32 32 0 0 0 32 32h32a32 32 0 0 0 32-32V160a32 32 0 0 0-32-32z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17fb6740657" data-tcb_hover_state_parent=""
style=""><a class="" data-css="tve-u-19ad3c9e2f3"
href="tel:6107416312" style="outline: none;"
target="_blank">
<tcxspan tcxhref="tel:+16107416312"
title="Call (610) 741-6312 via 3CX">(610) 741-6312
</tcxspan>
</a></span>
</li>
<li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style="">
<div class="tcb-styled-list-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display"
data-css="tve-u-17fb674844c" style=""><svg class="tcb-icon"
data-id="icon-email-duotone" data-name="" style=""
viewbox="0 0 24 24">
<path d="M0 0h24v24H0V0z" fill="none"></path>
<path d="M20 8l-8 5-8-5v10h16zm0-2H4l8 4.99z"
opacity=".3"></path>
<path
d="M4 20h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2zM20 6l-8 4.99L4 6h16zM4 8l8 5 8-5v10H4V8z">
</path>
</svg></div>
</div><span
class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save"
data-css="tve-u-17fb6740657" data-tcb_hover_state_parent=""
style=""><a class="" data-css="tve-u-17fb672b064"
data-tcb_hover_state_parent=""
href="mailto:help@optionpsychiatry.com"
style="outline: none;"
target="_blank">help@optionspsychiatry.com</a></span>
</li>
</ul>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-17c5a18c0b8" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5a12abb1"
style="">
<h4 class="" data-css="tve-u-17c5a12801d" style=""><strong>OFFICE
HOURS</strong></h4>
</div>
<div class="thrv_wrapper thrv_custom_html_shortcode"
data-css="tve-u-17c5a1bea0b" style="">
<div class="wpb_wrapper">
<div class="business-day">
<div class="xt-left"><i aria-hidden="true"
class="fa fa-clock-o"></i> Monday</div>
<div class="xt-right">9:00 AM - 5:00 PM</div>
</div>
<div class="business-day">
<div class="xt-left"><i aria-hidden="true"
class="fa fa-clock-o"></i> Tuesday</div>
<div class="xt-right">9:00 AM - 5:00 PM</div>
</div>
<div class="business-day">
<div class="xt-left"><i aria-hidden="true"
class="fa fa-clock-o"></i> Wednesday</div>
<div class="xt-right">9:00 AM - 5:00 PM</div>
</div>
<div class="business-day">
<div class="xt-left"><i aria-hidden="true"
class="fa fa-clock-o"></i> Thursday</div>
<div class="xt-right">9:00 AM - 5:00 PM</div>
</div>
<div class="business-day">
<div class="xt-left"><i aria-hidden="true"
class="fa fa-clock-o"></i> Friday</div>
<div class="xt-right">9:00 AM - 5:00 PM</div>
</div>
<div class="business-day">
<div class="xt-left"><i aria-hidden="true"
class="fa fa-clock-o"></i> Saturday</div>
<div class="xt-right">Closed</div>
</div>
<div class="business-day">
<div class="xt-left"><i aria-hidden="true"
class="fa fa-clock-o"></i> Sunday</div>
<div class="xt-right">Closed</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv-columns" data-css="tve-u-17c5a1e5cb9"
style="--tcb-col-el-width: 1178.8;">
<div class="tcb-flex-row v-2 tcb--cols--2 tcb-resized tcb-medium-wrap"
data-css="tve-u-17c5aab58db">
<div class="tcb-flex-col" data-css="tve-u-17c5a2936f1" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5aab8d6e">
<p data-css="tve-u-17c5a1d326f" style="">© Copyright 2026  Options Addiction
&amp; Recovery</p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-17c5a1d35e2" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-17c5a1e280a"
style="--tcb-col-el-width: 435.062;">
<div class="tcb-flex-row v-2 tcb-medium-no-wrap tcb-mobile-wrap m-edit tcb--cols--4 tcb-resized"
data-css="tve-u-17c5a1e2dab" style="">
<div class="tcb-flex-col" data-css="tve-u-18193d806b1" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element"
data-css="tve-u-18017a01082" style="">
<p data-css="tve-u-17c5a1d9444"
style="text-align: center; color: rgb(255, 255, 255) !important; --tcb-applied-color:rgb(255, 255, 255) !important;">
<a class="" data-css="tve-u-17fb66c169d"
href="hipaa-policy" style="outline: none;">HIPAA
Policy</a>
</p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-18193d807ad" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element"
data-css="tve-u-18017a01082" style="">
<p data-css="tve-u-17c5a1d9444"
style="text-align: center; color: rgb(255, 255, 255) !important; --tcb-applied-color:rgb(255, 255, 255) !important;">
<a class="" data-css="tve-u-17fb66c169d"
href="privacy-policy" style="outline: none;">Privacy
Policy</a>
</p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-18193d80873" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element"
data-css="tve-u-18017a0310e" style="">
<p data-css="tve-u-17c5a1df383" style="text-align: center;">
<a class="" data-css="tve-u-17fb66c902c"
href="terms-of-services"
style="outline: none;">Terms of Service</a>
</p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-18193d808df" style="">
<div class="tcb-col">
<div class="thrv_wrapper thrv_text_element"
data-css="tve-u-18017a03f86" style="">
<p data-css="tve-u-17c5a1e0643" style="text-align: center;">
<a class="" data-css="tve-u-17fb66cee59"
href="disclaimer">Disclaimer</a>
</p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</footer>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
</div><!-- #page -->
<script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/thrive-theme/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>
<div style="display: none;">
<svg style="position: absolute; width: 0; height: 0; overflow: hidden;" version="1.1" x="0px"
xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" y="0px">
<defs>
<symbol id="tcm-reply" viewbox="0 0 100 100">
<g>
<path d="M69.9,38.1L69.9,38.1c-1.5-3.7-4.7-6.4-7.4-9.2c-2.8-2.8-6.3-4.7-9.9-6.3c-3.7-1.6-7.7-2.4-11.7-2.4h-11
l4.7-4.8c3.4-3.4,3.4-9,0-12.4c-3.4-3.4-8.9-3.4-12.2,0L2.8,22.7c-3.4,3.4-3.4,9,0,12.4l19.4,19.7c1.7,1.7,3.9,2.6,6.1,2.6
c2.2,0,4.4-0.9,6.1-2.6c3.4-3.4,3.4-9,0-12.4l-4.6-4.6h10.9c3.4,0,6.6,1.4,9.1,3.8l4.8,4.8c1.2,2,3,3.4,5.1,4.1
c2.1,0.6,4.5,0.4,6.6-0.7C70.5,47.5,72,42.3,69.9,38.1z"></path>
<ellipse cx="81.1" cy="60.8" rx="8.5" ry="8.6"></ellipse>
</g>
</symbol>
<symbol id="tcm-icon-thumb_down" viewbox="0 0 24 24">
<g>
<path d="M18.984 3h4.031v12h-4.031v-12zM15 3c1.078 0 2.016 0.938 2.016 2.016v9.984c0 0.563-0.234 1.031-0.609
1.406l-6.563 6.609-1.078-1.078c-0.281-0.281-0.422-0.609-0.422-1.031v-0.328l0.984-4.594h-6.328c-1.078 0-2.016-0.891-2.016-1.969l0.047-0.094h-0.047v-1.922c0-0.281
0.047-0.516 0.141-0.75l3.047-7.031c0.281-0.703 0.984-1.219 1.828-1.219h9z"></path>
</g>
</symbol>
<symbol id="tcm-icon-thumb_up" viewbox="0 0 24 24">
<g>
<path
d="M23.016 9.984l-0.047 0.094h0.047v1.922c0 0.281-0.047 0.516-0.141 0.75l-3.047 7.031c-0.281 0.703-0.984
1.219-1.828 1.219h-9c-1.078 0-2.016-0.938-2.016-2.016v-9.984c0-0.563 0.234-1.031 0.609-1.406l6.563-6.609 1.078
1.078c0.281 0.281 0.422 0.609 0.422 1.031v0.328l-0.984 4.594h6.328c1.078 0 2.016 0.891 2.016 1.969zM0.984 21v-12h4.031v12h-4.031z">
</path>
</g>&gt;

</symbol>
<symbol id="tcm-add-comment" viewbox="0 0 267.3 245">
<path class="st0"
d="M265.7,61C259.6,27.5,230.3,2,195.1,2H72.5C33,2,0.8,34.2,0.8,73.8v77c0,0.1,0,0.1,0,0.2v81.6
c0,0-1.8,11.1,9.7,11.1c0,0,4.2,1,13.1-4.6l46.8-43.2h124.6c39.5,0,71.7-32.2,71.7-71.7V83.8L265.7,61z M78.4,114
c-8.1,0-14.6-6.5-14.6-14.6c0-8.1,6.5-14.6,14.6-14.6S93,91.4,93,99.5C93,107.5,86.5,114,78.4,114z M137.5,114
c-8.1,0-14.6-6.5-14.6-14.6c0-8.1,6.5-14.6,14.6-14.6c8.1,0,14.6,6.5,14.6,14.6C152.1,107.5,145.5,114,137.5,114z M196.5,114
c-8.1,0-14.6-6.5-14.6-14.6c0-8.1,6.5-14.6,14.6-14.6c8.1,0,14.6,6.5,14.6,14.6C211.1,107.5,204.6,114,196.5,114z"
style="fill:#FFFFFF;"></path>
</symbol>
<symbol id="tcm-logo-footer" viewbox="0 0 130 100">
<path class="st0" d="M108.8,26.5C106.7,14.9,96.5,6.1,84.4,6.1H41.9C28.2,6.1,17,17.2,17,30.9v26.7c0,0,0,0,0,0.1v28.2
c0,0-0.6,3.8,3.4,3.8c0,0,1.5,0.4,4.6-1.6l16.2-14.9h12.1c0.1-0.2,0.3-0.4,0.4-0.6l2.2-3.1c0.4-0.6,1.9-2.3,3.1-3.6H37.6
c-1.1,0-2.1,0.6-2.8,1.4l0,0L24.1,78.6V58.2c0-0.2,0.1-0.4,0.1-0.6V30.9c0-9.7,7.9-17.6,17.6-17.6h42.5c9.7,0,17.6,7.9,17.6,17.6
v16.9c2.6-0.4,5.3-0.6,7.2-0.7V34.4L108.8,26.5z" style="fill:#434343;"></path>
<path class="st1"
d="M43.7,39.9c-3.3,0-6-2.7-6-6c0-3.3,2.7-6,6-6h38.9c3.3,0,6,2.7,6,6c0,3.3-2.7,6-6,6H43.7z"
style="fill:#57A245;"></path>
<path class="st0"
d="M43.7,52.2h38.9c2.4,0,4.3-1.9,4.3-4.3s-1.9-4.3-4.3-4.3H43.7c-2.4,0-4.3,1.9-4.3,4.3S41.3,52.2,43.7,52.2"
style="fill:#434343;"></path>
<path class="st2" d="M118.2,52.4c-1.2,0-1.6,0.2-2.4,0.5c-0.9,0.3-1.9,1-2.6,1.7l-1.8,1.7c-0.2,0.2-0.2,0.2-0.3,0.4
c-3.4,4.2-4.1,4.9-6.8,10.2c-1.2,2.5-2.7,4.8-4.2,7.1c-1,1.6-2,3.2-3.2,4.6c-0.1,0.2-0.2,0.2-0.3,0.4c-0.7,0.9-1.7,1.7-2.5,2.5
c-0.6,0.5-1.3,1-1.9,1.5c-0.6,0.4-1.1,0.8-1.7,1.1l-0.9,0.5c-0.2,0.1-0.3,0.2-0.5,0.3c-0.1,0-0.3,0.2-0.4,0.2
c-0.2,0.1-0.4,0.2-0.5,0.2c-3.7,1.8-8.5,3-12.7,3.4L72.7,89c-0.8,0.1-2.8,0.2-4.7,0.2c-1.6,0-3,0-3.5-0.2l0.3-0.7
c0.6-1.4,1.3-2.8,2.1-4.1c0.1-0.2,0.2-0.4,0.4-0.6l1.5-2.6l3.9-5.3l3.5-3.6l0.2-0.2c0.2-0.1,0.2-0.1,0.3-0.2l0.8-0.7
c0.1-0.1,0.2-0.1,0.3-0.2c0.2-0.2,0.3-0.3,0.5-0.4l3.7-2.5c1.3-0.8,2.6-1.6,3.8-2.3l4-2.1c1.5-0.8,4-2.1,5.5-2.7l4.1-1.9
c-0.6,0.1-1.4,0.4-1.9,0.6c-0.6,0.2-1.3,0.4-1.9,0.6l-3.8,1.3c-1.8,0.6-3.6,1.4-5.5,2.1l-3.5,1.5c-1.3,0.5-3.3,1.6-4.7,2.3
c-1.5,0.8-2.9,1.8-4.3,2.6l-4.8,3.4c-0.1,0.1-0.2,0.2-0.4,0.3l-2.7,2.3c-0.8,0.8-1.8,1.7-2.5,2.5c-0.2,0.2-0.2,0.2-0.3,0.4
c-0.7,0.7-1.3,1.6-1.9,2.4c-0.9,1.2-1.8,2.5-2.5,3.8l-1.3,2.5c-0.5,1-2.7,6-2.8,7.4h-0.2c0-0.2-0.5-2.5-0.7-4.4v-1.6
c0-0.1,0-0.1,0-0.2c0.2-1.1,0.1-1.8,0.3-3.1c0.6-3.6,2.2-7.4,4.2-10.4l2.1-3c0.6-0.8,2.8-3.4,3.5-3.8c0.6-0.5,1.2-1.3,1.9-1.8
c0.3-0.2,0.6-0.5,0.9-0.8c0.4-0.2,0.6-0.5,1-0.8l2-1.5c2-1.5,4.2-2.8,6.4-3.8c2.4-1.2,4.7-2.1,7.2-3.1c3.2-1.3,7.6-2.2,10.9-2.9
c3.5-0.7,12.3-2.3,16.6-2.3h0.9C114,51.2,117.4,51.2,118.2,52.4z"
style="fill-rule:evenodd;clip-rule:evenodd;fill:#57A245;"></path>
<path class="st3"
d="M99.5,58.5c0.4,0,0.2,0,0.2-0.1C99.4,58.4,99.6,58.4,99.5,58.5z M99.5,58.5c0.1-0.1-0.1-0.1,0.2-0.1
C99.7,58.5,99.9,58.5,99.5,58.5 M99.9,58.3l-0.1,0.1 M99.5,58.5c-0.6,0.1-1.4,0.4-1.9,0.6c-0.6,0.2-1.3,0.4-1.9,0.6l-3.8,1.3
c-1.8,0.6-3.6,1.4-5.5,2.1l-3.5,1.5c-1.3,0.5-3.3,1.6-4.7,2.3c-1.5,0.8-2.9,1.8-4.3,2.6l-4.8,3.4c-0.1,0.1-0.2,0.2-0.4,0.3l-2.7,2.3
c-0.8,0.8-1.8,1.7-2.5,2.5c-0.2,0.2-0.2,0.2-0.3,0.4c-0.7,0.7-1.3,1.6-1.9,2.4c-0.9,1.2-1.8,2.5-2.5,3.8l-1.3,2.5
c-0.5,1-2.7,6-2.8,7.4h-0.2c0-0.2-0.5-2.5-0.7-4.4v-1.6c0-0.1,0-0.1,0-0.2c0.2-1.1,0.1-1.8,0.3-3.1c0.6-3.6,2.2-7.4,4.2-10.4l2.1-3
c0.6-0.8,2.8-3.4,3.5-3.8c0.6-0.5,1.2-1.3,1.9-1.8c0.3-0.2,0.6-0.5,0.9-0.8c0.4-0.2,0.6-0.5,1-0.8l2-1.5c2-1.5,4.2-2.8,6.4-3.8
c2.4-1.2,4.7-2.1,7.2-3.1c3.2-1.3,7.6-2.2,10.9-2.9c3.5-0.7,12.3-2.3,16.6-2.3h0h0.2h0.6c2.2,0,5.6,0.1,6.4,1.3
c-1.2,0-1.6,0.2-2.4,0.5c-0.9,0.3-1.9,1-2.6,1.7l-1.8,1.7c-0.2,0.2-0.2,0.2-0.3,0.4c-3.4,4.2-4.1,4.9-6.8,10.2
c-1.2,2.5-2.7,4.8-4.2,7.1c-1,1.6-2,3.2-3.2,4.6c-0.1,0.2-0.2,0.2-0.3,0.4c-0.7,0.9-1.7,1.7-2.5,2.5c-0.6,0.5-1.3,1-1.9,1.5
c-0.6,0.4-1.1,0.8-1.7,1.1l-0.9,0.5c-0.2,0.1-0.3,0.2-0.5,0.3c-0.1,0-0.3,0.2-0.4,0.2c-0.2,0.1-0.4,0.2-0.5,0.2
c-3.7,1.8-8.5,3-12.7,3.4L72.7,89c-0.8,0.1-2.8,0.2-4.7,0.2c-1.6,0-3,0-3.5-0.2l0.3-0.7c0.6-1.4,1.3-2.8,2.1-4.1
c0.1-0.2,0.2-0.4,0.4-0.6l1.5-2.6l3.9-5.3l3.5-3.6c0.1-0.1,0.2-0.2,0.2-0.2c0.2-0.1,0.2-0.1,0.3-0.2l0.8-0.7
c0.1-0.1,0.2-0.1,0.3-0.2c0.2-0.2,0.3-0.3,0.5-0.4l3.7-2.5c1.3-0.8,2.6-1.6,3.8-2.3l4-2.1c1.5-0.8,4-2.1,5.5-2.7L99.5,58.5"
style="fill:none;"></path>
</symbol>
<symbol id="tcm-related-posts-arrow" viewbox="0 0 16 16">
<path class="st0" d="M8,15.9c-4.4,0-7.9-3.5-7.9-7.9S3.6,0.1,8,0.1s7.9,3.5,7.9,7.9S12.4,15.9,8,15.9z M8,2.4C4.9,2.4,2.4,4.9,2.4,8
s2.5,5.6,5.6,5.6s5.6-2.5,5.6-5.6S11.1,2.4,8,2.4z M11.9,8.3l-3.3,3.3c-0.1,0.1-0.2,0.1-0.2,0.1c-0.2,0-0.3-0.2-0.3-0.3v-2H4.4
C4.2,9.3,4.1,9.2,4.1,9V7c0-0.2,0.2-0.3,0.3-0.3H8v-2c0-0.2,0.1-0.3,0.3-0.3c0.1,0,0.2,0,0.2,0.1l3.3,3.3C11.9,7.9,12,7.9,12,8
S11.9,8.2,11.9,8.3z"></path>
</symbol>
<symbol id="tcm-sort-by-dropdown" viewbox="0 0 12 7">
<path class="st0" d="M0.3,1.5l5.2,5.2c0,0,0.5,0.5,1.1,0l5.2-5.2c0,0,0.4-0.4,0.2-0.9c0,0-0.1-0.4-0.7-0.4H0.8c0,0-0.5,0-0.7,0.4
C0.1,0.5-0.2,1,0.3,1.5z" style="fill:#6E767D;"></path>
</symbol>
<symbol id="tcm-author-icon" viewbox="0 0 1020 1080">
<polygon class="st0" points="44.5,882.9 251.4,1081 251.4,889.8 " style="fill:#474F57"></polygon>
<path class="st1" d="M937.8,891.8H81.2c-44.3,0-80.6-36.3-80.6-80.6V82.7c0-44.3,36.3-80.6,80.6-80.6h856.6
c44.3,0,80.6,36.3,80.6,80.6v728.5C1018.4,855.5,982.1,891.8,937.8,891.8z" style="fill:#6E767D"></path>
<g>
<path class="st2" d="M732,688.3c-0.5,0.1-2.7,0.5-6.3,1.1c-142.4,25.4-168.6,29.8-171.6,30.1c-7,0.8-12.3,0.4-16-1.3
c-2.4-1-3.6-2.3-4-2.8c0.2-1,1.4-3.3,2.2-4.7c0.7-1.4,1.6-3,2.3-4.6c4.9-11.1,1.5-22.4-8.9-29.5c-7.8-5.3-18.1-7.4-30.6-6.3
c-7.5,0.6-138.9,22.6-211.1,34.7l-35.4,27.7c82.6-13.9,240.1-40.2,248.4-41c7.4-0.6,13.2,0.3,16.7,2.7c2,1.4,1.8,1.8,1.3,3.1
c-0.4,0.9-1,2-1.6,3.2c-2.4,4.4-5.6,10.5-4.5,18c1.2,8.2,7.3,15.3,16.7,19.4c5.3,2.3,11.4,3.5,18.4,3.5c2.8,0,5.7-0.2,8.8-0.5
c5.7-0.7,63.8-10.9,172.9-30.3c3.6-0.6,5.8-1,6.3-1.1c5.9-1,9.8-6.6,8.7-12.5C743.4,691.2,737.8,687.3,732,688.3L732,688.3z
M732,688.3" style="fill:#6E767D"></path>
<path class="st2" d="M349.8,583.9l-91.7,95.5c-10.1,10.5-17.2,23.5-20.6,37.7l130.2-102c40.8,18,73.3,23.7,98.3,23.7
c43.8,0,64.2-17.7,64.2-17.7c-40.8-21.2-46.6-60.6-46.6-60.6c31.3,13.2,96.4,28.7,96.4,28.7c86.5-57.5,131.7-181.9,131.7-181.9
c-9,2.5-17.5,3.5-25.6,3.5c-40.6,0-68.5-25.9-68.5-25.9l113-24.5c37.6-76.7,41.2-211.1,41.2-211.1L428.2,453.5
C389.2,487.9,361.9,533.4,349.8,583.9L349.8,583.9z M349.8,583.9" style="fill:#FFFFFF"></path>
</g>
</symbol>
<symbol id="tcm-bulk-action-arrow" viewbox="0 0 12 7">
<path class="st0" d="M0.3,1.5l5.2,5.2c0,0,0.5,0.5,1.1,0l5.2-5.2c0,0,0.4-0.4,0.2-0.9c0,0-0.1-0.4-0.7-0.4H0.8c0,0-0.5,0-0.7,0.4
C0.1,0.5-0.2,1,0.3,1.5z" style="fill:#6E767D"></path>
</symbol>
</defs>
</svg>
</div>
    <!-- Google Ads conversions now fire only on quiz form submit (see TMS quiz script) -->
<script type="text/javascript">document.addEventListener('DOMContentLoaded',function(){($ => {
/**
* Displays toast message from storage, it is used when the user is redirected after login
*/
if (window.sessionStorage) {
$(window).on('tcb_after_dom_ready', () => {
const message = sessionStorage.getItem('tcb_toast_message');

if (message) {
tcbToast(sessionStorage.getItem('tcb_toast_message'), false);
sessionStorage.removeItem('tcb_toast_message');
}
});
}

/**
* Displays toast message
*
* @param {string}   message  - message to display
* @param {Boolean}  error    - whether the message is an error or not
* @param {Function} callback - callback function to be called after the message is closed
*/
function tcbToast(message, error, callback) {
/* Also allow "message" objects */
if (typeof message !== 'string') {
message = message.message || message.error || message.success;
}
if (!error) {
error = false;
}
TCB_Front.notificationElement.toggle(message, error ? 'error' : 'success', callback);
}
})(typeof ThriveGlobal === 'undefined' ? jQuery : ThriveGlobal.$j);

});</script>
<style id="tve_notification_styles" type="text/css"></style>
<div class="tvd-toast tve-fe-message" style="display: none">
<div class="tve-toast-message tve-success-message">
<div class="tve-toast-icon-container">
<span class="tve_tick thrv-svg-icon"></span>
</div>
<div class="tve-toast-message-container"></div>
</div>
</div>
<script>
const lazyloadRunObserver = () => {
const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
entries.forEach((entry) => {
if (entry.isIntersecting) {
let lazyloadBackground = entry.target;
if (lazyloadBackground) {
lazyloadBackground.classList.add('e-lazyloaded');
}
lazyloadBackgroundObserver.unobserve(entry.target);
}
});
}, { rootMargin: '200px 0px 200px 0px' });
lazyloadBackgrounds.forEach((lazyloadBackground) => {
lazyloadBackgroundObserver.observe(lazyloadBackground);
});
};
const events = [
'DOMContentLoaded',
'elementor/lazyload/observe',
];
events.forEach((event) => {
document.addEventListener(event, lazyloadRunObserver);
});
</script>
<script type="text/javascript">document.addEventListener('DOMContentLoaded',function(){window.TVE_Event_Manager_Registered_Callbacks = window.TVE_Event_Manager_Registered_Callbacks || {}; window.TVE_Event_Manager_Registered_Callbacks.thrive_lightbox = function (t, a, c) { var $t = jQuery("#tve_thrive_lightbox_" + c.l_id); if (t === "exit" && $t.data("shown-on-exit")) { return; } $t.css("display", ""); $t.data("shown-on-" + t, true); var a = c.l_anim || "instant"; TCB_Front.openLightbox($t, a); return false; };; window.TVE_Event_Manager_Registered_Callbacks.thrive_animation = function (trigger, action, config) {
var $element = jQuery(this),
$at = $element.closest('.tcb-col, .thrv_wrapper');
if ($at.length === 0) {
$at = $element;
}
if (!config.loop && $at.data('a-done')) {
return;
}
$at.data('a-done', 1);
const hadAnimStart = $at.hasClass('tve_anim_start');
$at.removeClass(function (i, cls) {
return cls.split(' ').filter(function (item) {
return item.indexOf('tve_anim_') === 0;
}).join(' ');
}).addClass('tve_anim_' + config.anim).removeClass('tve_anim_start');
if (config.loop) {
setTimeout(function () {
$at.addClass('tve_anim_start');
}, hadAnimStart ? 50 : 0);
if (trigger === 'mouseover') {
$element.one('mouseleave', function () {
$at.removeClass('tve_anim_start');
});
}
if (trigger === 'tve-viewport') {
$element.one('tve-viewport-leave', function () {
/**
* double check for viewport
* animation in animation triggers weird behaviors
*/
if (!TCB_Front.isInViewport($element)) {
$at.removeClass('tve_anim_start');
}
});
}
} else {
setTimeout(function () {
$at.addClass('tve_anim_start');
}, 50);
}
return false;
};
});</script>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_8cbed290.css" rel="stylesheet" type="text/css"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_7dc82c04.css" rel="stylesheet" type="text/css"/>
<div id="tve_thrive_lightbox_3952" style="display: none">
<div class="tve_p_lb_overlay" data-style="" style=""></div>
<div class="tve_p_lb_content bSe cnt tcb-lp-lb" style="">
<div class="tve_p_lb_inner" id="tve-p-scroller" style="">
<article>
<div class="tve_flt tcb-style-wrap" id="tve_flt">
<div class="tve_shortcode_editor tar-main-content" data-post-id="3952" id="tve_editor">
<div class="thrv_wrapper thrv_lead_generation tve-lead-generation-template tcb-local-vars-root tcb-file-style-applied"
data-connection="api" data-css="tve-u-194871ae697" data-element-name="Form"
data-keep-css_id="1" data-settings-id="3954"
data-templateconfig='{"checkbox":{"option":{"data-value":"default"}},"radio":{"option":{"data-value":"style-1"}},"select":{"_class":"","data-show-placeholder":"1","data-style":"style-2","data-icon":"style_1"}}'
id="lg-m65z1506" style="" tcb-template-id="64192" tcb-template-name="Contact Form 02">
<div class="thrive-colors-palette-config" style="display: none !important"></div><input
class="tve-lg-err-msg" type="hidden"
value='{"email":"Email address invalid","phone":"Phone number invalid","password":"Password invalid","passwordmismatch":"Password mismatch error","required":"Required field missing"}' />
<div class="thrv_lead_generation_container tve_clearfix">
<form _lpchecked="1" action="#" autocomplete="new-password" method="post"
novalidate="novalidate">
<div class="tve_lead_generated_inputs_container tve_clearfix">
<div class="thrv_text_element tve-froala" data-css="tve-u-194871b535f"
data-label-for="tve-lg-173765cfede"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)"
style="">
<div class="tcb-plain-text"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text"
style="">Full Name*</div>
</div>
<div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text tcb-no-clone"
data-css="tve-u-194871ae55a" data-label="tve-lg-173765cfede"
data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)"
data-tcb_hover_state_parent="" style="">
<input class="tcb-plain-text" data-field="name"
data-placeholder="Full Name" data-required="1" name="name"
placeholder="Full Name" style="" type="text" />
</div>
<div class="thrv_text_element" data-css="tve-u-194871b535f"
data-label-for="tve-lg-194871ca4aa"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)"
style="">
<div class="tcb-plain-text"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text"
style="">Phone</div>
</div>
<div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text"
data-css="tve-u-194871ae55a" data-label="tve-lg-194871ca4aa"
data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)"
style="">
<input class="tcb-plain-text" data-field="phone" data-name="Phone"
data-placeholder="Phone" data-required="1" data-validation=""
name="phone" placeholder="Phone" style="" type="text" />
</div>
<div class="thrv_text_element" data-css="tve-u-194871b535f"
data-label-for="tve-lg-173758fee5f"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)"
style="">
<div class="tcb-plain-text"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text"
style="">Email *</div>
</div>
<div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text tcb-no-clone tcb-no-delete"
data-css="tve-u-194871ae55a" data-label="tve-lg-173758fee5f"
data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)"
data-tcb_hover_state_parent="" style="">
<input class="tcb-plain-text" data-field="email"
data-placeholder="Email*" data-required="1" data-validation="email"
name="email" placeholder="Email*" style="" type="email" />
</div>
<div class="thrv_text_element" data-css="tve-u-194871b535f"
data-label-for="tve-lg-194871f5c49"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)"
style="">
<div class="tcb-plain-text" data-css="tve-u-19487210229" style="">
<label>Are you currently a patient? *</label>
</div>
</div>
<div class="tve_lg_input_container tcb-plain-text tve-new-checkbox tve_lg_checkbox"
data-columns="4" data-css="tve-u-194871ae55a"
data-label="tve-lg-194871f5c49"
data-selector="#lg-m65z1506 .tve_lg_checkbox:not(.tcb-excluded-from-group-item)"
style="">
<div class="tve-checkbox-grid" data-css="tve-u-194871efe14">
<div class="tve_lg_checkbox_wrapper tve-updated-dom tcb-local-vars-root"
data-css="tve-u-1948720260a"
data-selector="#lg-m65z1506 .tve_lg_checkbox:not(.tcb-excluded-from-group-item) .tve_lg_checkbox_wrapper:not(.tcb-excluded-from-group-item)"
data-value="default">
<div class="thrive-colors-palette-config"
style="display: none !important"></div>
<input data-field="mapping_checkbox" data-label-value="true"
data-mapping="YTowOnt9" data-name="Checkbox"
data-placeholder="Checkbox" data-required="1"
data-validation="" id="tve-lg-checkbox-194871efe05"
name="mapping_checkbox_274[]" placeholder="Checkbox"
type="checkbox" value="Yes" />
<label for="tve-lg-checkbox-194871efe05">
<span class="tve-checkmark">
<svg viewbox="0 0 512 512"
xmlns="http://www.w3.org/2000/svg">
<path
d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
</path>
</svg>
</span>
<span
class="tve-input-option-text tcb-plain-text">Yes</span>
</label>
</div>
<div class="tve_lg_checkbox_wrapper tve-updated-dom tcb-local-vars-root"
data-css="tve-u-1948720260a"
data-selector="#lg-m65z1506 .tve_lg_checkbox:not(.tcb-excluded-from-group-item) .tve_lg_checkbox_wrapper:not(.tcb-excluded-from-group-item)"
data-value="default">
<div class="thrive-colors-palette-config"
style="display: none !important"></div>
<input data-field="mapping_checkbox" data-label-value="true"
data-mapping="YTowOnt9" data-name="Checkbox"
data-placeholder="Checkbox" data-required="1"
data-validation="" id="tve-lg-checkbox-194871efe06"
name="mapping_checkbox_274[]" placeholder="Checkbox"
type="checkbox" value="No" />
<label for="tve-lg-checkbox-194871efe06">
<span class="tve-checkmark">
<svg viewbox="0 0 512 512"
xmlns="http://www.w3.org/2000/svg">
<path
d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
</path>
</svg>
</span>
<span class="tve-input-option-text tcb-plain-text">No</span>
</label>
</div>
</div>
</div>
<div class="thrv_text_element" data-css="tve-u-194871b535f"
data-label-for="tve-lg-17434de2944"
data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)"
style="">
<div class="tcb-plain-text" data-css="tve-u-194871faae3" style="">
<label>Are you currently a patient? *</label>
</div>
</div>
<div class="tve_lg_input_container tve_lg_textarea tve_lg_regular_input tve-lg-show-counter tcb-plain-text no-resize"
data-css="tve-u-194871ae55a" data-label="tve-lg-17434de2944"
data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)"
style="">
<textarea class="tcb-plain-text" data-field="mapping_textarea"
                                                    data-mapping="YTowOnt9" data-min="10" data-name="Comment"
                                                    data-placeholder="Comment*" data-required="1" data-validation=""
                                                    maxlength="300" name="mapping_textarea_927" placeholder="Comment*"
                                                    rows="4" style=""></textarea>
<div class="thrv_wrapper thrv_text_element tve-lg-textarea-counter">
<div class="tcb-plain-text" data-css="tve-u-194871ae55c" style="">
<span class="tve-fill-text-dynamic">0 of 300</span>
</div>
</div>
</div>
<div class="thrv_wrapper tve-form-button tcb-local-vars-root tve-color-set tcb-with-icon tcb-flip"
data-button-style="btn-tpl-58405"
data-selector="#lg-m65z1506 .tve-form-button"
data-tcb_hover_state_parent="">
<div class="thrive-colors-palette-config"
style="display: none !important"></div>
<a class="tcb-button-link tve-form-button-submit tcb-plain-text"
href="#" style=""><span class="tcb-button-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-local-vars-root tcb-icon-display"
data-selector="#lg-m65z1506 .tve-form-button .thrv_icon"
style=""><svg class="tcb-icon" data-id="icon-send-solid"
data-name="" viewbox="0 0 24 24">
<path d="M2,21L23,12L2,3V10L17,12L2,14V21Z"></path>
</svg></div>
</span>
<span class="tcb-button-texts"><span
class="tcb-button-text thrv-inline-text">Request
Consultation</span></span>
</a>
<input style="display: none !important;" type="submit" />
</div>
<div class="tve-thrive-sp-container tve-sp-tool-container"
data-tool-name="thrive-sp" id="tve-1948723ebf0"><input
name="first_name_4n6tj" type="text" /></div>
</div>
<input id="_submit_option" name="_submit_option" type="hidden"
value="message" />
<input id="_sendParams" name="_sendParams" type="hidden" value="1" />
<input id="_api_custom_fields" name="_api_custom_fields" type="hidden"
value="YToyOntpOjA7YToyOntzOjI6ImlkIjtzOjQ6Im5hbWUiO3M6MTE6InBsYWNlaG9sZGVyIjtzOjQ6Ik5hbWUiO31pOjE7YToyOntzOjI6ImlkIjtzOjU6InBob25lIjtzOjExOiJwbGFjZWhvbGRlciI7czo1OiJQaG9uZSI7fX0=" /><input
id="__tcb_lg_msg" name="__tcb_lg_msg" type="hidden"
value="YToyOntzOjU6ImVycm9yIjtzOjY6IkVycm9yISI7czo3OiJzdWNjZXNzIjtzOjE4OiJTaWduIHVwIHN1Y2Nlc3NmdWwiO30=" /><input
id="tve_mapping" name="tve_mapping" type="hidden"
value="YToyOntzOjIyOiJtYXBwaW5nX2NoZWNrYm94XzI3NFtdIjthOjE6e3M6NjoiX2ZpZWxkIjtzOjE2OiJtYXBwaW5nX2NoZWNrYm94Ijt9czoyMDoibWFwcGluZ190ZXh0YXJlYV85MjciO2E6MTp7czo2OiJfZmllbGQiO3M6MTY6Im1hcHBpbmdfdGV4dGFyZWEiO319" /><input
id="tve_labels" name="tve_labels" type="hidden"
value="YTo1OntzOjQ6Im5hbWUiO3M6OToiRnVsbCBOYW1lIjtzOjU6InBob25lIjtzOjU6IlBob25lIjtzOjU6ImVtYWlsIjtzOjY6IkVtYWlsKiI7czoyMjoibWFwcGluZ19jaGVja2JveF8yNzRbXSI7czo4OiJDaGVja2JveCI7czoyMDoibWFwcGluZ190ZXh0YXJlYV85MjciO3M6NzoiQ29tbWVudCI7fQ==" />
</form>
</div>
</div>
</div>
</div>
<div class="tcb_flag" style="display: none"></div><span
class="tve-leads-two-step-trigger tl-2step-trigger-0"></span><span
class="tve-leads-two-step-trigger tl-2step-trigger-0"></span>
</article>
</div><a class="tve_p_lb_close" href="javascript:void(0)" style="" title="Close">x</a>
</div>
</div>
<script id="kk-star-ratings-js-extra" type="text/javascript">
/* <![CDATA[ */
var kk_star_ratings = { "action": "kk-star-ratings", "endpoint": "https://www.optionspa.com/wp-admin/admin-ajax.php", "nonce": "5a73145632" };
//# sourceURL=kk-star-ratings-js-extra
/* ]]> */
</script>
<script id="kk-star-ratings-js"
src="wp-content/plugins/kk-star-ratings/src/core/public/js/kk-star-ratings.min__qf503e290.js"
type="text/javascript" defer></script>
<script id="wpblog-post-layouts-elements-scripts-js"
src="wp-content/plugins/wp-blog-post-layouts/includes/assets/js/elementor-frontend__q8daf52c7.js"
type="text/javascript" defer></script>
<script id="wpblog-post-layouts-public-script-js"
src="wp-content/plugins/wp-blog-post-layouts/includes/assets/js/frontend__q8daf52c7.js"
type="text/javascript" defer></script>
<script id="tve-dash-frontend-js-extra" type="text/javascript">
/* <![CDATA[ */
var tve_dash_front = { "ajaxurl": "https://www.optionspa.com/wp-admin/admin-ajax.php", "force_ajax_send": "1", "is_crawler": "", "recaptcha": [], "turnstile": [], "post_id": "4198" };
//# sourceURL=tve-dash-frontend-js-extra
/* ]]> */
</script>
<script id="tve-dash-frontend-js"
src="wp-content/plugins/thrive-ultimatum/thrive-dashboard/js/dist/frontend.min__qe79741bf.js"
type="text/javascript" defer></script>
<script id="tve_frontend_menu-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/menu.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_social-share-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/social-share.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="elementor-webpack-runtime-js"
src="wp-content/plugins/elementor/assets/js/webpack.runtime.min__q5be56f11.js" type="text/javascript" defer></script>
<script id="elementor-frontend-modules-js"
src="wp-content/plugins/elementor/assets/js/frontend-modules.min__q5be56f11.js" type="text/javascript" defer></script>
<script id="elementor-frontend-js-before" type="text/javascript">
/* <![CDATA[ */
var elementorFrontendConfig = { "environmentMode": { "edit": false, "wpPreview": false, "isScriptDebug": false }, "i18n": { "shareOnFacebook": "Share on Facebook", "shareOnTwitter": "Share on Twitter", "pinIt": "Pin it", "download": "Download", "downloadImage": "Download image", "fullscreen": "Fullscreen", "zoom": "Zoom", "share": "Share", "playVideo": "Play Video", "previous": "Previous", "next": "Next", "close": "Close", "a11yCarouselPrevSlideMessage": "Previous slide", "a11yCarouselNextSlideMessage": "Next slide", "a11yCarouselFirstSlideMessage": "This is the first slide", "a11yCarouselLastSlideMessage": "This is the last slide", "a11yCarouselPaginationBulletMessage": "Go to slide" }, "is_rtl": false, "breakpoints": { "xs": 0, "sm": 480, "md": 768, "lg": 1025, "xl": 1440, "xxl": 1600 }, "responsive": { "breakpoints": { "mobile": { "label": "Mobile Portrait", "value": 767, "default_value": 767, "direction": "max", "is_enabled": true }, "mobile_extra": { "label": "Mobile Landscape", "value": 880, "default_value": 880, "direction": "max", "is_enabled": false }, "tablet": { "label": "Tablet Portrait", "value": 1024, "default_value": 1024, "direction": "max", "is_enabled": true }, "tablet_extra": { "label": "Tablet Landscape", "value": 1200, "default_value": 1200, "direction": "max", "is_enabled": false }, "laptop": { "label": "Laptop", "value": 1366, "default_value": 1366, "direction": "max", "is_enabled": false }, "widescreen": { "label": "Widescreen", "value": 2400, "default_value": 2400, "direction": "min", "is_enabled": false } }, "hasCustomBreakpoints": false }, "version": "3.35.3", "is_static": false, "experimentalFeatures": { "e_font_icon_svg": true, "additional_custom_breakpoints": true, "container": true, "e_optimized_markup": true, "e_pro_free_trial_popup": true, "nested-elements": true, "home_screen": true, "global_classes_should_enforce_capabilities": true, "e_variables": true, "cloud-library": true, "e_opt_in_v4_page": true, "e_components": true, "e_interactions": true, "e_editor_one": true, "import-export-customization": true }, "urls": { "assets": "https:\/\/www.optionspa.com\/wp-content\/plugins\/elementor\/assets\/", "ajaxurl": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "uploadUrl": "https:\/\/www.optionspa.com\/wp-content\/uploads" }, "nonces": { "floatingButtonsClickTracking": "7448d0d352" }, "swiperClass": "swiper", "settings": { "page": [], "editorPreferences": [] }, "kit": { "active_breakpoints": ["viewport_mobile", "viewport_tablet"], "global_image_lightbox": "yes", "lightbox_enable_counter": "yes", "lightbox_enable_fullscreen": "yes", "lightbox_enable_zoom": "yes", "lightbox_enable_share": "yes", "lightbox_title_src": "title", "lightbox_description_src": "description" }, "post": { "id": 4198, "title": "Quiz%20-%20Options%20Psychiatry", "excerpt": "", "featuredImage": false } };
//# sourceURL=elementor-frontend-js-before
/* ]]> */
</script>
<script id="elementor-frontend-js" src="wp-content/plugins/elementor/assets/js/frontend.min__q5be56f11.js"
type="text/javascript" defer></script>
<script id="tve_frontend_lead-generation-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/lead-generation.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_dropdown-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/dropdown.min__q011b470d.js"
type="text/javascript" defer></script>
<script
type="text/javascript">var tcb_current_post_lists = JSON.parse('[]'); var tcb_post_lists = tcb_post_lists ? [...tcb_post_lists, ...tcb_current_post_lists] : tcb_current_post_lists;</script>
<script id="wp-emoji-settings" type="application/json">
{"baseUrl":"https://s.w.org/images/core/emoji/17.0.2/72x72/","ext":".png","svgUrl":"https://s.w.org/images/core/emoji/17.0.2/svg/","svgExt":".svg","source":{"concatemoji":"wp-includes/js/wp-emoji-release.min__q98f937dc.js"}}
</script>
<script type="module">
/* <![CDATA[ */
/*! This file is auto-generated */
var e = "script#wp-emoji-settings", t = document.querySelector(e); if (!(t instanceof HTMLScriptElement)) throw new Error("Element missing: " + e); const r = JSON.parse(t.text), s = (window._wpemojiSettings = r, "wpEmojiSettingsSupports"), o = ["flag", "emoji"]; function i(e) { try { var t = { supportTests: e, timestamp: (new Date).valueOf() }; sessionStorage.setItem(s, JSON.stringify(t)) } catch (e) { } } function c(e, t, n) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data); e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0); const r = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data); return t.every((e, t) => e === r[t]) } function p(e, t) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); var n = e.getImageData(16, 16, 1, 1); for (let e = 0; e < n.data.length; e++)if (0 !== n.data[e]) return !1; return !0 } function u(e, t, n, r) { switch (t) { case "flag": return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\udde8\ud83c\uddf6", "\ud83c\udde8\u200b\ud83c\uddf6") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f"); case "emoji": return !r(e, "\ud83e\u1fac8") }return !1 } function f(e, t, n, r) { let a; const s = (a = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : document.createElement("canvas")).getContext("2d", { willReadFrequently: !0 }), o = (s.textBaseline = "top", s.font = "600 32px Arial", {}); return e.forEach(e => { o[e] = t(s, e, n, r) }), o } function a(e) { var t = document.createElement("script"); t.src = e, t.defer = !0, document.head.appendChild(t) } r.supports = { everything: !0, everythingExceptFlag: !0 }, new Promise(t => { let n = function () { try { var e = JSON.parse(sessionStorage.getItem(s)); if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests } catch (e) { } return null }(); if (!n) { if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try { var e = "postMessage(" + f.toString() + "(" + [JSON.stringify(o), u.toString(), c.toString(), p.toString()].join(",") + "));", r = new Blob([e], { type: "text/javascript" }); const a = new Worker(URL.createObjecturl(r), { name: "wpTestEmojiSupports" }); return void (a.onmessage = e => { i(n = e.data), a.terminate(), t(n) }) } catch (e) { } i(n = f(o, u, c, p)) } t(n) }).then(e => { for (const n in e) r.supports[n] = e[n], r.supports.everything = r.supports.everything && r.supports[n], "flag" !== n && (r.supports.everythingExceptFlag = r.supports.everythingExceptFlag && r.supports[n]); var t; r.supports.everythingExceptFlag = r.supports.everythingExceptFlag && !r.supports.flag, r.supports.everything || ((t = r.source || {}).concatemoji ? a(t.concatemoji) : t.wpemoji && t.twemoji && (a(t.twemoji), a(t.wpemoji))) });
//# sourceURL=/wp-includes/js/wp-emoji-loader.min.js
/* ]]> */
</script>
<script
type="text/javascript">/*<![CDATA[*/if (!window.TL_Const) { var TL_Const = { "security": "ea42a27cef", "ajax_url": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "forms": [], "action_conversion": "tve_leads_ajax_conversion", "action_impression": "tve_leads_ajax_impression", "ajax_load": 0, "custom_post_data": [], "current_screen": { "screen_type": 3, "screen_id": 4198 }, "ignored_fields": ["email", "_captcha_size", "_captcha_theme", "_captcha_type", "_submit_option", "_use_captcha", "g-recaptcha-response", "__tcb_lg_fc", "__tcb_lg_msg", "_state", "_form_type", "_error_message_option", "_back_url", "_submit_option", "url", "_asset_group", "_asset_option", "mailchimp_optin", "tcb_token", "tve_labels", "tve_mapping", "_api_custom_fields", "_sendParams", "_autofill"] }; } else { window.TL_Front && TL_Front.extendConst && TL_Front.extendConst({ "security": "ea42a27cef", "ajax_url": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "forms": [], "action_conversion": "tve_leads_ajax_conversion", "action_impression": "tve_leads_ajax_impression", "ajax_load": 0, "custom_post_data": [], "current_screen": { "screen_type": 3, "screen_id": 4198 }, "ignored_fields": ["email", "_captcha_size", "_captcha_theme", "_captcha_type", "_submit_option", "_use_captcha", "g-recaptcha-response", "__tcb_lg_fc", "__tcb_lg_msg", "_state", "_form_type", "_error_message_option", "_back_url", "_submit_option", "url", "_asset_group", "_asset_option", "mailchimp_optin", "tcb_token", "tve_labels", "tve_mapping", "_api_custom_fields", "_sendParams", "_autofill"] }) } /*]]> */</script>
<div></div><!-- start Simple Custom CSS and JS -->
<!-- Add HTML code to the header or the footer.

For example, you can use the following code for loading the jQuery library from Google CDN:


or the following one for loading the Bootstrap library from jsDelivr:
<link rel="stylesheet" href="assets-ext/cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

-- End of the comment -->
<script>

function addScrollAnimations() {
const observerOptions = {
threshold: 0.15,
rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
if (entry.isIntersecting) {
entry.target.classList.add('aos-animate');
}
});
}, observerOptions);

// Add animation classes to elements
const animateElements = document.querySelectorAll(`
.opt-section-tms-intro,
.opt-section-conditions,
.opt-section-process,
.opt-section-why-choose,
.opt-section-testimonials,
.opt-section-faq,
.opt-process-card,
.opt-why-card,
.stat-card,
.opt-doctor-profile-wrapper,
.opt-credential-badge,
.opt-testimonial-card,
.opt-faq-item
`);

animateElements.forEach((el, index) => {
// If already has active class, don't hide it
if (el.classList.contains('opt-active')) {
el.classList.add('aos-animate');
return;
}
// el.style.opacity = '0';
// el.style.transform = 'translateY(30px)';
el.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
observer.observe(el);
});
}

// Add animation trigger class
const style = document.createElement('style');
style.textContent = `
.aos-animate {
opacity: 1 !important;
transform: translateY(0) !important;
}
`;
document.head.appendChild(style);

// ============================================
// 2. ENHANCED BUTTON RIPPLE EFFECT
// ============================================
function addRippleEffect() {
const buttons = document.querySelectorAll('.opt-btn, .opt-btn-primary, .opt-btn-submit, .opt-condition-tab');

buttons.forEach(button => {
button.addEventListener('click', function (e) {
const ripple = document.createElement('span');
const rect = this.getBoundingClientRect();
const size = Math.max(rect.width, rect.height);
const x = e.clientX - rect.left - size / 2;
const y = e.clientY - rect.top - size / 2;

ripple.style.width = ripple.style.height = size + 'px';
ripple.style.left = x + 'px';
ripple.style.top = y + 'px';
ripple.classList.add('ripple');

this.appendChild(ripple);

setTimeout(() => ripple.remove(), 600);
});
});
}

// Ripple CSS
const rippleStyle = document.createElement('style');
rippleStyle.textContent = `
.opt-btn, .opt-btn-primary, .opt-btn-submit, .opt-condition-tab {
position: relative;
overflow: hidden;
}
.ripple {
position: absolute;
border-radius: 50%;
background: rgba(255, 255, 255, 0.6);
transform: scale(0);
animation: rippleEffect 0.6s ease-out;
pointer-events: none;
}
@keyframes rippleEffect {
to {
transform: scale(4);
opacity: 0;
}
}
`;
document.head.appendChild(rippleStyle);

// ============================================
// 3. PARALLAX EFFECT FOR HERO SECTION
// ============================================
function addParallaxEffect() {
const hero = document.querySelector('.opt-hero-section');
if (!hero) return;

window.addEventListener('scroll', () => {
const scroll = window.pageYOffset;
hero.style.transform = `translateY(${scroll * 0.5}px)`;
});
}

// ============================================
// 4. COUNTER ANIMATION FOR STATS
// ============================================
function animateCounters() {
const counters = document.querySelectorAll('.opt-stat-number');
const speed = 200;

const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
const target = entry.target;
const text = target.innerText;
const hasPlus = text.includes('+');
const hasPercent = text.includes('%');
const num = parseInt(text.replace(/[^0-9]/g, ''));

let count = 0;
const increment = num / speed;

const updateCount = () => {
count += increment;
if (count < num) {
let displayValue = Math.ceil(count);
if (hasPlus) displayValue += '+';
if (hasPercent) displayValue += '%';
target.innerText = displayValue;
requestAnimationFrame(updateCount);
} else {
target.innerText = text;
target.classList.add('counted');
}
};
updateCount();
}
});
}, { threshold: 0.5 });

counters.forEach(counter => observer.observe(counter));
}

// ============================================
// 5. SMOOTH SCROLL FOR ANCHOR LINKS
// ============================================
function addSmoothScroll() {
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
anchor.addEventListener('click', function (e) {
const href = this.getAttribute('href');
if (href === '#' || href === '') return;

e.preventDefault();
const target = document.querySelector(href);
if (target) {
target.scrollIntoView({
behavior: 'smooth',
block: 'start'
});
}
});
});
}

// ============================================
// 6. FAQ ACCORDION FUNCTIONALITY
// ============================================
function initFAQ() {
// Use event delegation on the document to handle all FAQ clicks
// This avoids issues with DOM readiness or dynamic elements
if (document.body.hasAttribute('data-faq-delegated')) return; // Prevent double delegation

document.body.addEventListener('click', function (e) {
// Check if the clicked element or its parent is a faq-question
const questionBtn = e.target.closest('.opt-faq-question');

if (questionBtn) {
e.preventDefault();

const item = questionBtn.closest('.opt-faq-item');
if (!item) return;

const isActive = item.classList.contains('opt-active');
const accordion = item.closest('.opt-faq-accordion');

// If inside an accordion container, close siblings
if (accordion) {
const siblings = accordion.querySelectorAll('.opt-faq-item');
siblings.forEach(el => {
if (el !== item) {
el.classList.remove('opt-active');
}
});
}

// Toggle current item
if (isActive) {
item.classList.remove('opt-active');
} else {
item.classList.add('opt-active');
}
}
});

document.body.setAttribute('data-faq-delegated', 'true');
console.log('✅ FAQ Event Delegation Initialized');
}

// ============================================
// 7. HEADER SCROLL EFFECT
// ============================================
function initHeaderScroll() {
const header = document.querySelector('.opt-header');
if (!header) return;

window.addEventListener('scroll', () => {
if (window.scrollY > 20) {
header.classList.add('opt-scrolled');
} else {
header.classList.remove('opt-scrolled');
}
});
}

// ============================================
// 8. MOBILE MENU TOGGLE
// ============================================
function initMobileMenu() {
const menuToggle = document.querySelector('.opt-mobile-menu-toggle');
const navMenu = document.querySelector('.opt-nav-menu');
const dropdownToggles = document.querySelectorAll('.opt-dropdown > .opt-nav-link');

console.log('🍔 Mobile Menu Init:', {
menuToggle: menuToggle,
navMenu: navMenu,
dropdowns: dropdownToggles.length
});

if (menuToggle && navMenu) {
// Check if inline script has already attached listeners
// by checking if the elements already have a data attribute
if (!menuToggle.hasAttribute('data-menu-initialized')) {
console.log('✅ Adding menu event listeners from animations.js');
menuToggle.addEventListener('click', (e) => {
console.log('🔥 HAMBURGER CLICKED (from animations.js)!');
navMenu.classList.toggle('opt-active');
menuToggle.classList.toggle('opt-active');
console.log('Menu active:', navMenu.classList.contains('opt-active'));
});
menuToggle.setAttribute('data-menu-initialized', 'true');
} else {
console.log('ℹ️ Menu already initialized by inline script, skipping animations.js listeners');
}
} else {
console.error('❌ Menu elements NOT found!', {
toggle: !!menuToggle,
menu: !!navMenu
});
}

// Mobile dropdown functionality
dropdownToggles.forEach(toggle => {
toggle.addEventListener('click', (e) => {
if (window.innerWidth <= 768) {
e.preventDefault();
const dropdown = toggle.parentElement;
dropdown.classList.toggle('opt-active');
}
});
});
}

// ============================================
// 9. TESTIMONIALS SLIDER
// ============================================
function initTestimonialsSlider() {
const track = document.querySelector('.opt-testimonial-track');
if (!track) return;

const cards = Array.from(track.children);
const nextBtn = document.querySelector('.opt-testimonial-next');
const prevBtn = document.querySelector('.opt-testimonial-prev');
const dotsContainer = document.querySelector('.opt-testimonial-dots');

if (!cards.length) return;

let currentIndex = 0;

// Clear existing dots if any
if (dotsContainer) {
dotsContainer.innerHTML = '';

cards.forEach((_, index) => {
const dot = document.createElement('button');
dot.classList.add('opt-testimonial-dot');
if (index === 0) dot.classList.add('opt-active');
dot.setAttribute('aria-label', `Go to slide ${index + 1}`);
dot.addEventListener('click', () => {
goToSlide(index);
});
dotsContainer.appendChild(dot);
});
}

const dots = dotsContainer ? Array.from(dotsContainer.children) : [];

function goToSlide(index) {
if (index < 0) index = cards.length - 1;
if (index >= cards.length) index = 0;

currentIndex = index;

const offset = index * 100;
track.style.transform = `translateX(-${offset}%)`;

dots.forEach(d => d.classList.remove('opt-active'));
if (dots[currentIndex]) {
dots[currentIndex].classList.add('opt-active');
}
}

if (nextBtn) {
nextBtn.addEventListener('click', () => {
goToSlide(currentIndex + 1);
});
}

if (prevBtn) {
prevBtn.addEventListener('click', () => {
goToSlide(currentIndex - 1);
});
}

// Initialize first slide
goToSlide(0);
}

// ============================================
// INITIALIZE ALL EFFECTS
// ============================================
document.addEventListener('DOMContentLoaded', () => {
addScrollAnimations();
addRippleEffect();
// addParallaxEffect(); // Removed per user request
animateCounters();
addSmoothScroll();
initFAQ();
initMobileMenu();
initHeaderScroll();
initTestimonialsSlider();

console.log('Modern animations and interactions loaded');
});










</script><!-- end Simple Custom CSS and JS -->
<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
/* Default comment here */

</script>
<!-- end Simple Custom CSS and JS -->
<script type="text/javascript">
/* <![CDATA[ */
var TVE_Ult_Data = { "ajaxurl": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "ajax_load_action": "tve_ult_ajax_load", "conversion_events_action": "tve_ult_conversion_event", "shortcode_campaign_ids": [], "matched_display_settings": [], "campaign_ids": [], "post_id": 4198, "is_singular": true, "tu_em": "", "evergreen_redirects": [] };
/* ]]> */
</script>
<script src="wp-content/plugins/thrive-ultimatum/js/dist/no-campaign.min__q04f4ffbd.js"
type="text/javascript" defer></script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrha001wojgqrogzwi01" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>