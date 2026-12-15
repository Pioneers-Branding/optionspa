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
<link href="wp-content/uploads/thrive/tcb-base-css-26-1633582899.css" id="tcb-style-base-thrive_template-26"
media="all" rel="stylesheet" type="text/css" />
<style class="tcb-lightspeed-style" id="tcb-style-template-thrive_template-26"
onload="typeof window.lightspeedOptimizeStylesheet === 'function' &amp;&amp; window.lightspeedOptimizeStylesheet()"
type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .main-container {
padding: 20px 10px !important;
}

.tve-theme-26 #wrapper {
--header-background-width: 100%;
--footer-background-width: 100%;
--bottom-background-width: 100%;
--top-background-width: 100%;
}

:not(#layout) .tve-theme-26 .main-container {
--separator-size: 40px;
}

.tve-theme-26 #content {
padding: 0px !important;
}

.tve-theme-26 .top-section .section-content {
justify-content: center;
display: flex;
flex-direction: column;
text-align: center;
min-height: 320px !important;
padding-left: 20px !important;
padding-right: 20px !important;
}

.tve-theme-26 .top-section .section-background {
background-color: transparent !important;
background-image: linear-gradient(var(--tcb-skin-color-13), var(--tcb-skin-color-13)), url("wp-content/uploads/thrive-theme/images/Blog-List-simple-_02-1-8.jpg") !important;
background-size: auto, cover !important;
background-position: 50% 50%, 50% 50% !important;
background-attachment: scroll, scroll !important;
background-repeat: no-repeat, no-repeat !important;
}

.tve-theme-26 .top-section .section-content p,
.tve-theme-26 .top-section .section-content li,
.tve-theme-26 .top-section .section-content label,
.tve-theme-26 .top-section .section-content .tcb-plain-text {
color: rgb(255, 255, 255);
--tcb-applied-color: rgb(255, 255, 255);
}

:not(#tve) .tve-theme-26 .top-section [data-css="tve-u-16f189c8a2a"] {
--tcb-applied-color: rgb(255, 255, 255);
color: rgb(255, 255, 255) !important;
padding-bottom: 0px !important;
margin-bottom: 0px !important;
font-size: 40px !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f189cbb67"] {
max-width: 20%;
}

.tve-theme-26 .top-section [data-css="tve-u-16f189cbb79"] {
max-width: 60%;
}

.tve-theme-26 .top-section [data-css="tve-u-16f189cbb8a"] {
max-width: 20%;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a12c8d"]>.tcb-flex-col>.tcb-col {
justify-content: center;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a12c8d"] {
padding: 0px !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a1470c"] {
float: none;
min-width: 780px;
margin: 0px auto 8px !important;
}

.tve-theme-26 .top-section .thrv-divider[data-css="tve-u-16f18a16842"] .tve_sep {
border-width: 1px !important;
border-color: rgba(255, 255, 255, 0.75) !important;
}

.tve-theme-26 .top-section .thrv-divider[data-css="tve-u-16f18a198ec"] .tve_sep {
border-width: 1px !important;
border-color: rgba(255, 255, 255, 0.75) !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a29140"] {
padding: 0px !important;
}

:not(#tve) .tve-theme-26 .top-section [data-css="tve-u-16f18a2a395"] {
padding-bottom: 0px !important;
margin-bottom: 0px !important;
line-height: 1.5em !important;
padding-top: 0px !important;
margin-top: 0px !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a35a22"] {
padding: 0px !important;
}

.tve-theme-26 .content-section #main {
margin-top: 0px !important;
margin-bottom: 40px !important;
}

.tve-theme-26 .content-section #main .post-wrapper {
border-bottom: medium none;
padding-bottom: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section #main .post-wrapper:hover {
border-bottom: medium none !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper {
width: calc(50% - 20px);
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89fa"] {
--tve-line-height: 1em;
--tve-font-size: 10px;
margin-top: 0px !important;
margin-bottom: 0px !important;
padding: 0px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89f8"] {
float: left;
z-index: 3;
position: relative;
margin-top: 0px !important;
margin-bottom: 0px !important;
padding: 1px 8px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89fb"] {
font-size: 14px;
width: 14px;
height: 14px;
display: inline-block;
margin: 0px !important;
padding-left: 10px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89f7"]::after {
clear: both;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89fb"]> :first-child {
color: rgb(180, 180, 180);
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89fa"] {
--tcb-applied-color: rgb(153, 153, 153);
font-size: var(--tve-font-size, 10px);
line-height: var(--tve-line-height, 1em);
color: rgb(153, 153, 153) !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7c2edcd"] {
border-left: medium none !important;
}

.tve-theme-26 .content-section .section-content {
--g-regular-weight: 400;
--g-bold-weight: 800;
padding: 10px 10px 20px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6869692"] .tcb-button-link span {
font-weight: var(--tve-font-weight, var(--g-bold-weight, bold));
color: var(--tve-color, var(--tcb-skin-color-4));
--tcb-applied-color: var$(
--tcb-skin-color-4
);
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6869692"] .tcb-button-link {
font-family: var(--tve-font-family, inherit);
font-size: 12px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6869692"] {
--tve-color: var(--tcb-skin-color-4);
--tve-font-weight: var(--g-bold-weight, bold);
--tve-font-family: inherit;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6869692"] .tcb-button-link {
letter-spacing: 2px;
border-color: rgba(0, 0, 0, 0.16) currentcolor;
border-style: solid none;
border-width: 1px medium;
border-image: initial;
border-radius: 0px;
overflow: hidden;
padding: 12px 8px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6869692"]:hover .tcb-button-link span {
color: var(--tve-color, var(--tcb-skin-color-0)) !important;
--tcb-applied-color: var$(
--tcb-skin-color-0) !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce3d3b"] {
padding: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce3d3b"] {
--tcb-applied-color: rgb(153, 153, 153
);
letter-spacing: 4px;
font-size: 12px !important;
text-transform: uppercase !important;
color: rgb(153, 153, 153) !important;
padding-bottom: 0px !important;
margin-bottom: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce5e37"] {
--tcb-applied-color: rgb(153, 153, 153);
letter-spacing: 3px;
font-size: 10px !important;
text-transform: uppercase !important;
color: rgb(153, 153, 153) !important;
padding-bottom: 0px !important;
margin-bottom: 0px !important;
padding-top: 0px !important;
margin-top: 0px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] {
float: left;
z-index: 3;
position: relative;
min-width: 275px;
--tve-font-size: 9px;
padding: 0px !important;
margin: 0px 0px 10px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9c8e"]::after {
clear: both;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cec0d5"] {
margin-left: 0px;
padding: 0px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cec0d5"]>.tcb-flex-col>.tcb-col {
justify-content: center;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cef97c"] {
max-width: 63.3%;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cefa07"] {
max-width: 36.7%;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cfd45b"]::after {
clear: both;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] p,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] li,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] blockquote,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] address,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] .tcb-plain-text,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] label {
font-size: var(--tve-font-size, 9px);
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89f8"]>.tve-cb {
display: block;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cec0d5"]>.tcb-flex-col {
padding-left: 0px;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ecb0fccee"] {
border-right: 1px solid rgb(232, 232, 232) !important;
padding-right: 15px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ecb55f946"] {
padding: 0px !important;
margin-bottom: 0px !important;
margin-top: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6869692"]:hover .tcb-button-link {
border-top: 1px solid var(--tcb-skin-color-1) !important;
border-bottom: 1px solid var(--tcb-skin-color-1) !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f12999493"] {
border-top: medium none;
}

.tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"] .tcb-button-link {
border: medium none;
border-radius: 0px;
overflow: hidden;
}

.tve-theme-26 .content-section [data-css="tve-u-16f180eff10"] .tcb-button-link {
border-radius: 0px;
overflow: hidden;
border: medium none;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f180eff10"]:hover .tcb-button-link {
background-color: transparent !important;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f180eff10"] .tcb-button-link {
font-size: var(--tve-font-size, 11px) !important;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"]:hover .tcb-button-link {
background-color: transparent !important;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"]:hover .tcb-button-link span {
color: var(--tcb-skin-color-0) !important;
--tcb-applied-color: var$(
--tcb-skin-color-0) !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"] {
--tve-font-size: 12px;
margin: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"] .tcb-button-link {
font-size: var(--tve-font-size, 12px) !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f180eff10"] {
--tve-font-size: 12px;
margin: 2px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6869692"]:hover {
--tve-color: var(--tcb-skin-color-0) !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16fa868df06"] {
color: inherit !important;
font-family: inherit !important;
font-size: inherit !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16fa868df06"]:hover {
color: var(--tcb-skin-color-3) !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:nth-child(n+3) {
margin-top: 40px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:not(:nth-child(n+3)) {
margin-top: 0px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:not(:nth-child(2n)) {
margin-right: 40px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:nth-child(2n) {
margin-right: 0px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/thrive-theme/images/Post-4_featured__qdc2828f3.jpg") !important;
background-size: cover !important;
background-position: 50% 50% !important;
background-attachment: scroll !important;
background-repeat: no-repeat !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-170aae42b46"] {
padding: 0px !important;
margin: 0px !important;
z-index: 4 !important;
}

.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-170aae452a1"] {
min-height: 220px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-171309d2be7"] {
font-size: 24px !important;
padding-bottom: 15px !important;
margin-bottom: 0px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-171309e5dfc"] {
left: 0px;
bottom: 0px;
margin-top: 0px !important;
margin-bottom: 0px !important;
padding: 8px !important;
position: absolute !important;
z-index: 12 !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-171309e9d70"] {
padding: 0px !important;
margin: 0px 0px 15px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-171309ef3fb"] {
background-color: var(--tcb-skin-color-4) !important;
}

:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] p,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] li,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] blockquote,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] address,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] .tcb-plain-text,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] label,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] h1,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] h2,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] h3,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] h4,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] h5,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] h6 {
color: var(--tve-color, rgb(255, 255, 255)
);
--tcb-applied-color: rgb(255, 255, 255);
text-transform: var(--tve-text-transform, uppercase);
}

.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] {
--tve-color: rgb(255, 255, 255);
--tve-font-size: 10px;
--tve-text-transform: uppercase;
--tve-line-height: 1em;
min-height: 1px;
--tve-letter-spacing: 1px;
}

:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] p,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] li,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] blockquote,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] address,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] .tcb-plain-text,
:not(#tve) .tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] label {
font-size: var(--tve-font-size, 10px);
line-height: var(--tve-line-height, 1em);
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-171309f24be"] {
padding-bottom: 0px !important;
margin-bottom: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-171309f6482"] {
color: inherit !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-171309fe664"] {
padding: 0px !important;
}

.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] p,
.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] li,
.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] blockquote,
.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] address,
.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] .tcb-plain-text,
.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-171309f04cb"] label {
letter-spacing: var(--tve-letter-spacing, 1px);
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-171309f6482"]:hover {
color: rgba(255, 255, 255, 0.75) !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-171309e5dfc"]>.tve-cb {
display: block;
}

.tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] {
--tve-font-size: 16px;
margin-top: 0px !important;
margin-bottom: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] p,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] a,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] ul,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] ul>li,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] ol,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] ol>li,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] h1,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] h2,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] h3,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] h4,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] h5,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] h6,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] blockquote>p,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-1713acf18fa"] pre {
font-size: var(--tve-font-size, 16px);
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f12999493"].tcb-pagination .tcb-pagination-current {
font-size: var(--tve-font-size, 12px) !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f12999493"].tcb-pagination .tcb-pagination-current {
--tve-font-size: 12px;
border: medium none;
background-color: var(--tcb-skin-color-0) !important;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f12999493"].tcb-pagination .tcb-pagination-link {
font-size: var(--tve-font-size, 12px) !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f12999493"].tcb-pagination .tcb-pagination-link {
--tve-font-size: 12px;
border: medium none;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f12999493"].tcb-pagination .tcb-pagination-link:hover {
background-color: transparent !important;
--tve-color: rgb(12, 17, 21) !important;
}

:not(#tve) .tve-theme-26 .content-section :not(#tve) [data-css="tve-u-16f12999493"].tcb-pagination .tcb-pagination-link:hover {
color: var(--tve-color, rgb(12, 17, 21)) !important;
--tcb-applied-color: rgb(12, 17, 21) !important;
}

:not(#tve) .tve-theme-26 .content-section :not(#tve) [data-css="tve-u-16f180ef6c8"]:hover .tcb-button-link span {
color: var(--tve-color, var(--tcb-skin-color-0)) !important;
--tcb-applied-color: var$(
--tcb-skin-color-0) !important;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"]:hover {
--tve-color: var(--tcb-skin-color-0) !important;
}

.tve-theme-26 .bottom-section .section-background {
background-image: none !important;
background-color: rgb(247, 247, 247) !important;
}

.tve-theme-26 .bottom-section .section-content {
justify-content: center;
display: flex;
flex-direction: column;
min-height: 1px !important;
padding: 40px 20px 70px !important;
}

.tve-theme-26 .bottom-section [data-css="tve-u-16eccd9c6d3"] {
padding: 0px !important;
margin-bottom: 20px !important;
}

:not(#tve) .tve-theme-26 .bottom-section [data-css="tve-u-17077fe1f03"] {
padding-bottom: 0px !important;
margin-bottom: 0px !important;
}

:not(#tve) .tve-theme-26 .bottom-section [data-css="tve-u-174678db7ee"] {
letter-spacing: 1px;
font-size: 12px !important;
color: rgb(204, 204, 204) !important;
--tcb-applied-color: rgb(204, 204, 204) !important;
--tve-applied-color: rgb(204, 204, 204) !important;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7ee"] {
line-height: 1.2em !important;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7e8"] {
margin-top: 0px !important;
margin-bottom: 0px !important;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7ea"] {
max-width: 34.4%;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7ed"] {
max-width: 65.6%;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7e9"]>.tcb-flex-col {
padding-left: 30px;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7e9"] {
margin-left: -30px;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7ef"]::after {
clear: both;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db8d9"] {
--tcb-local-color-bec10: var(--tcb-local-color-c84a5
);
--form-color: --tcb-skin-color-4;
float: none;
--tcb-local-color-c84a5: var(--tcb-skin-color-4);
margin-left: auto !important;
margin-right: auto !important;
max-width: 1080px !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) textarea {
border-top: none;
border-right: none;
border-bottom: 1px solid rgba(0, 0, 0, 0.08);
border-left: none;
border-image: initial;
--tve-applied-border: none;
border-radius: 0px;
overflow: hidden;
background-image: none !important;
--tve-applied-background-image: none !important;
background-color: rgb(255, 255, 255) !important;
--tve-applied-background-color: rgb(255, 255, 255) !important;
padding: 12px !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) textarea,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) ::placeholder {
font-weight: var(--tve-font-weight, var(--g-regular-weight, normal));
font-family: var(--tve-font-family, Arial, Helvetica, sans-serif);
font-size: var(--tve-font-size, 14px);
line-height: var(--tve-line-height, 1.8em);
--tcb-applied-color: rgba(0, 0, 0, 0.5);
color: var(--tve-color, rgba(0, 0, 0, 0.5)) !important;
--tve-applied-color: var$(
--tve-color,
rgba(0, 0, 0, 0.5)) !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) {
--tve-font-weight: var(--g-regular-weight, normal
);
--tve-font-family: Arial, Helvetica, sans-serif;
--tve-font-size: 14px;
--tve-line-height: 1.8em;
--tve-color: rgba(0, 0, 0, 0.5);
--tve-applied---tve-color: rgba(0, 0, 0, 0.5);
margin-top: 0px !important;
margin-bottom: 14px !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) input,
.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) textarea {
padding: 2px 0px !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in textarea {
border-top: none;
border-right: none;
border-bottom: 1px solid rgba(0, 0, 0, 0.08);
border-left: none;
border-image: initial;
--tve-applied-border: none;
border-radius: 0px;
overflow: hidden;
background-image: none !important;
--tve-applied-background-image: none !important;
background-color: rgb(255, 255, 255) !important;
--tve-applied-background-color: rgb(255, 255, 255) !important;
padding: 12px !important;
margin-top: 0px !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in textarea,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in ::placeholder {
font-weight: var(--tve-font-weight, var(--g-regular-weight, normal));
font-family: var(--tve-font-family, Arial, Helvetica, sans-serif);
font-size: var(--tve-font-size, 14px);
line-height: var(--tve-line-height, 1.8em);
color: var(--tve-color, rgba(0, 0, 0, 0.7));
--tve-applied-color: var$(
--tve-color,
rgba(0, 0, 0, 0.7)
);
--tcb-applied-color: rgba(0, 0, 0, 0.7);
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in {
--tve-font-weight: var(--g-regular-weight, normal);
--tve-font-family: Arial, Helvetica, sans-serif;
--tve-font-size: 14px;
--tve-line-height: 1.8em;
--tve-color: rgba(0, 0, 0, 0.7);
--tve-applied---tve-color: rgba(0, 0, 0, 0.7);
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in input,
.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in textarea {
padding: 12px 0px !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover textarea,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover ::placeholder {
color: var(--tve-color, rgba(0, 0, 0, 0.9)) !important;
--tve-applied-color: var$(
--tve-color,
rgba(0, 0, 0, 0.9)) !important;
--tcb-applied-color: rgba(0, 0, 0, 0.9) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover {
--tve-color: rgba(0, 0, 0, 0.9) !important;
--tve-applied---tve-color: rgba(0, 0, 0, 0.9) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover textarea {
border-bottom: 1px solid var(--tcb-local-color-c84a5) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover textarea {
border: 1px solid var(--tcb-local-color-c84a5) !important;
--tve-applied-border: 1px solid var$(
--tcb-local-color-c84a5) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover textarea,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover ::placeholder {
color: var(--tve-color, rgba(0, 0, 0, 0.9)) !important;
--tve-applied-color: var$(
--tve-color,
rgba(0, 0, 0, 0.9)) !important;
--tcb-applied-color: rgba(0, 0, 0, 0.9) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover {
--tve-color: rgba(0, 0, 0, 0.9) !important;
--tve-applied---tve-color: rgba(0, 0, 0, 0.9) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text {
letter-spacing: 1px;
font-size: 14px !important;
color: var(--tcb-skin-color-16) !important;
--tcb-applied-color: var$(
--tcb-skin-color-16) !important;
--tve-applied-color: var$(
--tcb-skin-color-16) !important;
font-family: inherit !important;
font-weight: var(--g-regular-weight, normal) !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) {
margin-top: 0px !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text {
line-height: 1.2em !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in {
margin-bottom: 0px !important;
margin-top: 8px !important;
}

:not(#tve) .tve-theme-26 .bottom-section :not(#tve) #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover input,
:not(#tve) .tve-theme-26 .bottom-section :not(#tve) #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in:hover textarea {
border-top: none !important;
border-right: none !important;
border-left: none !important;
border-bottom: 1px solid rgba(12, 17, 21, 0.5) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) {
margin-top: 8px !important;
margin-bottom: 14px !important;
}

:not(#tve) .tve-theme-26 .bottom-section :not(#tve) #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover input,
:not(#tve) .tve-theme-26 .bottom-section :not(#tve) #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover textarea {
border-bottom: 1px solid rgba(12, 17, 21, 0.5) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve-form-button .tcb-button-link span {
font-weight: var(--tve-font-weight, var(--g-regular-weight, normal)
);
color: var(--tve-color, rgb(255, 255, 255));
--tcb-applied-color: rgb(255, 255, 255);
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve-form-button {
--tve-font-weight: var(--g-regular-weight, normal);
--tve-letter-spacing: 2px;
--tcb-local-color-2818e: rgb(19, 114, 211);
--tve-color: rgb(255, 255, 255);
--tcb-local-color-34f05: var(--tcb-local-color-bec10);
float: right;
z-index: 3;
position: relative;
--tve-font-size: 12px;
margin-top: 0px !important;
margin-bottom: 0px !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve-form-button .tcb-button-link {
letter-spacing: var(--tve-letter-spacing, 2px);
padding: 18px !important;
background-color: var(--tcb-local-color-34f05) !important;
background-image: none !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve-form-button:hover .tcb-button-link {
background-image: linear-gradient(rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.08)) !important;
background-size: auto !important;
background-position: 50% 50% !important;
background-attachment: scroll !important;
background-repeat: no-repeat !important;
background-color: var(--tcb-local-color-34f05) !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve-form-button .tcb-button-link {
font-size: var(--tve-font-size, 12px) !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve-form-button .thrv_icon {
--tcb-local-color-icon: rgb(255, 255, 255);
--tcb-local-color-var: rgb(255, 255, 255);
--tve-icon-size: 12px;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper {
width: calc((100% - 0px) / 1);
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:not(:nth-child(3n)) {
margin-right: 35px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list .post-wrapper {
border-bottom: 1px solid rgba(0, 0, 0, 0);
padding-bottom: 20px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list [data-css="tve-u-16eb7cc1df1"] {
--g-bold-weight: 600;
--g-regular-weight: 400;
--tve-color: var(--tcb-skin-color-4);
--tve-font-size: 16px;
margin-bottom: 0px !important;
margin-top: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/thrive-theme/images/Featured_img_1_03-6-4__q4fd8cb9a.jpg") !important;
background-size: cover !important;
background-position: 50% 50% !important;
background-attachment: scroll !important;
background-repeat: no-repeat !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list [data-css="tve-u-16eb7cc1dee"] {
margin-top: 0px !important;
margin-bottom: 8px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list .thrv-content-box [data-css="tve-u-16eb7cc1df0"] {
min-height: 125px;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:not(:nth-child(n+4)) {
margin-top: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
filter: grayscale(0) blur(0px) !important;
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/thrive-theme/images/Post-06-_featured-4__q426db351.webp") !important;
background-size: auto, cover !important;
background-position: 50% 50%, 50% 50% !important;
background-attachment: scroll, scroll !important;
background-repeat: no-repeat, no-repeat !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list .tcb-post-title[data-css="tve-u-16eb7cc1df1"]:hover a,
:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list .tcb-post-title[data-css="tve-u-16eb7cc1df1"]:hover {
text-decoration: none !important;
color: var(--tve-color, var(--tcb-skin-color-3)) !important;
--tcb-applied-color: var$(
--tcb-skin-color-3) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list .tcb-post-title[data-css="tve-u-16eb7cc1df1"] a,
.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list .tcb-post-title[data-css="tve-u-16eb7cc1df1"] {
font-weight: var(--g-bold-weight, bold
);
--tcb-applied-color: var$(
--tcb-skin-color-4
);
color: var(--tve-color, var(--tcb-skin-color-4));
font-size: var(--tve-font-size, 16px);
font-family: Literata !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:nth-child(n+2) {
margin-top: 20px !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:not(:nth-child(n+2)) {
margin-top: 0px !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:nth-child(n) {
margin-right: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"] {
margin-top: 0px !important;
margin-bottom: 30px !important;
}

.tve-theme-26 .sidebar-section .section-content p,
.tve-theme-26 .sidebar-section .section-content li,
.tve-theme-26 .sidebar-section .section-content label,
.tve-theme-26 .sidebar-section .section-content .tcb-plain-text {
font-weight: 600 !important;
}

.tve-theme-26 .sidebar-section .section-content p,
.tve-theme-26 .sidebar-section .section-content li,
.tve-theme-26 .sidebar-section .section-content label,
.tve-theme-26 .sidebar-section .section-content .tcb-plain-text,
.tve-theme-26 .sidebar-section .section-content h1,
.tve-theme-26 .sidebar-section .section-content h2,
.tve-theme-26 .sidebar-section .section-content h3,
.tve-theme-26 .sidebar-section .section-content h4,
.tve-theme-26 .sidebar-section .section-content h5,
.tve-theme-26 .sidebar-section .section-content h6 {
font-family: Muli;
}

.tve-theme-26 .sidebar-section .section-content {
--g-regular-weight: 400;
--g-bold-weight: 600;
padding: 20px 10px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list [data-css="tve-u-16eb7cc1df1"]:hover {
--tve-color: var(--tcb-skin-color-3) !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17058d2f3b8"] {
letter-spacing: 4px;
padding-top: 20px !important;
margin-top: 0px !important;
padding-bottom: 20px !important;
margin-bottom: 0px !important;
font-size: 11px !important;
text-transform: uppercase !important;
color: var(--tcb-skin-color-4) !important;
--tcb-applied-color: var$(
--tcb-skin-color-4) !important;
font-weight: var(--g-bold-weight, bold) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17058d3d5d0"] {
padding: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788d0"] {
padding: 20px !important;
margin-top: 0px !important;
margin-bottom: 20px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788d2"] {
border-radius: 4px;
overflow: hidden;
border: 2px solid var(--tcb-skin-color-9) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788d5"] {
font-size: 20px;
color: rgb(213, 239, 238
);
width: 20px;
height: 20px;
float: left;
z-index: 3;
position: relative;
margin-top: 0px !important;
margin-bottom: 0px !important;
padding-right: 10px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788d7"] {
background-image: none !important;
padding-right: 0px !important;
padding-left: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788db"]::after {
clear: both;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788dd"] {
font-size: 20px;
color: rgb(213, 239, 238);
width: 20px;
height: 20px;
position: relative;
float: right;
z-index: 3;
margin: -23px 0px 20px !important;
padding-right: 0px !important;
padding-left: 10px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788e4"] {
float: none;
width: 60px;
border: 3px solid var(--tcb-skin-color-8);
border-radius: 100px;
overflow: hidden;
margin: 0px !important;
padding-right: 0px !important;
padding-left: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f9a252"] {
margin-top: 0px;
margin-left: 0px;
max-width: none !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17062f788d5"]> :first-child {
color: var(--tcb-skin-color-9);
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17062f788dd"]> :first-child {
color: var(--tcb-skin-color-9);
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17062fb0474"] {
font-weight: var(--g-regular-weight, normal) !important;
font-size: 16px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-1706305d453"] {
padding-bottom: 0px !important;
margin-bottom: 0px !important;
padding-top: 0px !important;
margin-top: 0px !important;
font-weight: var(--g-regular-weight, normal) !important;
font-size: 16px !important;
line-height: 1.5em !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17063071f04"] {
background-image: none !important;
padding-right: 0px !important;
padding-left: 0px !important;
margin-bottom: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-170630a79b4"] {
max-width: 800px;
padding: 0px !important;
margin: 0px 0px 10px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-170630a79ba"] p {
margin: 0px !important;
padding: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-170630ca2ed"] .tve_social_items {
font-size: 12px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-170630ca2ed"] {
margin-top: 0px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-170630cdf94"] {
padding-bottom: 0px !important;
margin-bottom: 0px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-1706340a5bd"] {
letter-spacing: 4px;
padding-top: 0px !important;
margin-top: 0px !important;
padding-bottom: 20px !important;
margin-bottom: 0px !important;
font-size: 11px !important;
text-transform: uppercase !important;
color: var(--tcb-skin-color-4) !important;
--tcb-applied-color: var$(
--tcb-skin-color-4) !important;
font-weight: var(--g-bold-weight, bold) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a76bea"] {
padding: 20px !important;
margin-top: 0px !important;
margin-bottom: 20px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17066a86ef3"] {
--g-regular-weight: 400;
--g-bold-weight: 700;
color: var(--tcb-skin-color-0) !important;
--tcb-applied-color: var$(
--tcb-skin-color-0) !important;
font-size: 15px !important;
font-family: Muli !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a8a22e"] {
margin-top: 0px;
margin-left: 0px;
max-width: none !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a923e3"] {
float: none;
width: 60px;
border: 3px solid var(--tcb-skin-color-8
);
border-radius: 100px;
overflow: hidden;
margin: 0px !important;
padding-right: 0px !important;
padding-left: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a9a7a8"]>.tcb-flex-col {
padding-left: 0px;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a9a7a8"] {
margin-left: 0px;
padding: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a9a7a8"]>.tcb-flex-col>.tcb-col {
justify-content: center;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a9e999"] {
margin: 0px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17066aa810e"] {
--g-regular-weight: 400;
--g-bold-weight: 700;
color: var(--tcb-skin-color-0) !important;
--tcb-applied-color: var$(
--tcb-skin-color-0) !important;
font-size: 15px !important;
font-family: Muli !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17066aa810e"] strong {
font-weight: 700 !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17066a86ef3"] strong {
font-weight: 700 !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066bee2f8"] {
box-shadow: none;
border: none !important;
background-color: var(--tcb-skin-color-9) !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17066e04697"] {
padding-bottom: 0px !important;
margin-bottom: 0px !important;
padding-top: 0px !important;
margin-top: 0px !important;
font-size: 16px !important;
font-weight: var(--g-regular-weight, normal) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066e1675e"] {
padding: 0px !important;
margin-bottom: 40px !important;
margin-top: 0px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-17066e47ce2"] {
padding-top: 0px !important;
margin-top: 0px !important;
padding-bottom: 0px !important;
margin-bottom: 0px !important;
font-size: 16px !important;
color: var(--tcb-skin-color-0) !important;
--tcb-applied-color: var$(
--tcb-skin-color-0) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066e68948"] {
border-radius: 4px;
overflow: hidden;
border: 2px solid var(--tcb-skin-color-9) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066e7f3be"] {
margin-bottom: 10px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-1746e0d03cb"] .tcb-button-link {
border-radius: 5px;
overflow: hidden;
letter-spacing: var(--tve-letter-spacing, 2px
);
background-color: var(--tcb-local-color-3e1f8) !important;
padding: 18px !important;
background-image: none !important;
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-1746e0d03cb"] .tcb-button-link {
line-height: 1.2em;
font-size: var(--tve-font-size, 16px) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-1746e0d03cb"] {
--tve-font-size: 16px;
--tve-font-weight: var(--g-regular-weight, normal);
--tve-letter-spacing: 2px;
--tcb-local-color-62516: rgb(19, 114, 211);
--tve-color: rgb(255, 255, 255);
--tcb-local-color-3e1f8: rgb(19, 114, 211);
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-1746e0d03cb"] .tcb-button-link span {
font-weight: var(--tve-font-weight, var(--g-regular-weight, normal));
color: var(--tve-color, rgb(255, 255, 255));
--tcb-applied-color: rgb(255, 255, 255);
}

:not(#tve) .tve-theme-26 .sidebar-section [data-css="tve-u-1746e0d03cb"]:hover .tcb-button-link {
background-image: linear-gradient(rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.08)) !important;
background-size: auto !important;
background-position: 50% 50% !important;
background-attachment: scroll !important;
background-repeat: no-repeat !important;
background-color: var(--tcb-local-color-3e1f8) !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-1746e0d050b"] {
float: none;
--tcb-local-color-bcd13: var(--tcb-local-color-5e279);
--form-color: --tcb-skin-color-0;
--tcb-local-color-5e279: var(--tcb-skin-color-0);
margin-left: auto !important;
margin-right: auto !important;
}

.tve-theme-26 .sidebar-section #lg-keu161ah .tve-form-button.tve-color-set {
--tcb-local-color-3e1f8: var(--tcb-local-color-5e279);
}

.tve-theme-26 .sidebar-section #lg-keu161ah .tve-form-button {
--tve-text-transform: uppercase;
--tve-font-size: 12px;
min-width: 100% !important;
margin-bottom: 0px !important;
margin-top: 10px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item) input,
:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item) textarea {
border: 1px solid rgba(0, 0, 0, 0.07);
--tve-applied-border: 1px solid rgba(0, 0, 0, 0.07);
border-radius: 0px;
overflow: hidden;
padding: 12px !important;
background-color: rgb(255, 255, 255) !important;
--tve-applied-background-color: rgb(255, 255, 255) !important;
}

:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item) input,
:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item) textarea,
:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item) ::placeholder {
font-weight: var(--tve-font-weight, var(--g-regular-weight, normal));
font-family: var(--tve-font-family, Arial, Helvetica, sans-serif);
font-size: var(--tve-font-size, 14px);
--tcb-applied-color: rgba(0, 0, 0, 0.7);
color: var(--tve-color, rgba(0, 0, 0, 0.7)) !important;
--tve-applied-color: var$(
--tve-color,
rgba(0, 0, 0, 0.7)) !important;
}

.tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item) {
--tve-font-weight: var(--g-regular-weight, normal
);
--tve-font-family: Arial, Helvetica, sans-serif;
--tve-font-size: 14px;
--tve-color: rgba(0, 0, 0, 0.7);
--tve-applied---tve-color: rgba(0, 0, 0, 0.7);
}

:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item) {
margin-bottom: 10px !important;
margin-top: 10px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover input,
:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover textarea,
:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover ::placeholder {
color: var(--tve-color, rgb(0, 0, 0)) !important;
--tve-applied-color: var$(
--tve-color,
rgb(0, 0, 0)) !important;
--tcb-applied-color: rgb(0, 0, 0) !important;
}

:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve_lg_regular_input:not(.tcb-excluded-from-group-item):hover {
--tve-color: rgb(0, 0, 0) !important;
--tve-applied---tve-color: rgb(0, 0, 0) !important;
}

.tve-theme-26 .sidebar-section #lg-keu161ah .tve-form-button .tcb-button-link {
border-radius: 0px;
overflow: hidden;
padding: 14px !important;
}

:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve-form-button .tcb-button-link span {
text-transform: var(--tve-text-transform, uppercase
);
}

:not(#tve) .tve-theme-26 .sidebar-section #lg-keu161ah .tve-form-button .tcb-button-link {
font-size: var(--tve-font-size, 12px) !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-17859bf38be"] {
font-family: inherit !important;
}
}

@media (max-width: 1023px) {
.tve-theme-26 .main-container {
padding-left: 20px !important;
padding-right: 20px !important;
}

:not(#layout) .tve-theme-26 .main-container {
flex-wrap: wrap;
}

:not(#layout) .tve-theme-26 .main-container div.main-columns-separator {
width: 100%;
}

.tve-theme-26 #content {
padding-left: 0px !important;
padding-right: 0px !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a1470c"] {
min-width: 100%;
}

.tve-theme-26 .top-section .section-content {
padding-left: 40px !important;
padding-right: 40px !important;
min-height: 260px !important;
}

.tve-theme-26 .top-section .thrv-divider[data-css="tve-u-16f18a198ec"] .tve_sep {
border-width: 1px !important;
border-color: rgba(255, 255, 255, 0.75) !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a12c8d"] {
flex-wrap: nowrap !important;
}

:not(#tve) .tve-theme-26 .top-section [data-css="tve-u-16f189c8a2a"] {
font-size: 36px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper {
width: calc(50% - 20px);
}

.tve-theme-26 .content-section .section-content {
padding: 20px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:nth-child(n+3) {
margin-top: 40px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:not(:nth-child(n+3)) {
margin-top: 0px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:not(:nth-child(2n)) {
margin-right: 40px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:nth-child(2n) {
margin-right: 0px !important;
}

.tve-theme-26 .content-section #main .post-wrapper {
padding-right: 0px !important;
}

.tve-theme-26 .bottom-section .section-content {
padding: 40px !important;
}

.tve-theme-26 .bottom-section [data-css="tve-u-16eccd9c6d3"] {
margin-bottom: 30px !important;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7ea"] {
max-width: 40.2%;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db7ed"] {
max-width: 59.8%;
}

.tve-theme-26 .bottom-section [data-css="tve-u-174678db8d9"] {
max-width: 100% !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper {
width: calc((100% - 35px) / 2);
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:not(:nth-child(2n)) {
margin-right: 35px !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:not(:nth-child(n+3)) {
margin-top: 0px !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:nth-child(2n) {
margin-right: 0px !important;
}

.tve-theme-26 .sidebar-section .section-content {
padding: 20px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788d0"] {
margin-bottom: 35px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17062f788e8"] {
margin-left: 0px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-17066a76bea"] {
margin-bottom: 35px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-1746e0d03cb"] .tcb-button-link {
padding: 16px !important;
}
}

@media (max-width: 767px) {
.tve-theme-26 .main-container {
padding: 10px !important;
}

.tve-theme-26 #content {
padding-left: 0px !important;
padding-right: 0px !important;
}

.tve-theme-26 .top-section .thrv-divider[data-css="tve-u-16f18a198ec"] .tve_sep {
border-width: 1px !important;
border-color: rgba(255, 255, 255, 0.75) !important;
}

.tve-theme-26 .top-section .section-content {
min-height: 260px !important;
padding-left: 20px !important;
padding-right: 20px !important;
}

.tve-theme-26 .top-section .thrv-divider[data-css="tve-u-16f18a16842"] .tve_sep {
border-width: 1px !important;
border-color: rgba(255, 255, 255, 0.75) !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a198ec"] {
padding-top: 10px !important;
padding-bottom: 10px !important;
}

.tve-theme-26 .top-section [data-css="tve-u-16f18a16842"] {
padding-top: 10px !important;
padding-bottom: 10px !important;
}

:not(#tve) .tve-theme-26 .top-section [data-css="tve-u-16f189c8a2a"] {
font-size: 30px !important;
}

:not(#tve) .tve-theme-26 .top-section [data-css="tve-u-16f18a2a395"] {
line-height: 1.4em !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:not(:nth-child(n+2)) {
margin-top: 0px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:nth-child(n) {
margin-right: 0px !important;
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper {
width: calc(100% + 0px);
}

.tve-theme-26 .content-section #main .post-wrapper.thrv_wrapper:nth-child(n+2) {
margin-top: 30px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89fb"] {
font-size: 15px;
width: 15px;
height: 15px;
}

.tve-theme-26 .content-section .section-content {
padding: 20px 10px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cec0d5"] {
flex-wrap: nowrap !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16eb7bd89f8"] {
float: right;
z-index: 3;
position: relative;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6cfd45b"]::after {
clear: both;
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ecb55f946"] {
margin-bottom: 0px !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"] .tcb-button-link {
padding-left: 4px !important;
padding-right: 4px !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f180eff10"] .tcb-button-link {
padding-left: 6px !important;
padding-right: 6px !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f12999493"] {
justify-content: flex-start !important;
padding-top: 2px !important;
padding-bottom: 2px !important;
}

:not(#tve) .tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"] .tcb-button-link {
font-size: var(--tve-font-size, 13px) !important;
}

.tve-theme-26 .content-section [data-css="tve-u-16f180ef6c8"] {
--tve-font-size: 13px;
}

.tve-theme-26 .content-section #main {
margin-bottom: 0px !important;
}

:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] p,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] li,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] blockquote,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] address,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] .tcb-plain-text,
:not(#tve) .tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] label {
font-size: var(--tve-font-size, 10px);
}

.tve-theme-26 .content-section #main [data-css="tve-u-16ec6ce9bf9"] {
--tve-font-size: 10px;
min-width: 100%;
float: none;
margin-bottom: 8px !important;
}

.tve-theme-26 .content-section #main [data-css="tve-u-171309e5dfc"] {
padding: 8px !important;
}

.tve-theme-26 .content-section #main .post-wrapper {
padding-bottom: 0px !important;
}

.tve-theme-26 .content-section #main .thrv-content-box [data-css="tve-u-170aae452a1"] {
min-height: 200px !important;
}

.tve-theme-26 .bottom-section [data-css="tve-u-16eccd9c6d3"] {
max-width: 181px;
margin-left: auto !important;
margin-right: auto !important;
margin-bottom: 20px !important;
}

.tve-theme-26 .bottom-section .section-content {
padding: 20px 20px 60px !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) {
margin-bottom: 14px !important;
margin-top: 0px !important;
}

:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in input,
:not(#tve) .tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input#lg-kcowu6in textarea {
margin-top: 6px !important;
margin-bottom: 6px !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) input,
.tve-theme-26 .bottom-section #lg-kes89ntk .tve_lg_regular_input:not(.tcb-excluded-from-group-item) textarea {
padding-top: 0px !important;
}

.tve-theme-26 .bottom-section #lg-kes89ntk .tve-form-button {
float: none;
min-width: 100% !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper {
width: calc((100% - 0px) / 1);
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:nth-child(n+2) {
margin-top: 20px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list .post-wrapper {
min-width: 100%;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:not(:nth-child(n+2)) {
margin-top: 0px !important;
}

.tve-theme-26 .sidebar-section .tcb-post-list[data-css="tve-u-16eb7cc1dec"] .post-wrapper.thrv_wrapper:nth-child(n) {
margin-right: 0px !important;
}

.tve-theme-26 .sidebar-section .section-content {
padding: 20px 10px !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"] {
margin-bottom: 20px !important;
}
}
</style>
<!-- Google Tag Manager for WordPress by gtm4wp.com -->
<script data-cfasync="false" data-pagespeed-no-defer="">
var gtm4wp_datalayer_name = "dataLayer";
var dataLayer = dataLayer || [];
</script>
<!-- End Google Tag Manager for WordPress by gtm4wp.com -->
<!-- Search Engine Optimization by Rank Math - https://rankmath.com/ -->
<title>Blog - Options Psychiatry</title>
<meta
content="Uncategorized March 10, 20260CommentsBy:Cyntrell Crawford Elementor #4988 Read more TMS Therapy January 31, 20260CommentsBy:Cyntrell CrawfordTMS Therapy in"
name="description" />
<meta content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large" name="robots" />
<link href="https://www.optionspa.com/blog" rel="canonical" />
<meta content="en_US" property="og:locale" />
<meta content="website" property="og:type" />
<meta content="Blog - Options Psychiatry" property="og:title" />
<meta
content="Uncategorized March 10, 20260CommentsBy:Cyntrell Crawford Elementor #4988 Read more TMS Therapy January 31, 20260CommentsBy:Cyntrell CrawfordTMS Therapy in"
property="og:description" />
<meta content="https://www.optionspa.com/blog" property="og:url"/>
<meta content="Options Psychiatry" property="og:site_name" />
<meta content="wp-content/uploads/2025/05/Your-Mind-Matters-Most-Expert-TMS-Care-in-Reading.jpg"
property="og:image" />
<meta content="wp-content/uploads/2025/05/Your-Mind-Matters-Most-Expert-TMS-Care-in-Reading.jpg"
property="og:image:secure_url" />
<meta content="1920" property="og:image:width" />
<meta content="1000" property="og:image:height" />
<meta content="image/jpeg" property="og:image:type" />
<meta content="summary_large_image" name="twitter:card" />
<meta content="Blog - Options Psychiatry" name="twitter:title" />
<meta
content="Uncategorized March 10, 20260CommentsBy:Cyntrell Crawford Elementor #4988 Read more TMS Therapy January 31, 20260CommentsBy:Cyntrell CrawfordTMS Therapy in"
name="twitter:description" />
<meta content="wp-content/uploads/2025/05/Your-Mind-Matters-Most-Expert-TMS-Care-in-Reading.jpg"
name="twitter:image" />
<!-- /Rank Math WordPress SEO plugin -->
<link href="//fonts.googleapis.com" rel="dns-prefetch" />


<style id="wp-img-auto-sizes-contain-inline-css" type="text/css">
img:is([sizes=auto i], [sizes^="auto," i]) {
contain-intrinsic-size: 3000px 1500px
}

/*# sourceURL=wp-img-auto-sizes-contain-inline-css */
</style>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_6c8df40a.css" rel="stylesheet" type="text/css"/>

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
var tve_frontend_options = { "ajaxurl": "https://www.optionspa.com/wp-admin/admin-ajax.php", "is_editor_page": "", "page_events": [], "is_single": "0", "social_fb_app_id": "", "dash_url": "https://www.optionspa.com/wp-content/plugins/thrive-ultimatum/thrive-dashboard", "queried_object": { "ID": 4995, "post_author": "4" }, "query_vars": { "page": "", "pagename": "blog", "certificate_u": "" }, "$_POST": [], "translations": { "Copy": "Copy", "empty_username": "ERROR: The username field is empty.", "empty_password": "ERROR: The password field is empty.", "empty_login": "ERROR: Enter a username or email address.", "min_chars": "At least %s characters are needed", "no_headings": "No headings found", "registration_err": { "required_field": "\u003Cstrong\u003EError\u003C/strong\u003E: This field is required", "required_email": "\u003Cstrong\u003EError\u003C/strong\u003E: Please type your email address", "invalid_email": "\u003Cstrong\u003EError\u003C/strong\u003E: The email address isn&#8217;t correct", "passwordmismatch": "\u003Cstrong\u003EError\u003C/strong\u003E: Password mismatch" } }, "routes": { "posts": "https://www.optionspa.com/wp-json/tcb/v1/posts", "video_reporting": "https://www.optionspa.com/wp-json/tcb/v1/video-reporting", "courses": "https://www.optionspa.com/wp-json/tva/v1/course_list_element", "certificate_search": "https://www.optionspa.com/wp-json/tva/v1/certificate/search", "assessments": "https://www.optionspa.com/wp-json/tva/v1/user/assessment", "testimonials": "https://www.optionspa.com/wp-json/tcb/v1/testimonials" }, "nonce": "52d3aee43c", "allow_video_src": "", "google_client_id": null, "google_api_key": null, "facebook_app_id": null, "lead_generation_custom_tag_apis": ["activecampaign", "aweber", "convertkit", "drip", "klicktipp", "mailchimp", "sendlane", "zapier"], "post_request_data": [], "user_profile_nonce": "4c5041a2b9", "ip": "14.195.188.138", "current_user": [], "conditional_display": { "is_tooltip_dismissed": false } };
//# sourceURL=tve_frontend-js-extra
/* ]]> */
</script>
<script id="tve_frontend-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/general.min__qe79741bf.js"
type="text/javascript" defer></script>
<script id="tve_frontend_post-list-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/post-list.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="theme-frontend-js-extra" type="text/javascript">
/* <![CDATA[ */
        var thrive_front_localize = { "comments_form": { "error_defaults": { "email": "Email address invalid", "url": "Website address invalid", "required": "Required field missing" } }, "routes": { "posts": "https://www.optionspa.com/wp-json/tcb/v1/posts", "frontend": "https://www.optionspa.com/wp-json/ttb/v1/frontend" }, "tar_post_url": "?tve=true&action=architect&from_theme=1", "is_editor": "", "ID": "26", "template_url": "?tve=true&action=architect&from_tar=8924", "pagination_url": { "template": "https://www.optionspa.com/blog", "base": "https://www.optionspa.com/blog" }, "sidebar_visibility": [], "is_singular": "", "is_user_logged_in": "" };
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
<!-- Event snippet for Submit lead form conversion page -->
<script>
gtag('event', 'conversion', { 'send_to': 'AW-16883360986/kOsaCIuwsqAaENrJzvI-' });
</script>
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
var dataLayer_content = { "pagePostType": "bloghome" };
dataLayer.push(dataLayer_content);
</script>
<script data-cfasync="false" data-pagespeed-no-defer="">
console.warn && console.warn("[GTM4WP] Google Tag Manager container code placement set to OFF !!!");
console.warn && console.warn("[GTM4WP] Data layer codes are active but GTM container must be loaded using custom coding !!!");
</script>
<!-- End Google Tag Manager for WordPress by gtm4wp.com --><!-- Google Tag Manager -->

<!-- End Google Tag Manager -->
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_74bc4482.css" rel="stylesheet" type="text/css"/>
<meta
content="Elementor 3.35.3; features: e_font_icon_svg, additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-swap"
name="generator" />
<!-- Schema & Structured Data For WP v1.50 - -->
<script class="saswp-schema-markup-output" type="application/ld+json">
[{"@context":"https:\/\/schema.org\/","@type":"Organization","@id":"https:\/\/www.optionspa.com#Organization","name":"Options Psychiatry","url":"https:\/\/www.optionspa.com\/","sameAs":[]}]
</script>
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
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_6f797e58.css" rel="stylesheet" type="text/css"/>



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
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-58G8N9XX"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
</script>
</head>

<body
class="blog wp-theme-thrive-theme ehf-header ehf-footer ehf-template-thrive-theme ehf-stylesheet-thrive-theme tve-theme-26 thrive-layout-20 elementor-default elementor-kit-4716">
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
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16f18a1470c" style="--tcb-col-el-width:780;">
<div class="tcb-flex-row tcb-resized tcb--cols--3 tcb-medium-no-wrap tcb-mobile-no-wrap"
data-css="tve-u-16f18a12c8d" style="">
<div class="tcb-flex-col" data-css="tve-u-16f189cbb67" style="">
<div class="tcb-col" style="">
<div class="thrv_wrapper thrv-divider" data-color-d="rgba(255, 255, 255, 0.75)"
data-css="tve-u-16f18a198ec" data-style-d="tve_sep-1" data-thickness-d="1"
style="">
<hr class="tve_sep tve_sep-1" style="" />
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16f189cbb79" style="">
<div class="tcb-col" style="">
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-16f18a35a22" style="">
<h1 class="" data-css="tve-u-16f189c8a2a">Welcome to the Blog</h1>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16f189cbb8a" style="">
<div class="tcb-col" style="">
<div class="thrv_wrapper thrv-divider" data-color-d="rgba(255, 255, 255, 0.75)"
data-css="tve-u-16f18a16842" data-style-d="tve_sep-1" data-thickness-d="1"
style="">
<hr class="tve_sep tve_sep-1" style="" />
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-16f18a29140" style="">
<p data-css="tve-u-16f18a2a395">Keep up with the latest news and updates</p>
</div>
</div>
</div>
<div id="content">
<div class="main-container thrv_wrapper">
<div class="theme-section content-section" id="theme-content-section">
<div class="section-background"></div>
<div class="section-content">
<div class="thrive-blog-list tcb-post-list tve-content-list thrv_wrapper"
data-css="tve-u-16eea85aace" data-disabled-links="0"
data-dynamic_filter="{'category':'category','tag':'tag','author':'author','search':'search'}"
data-no_posts_text="" data-pages_near_current="1" data-pagination-type="none"
data-total_post_count="70" data-type="grid" id="main" role="main">
<!-- BLOG-SCHEDULER:CARDS -->
<article data-post-slug="use-mental-health-insurance-benefits-before-year-end" id="post-9102"
class="post-9102 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health  post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="9102" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-9102 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/09/is-tms-therapy-covered-by-insurance.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-9102 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/09/is-tms-therapy-covered-by-insurance.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-9102 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/09/is-tms-therapy-covered-by-insurance.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="use-mental-health-insurance-benefits-before-year-end"
title="December 15, 2026 "
data-css="">December 15, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="use-mental-health-insurance-benefits-before-year-end#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="use-mental-health-insurance-benefits-before-year-end#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="use-mental-health-insurance-benefits-before-year-end#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="use-mental-health-insurance-benefits-before-year-end" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="use-mental-health-insurance-benefits-before-year-end" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="use-mental-health-insurance-benefits-before-year-end"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-mental-health"
title="Mental Health"
data-css="tve-u-171309f6482">Mental Health</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="use-mental-health-insurance-benefits-before-year-end"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Using Your Mental Health Insurance Benefits Before Your Deductible Resets</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Many plans reset on January 1. A short checklist for using your mental health insurance benefits before year-end, from deductibles to prior authorization. <a class="more-link"
href="use-mental-health-insurance-benefits-before-year-end#more-9102">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="use-mental-health-insurance-benefits-before-year-end"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article data-post-slug="holiday-blues-vs-depression" id="post-9101"
class="post-9101 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health  post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="9101" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-9101 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/06/depressed_vbewsi.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-9101 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/06/depressed_vbewsi.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-9101 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/06/depressed_vbewsi.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="holiday-blues-vs-depression"
title="December 10, 2026 "
data-css="">December 10, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="holiday-blues-vs-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="holiday-blues-vs-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="holiday-blues-vs-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="holiday-blues-vs-depression" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="holiday-blues-vs-depression" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="holiday-blues-vs-depression"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-mental-health"
title="Mental Health"
data-css="tve-u-171309f6482">Mental Health</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="holiday-blues-vs-depression"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Holiday Blues or Depression? How to Tell the Difference</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Feeling low this holiday season? How ordinary holiday blues differ from clinical depression, and when it is worth a conversation with a psychiatrist. <a class="more-link"
href="holiday-blues-vs-depression#more-9101">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="holiday-blues-vs-depression"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8970"
class="post-8970 post type-post status-publish format-standard has-post-thumbnail hentry category-spravato category-depression post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8970" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8970 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/11/how-often-is-spravato-administered-treatment-schedule.webp?v=3") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8970 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/11/how-often-is-spravato-administered-treatment-schedule.webp?v=3") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8970 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/11/how-often-is-spravato-administered-treatment-schedule.webp?v=3") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="how-often-is-spravato-administered"
title="November 17, 2026 "
data-css="">November 17, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-often-is-spravato-administered#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-often-is-spravato-administered#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-often-is-spravato-administered#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-often-is-spravato-administered" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="how-often-is-spravato-administered" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-often-is-spravato-administered"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-spravato"
title="Spravato"
data-css="tve-u-171309f6482">Spravato</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-often-is-spravato-administered"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Often Is Spravato Administered? Treatment Schedule and Frequency</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>How often is Spravato administered? Learn the full Spravato treatment schedule, from twice-weekly induction sessions to weekly and every-other-week maintenance, plus how long each visit takes in Reading, PA... <a class="more-link"
href="how-often-is-spravato-administered#more-8970">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-often-is-spravato-administered"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8960"
class="post-8960 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy category-depression post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8960" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8960 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/11/how-long-does-tms-therapy-last-apollo-tms-thumbnail.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8960 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/11/how-long-does-tms-therapy-last-apollo-tms-thumbnail.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8960 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/11/how-long-does-tms-therapy-last-apollo-tms-thumbnail.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="how-long-does-tms-therapy-last"
title="November 9, 2026 "
data-css="">November 9, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-long-does-tms-therapy-last#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-long-does-tms-therapy-last#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-long-does-tms-therapy-last#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-long-does-tms-therapy-last" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="how-long-does-tms-therapy-last" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-long-does-tms-therapy-last"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-mental-health"
title="Mental Health"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-long-does-tms-therapy-last"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Long Does TMS Therapy Last? Sessions, Timeline &amp; Results</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>How long does TMS therapy last? Learn how long each session takes, how many weeks a full course runs, and how long TMS results typically last, plus booster and maintenance options in Reading, PA... <a class="more-link"
href="how-long-does-tms-therapy-last#more-8960">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-long-does-tms-therapy-last"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5525"
class="post-5525 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health category-depression post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5525" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5525 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/10/seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5525 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/10/seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5525 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/10/seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options"
title="October 17, 2026 "
data-css="">October 17, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-mental-health"
title="Mental Health"
data-css="tve-u-171309f6482">Mental Health</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Seasonal Depression in Fall and Winter: Signs, Causes, and Treatment Options</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Explore the signs, biological causes, and evidence-based treatment options for seasonal depression in fall and winter, from 10,000 lux phototherapy and CBT-SAD to medications and TMS therapy in Pennsylvania... <a class="more-link"
href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options#more-5525">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5524"
class="post-5524 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health category-anxiety post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5524" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5524 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/10/mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5524 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/10/mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5524 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/10/mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support"
title="October 13, 2026 "
data-css="">October 13, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-mental-health"
title="Mental Health"
data-css="tve-u-171309f6482">Mental Health</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Mental Health Check-In: 7 Signs Your Stress or Anxiety May Need Professional Support</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Learn 7 clear signs that your stress or anxiety has crossed into requiring professional psychiatric care, key differences between situational stress and clinical disorders, and proven treatment pathways in Reading, PA... <a class="more-link"
href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support#more-5524">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5526"
class="post-5526 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health category-psychiatry post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5526" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5526 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/10/mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5526 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/10/mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5526 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/10/mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help"
title="October 9, 2026 "
data-css="">October 9, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-mental-health"
title="Mental Health"
data-css="tve-u-171309f6482">Mental Health</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Mental Illness Awareness Week: How to Recognize When It’s Time to Seek Psychiatric Help</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Learn how to recognize when emotional distress becomes clinical psychiatric illness during Mental Illness Awareness Week. Discover warning signs, provider roles, and evidence-based treatments in Reading, PA... <a class="more-link"
href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help#more-5526">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5523"
class="post-5523 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health category-spravato post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5523" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5523 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5523 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5523 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 26, 2026 "
data-css="">September 26, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-spravato-help-with-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-spravato-help-with-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-spravato-help-with-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-spravato-help-with-anxiety" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-spravato-help-with-anxiety" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-spravato-help-with-anxiety"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-spravato"
title="Spravato"
data-css="tve-u-171309f6482">Spravato</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-spravato-help-with-anxiety"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does Spravato Help with Anxiety? What to Expect</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Does Spravato help with anxiety? Explore clinical evidence, glutamate and NMDA receptor mechanisms, off-label relief for treatment-resistant anxiety, and expert psychiatric care in Reading, PA... <a class="more-link"
href="does-spravato-help-with-anxiety#more-5523">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-spravato-help-with-anxiety"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5522"
class="post-5522 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5522" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5522 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/09/does-ptsd-cause-memory-loss.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5522 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/09/does-ptsd-cause-memory-loss.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5522 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/09/does-ptsd-cause-memory-loss.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 23, 2026 "
data-css="">September 23, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cf1e4d"
style="padding-right: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-ptsd-cause-memory-loss#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-ptsd-cause-memory-loss#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-ptsd-cause-memory-loss#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-ptsd-cause-memory-loss" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-ptsd-cause-memory-loss" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-ptsd-cause-memory-loss"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-mental-health"
title="Mental Health"
data-css="tve-u-171309f6482">Mental Health</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-ptsd-cause-memory-loss"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does PTSD Cause Memory Loss? Causes, Symptoms &amp; Recovery</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Does PTSD cause memory loss? Learn how psychological trauma alters the hippocampus, triggers brain fog and dissociative amnesia, and how evidence-based psychiatric care can restore your cognitive clarity... <a class="more-link"
href="does-ptsd-cause-memory-loss#more-5522">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-ptsd-cause-memory-loss"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5521"
class="post-5521 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5521" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5521 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/09/how-long-does-a-psychological-evaluation-take.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5521 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/09/how-long-does-a-psychological-evaluation-take.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5521 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/09/how-long-does-a-psychological-evaluation-take.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 21, 2026 "
data-css="">September 21, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-long-does-a-psychological-evaluation-take#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-long-does-a-psychological-evaluation-take#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-long-does-a-psychological-evaluation-take#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89f8">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-long-does-a-psychological-evaluation-take" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="how-long-does-a-psychological-evaluation-take" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-long-does-a-psychological-evaluation-take"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Psychiatry &amp; Mental Health"
data-css="tve-u-171309f6482">Psychiatry &amp; Mental Health</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-long-does-a-psychological-evaluation-take"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Long Does a Psychological Evaluation Take? What to Know</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>A psychological evaluation typically takes 2 to 6 hours of total testing time spread over 1 to 3 appointments. Discover the complete process from clinical intake (60–90 mins) to testing, scoring, report writing, and final feedback... <a class="more-link"
href="how-long-does-a-psychological-evaluation-take#more-5521">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-long-does-a-psychological-evaluation-take"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8950"
class="post-8950 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8950" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8950 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/09/is-tms-therapy-covered-by-insurance.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8950 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/09/is-tms-therapy-covered-by-insurance-300x169.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8950 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/09/is-tms-therapy-covered-by-insurance.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 17, 2026 "
data-css="">September 17, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-tms-therapy-covered-by-insurance#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-tms-therapy-covered-by-insurance#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-tms-therapy-covered-by-insurance#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-tms-therapy-covered-by-insurance" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-tms-therapy-covered-by-insurance" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-tms-therapy-covered-by-insurance"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-tms-therapy-covered-by-insurance"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is TMS Therapy Covered by Insurance?
Complete 2026 Guide</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Transcranial Magnetic Stimulation (TMS Therapy) is covered by virtually all major
commercial insurance providers, Medicare, and TRICARE for treatment-resistant depression.
Learn about coverage criteria, prior authorization, costs, and guidelines. <a class="more-link"
href="is-tms-therapy-covered-by-insurance#more-8950">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-tms-therapy-covered-by-insurance"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8940"
class="post-8940 post type-post status-publish format-standard has-post-thumbnail hentry category-anxiety post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8940" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8940 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/09/does-anxiety-get-worse-over-time.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8940 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/09/does-anxiety-get-worse-over-time-300x169.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8940 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/09/does-anxiety-get-worse-over-time.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 11, 2026 "
data-css="">September 11, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-anxiety-get-worse-over-time#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-anxiety-get-worse-over-time#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-anxiety-get-worse-over-time#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-anxiety-get-worse-over-time" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-anxiety-get-worse-over-time" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-anxiety-get-worse-over-time"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-anxiety" title="Anxiety"
data-css="tve-u-171309f6482">Anxiety</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-anxiety-get-worse-over-time"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does Anxiety Get Worse Over Time?
Causes, Stages &amp; Treatments</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Almost everyone experiences episodic worry before high-stakes events. But
when persistent apprehension, racing thoughts, and unshakeable physical
tension become daily companions, an urgent question arises: does anxiety get
worse over time? <a class="more-link"
href="does-anxiety-get-worse-over-time#more-8940">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-anxiety-get-worse-over-time"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8924"
class="post-8924 post type-post status-publish format-standard has-post-thumbnail hentry category-spravato post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8924" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8924 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/08/180b2df6-47a2-4f2c-baf4-b7c022a3c3fe.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8924 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/08/180b2df6-47a2-4f2c-baf4-b7c022a3c3fe-300x169.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8924 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/08/180b2df6-47a2-4f2c-baf4-b7c022a3c3fe.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="August 14, 2026 " data-css="">August 14,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-spravato" title="Spravato"
data-css="tve-u-171309f6482">Spravato</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How to Get Evaluated for Spravato
Therapy: A Complete Guide</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>For people whose depression has not improved enough with conventional
treatment, exploring additional <a class="more-link"
href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide#more-8924">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8867"
class="post-8867 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8867" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8867 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/08/WhatsApp-Image-2026-08-06-at-3.24.23-PM.jpeg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8867 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/08/WhatsApp-Image-2026-08-06-at-3.24.23-PM-300x179.jpeg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8867 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/08/WhatsApp-Image-2026-08-06-at-3.24.23-PM.jpeg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="August 6, 2026 " data-css="">August 6,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-bipolar-disorder-a-permanent-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-bipolar-disorder-a-permanent-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-bipolar-disorder-a-permanent-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-bipolar-disorder-a-permanent-disability" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="is-bipolar-disorder-a-permanent-disability" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-bipolar-disorder-a-permanent-disability"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-bipolar-disorder-a-permanent-disability"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is Bipolar Disorder a Permanent
Disability? Complete Guide</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you&#8217;ve recently been diagnosed with bipolar disorder—or you&#8217;re
caring for someone who <a class="more-link"
href="is-bipolar-disorder-a-permanent-disability#more-8867">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-bipolar-disorder-a-permanent-disability"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8814"
class="post-8814 post type-post status-publish format-standard has-post-thumbnail hentry category-ocd post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8814" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8814 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/07/ChatGPT-Image-Jul-14-2026-02_41_21-PM.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8814 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/07/ChatGPT-Image-Jul-14-2026-02_41_21-PM-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8814 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/07/ChatGPT-Image-Jul-14-2026-02_41_21-PM.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="July 12, 2026 " data-css="">July 12, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-ocd-a-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-ocd-a-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-ocd-a-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-ocd-a-disability" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-ocd-a-disability" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-ocd-a-disability" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="category-ocd"
title="OCD"
data-css="tve-u-171309f6482">OCD</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="is-ocd-a-disability"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is OCD a Disability? See What
Expert Says</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If intrusive thoughts and compulsive rituals have started eating into hours
of your <a class="more-link" href="is-ocd-a-disability#more-8814">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-ocd-a-disability"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8798"
class="post-8798 post type-post status-publish format-standard has-post-thumbnail hentry category-spravato post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8798" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8798 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/07/Screenshot-2026-07-14-142503.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8798 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/07/Screenshot-2026-07-14-142503-300x184.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8798 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/07/Screenshot-2026-07-14-142503.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="July 5, 2026 " data-css="">July 5, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-spravato-covered-by-insurance#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-spravato-covered-by-insurance#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-spravato-covered-by-insurance#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-spravato-covered-by-insurance" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-spravato-covered-by-insurance" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-spravato-covered-by-insurance"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-spravato" title="Spravato"
data-css="tve-u-171309f6482">Spravato</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-spravato-covered-by-insurance"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is Spravato® Covered by Insurance?
Complete 2026 Guide</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you&#8217;ve tried antidepressant after antidepressant and still
don&#8217;t feel like yourself, you&#8217;ve <a class="more-link"
href="is-spravato-covered-by-insurance#more-8798">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-spravato-covered-by-insurance"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8629"
class="post-8629 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy category-spravato post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8629" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8629 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/06/Jun-12-2026-02_07_51-PM.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8629 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/06/Jun-12-2026-02_07_51-PM-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8629 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/06/Jun-12-2026-02_07_51-PM.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="June 6, 2026 " data-css="">June 6, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="tms-therapy-vs-spravato#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="tms-therapy-vs-spravato#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="tms-therapy-vs-spravato#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="tms-therapy-vs-spravato" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="tms-therapy-vs-spravato" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="tms-therapy-vs-spravato" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a>, <a
href="category-spravato" title="Spravato"
data-css="tve-u-171309f6482">Spravato</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="tms-therapy-vs-spravato"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">TMS Therapy vs. Spravato: Which
Depression Treatment Is Right for You?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Depression is one of the most common mental health conditions in the United
<a class="more-link" href="tms-therapy-vs-spravato#more-8629">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="tms-therapy-vs-spravato"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8578"
class="post-8578 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8578" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8578 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/05/ChatGPT-Image-May-20-2026-12_59_54-PM.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8578 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/05/ChatGPT-Image-May-20-2026-12_59_54-PM-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8578 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/05/ChatGPT-Image-May-20-2026-12_59_54-PM.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 17, 2026 " data-css="">May 17, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="tms-therapy-side-effects-explained#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="tms-therapy-side-effects-explained#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="tms-therapy-side-effects-explained#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="tms-therapy-side-effects-explained" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="tms-therapy-side-effects-explained"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="tms-therapy-side-effects-explained"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="tms-therapy-side-effects-explained"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">TMS Therapy Side Effects Explained:
What to Expect Before Treatment</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>When people first hear about TMS therapy, one of the first questions they <a
class="more-link"
href="tms-therapy-side-effects-explained#more-8578">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="tms-therapy-side-effects-explained"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8568"
class="post-8568 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8568" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8568 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/05/MHAM.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8568 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/05/MHAM-300x220.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8568 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/05/MHAM.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 14, 2026 " data-css="">May 14, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="mental-health-awareness-month#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="mental-health-awareness-month#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="mental-health-awareness-month#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="mental-health-awareness-month" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="mental-health-awareness-month" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="mental-health-awareness-month"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="mental-health-awareness-month"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Mental Health Awareness Month: Are
You Really Taking Care of Your Mind?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Every year, Mental Health Awareness Month serves as a reminder that emotional
well-being <a class="more-link"
href="mental-health-awareness-month#more-8568">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="mental-health-awareness-month"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-8521"
class="post-8521 post type-post status-publish format-standard has-post-thumbnail hentry category-depression tag-tms-therapy-for-depression tag-tms-therapy-in-reading tag-transcranial-magnetic-stimulation post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="8521" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-8521 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/05/ChatGPT-Image-May-5-2026-03_12_13-PM.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8521 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/05/ChatGPT-Image-May-5-2026-03_12_13-PM-300x233.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-8521 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/05/ChatGPT-Image-May-5-2026-03_12_13-PM.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 5, 2026 " data-css="">May 5, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="tms-for-bipolar-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="tms-for-bipolar-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="tms-for-bipolar-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="tms-for-bipolar-depression" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="tms-for-bipolar-depression" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="tms-for-bipolar-depression"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Depression"
data-css="tve-u-171309f6482">Depression</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="tms-for-bipolar-depression" style="outline: none;"><strong><span
class="thrive-shortcode-content" data-attr-link="0"
data-attr-rel="0" data-attr-target="1" data-extra_key=""
data-option-inline="1" data-shortcode="tcb_post_title"
data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Effective is TMS for Bipolar
Depression: Advanced, Non-Invasive Treatment</span></strong></a>
</h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Bipolar depression is not just “feeling low.” It is often the most persistent
<a class="more-link" href="tms-for-bipolar-depression#more-8521">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="tms-for-bipolar-depression"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5752"
class="post-5752 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5752" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5752 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/04/Gemini_Generated_Image_iqux5ziqux5ziqux.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5752 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/04/Gemini_Generated_Image_iqux5ziqux5ziqux-300x218.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5752 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/04/Gemini_Generated_Image_iqux5ziqux5ziqux.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="April 17, 2026 " data-css="">April 17,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="what-are-tms-treatments-a-complete-guide-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="what-are-tms-treatments-a-complete-guide-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="what-are-tms-treatments-a-complete-guide-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="what-are-tms-treatments-a-complete-guide-reading-pa" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="what-are-tms-treatments-a-complete-guide-reading-pa"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="what-are-tms-treatments-a-complete-guide-reading-pa"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="what-are-tms-treatments-a-complete-guide-reading-pa"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">What Are TMS Treatments? A Complete
Guide for Reading Residents</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you&#8217;ve been struggling with depression and wondering whether
there&#8217;s a treatment beyond <a class="more-link"
href="what-are-tms-treatments-a-complete-guide-reading-pa#more-5752">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="what-are-tms-treatments-a-complete-guide-reading-pa"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5719"
class="post-5719 post type-post status-publish format-standard has-post-thumbnail hentry category-adhd tag-adhd-disability-benefits tag-adhd-treatment-in-reading-pa tag-psychiatrist-for-adhd-diagnosis post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5719" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5719 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/04/adhd-Photoroom.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5719 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/04/adhd-Photoroom-300x193.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5719 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/04/adhd-Photoroom.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="April 15, 2026 " data-css="">April 15,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-adhd-a-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-adhd-a-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-adhd-a-disability#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-adhd-a-disability" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-adhd-a-disability" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-adhd-a-disability" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-adhd" title="ADHD"
data-css="tve-u-171309f6482">ADHD</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="is-adhd-a-disability"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is ADHD a Disability? Symptoms,
Benefits &amp; ADHD Treatment in Reading, PA</span></strong></a>
</h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Attention-Deficit/Hyperactivity Disorder (ADHD) is one of the most commonly
diagnosed neurodevelopmental conditions, but <a class="more-link"
href="is-adhd-a-disability#more-5719">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-adhd-a-disability"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5734"
class="post-5734 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5734" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5734 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/04/1dc79533-c04b-425a-b7de-35f6eec51460.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5734 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/04/1dc79533-c04b-425a-b7de-35f6eec51460-300x228.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5734 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/04/1dc79533-c04b-425a-b7de-35f6eec51460.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="April 9, 2026 " data-css="">April 9, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-behavioral-health-the-same-as-mental-health-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-behavioral-health-the-same-as-mental-health-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-behavioral-health-the-same-as-mental-health-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-behavioral-health-the-same-as-mental-health-reading-pa" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="is-behavioral-health-the-same-as-mental-health-reading-pa"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="is-behavioral-health-the-same-as-mental-health-reading-pa"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-behavioral-health-the-same-as-mental-health-reading-pa"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is Behavioral Health the Same as
Mental Health? [What Expert Psychiatrist from Reading, PA
Says]</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you&#8217;ve ever searched for help and found yourself wondering, is
behavioral health <a class="more-link"
href="is-behavioral-health-the-same-as-mental-health-reading-pa#more-5734">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-behavioral-health-the-same-as-mental-health-reading-pa"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5744"
class="post-5744 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5744" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5744 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/04/793475d2-fc99-41f5-8f72-34d7a7866985.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5744 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/04/793475d2-fc99-41f5-8f72-34d7a7866985-300x209.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5744 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/04/793475d2-fc99-41f5-8f72-34d7a7866985.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="April 3, 2026 " data-css="">April 3, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-tricare-cover-tms-therapy-in-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-tricare-cover-tms-therapy-in-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-tricare-cover-tms-therapy-in-reading-pa#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-tricare-cover-tms-therapy-in-reading-pa" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="does-tricare-cover-tms-therapy-in-reading-pa" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-tricare-cover-tms-therapy-in-reading-pa"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-tricare-cover-tms-therapy-in-reading-pa"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does Tricare Cover TMS Therapy in
Reading, PA?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you or a loved one is a veteran or active-duty service member <a
class="more-link"
href="does-tricare-cover-tms-therapy-in-reading-pa#more-5744">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-tricare-cover-tms-therapy-in-reading-pa"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5504"
class="post-5504 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-options-psychiatry tag-tms-therapy-for-depression tag-tms-therapy-in-reading tag-transcranial-magnetic-stimulation post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5504" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5504 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_7xl3jy7xl3jy7xl3.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5504 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_7xl3jy7xl3jy7xl3-300x225.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5504 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/03/Gemini_Generated_Image_7xl3jy7xl3jy7xl3.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="March 25, 2026 " data-css="">March 25,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-does-tms-work#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-does-tms-work#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-does-tms-work#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-does-tms-work" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="how-does-tms-work" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-does-tms-work" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="how-does-tms-work"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Does TMS Work? A Complete Guide
to This Breakthrough Mental Health Treatment</span></strong></a>
</h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Depression is more than just feeling low, it’s a condition rooted in how <a
class="more-link" href="how-does-tms-work#more-5504">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-does-tms-work" class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5513"
class="post-5513 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-options-psychiatry tag-tms-therapy-for-depression tag-tms-therapy-in-reading tag-transcranial-magnetic-stimulation tag-treatment-resistant-depression post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5513" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5513 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_70e9an70e9an70e9.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5513 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_70e9an70e9an70e9-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5513 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/03/Gemini_Generated_Image_70e9an70e9an70e9.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="March 21, 2026 " data-css="">March 21,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-much-does-tms-cost#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-much-does-tms-cost#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-much-does-tms-cost#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-much-does-tms-cost" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="how-much-does-tms-cost" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-much-does-tms-cost" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="how-much-does-tms-cost"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Much Does TMS Cost? A Complete
Guide to Pricing in 2026</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you’re searching “how much does TMS cost”, you’re likely comparing
treatment options <a class="more-link"
href="how-much-does-tms-cost#more-5513">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-much-does-tms-cost"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5252"
class="post-5252 post type-post status-publish format-standard has-post-thumbnail hentry category-anxiety post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5252" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5252 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_mqzwemmqzwemmqzw.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5252 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_mqzwemmqzwemmqzw-300x212.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5252 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/03/Gemini_Generated_Image_mqzwemmqzwemmqzw.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="March 19, 2026 " data-css="">March 19,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-anxiety-a-mood-disorder#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-anxiety-a-mood-disorder#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-anxiety-a-mood-disorder#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-anxiety-a-mood-disorder" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-anxiety-a-mood-disorder" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-anxiety-a-mood-disorder"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-anxiety" title="Anxiety"
data-css="tve-u-171309f6482">Anxiety</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-anxiety-a-mood-disorder" style="outline: none;"><strong><span
class="thrive-shortcode-content" data-attr-link="0"
data-attr-rel="0" data-attr-target="1" data-extra_key=""
data-option-inline="1" data-shortcode="tcb_post_title"
data-shortcode-name="Post Title" data-css="tve-u-171309d2ceb">Is
Anxiety a Mood Disorder? Understanding the
Difference</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>&#8220;Is anxiety a mood disorder?&#8221; is one of the most common questions
we <a class="more-link" href="is-anxiety-a-mood-disorder#more-5252">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-anxiety-a-mood-disorder"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5089"
class="post-5089 post type-post status-publish format-standard has-post-thumbnail hentry category-adhd post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5089" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5089 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_yufjyyufjyyufjyy.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5089 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_yufjyyufjyyufjyy-300x226.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5089 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/03/Gemini_Generated_Image_yufjyyufjyyufjyy.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="March 16, 2026 " data-css="">March 16,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="psychiatrists-for-adhd-diagnosis#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="psychiatrists-for-adhd-diagnosis#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="psychiatrists-for-adhd-diagnosis#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="psychiatrists-for-adhd-diagnosis" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="psychiatrists-for-adhd-diagnosis" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="psychiatrists-for-adhd-diagnosis"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-adhd" title="ADHD"
data-css="tve-u-171309f6482">ADHD</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="psychiatrists-for-adhd-diagnosis"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Psychiatrists for ADHD Diagnosis:
How the Evaluation Process Works</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>At Options Psychiatry, we provide comprehensive psychiatric care beyond ADHD.
Learn about our <a class="more-link"
href="psychiatrists-for-adhd-diagnosis#more-5089">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="psychiatrists-for-adhd-diagnosis"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5246"
class="post-5246 post type-post status-publish format-standard has-post-thumbnail hentry category-psychotherapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5246" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5246 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_ajt5kbajt5kbajt5.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5246 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_ajt5kbajt5kbajt5-300x286.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5246 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/03/Gemini_Generated_Image_ajt5kbajt5kbajt5.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="March 13, 2026 " data-css="">March 13,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Psychotherapy"
data-css="tve-u-171309f6482">Psychotherapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Treatment for Psychological Abuse:
Therapy Options and Steps to Heal</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Psychological abuse is one of the most misunderstood and underreported forms
of trauma. <a class="more-link"
href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal#more-5246">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="treatment-for-psychological-abuse-therapy-options-and-steps-to-heal"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5243"
class="post-5243 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5243" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5243 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_w44sa3w44sa3w44s.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5243 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_w44sa3w44sa3w44s-300x217.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5243 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/03/Gemini_Generated_Image_w44sa3w44sa3w44s.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="March 10, 2026 " data-css="">March 10,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does Magnesium Help You Sleep? A
Psychiatrist Explains Benefits, Dosage &#038;
Risks</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you&#8217;ve ever stared at the ceiling at 2 a.m., you&#8217;ve likely
wondered <a class="more-link"
href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks#more-5243">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5228"
class="post-5228 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5228" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5228 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_50xh9m50xh9m50xh.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5228 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/03/Gemini_Generated_Image_50xh9m50xh9m50xh-300x201.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5228 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/03/Gemini_Generated_Image_50xh9m50xh9m50xh.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="March 6, 2026 " data-css="">March 6, 2026
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Mental Health Relief: Effective
Treatments for Anxiety, Depression, and
Stress</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Mental health challenges affect millions of Americans every year. Whether
you&#8217;re struggling with <a class="more-link"
href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress#more-5228">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="mental-health-relief-effective-treatments-for-anxiety-depression-and-stress"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5170"
class="post-5170 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5170" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5170 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_bl30hhbl30hhbl30-Photoroom.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5170 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_bl30hhbl30hhbl30-Photoroom-300x188.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5170 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/Gemini_Generated_Image_bl30hhbl30hhbl30-Photoroom.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 22, 2026 " data-css="">February
22, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Mental Health First Aid: What It
Is, Why It Matters &#038; How It Can Save
Lives</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Mental health chal For comprehensive mental health support in Reading, PA,
Options Psychiatry offers <a class="more-link"
href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives#more-5170">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5163"
class="post-5163 post type-post status-publish format-standard has-post-thumbnail hentry category-depression post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5163" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5163 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_w74nhfw74nhfw74n-Photoroom.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5163 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_w74nhfw74nhfw74n-Photoroom-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5163 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/Gemini_Generated_Image_w74nhfw74nhfw74n-Photoroom.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 20, 2026 " data-css="">February
20, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Depression"
data-css="tve-u-171309f6482">Depression</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is Depression a Disability?
Understanding Your Rights, Diagnosis &#038; Support
Options</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Depression is one 📋 Table of Contents Understanding Depression: More Than
Feeling Sad <a class="more-link"
href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options#more-5163">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-depression-a-disability-understanding-your-rights-diagnosis-support-options"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5156"
class="post-5156 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5156" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5156 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_ahiwugahiwugahiw-Photoroom.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5156 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_ahiwugahiwugahiw-Photoroom-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5156 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/Gemini_Generated_Image_ahiwugahiwugahiw-Photoroom.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 18, 2026 " data-css="">February
18, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="what-are-the-symptoms-of-addiction#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="what-are-the-symptoms-of-addiction#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="what-are-the-symptoms-of-addiction#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="what-are-the-symptoms-of-addiction" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="what-are-the-symptoms-of-addiction"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="what-are-the-symptoms-of-addiction"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="what-are-the-symptoms-of-addiction"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">What Are the Symptoms of Addiction
&#038; When Should You Seek Mental Health
Support?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Table of Contents Understanding Addiction: More Than a Lack of Willpower
Early <a class="more-link"
href="what-are-the-symptoms-of-addiction#more-5156">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="what-are-the-symptoms-of-addiction"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5148"
class="post-5148 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5148" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5148 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_4unmk94unmk94unm.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5148 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_4unmk94unmk94unm-300x181.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5148 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/Gemini_Generated_Image_4unmk94unmk94unm.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 15, 2026 " data-css="">February
15, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-aetna-cover-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-aetna-cover-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-aetna-cover-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-aetna-cover-tms-therapy" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-aetna-cover-tms-therapy" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-aetna-cover-tms-therapy"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-aetna-cover-tms-therapy" style="outline: none;"><strong><span
class="thrive-shortcode-content" data-attr-link="0"
data-attr-rel="0" data-attr-target="1" data-extra_key=""
data-option-inline="1" data-shortcode="tcb_post_title"
data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does Aetna Cover TMS Therapy?
{Complete Guide}</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>When you or a loved one are exploring treatment options for depression,
especially <a class="more-link"
href="does-aetna-cover-tms-therapy#more-5148">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-aetna-cover-tms-therapy"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5137"
class="post-5137 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5137" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5137 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_yo9gfryo9gfryo9g-Photoroom.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5137 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_yo9gfryo9gfryo9g-Photoroom-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5137 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/Gemini_Generated_Image_yo9gfryo9gfryo9g-Photoroom.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 10, 2026 " data-css="">February
10, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="coping-with-mental-health-challenges-during-the-holidays#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="coping-with-mental-health-challenges-during-the-holidays#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="coping-with-mental-health-challenges-during-the-holidays#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="coping-with-mental-health-challenges-during-the-holidays" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="coping-with-mental-health-challenges-during-the-holidays"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="coping-with-mental-health-challenges-during-the-holidays"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="coping-with-mental-health-challenges-during-the-holidays"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Coping With Mental Health
Challenges During the Holidays</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>The holiday season Year-round mental health support is available at Options
Psychiatry. Explore our <a class="more-link"
href="coping-with-mental-health-challenges-during-the-holidays#more-5137">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="coping-with-mental-health-challenges-during-the-holidays"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5122"
class="post-5122 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5122" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5122 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_jgtegcjgtegcjgte-Photoroom.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5122 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_jgtegcjgtegcjgte-Photoroom-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5122 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/Gemini_Generated_Image_jgtegcjgtegcjgte-Photoroom.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 5, 2026 " data-css="">February
5, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-tms-therapy-safe#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-tms-therapy-safe#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-tms-therapy-safe#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-tms-therapy-safe" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-tms-therapy-safe" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-tms-therapy-safe" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="is-tms-therapy-safe"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is TMS Therapy Safe? {Key
Insights}</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>When exploring new mental health treatment options, safety is often the first
and <a class="more-link" href="is-tms-therapy-safe#more-5122">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-tms-therapy-safe"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-5116"
class="post-5116 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-options-psychiatry tag-tms-therapy-in-reading tag-transcranial-magnetic-stimulation post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="5116" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-5116 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_godxyxgodxyxgodx-Photoroom.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5116 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/Gemini_Generated_Image_godxyxgodxyxgodx-Photoroom-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-5116 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/Gemini_Generated_Image_godxyxgodxyxgodx-Photoroom.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 1, 2026 " data-css="">February
1, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="who-is-eligible-for-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="who-is-eligible-for-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="who-is-eligible-for-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="who-is-eligible-for-tms-therapy" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="who-is-eligible-for-tms-therapy" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="who-is-eligible-for-tms-therapy"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="who-is-eligible-for-tms-therapy"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Who Is Eligible for TMS
Therapy?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Ready to find out if you qualify? Explore related resources: Is TMS therapy
<a class="more-link"
href="who-is-eligible-for-tms-therapy#more-5116">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="who-is-eligible-for-tms-therapy"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4704"
class="post-4704 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-tms-therapy-in-reading tag-transcranial-magnetic-stimulation post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4704" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4704 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/02/BV03_TMS.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4704 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/02/BV03_TMS-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4704 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/02/BV03_TMS.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 31, 2026 " data-css="">January
31, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="tms-ruined-my-life#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="tms-ruined-my-life#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="tms-ruined-my-life#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="tms-ruined-my-life" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="tms-ruined-my-life" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="tms-ruined-my-life" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="tms-ruined-my-life"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">“TMS Ruined My Life”: Why Some
People Feel This Way, and What’s Really
Happening</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you’ve searched “TMS ruined my life”, you’re not alone. 📋 Table of <a
class="more-link" href="tms-ruined-my-life#more-4704">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="tms-ruined-my-life"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4679"
class="post-4679 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-tms-therapy-in-reading tag-transcranial-magnetic-stimulation post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4679" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4679 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/01/Gemini_Generated_Image_50j5ff50j5ff50j5.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4679 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/01/Gemini_Generated_Image_50j5ff50j5ff50j5-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4679 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/01/Gemini_Generated_Image_50j5ff50j5ff50j5.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 26, 2026 " data-css="">January
26, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-tms-dip-normal#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-tms-dip-normal#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-tms-dip-normal#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-tms-dip-normal" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-tms-dip-normal" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-tms-dip-normal" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="is-tms-dip-normal"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is TMS Dip Normal? Understanding
What It Means &amp; What to Expect</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Transcranial Magnetic Stimulation (TMS) has become a leading non-invasive
treatment for depression, anxiety, and <a class="more-link"
href="is-tms-dip-normal#more-4679">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-tms-dip-normal" class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4671"
class="post-4671 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4671" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4671 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/03/1.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4671 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/03/1-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4671 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/03/1.png") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 21, 2026 " data-css="">January
21, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-tms-therapy-legitimate#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-tms-therapy-legitimate#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-tms-therapy-legitimate#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-tms-therapy-legitimate" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="is-tms-therapy-legitimate" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-tms-therapy-legitimate" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-tms-therapy-legitimate" style="outline: none;"><strong><span
class="thrive-shortcode-content" data-attr-link="0"
data-attr-rel="0" data-attr-target="1" data-extra_key=""
data-option-inline="1" data-shortcode="tcb_post_title"
data-shortcode-name="Post Title" data-css="tve-u-171309d2ceb">Is
TMS Therapy Legitimate? A Complete 2026
Guide</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Mental health treatments have changed a lot over the years. Along with
medicines <a class="more-link"
href="is-tms-therapy-legitimate#more-4671">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-tms-therapy-legitimate"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4614"
class="post-4614 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-mental-health-therapy tag-non-invasive-depression-treatment-2 tag-tms-therapy-for-depression tag-transcranial-magnetic-stimulation tag-treatment-resistant-depression-2 post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4614" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4614 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/01/Apollo-Details-1-1.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4614 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/01/Apollo-Details-1-1-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4614 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/01/Apollo-Details-1-1.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 13, 2026 " data-css="">January
13, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-does-tms-therapy-help-in-the-treatment-of-depression" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-does-tms-therapy-help-in-the-treatment-of-depression"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Does TMS Therapy Help in
Depression Treatment?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Are you exploring options for managing a mental health condition?
Transcranial Magnetic Stimulation <a class="more-link"
href="how-does-tms-therapy-help-in-the-treatment-of-depression#more-4614">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-does-tms-therapy-help-in-the-treatment-of-depression"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4628"
class="post-4628 post type-post status-publish format-standard has-post-thumbnail hentry category-blog tag-top-10-psychiatrists-in-pennsylvania post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4628" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4628 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/01/Top-psychiatrists-in-Pennsylvania-guide.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4628 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/01/Top-psychiatrists-in-Pennsylvania-guide-300x300.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4628 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/01/Top-psychiatrists-in-Pennsylvania-guide.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 10, 2026 " data-css="">January
10, 2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="top-10-psychiatrists-in-pennsylvania#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="top-10-psychiatrists-in-pennsylvania#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="top-10-psychiatrists-in-pennsylvania#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="top-10-psychiatrists-in-pennsylvania" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="top-10-psychiatrists-in-pennsylvania"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="top-10-psychiatrists-in-pennsylvania"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-blog" title="blog"
data-css="tve-u-171309f6482">blog</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="top-10-psychiatrists-in-pennsylvania"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Top 10 Psychiatrists in
Pennsylvania | Best Psychiatrists Guide</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Finding the right psychiatrist is one of the most important decisions a
person <a class="more-link"
href="top-10-psychiatrists-in-pennsylvania#more-4628">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="top-10-psychiatrists-in-pennsylvania"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4618"
class="post-4618 post type-post status-publish format-standard has-post-thumbnail hentry category-blog tag-anxiety-coping-strategies tag-anxiety-disorder tag-anxiety-disorders-guide tag-anxiety-management tag-anxiety-medication tag-anxiety-relief tag-anxiety-solutions tag-anxiety-support tag-anxiety-treatment tag-cbt tag-cognitive-behavioral-therapy tag-depression-treatment tag-mental-health tag-mental-health-treatment tag-mental-wellness tag-panic-disorder tag-psychological-treatment tag-stress-management tag-therapy-for-anxiety tag-treatment-options post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4618" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4618 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/01/Dr.-Cyntrell.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4618 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/01/Dr.-Cyntrell-300x261.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4618 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/01/Dr.-Cyntrell.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 7, 2026 " data-css="">January 7,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="what-are-treatment-options-for-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="what-are-treatment-options-for-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="what-are-treatment-options-for-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="what-are-treatment-options-for-anxiety" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="what-are-treatment-options-for-anxiety"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="what-are-treatment-options-for-anxiety"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-blog" title="blog"
data-css="tve-u-171309f6482">blog</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="what-are-treatment-options-for-anxiety"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Reading Psychiatrists Share: Why
Most Anxiety Treatments Fail</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Welcome to an in-depth exploration of anxiety disorder, a prevalent mental
health condition affecting <a class="more-link"
href="what-are-treatment-options-for-anxiety#more-4618">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="what-are-treatment-options-for-anxiety"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4610"
class="post-4610 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-depression-treatment-options tag-how-often-do-you-need-tms-treatment tag-mental-health-clinic-reading-pa tag-non-invasive-depression-therapy tag-options-psychiatry tag-psychiatric-treatments tag-tms-therapy-for-depression tag-tms-therapy-in-reading tag-tms-therapy-schedule tag-tms-treatment-frequency tag-transcranial-magnetic-stimulation tag-treatment-resistant-depression post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4610" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4610 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2026/01/84837-20126562.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4610 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2026/01/84837-20126562-300x300.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4610 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2026/01/84837-20126562.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 5, 2026 " data-css="">January 5,
2026 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-often-do-you-need-tms-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-often-do-you-need-tms-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-often-do-you-need-tms-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-often-do-you-need-tms-treatment" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="how-often-do-you-need-tms-treatment"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-often-do-you-need-tms-treatment"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-often-do-you-need-tms-treatment"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Often Do You Need TMS Treatment
for Effective Depression Care</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you are researching advanced depression treatments, one question almost
everyone asks is <a class="more-link"
href="how-often-do-you-need-tms-treatment#more-4610">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-often-do-you-need-tms-treatment"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4567"
class="post-4567 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4567" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4567 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/11/Mental-Health-Treatment.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4567 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/11/Mental-Health-Treatment-300x175.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4567 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/11/Mental-Health-Treatment.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="December 17, 2025 " data-css="">December
17, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="pennsylvania-counseling-services#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="pennsylvania-counseling-services#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="pennsylvania-counseling-services#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="pennsylvania-counseling-services" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="pennsylvania-counseling-services" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="pennsylvania-counseling-services"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="pennsylvania-counseling-services"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Pennsylvania Counseling Services
Reading PA | Options Psychiatry</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Compassionate, Personalized Mental Health Care in the Heart of Reading,
Pennsylvania At Options Psychiatry, <a class="more-link"
href="pennsylvania-counseling-services#more-4567">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="pennsylvania-counseling-services"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4556"
class="post-4556 post type-post status-publish format-standard has-post-thumbnail hentry category-psychotherapy tag-psychiatrist post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4556" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4556 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/12/mental-health-scaled.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4556 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/12/mental-health-300x200.jpeg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4556 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/12/mental-health-scaled.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="December 16, 2025 " data-css="">December
16, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="psychiatrist-in-reading#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="psychiatrist-in-reading#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="psychiatrist-in-reading#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="psychiatrist-in-reading" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="psychiatrist-in-reading" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="psychiatrist-in-reading" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Psychotherapy"
data-css="tve-u-171309f6482">Psychotherapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="psychiatrist-in-reading"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Psychiatrist in Reading, PA |
Options Psychiatry</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you’re looking for a trusted psychiatrist in Reading, PA, Options
Psychiatry, led by <a class="more-link"
href="psychiatrist-in-reading#more-4556">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="psychiatrist-in-reading"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4537"
class="post-4537 post type-post status-publish format-standard has-post-thumbnail hentry category-psychotherapy tag-mental-health-professional post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4537" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4537 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/12/2149175160.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4537 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/12/2149175160-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4537 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/12/2149175160.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="December 8, 2025 " data-css="">December
8, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="when-to-talk-to-a-mental-health-professional#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="when-to-talk-to-a-mental-health-professional#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="when-to-talk-to-a-mental-health-professional#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="when-to-talk-to-a-mental-health-professional" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="when-to-talk-to-a-mental-health-professional" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="when-to-talk-to-a-mental-health-professional"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Psychotherapy"
data-css="tve-u-171309f6482">Psychotherapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="when-to-talk-to-a-mental-health-professional"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">When to Talk to a Mental Health
Professional | Options Psychiatry</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Everyone experiences difficult emotions or intrusive thoughts at some point.
However, when these <a class="more-link"
href="when-to-talk-to-a-mental-health-professional#more-4537">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="when-to-talk-to-a-mental-health-professional"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4542"
class="post-4542 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health tag-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4542" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4542 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/12/freepik__plain-blank-a-clean-modern-healthcare-infographic-__34476.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4542 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/12/freepik__plain-blank-a-clean-modern-healthcare-infographic-__34476-300x300.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4542 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/12/freepik__plain-blank-a-clean-modern-healthcare-infographic-__34476.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="December 6, 2025 " data-css="">December
6, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-medicare-cover-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-medicare-cover-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-medicare-cover-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-medicare-cover-mental-health" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-medicare-cover-mental-health" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-medicare-cover-mental-health"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-medicare-cover-mental-health"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does Medicare Cover Mental Health?
A Complete Guide</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>If you’re wondering “does Medicare cover mental health?”, the short answer is
yes — <a class="more-link"
href="does-medicare-cover-mental-health#more-4542">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-medicare-cover-mental-health"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4501"
class="post-4501 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4501" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4501 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/11/Mental.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4501 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/11/Mental-300x169.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4501 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/11/Mental.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="November 28, 2025 " data-css="">November
28, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-long-is-treatment-for-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-long-is-treatment-for-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-long-is-treatment-for-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-long-is-treatment-for-mental-health" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="how-long-is-treatment-for-mental-health"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-long-is-treatment-for-mental-health"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-long-is-treatment-for-mental-health"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Long is Inpatient Treatment for
Mental Health?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Mental health treatment is not a one-size-fits-all process. Every person’s
mind, emotions, and <a class="more-link"
href="how-long-is-treatment-for-mental-health#more-4501">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-long-is-treatment-for-mental-health"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4439"
class="post-4439 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy tag-does-tms-therapy-work-for-anxiety tag-is-tms-therapy-good-for-anxiety tag-options-psychiatry tag-tms-therapy-in-reading post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4439" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4439 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/11/sub-buzz-561-1619546406-10.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4439 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/11/sub-buzz-561-1619546406-10-300x225.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4439 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/11/sub-buzz-561-1619546406-10.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="November 12, 2025 " data-css="">November
12, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-tms-therapy-work-for-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-tms-therapy-work-for-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-tms-therapy-work-for-anxiety#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-tms-therapy-work-for-anxiety" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-tms-therapy-work-for-anxiety" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-tms-therapy-work-for-anxiety"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-tms-therapy-work-for-anxiety"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does TMS Therapy Work for
Anxiety?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Anxiety disorders are among the most common mental health conditions in the
world, affecting <a class="more-link"
href="does-tms-therapy-work-for-anxiety#more-4439">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-tms-therapy-work-for-anxiety"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4413"
class="post-4413 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4413" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4413 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/10/Depression.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4413 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/10/Depression-300x150.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4413 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/10/Depression.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="October 16, 2025 " data-css="">October
16, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="does-depression-treatment-work#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="does-depression-treatment-work#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="does-depression-treatment-work#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="does-depression-treatment-work" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="does-depression-treatment-work" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="does-depression-treatment-work"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="does-depression-treatment-work"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Does Depression Treatment
Work?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Depression is one of the most common mental health conditions affecting
people of <a class="more-link"
href="does-depression-treatment-work#more-4413">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="does-depression-treatment-work"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4388"
class="post-4388 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4388" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4388 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/09/Role-of-TMS-Therapy-in-Improving-Mental-Health.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4388 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/09/Role-of-TMS-Therapy-in-Improving-Mental-Health-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4388 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/09/Role-of-TMS-Therapy-in-Improving-Mental-Health.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 24, 2025 "
data-css="">September 24, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="role-of-tms-therapy-in-improving-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="role-of-tms-therapy-in-improving-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="role-of-tms-therapy-in-improving-mental-health#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="role-of-tms-therapy-in-improving-mental-health" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="role-of-tms-therapy-in-improving-mental-health" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="role-of-tms-therapy-in-improving-mental-health"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="role-of-tms-therapy-in-improving-mental-health"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">The Role of TMS Therapy in
Improving Mental Health</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Transcranial Magnetic Stimulation (TMS) is a noninvasive therapy that gently
stimulates brain circuits related <a class="more-link"
href="role-of-tms-therapy-in-improving-mental-health#more-4388">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="role-of-tms-therapy-in-improving-mental-health"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4377"
class="post-4377 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4377" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4377 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/09/How-TMS-Therapy-Helps-Treat-Depression-A-Complete-Guide-to-Breakthrough-Healing-scaled.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4377 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/09/How-TMS-Therapy-Helps-Treat-Depression-A-Complete-Guide-to-Breakthrough-Healing-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4377 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/09/How-TMS-Therapy-Helps-Treat-Depression-A-Complete-Guide-to-Breakthrough-Healing-scaled.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 6, 2025 " data-css="">September
6, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-does-tms-therapy-help-in-the-treatment-of-depression" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="how-does-tms-therapy-help-in-the-treatment-of-depression"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-does-tms-therapy-help-in-the-treatment-of-depression"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How TMS Therapy Helps Treat
Depression: A Complete Guide 2025</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Depression is mo Ready to explore TMS for depression? Learn about TMS therapy
<a class="more-link"
href="how-does-tms-therapy-help-in-the-treatment-of-depression#more-4377">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-does-tms-therapy-help-in-the-treatment-of-depression"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4358"
class="post-4358 post type-post status-publish format-standard has-post-thumbnail hentry category-mental-health post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4358" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4358 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/08/Mental-Health.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4358 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/08/Mental-Health-300x175.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4358 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/08/Mental-Health.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="August 23, 2025 " data-css="">August 23,
2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="10-symptoms-you-may-need-mental-health-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="10-symptoms-you-may-need-mental-health-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="10-symptoms-you-may-need-mental-health-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="10-symptoms-you-may-need-mental-health-treatment" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="10-symptoms-you-may-need-mental-health-treatment" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="10-symptoms-you-may-need-mental-health-treatment"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-mental-health" title="Mental Health"
data-css="tve-u-171309f6482">Mental
Health</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="10-symptoms-you-may-need-mental-health-treatment"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">10 Symptoms You May Need Mental
Health Treatment</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Table of Contents Understanding Mental Health Symptoms When to Seek Help?
Mental Health <a class="more-link"
href="10-symptoms-you-may-need-mental-health-treatment#more-4358">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="10-symptoms-you-may-need-mental-health-treatment"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4346"
class="post-4346 post type-post status-publish format-standard has-post-thumbnail hentry category-psychotherapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4346" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4346 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/08/Psychiatry-scaled.jpeg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4346 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/08/Psychiatry-300x200.jpeg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4346 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/08/Psychiatry-scaled.jpeg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="August 7, 2025 " data-css="">August 7,
2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-effective-is-treatment-in-psychiatry#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-effective-is-treatment-in-psychiatry#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-effective-is-treatment-in-psychiatry#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-effective-is-treatment-in-psychiatry" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="how-effective-is-treatment-in-psychiatry"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-effective-is-treatment-in-psychiatry"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Psychotherapy"
data-css="tve-u-171309f6482">Psychotherapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-effective-is-treatment-in-psychiatry"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Effective is Psychiatric
Treatment? Everything You Should Know</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Table of Contents Understanding Psychiatric Treatment Types of Psychiatric
Treatments How Long <a class="more-link"
href="how-effective-is-treatment-in-psychiatry#more-4346">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-effective-is-treatment-in-psychiatry"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4317"
class="post-4317 post type-post status-publish format-standard has-post-thumbnail hentry category-depression tag-can-you-recover-from-depression-without-treatment tag-depression-treatment-in-reading tag-options-psychiatry post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4317" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4317 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/07/Depression.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4317 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/07/Depression-300x200.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4317 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/07/Depression.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="July 21, 2025 " data-css="">July 21, 2025
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="can-you-recover-from-depression-without-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="can-you-recover-from-depression-without-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="can-you-recover-from-depression-without-treatment#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="can-you-recover-from-depression-without-treatment" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="can-you-recover-from-depression-without-treatment"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="can-you-recover-from-depression-without-treatment"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Depression"
data-css="tve-u-171309f6482">Depression</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="can-you-recover-from-depression-without-treatment"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Can You Recover from Depression
Without Treatment? Truth Revealed</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Table of Contents Understanding Depression Is It Possible to Recover
Without Treatment? <a class="more-link"
href="can-you-recover-from-depression-without-treatment#more-4317">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="can-you-recover-from-depression-without-treatment"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4312"
class="post-4312 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4312" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4312 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/07/TMS-Apollo.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4312 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/07/TMS-Apollo-300x200.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4312 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/07/TMS-Apollo.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="July 10, 2025 " data-css="">July 10, 2025
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-effective-is-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-effective-is-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-effective-is-tms-therapy#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-effective-is-tms-therapy" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="how-effective-is-tms-therapy" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="how-effective-is-tms-therapy"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a
href="category-tms-therapy" title="TMS Therapy"
data-css="tve-u-171309f6482">TMS Therapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-effective-is-tms-therapy" style="outline: none;"><strong><span
class="thrive-shortcode-content" data-attr-link="0"
data-attr-rel="0" data-attr-target="1" data-extra_key=""
data-option-inline="1" data-shortcode="tcb_post_title"
data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How Effective is TMS
therapy?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Learn more about TMS effectiveness: Is TMS therapy legitimate?, Is TMS safe?,
or <a class="more-link"
href="how-effective-is-tms-therapy#more-4312">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-effective-is-tms-therapy"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-4000"
class="post-4000 post type-post status-publish format-standard has-post-thumbnail hentry category-psychotherapy tag-psychotherapy tag-why-psychotherapy-is-essential-alongside-tms post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="4000" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-4000 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/04/WhatsApp-Image-2025-05-26-at-12.03.41-PM.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4000 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/04/WhatsApp-Image-2025-05-26-at-12.03.41-PM-300x225.jpeg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-4000 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/04/WhatsApp-Image-2025-05-26-at-12.03.41-PM.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="April 26, 2025 " data-css="">April 26,
2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Psychotherapy"
data-css="tve-u-171309f6482">Psychotherapy</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Why Psychotherapy Is Essential
Alongside TMS — And Why Options Psychiatry Is the Best Place to
Combine Both</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p><a class="more-link"
href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both#more-4000">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3984"
class="post-3984 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3984" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3984 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2025/02/pexels-inzmamkhan11-1134204-scaled.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3984 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2025/02/pexels-inzmamkhan11-1134204-300x207.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3984 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2025/02/pexels-inzmamkhan11-1134204-scaled.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="February 27, 2025 " data-css="">February
27, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="seasonal-depression-5-critical-treatments-you-can-implement-today#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="seasonal-depression-5-critical-treatments-you-can-implement-today#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="seasonal-depression-5-critical-treatments-you-can-implement-today#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="seasonal-depression-5-critical-treatments-you-can-implement-today"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="seasonal-depression-5-critical-treatments-you-can-implement-today"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="seasonal-depression-5-critical-treatments-you-can-implement-today"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="seasonal-depression-5-critical-treatments-you-can-implement-today"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Seasonal Depression: 5 Critical
Treatments You can Implement Today!</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Data from the America Struggling with seasonal depression? Options Psychiatry
offers effective care <a class="more-link"
href="seasonal-depression-5-critical-treatments-you-can-implement-today#more-3984">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="seasonal-depression-5-critical-treatments-you-can-implement-today"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3968"
class="post-3968 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3968" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3968 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2024/12/eb75c7ba5509fd99454ad0a7e831.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3968 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2024/12/eb75c7ba5509fd99454ad0a7e831-300x192.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3968 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2024/12/eb75c7ba5509fd99454ad0a7e831.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 25, 2025 " data-css="">January
25, 2025 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Rediscover Your Mental Wellness
with Dr. Crawford, Reading’s Premier TMS
Provider</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Men 📋 Table of Contents What Is TMS Therapy? Why Choose Dr. Crawford? What
<a class="more-link"
href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider#more-3968">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3514"
class="post-3514 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3514" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3514 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/11/addiction-and-recovery.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3514 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/11/addiction-and-recovery-300x225.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3514 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/11/addiction-and-recovery.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="October 29, 2022 " data-css="">October
29, 2022 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="what-type-of-counseling-is-best-for-addiction-and-recovery#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="what-type-of-counseling-is-best-for-addiction-and-recovery#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="what-type-of-counseling-is-best-for-addiction-and-recovery#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="what-type-of-counseling-is-best-for-addiction-and-recovery" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="what-type-of-counseling-is-best-for-addiction-and-recovery"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="what-type-of-counseling-is-best-for-addiction-and-recovery"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="what-type-of-counseling-is-best-for-addiction-and-recovery"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">What Type of Counseling Is Best for
Addiction and Recovery?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>There is no one-size-fits-all answer to what type of counseling is best for
addiction and recovery. Every <a class="more-link"
href="what-type-of-counseling-is-best-for-addiction-and-recovery#more-3514">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="what-type-of-counseling-is-best-for-addiction-and-recovery"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3500"
class="post-3500 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3500" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3500 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/09/marriage-counseling-scaled.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3500 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/09/marriage-counseling-300x193.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3500 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/09/marriage-counseling-scaled.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="September 29, 2022 "
data-css="">September 29, 2022 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="is-marriage-counseling-really-effective#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="is-marriage-counseling-really-effective#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="is-marriage-counseling-really-effective#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="is-marriage-counseling-really-effective" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="is-marriage-counseling-really-effective"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="is-marriage-counseling-really-effective"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="is-marriage-counseling-really-effective"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">Is Marriage Counseling Really
Effective?</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Confronting your child about drug use has always been difficult. Still, it
becomes even more challenging when <a class="more-link"
href="is-marriage-counseling-really-effective#more-3500">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="is-marriage-counseling-really-effective"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3396"
class="post-3396 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3396" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3396 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/05/kids-addiction-help.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3396 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/05/kids-addiction-help-300x171.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3396 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/05/kids-addiction-help.png") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 25, 2022 " data-css="">May 25, 2022
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">How to Get Help for Drug Addiction
in Your Kids: What Parents Need to Know</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Confronting your child about drug use has always been difficult. Still, it
becomes even more challenging when <a class="more-link"
href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know#more-3396">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3272"
class="post-3272 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3272" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3272 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/blog_post_3-pic.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3272 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/blog_post_3-pic-300x194.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3272 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/blog_post_3-pic.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 24, 2022 " data-css="">May 24, 2022
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="recovery#comments" class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="recovery#comments" class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="recovery#comments" class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="recovery" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="recovery" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="recovery" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="recovery"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">RECOVERY with Dr.
Cyntrell</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Quick OverviewThis article covers key insights about addiction recovery
and mental health—from recognizing challenges to taking <a class="more-link"
href="recovery#more-3272">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="recovery" class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3302"
class="post-3302 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3302" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3302 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/two-.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3302 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/two--300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3302 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/two-.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 23, 2022 " data-css="">May 23, 2022
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="beyond-the-cage#comments" class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="beyond-the-cage#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="beyond-the-cage#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="beyond-the-cage" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="beyond-the-cage" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="beyond-the-cage" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="beyond-the-cage"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">BEYOND THE CAGE with Dr Cyntrell
Crawford</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>Dr. Cyntrell Crawford interviews Harvey Norris, Social Worker, Author,
Forensic Expert, Suicide Prevention Expert as he tells <a class="more-link"
href="beyond-the-cage#more-3302">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="beyond-the-cage" class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3296"
class="post-3296 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3296" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3296 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/having-.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3296 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/having--300x189.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3296 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/having-.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 21, 2022 " data-css="">May 21, 2022
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="rebuild-a-career-after-trials-without-forming-destructive-habits#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="rebuild-a-career-after-trials-without-forming-destructive-habits#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="rebuild-a-career-after-trials-without-forming-destructive-habits#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="rebuild-a-career-after-trials-without-forming-destructive-habits"
target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="rebuild-a-career-after-trials-without-forming-destructive-habits"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a
href="rebuild-a-career-after-trials-without-forming-destructive-habits"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="rebuild-a-career-after-trials-without-forming-destructive-habits"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">REBUILD A CAREER AFTER TRIALS
WITHOUT FORMING DESTRUCTIVE HABITS</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Quick OverviewThis article covers key insights about addiction recovery
and mental health—from recognizing challenges to taking <a class="more-link"
href="rebuild-a-career-after-trials-without-forming-destructive-habits#more-3296">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="rebuild-a-career-after-trials-without-forming-destructive-habits"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3290"
class="post-3290 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3290" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3290 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/man-wo.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3290 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/man-wo-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3290 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/man-wo.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="May 1, 2022 " data-css="">May 1, 2022
</a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="no-you-are-not-in-denial#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="no-you-are-not-in-denial#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="no-you-are-not-in-denial#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="no-you-are-not-in-denial" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="no-you-are-not-in-denial" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="no-you-are-not-in-denial" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="no-you-are-not-in-denial" style="outline: none;"><strong><span
class="thrive-shortcode-content" data-attr-link="0"
data-attr-rel="0" data-attr-target="1" data-extra_key=""
data-option-inline="1" data-shortcode="tcb_post_title"
data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">NO, YOU ARE NOT IN
DENIAL</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Quick OverviewThis article covers key insights about addiction recovery
and mental health—from recognizing challenges to taking <a class="more-link"
href="no-you-are-not-in-denial#more-3290">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="no-you-are-not-in-denial"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3285"
class="post-3285 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3285" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3285 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/backpacke.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3285 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/backpacke-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3285 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/backpacke.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="April 19, 2022 " data-css="">April 19,
2022 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="live-and-let-die-your-resolutionary-war#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="live-and-let-die-your-resolutionary-war#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="live-and-let-die-your-resolutionary-war#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="live-and-let-die-your-resolutionary-war" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a href="live-and-let-die-your-resolutionary-war"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="live-and-let-die-your-resolutionary-war"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="live-and-let-die-your-resolutionary-war"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">LIVE AND LET DIE, YOUR
RESOLUTIONARY WAR</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Quick OverviewThis article covers key insights about addiction recovery
and mental health—from recognizing challenges to taking <a class="more-link"
href="live-and-let-die-your-resolutionary-war#more-3285">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="live-and-let-die-your-resolutionary-war"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3277"
class="post-3277 post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3277" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3277 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/hands-making-equipment.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3277 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/hands-making-equipment-300x200.jpg") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3277 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/hands-making-equipment.jpg") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="April 19, 2022 " data-css="">April 19,
2022 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="when-you-feel-that-urge-again-lets-fix-it-together#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="when-you-feel-that-urge-again-lets-fix-it-together#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="when-you-feel-that-urge-again-lets-fix-it-together#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="when-you-feel-that-urge-again-lets-fix-it-together" target="_blank"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a><a
href="when-you-feel-that-urge-again-lets-fix-it-together"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="when-you-feel-that-urge-again-lets-fix-it-together"
class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Uncategorized"
data-css="tve-u-171309f6482">Uncategorized</a></span>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink"
href="when-you-feel-that-urge-again-lets-fix-it-together"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">WHEN YOU FEEL THAT URGE AGAIN,
LET’S FIX IT TOGETHER</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Quick OverviewThis article covers key insights about addiction recovery
and mental health—from recognizing challenges to taking <a class="more-link"
href="when-you-feel-that-urge-again-lets-fix-it-together#more-3277">...</a>
</p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="when-you-feel-that-urge-again-lets-fix-it-together"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3267"
class="post-3267 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3267" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3267 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/blog_post_2pic.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3267 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/blog_post_2pic-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3267 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/blog_post_2pic.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 31, 2022 " data-css="">January
31, 2022 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="i-want-to-be-an-addict#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="i-want-to-be-an-addict#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="i-want-to-be-an-addict#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="i-want-to-be-an-addict" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="i-want-to-be-an-addict" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="i-want-to-be-an-addict" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="i-want-to-be-an-addict"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">I WANT TO BE AN
ADDICT</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>MOMMY, MOMMY, WHEN I GROW UP, I WANT TO BE AN ADDICTHi #Overcomers and
#GateKeepers! It’s me <a class="more-link"
href="i-want-to-be-an-addict#more-3267">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="i-want-to-be-an-addict"
class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>
<article id="post-3262"
class="post-3262 post type-post status-publish format-standard has-post-thumbnail hentry category-options-addiction-recovery post-wrapper thrv_wrapper thrive-animated-item "
tcb_hover_state_parent="" data-id="3262" data-selector=".post-wrapper">
<style class="tcb-post-list-dynamic-style" type="text/css">
@media (min-width: 300px) {
.tve-theme-26 .content-section #main #post-3262 [data-css="tve-u-170aae40f55"] {
background-image: url("wp-content/uploads/2022/04/blog_post_1pic.webp") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3262 [data-css="tve-u-16eb7cc1def"] {
background-image: url("wp-content/uploads/2022/04/blog_post_1pic-300x200.png") !important;
}

.tve-theme-26 .sidebar-section [data-css="tve-u-16eb7cc1dec"].tcb-post-list #post-3262 [data-css="tve-u-16eb7cc1dee"]:hover [data-css="tve-u-16eb7cc1def"] {
background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("wp-content/uploads/2022/04/blog_post_1pic.webp") !important;
}
}
</style>
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9"
style="--tcb-col-el-width:275;">
<div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit"
style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5">
<div class="tcb-flex-col" data-css="tve-u-16ec6cef97c"
style="padding-left: 0px;">
<div class="tcb-col" style="" data-css="tve-u-16ecb0fccee">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box"
style="" data-css="tve-u-16ec6ce3d3b">
<p data-css="tve-u-16ec6ce5e37"><span
class="thrive-shortcode-content" data-attr-css=""
data-attr-date-format="F j, Y"
data-attr-date-format-select="F j, Y"
data-attr-link="1" data-attr-rel="0"
data-attr-show-time="0" data-attr-target="0"
data-attr-time-format=""
data-attr-time-format-select="g:i a"
data-attr-type="published" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_published_date"
data-shortcode-name="Post date"
data-css="tve-u-1708037b30c"><a href="./"
title="January 31, 2022 " data-css="">January
31, 2022 </a></span></p>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-16ec6cefa07"
style="padding-left: 0px;">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a
href="drug-addiction#comments" class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a>
<div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a
href="drug-addiction#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978"></a><a
href="drug-addiction#comments"
class="tve-dynamic-link"
dynamic-postlink="tcb_post_comments_link"
data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67"
data-tcb_hover_state_parent="1" style="">
<div class="tcb-post-comments-number tcb-shortcode thrv_wrapper"
data-css="tve-u-16eb7bd89fa">0</div>
<div class="thrv_wrapper thrv_icon tcb-icon-display"
data-css="tve-u-16eb7bd89fb" style="">
<svg class="tcb-icon"
viewBox="0 0 512 512"
data-id="icon-comment-alt-light"
data-name="" style="">
<path
d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z">
</path>
</svg></div>
</div>
</div>
</a></div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="drug-addiction" target="_blank" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a
href="drug-addiction" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="drug-addiction" class="tve-dynamic-link"
dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style=""
data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1"
style="--tve-line-height:1px;"></div>
</div>
</a>
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad"
data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style=""
data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb">
<div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic"
style="" data-css="tve-u-171309fe664">
<p style="" data-css="tve-u-171309f24be"><span
class="thrive-shortcode-content" data-attr-link="1"
data-attr-rel="0" data-attr-target="0" data-extra_key=""
data-option-inline="1"
data-shortcode="tcb_post_categories"
data-shortcode-name="List of Categories"
data-attr-css="tve-u-171309f6482"><a href="blog"
title="Options Addiction &amp; Recovery"
data-css="tve-u-171309f6482">Options Addiction &amp;
Recovery</a></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="thrv_wrapper thrv_text_element"
style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;"
data-css="tve-u-16ecb55f946">
<h2 class="" data-css="tve-u-171309d2be7"><a
class="tve-dynamic-link tve-froala fr-basic"
data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink"
data-shortcode-id="2978" data-tcb_hover_state_parent=""
dynamic-postlink="tcb_post_the_permalink" href="drug-addiction"
style="outline: none;"><strong><span class="thrive-shortcode-content"
data-attr-link="0" data-attr-rel="0" data-attr-target="1"
data-extra_key="" data-option-inline="1"
data-shortcode="tcb_post_title" data-shortcode-name="Post Title"
data-css="tve-u-171309d2ceb">DRUG ADDICTION by Dr.
Cyntrell</span></strong></a></h2>
</div>
<section class="tcb-post-content tcb-shortcode thrv_wrapper"
data-css="tve-u-1713acf18fa">
<p>📋 Quick OverviewThis article covers key insights about addiction recovery
and mental health—from recognizing challenges to taking <a class="more-link"
href="drug-addiction#more-3262">...</a></p>
</section>
<div class="tcb-clear tcb-post-read-more-clear">
<div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692"
data-tcb_hover_state_parent="" style="">
<a href="drug-addiction" class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style=""
data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div>
</div>
</article>




</div>

</div>
</div>
<div class="main-columns-separator"></div>
</div>
<div class="main-content-background"></div>
</div>
<div class="theme-section bottom-section" id="theme-bottom-section">
<div class="section-background"></div>
<div class="section-content">
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-16eccd9c6d3" style="">
<h2 class="" data-css="tve-u-17077fe1f03">Get in touch</h2>
</div>
<div class="thrv_wrapper thrv_lead_generation tve-lead-generation-template tcb-local-vars-root tcb-file-style-applied"
data-connection="api" data-css="tve-u-174678db8d9" data-element-name="Form" data-keep-css_id="1"
data-settings-id="tve-form-17859be606b"
data-templateconfig='{"checkbox":{"option":{"data-value":"default"}},"radio":{"option":{"data-value":"style-1","color":"var(--tcb-skin-color-4)"}},"select":{"_class":"","data-show-placeholder":"1","data-style":"default","data-icon":"style_1"}}'
id="lg-kes89ntk" style="" tcb-template-id="61380" tcb-template-name="Contact Form 10">
<div class="thrive-colors-palette-config" style="display: none !important"></div><input
class="tve-lg-err-msg" type="hidden"
value='{"email":"Email address invalid","phone":"Phone number invalid","password":"Password invalid","passwordmismatch":"Password mismatch error","required":"Required field missing"}' />
<div class="thrv_lead_generation_container tve_clearfix">
<form action="#" autocomplete="new-password" method="post" novalidate="novalidate">
<div class="tve_lead_generated_inputs_container tve_clearfix">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-174678db7e8"
style="--tcb-col-el-width:1038;">
<div class="tcb-flex-row v-2 tcb-resized tcb--cols--2"
data-css="tve-u-174678db7e9" style="">
<div class="tcb-flex-col" data-css="tve-u-174678db7ea" style="">
<div class="tcb-col">
<div class="thrv_text_element tve-froala"
data-css="tve-u-174678db7eb" data-label-for="tve-lg-17358138af7"
style="">
<div class="tcb-plain-text">Name*</div>
</div>
<div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text tcb-no-clone"
data-css="tve-u-174678db7ec" data-label="tve-lg-17358138af7"
data-tcb_hover_state_parent="" style="">
<input class="tcb-plain-text" data-field="name" data-name="Name"
data-placeholder="" data-required="1" data-validation=""
name="name" placeholder="" style="" type="text" />
</div>
<div class="thrv_text_element" data-css="tve-u-174678db7eb"
data-label-for="tve-lg-1735813b311" style="">
<div class="tcb-plain-text">Email*</div>
</div>
<div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text tcb-no-clone tcb-no-delete"
data-css="tve-u-174678db7ec" data-label="tve-lg-1735813b311"
data-tcb_hover_state_parent="" style="">
<input class="tcb-plain-text" data-field="email"
data-name="Email" data-placeholder="" data-required="1"
data-validation="email" name="email" placeholder="" style=""
type="email" />
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-174678db7ed" style="">
<div class="tcb-col">
<div class="thrv_text_element" data-css="tve-u-174678db7eb"
data-label-for="tve-lg-17358183989" style="">
<div class="tcb-plain-text">Message</div>
</div>
<div class="tve_lg_input_container tve_lg_textarea tve_lg_regular_input tcb-plain-text"
data-css="tve-u-174678db7ec" data-label="tve-lg-17358183989"
data-tcb_hover_state_parent="" id="lg-kcowu6in" style="">
<textarea class="tcb-plain-text" data-field="mapping_textarea"
                                                            data-mapping="YTowOnt9" data-min="0" data-name="Message"
                                                            data-placeholder="" data-required="0" data-validation=""
                                                            maxlength="350" name="mapping_textarea_263" placeholder=""
                                                            rows="6" style=""></textarea>
<div
class="thrv_wrapper thrv_text_element tve-lg-textarea-counter">
<div class="tcb-plain-text" data-css="tve-u-174678db7ee"
style=""><span class="tve-fill-text-dynamic">0 of
350</span></div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="tcb-clear" data-css="tve-u-174678db7ef">
<div class="thrv_wrapper tve-form-button tcb-local-vars-root tve-color-set tcb-with-icon"
data-button-style="btn-tpl-58334" data-tcb_hover_state_parent="" style="">
<div class="thrive-colors-palette-config" style="display: none !important">
</div>
<a class="tcb-button-link tve-form-button-submit tcb-plain-text" href="#"
style=""><span class="tcb-button-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-local-vars-root tcb-icon-display"
style=""><svg class="tcb-icon"
data-id="icon-paper-plane-outlined" data-name=""
viewbox="0 0 512 512">
<path
d="M440 6.5L24 246.4c-34.4 19.9-31.1 70.8 5.7 85.9L144 379.6V464c0 46.4 59.2 65.5 86.6 28.6l43.8-59.1 111.9 46.2c5.9 2.4 12.1 3.6 18.3 3.6 8.2 0 16.3-2.1 23.6-6.2 12.8-7.2 21.6-20 23.9-34.5l59.4-387.2c6.1-40.1-36.9-68.8-71.5-48.9zM192 464v-64.6l36.6 15.1L192 464zm212.6-28.7l-153.8-63.5L391 169.5c10.7-15.5-9.5-33.5-23.7-21.2L155.8 332.6 48 288 464 48l-59.4 387.3z">
</path>
</svg></div>
</span>
<span class="tcb-button-texts" style=""><span
class="tcb-button-text thrv-inline-text" style="">Send
Message</span></span>
</a>
<input style="display: none !important;" type="submit" />
</div>
</div>
</div>
<input id="_submit_option" name="_submit_option" type="hidden" value="redirect" />
<input id="_sendParams" name="_sendParams" type="hidden" value="1" />
<input id="_back_url" name="_back_url" type="hidden" value="#" />
<input id="tve_mapping" name="tve_mapping" type="hidden"
value="YToxOntzOjIwOiJtYXBwaW5nX3RleHRhcmVhXzI2MyI7YTowOnt9fQ==" /><input
id="tve_labels" name="tve_labels" type="hidden"
value="YTozOntzOjQ6Im5hbWUiO3M6NDoiTmFtZSI7czo1OiJlbWFpbCI7czo1OiJFbWFpbCI7czoyMDoibWFwcGluZ190ZXh0YXJlYV8yNjMiO3M6NzoiTWVzc2FnZSI7fQ==" />
</form>
</div>
</div>
</div>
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
href="about-us" style="outline: none;">About
Us</a></span>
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
href="contact" style="outline: none;">Contact
Us</a></span>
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
<script
type="text/javascript">document.addEventListener('DOMContentLoaded',function(){window.TVE_Event_Manager_Registered_Callbacks = window.TVE_Event_Manager_Registered_Callbacks || {}; window.TVE_Event_Manager_Registered_Callbacks.thrive_lightbox = function (t, a, c) { var $t = jQuery("#tve_thrive_lightbox_" + c.l_id); if (t === "exit" && $t.data("shown-on-exit")) { return; } $t.css("display", ""); $t.data("shown-on-" + t, true); var a = c.l_anim || "instant"; TCB_Front.openLightbox($t, a); return false; };;
});</script>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_8cbed290.css" rel="stylesheet" type="text/css"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_7dc82c04.css" rel="stylesheet" type="text/css"/>
<div id="tve_thrive_lightbox_3952" style="display: none">
<div class="tve_p_lb_overlay" data-style="" style=""></div>
<div class="tve_p_lb_content bSe cnt tcb-lp-lb" style="">
<div class="tve_p_lb_inner" id="tve-p-scroller" style="">
<article>
<div class="tve_flt tcb-style-wrap">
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
var tve_dash_front = { "ajaxurl": "https://www.optionspa.com/wp-admin/admin-ajax.php", "force_ajax_send": "1", "is_crawler": "", "recaptcha": [], "turnstile": [], "post_id": "8924" };
//# sourceURL=tve-dash-frontend-js-extra
/* ]]> */
</script>
<script id="tve-dash-frontend-js"
src="wp-content/plugins/thrive-ultimatum/thrive-dashboard/js/dist/frontend.min__qe79741bf.js"
type="text/javascript" defer></script>
<script id="tve_frontend_divider-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/divider.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_lead-generation-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/lead-generation.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_menu-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/menu.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_pagination-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/pagination.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_social-share-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/social-share.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_dropdown-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/dropdown.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="tve_frontend_post-grid-compat-js"
src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/post-grid-compat.min__q011b470d.js"
type="text/javascript" defer></script>
<script id="elementor-webpack-runtime-js"
src="wp-content/plugins/elementor/assets/js/webpack.runtime.min__q5be56f11.js" type="text/javascript" defer></script>
<script id="elementor-frontend-modules-js"
src="wp-content/plugins/elementor/assets/js/frontend-modules.min__q5be56f11.js" type="text/javascript" defer></script>
<script id="elementor-frontend-js-before" type="text/javascript">
/* <![CDATA[ */
var elementorFrontendConfig = { "environmentMode": { "edit": false, "wpPreview": false, "isScriptDebug": false }, "i18n": { "shareOnFacebook": "Share on Facebook", "shareOnTwitter": "Share on Twitter", "pinIt": "Pin it", "download": "Download", "downloadImage": "Download image", "fullscreen": "Fullscreen", "zoom": "Zoom", "share": "Share", "playVideo": "Play Video", "previous": "Previous", "next": "Next", "close": "Close", "a11yCarouselPrevSlideMessage": "Previous slide", "a11yCarouselNextSlideMessage": "Next slide", "a11yCarouselFirstSlideMessage": "This is the first slide", "a11yCarouselLastSlideMessage": "This is the last slide", "a11yCarouselPaginationBulletMessage": "Go to slide" }, "is_rtl": false, "breakpoints": { "xs": 0, "sm": 480, "md": 768, "lg": 1025, "xl": 1440, "xxl": 1600 }, "responsive": { "breakpoints": { "mobile": { "label": "Mobile Portrait", "value": 767, "default_value": 767, "direction": "max", "is_enabled": true }, "mobile_extra": { "label": "Mobile Landscape", "value": 880, "default_value": 880, "direction": "max", "is_enabled": false }, "tablet": { "label": "Tablet Portrait", "value": 1024, "default_value": 1024, "direction": "max", "is_enabled": true }, "tablet_extra": { "label": "Tablet Landscape", "value": 1200, "default_value": 1200, "direction": "max", "is_enabled": false }, "laptop": { "label": "Laptop", "value": 1366, "default_value": 1366, "direction": "max", "is_enabled": false }, "widescreen": { "label": "Widescreen", "value": 2400, "default_value": 2400, "direction": "min", "is_enabled": false } }, "hasCustomBreakpoints": false }, "version": "3.35.3", "is_static": false, "experimentalFeatures": { "e_font_icon_svg": true, "additional_custom_breakpoints": true, "container": true, "e_optimized_markup": true, "e_pro_free_trial_popup": true, "nested-elements": true, "home_screen": true, "global_classes_should_enforce_capabilities": true, "e_variables": true, "cloud-library": true, "e_opt_in_v4_page": true, "e_components": true, "e_interactions": true, "e_editor_one": true, "import-export-customization": true }, "urls": { "assets": "https:\/\/www.optionspa.com\/wp-content\/plugins\/elementor\/assets\/", "ajaxurl": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "uploadUrl": "https:\/\/www.optionspa.com\/wp-content\/uploads" }, "nonces": { "floatingButtonsClickTracking": "7448d0d352" }, "swiperClass": "swiper", "settings": { "editorPreferences": [] }, "kit": { "active_breakpoints": ["viewport_mobile", "viewport_tablet"], "global_image_lightbox": "yes", "lightbox_enable_counter": "yes", "lightbox_enable_fullscreen": "yes", "lightbox_enable_zoom": "yes", "lightbox_enable_share": "yes", "lightbox_title_src": "title", "lightbox_description_src": "description" }, "post": { "id": 0, "title": "Blog - Options Psychiatry", "excerpt": "" } };
//# sourceURL=elementor-frontend-js-before
/* ]]> */
</script>
<script id="elementor-frontend-js" src="wp-content/plugins/elementor/assets/js/frontend.min__q5be56f11.js"
type="text/javascript" defer></script>
<script class="tcb-post-list-template" data-identifier="#main" type="text/template">{({tcb_post_list_dynamic_style})}@media (min-width: 300px){.tve-theme-26 .content-section #main #post-{({tcb_the_id})} {({data-css="tve-u-170aae40f55"})}{background-image: url("{({tcb_featured_image_url size=full}")}") !important;}.tve-theme-26 .sidebar-section {({data-css="tve-u-16eb7cc1dec"})}.tcb-post-list #post-{({tcb_the_id})} {({data-css="tve-u-16eb7cc1def"})}{background-image: url("{({tcb_featured_image_url size=medium}")}") !important;}.tve-theme-26 .sidebar-section {({data-css="tve-u-16eb7cc1dec"})}.tcb-post-list #post-{({tcb_the_id})} {({data-css="tve-u-16eb7cc1dee"})}:hover {({data-css="tve-u-16eb7cc1def"})}{background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("{({tcb_featured_image_url size=post-thumbnail}")}") !important;}}{({/tcb_post_list_dynamic_style})}
<div class="tcb-clear" data-css="tve-u-16ec6ce9c8e"><div class="thrv_wrapper thrv-columns" data-css="tve-u-16ec6ce9bf9" style="--tcb-col-el-width:275;"><div class="tcb-flex-row tcb--cols--2 tcb-resized v-2 tcb-mobile-no-wrap m-edit" style="margin-left: 0px;" data-css="tve-u-16ec6cec0d5"><div class="tcb-flex-col" data-css="tve-u-16ec6cef97c" style="padding-left: 0px;"><div class="tcb-col" style="" data-css="tve-u-16ecb0fccee"><div class="thrv_wrapper thrv_text_element tve-froala fr-box" style="" data-css="tve-u-16ec6ce3d3b"><p data-css="tve-u-16ec6ce5e37"><span class="thrive-shortcode-content" data-attr-css="" data-attr-date-format="F j, Y" data-attr-date-format-select="F j, Y" data-attr-link="1" data-attr-rel="0" data-attr-show-time="0" data-attr-target="0" data-attr-time-format="" data-attr-time-format-select="g:i a" data-attr-type="published" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_published_date" data-shortcode-name="Post date" data-css="tve-u-1708037b30c">{({tcb_post_published_date css='' date-format='F j, Y' date-format-select='F j, Y' link='1' rel='0' show-time='0' target='0' time-format='' time-format-select='g:i a' type='published' inline='1'})}</span></p></div></div></div><div class="tcb-flex-col" data-css="tve-u-16ec6cefa07" style="padding-left: 0px;"><div class="tcb-col" style=""><div class="tcb-clear" data-css="tve-u-16eb7bd89f7"><a href="{({tcb_post_comments_link})}" class="tve-dynamic-link" dynamic-postlink="tcb_post_comments_link" data-shortcode-id="2978"></a><div class="tcb-clear" data-css="tve-u-16ec6cfd45b"><a href="{({tcb_post_comments_link})}" class="tve-dynamic-link" dynamic-postlink="tcb_post_comments_link" data-shortcode-id="2978"></a><a href="{({tcb_post_comments_link})}" class="tve-dynamic-link" dynamic-postlink="tcb_post_comments_link" data-shortcode-id="2978"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad" data-css="tve-u-16eb7bd89f8" style="">
<div class="tve-content-box-background" style="" data-css="tve-u-16eb7c2edcd"></div>
<div class="tve-cb" data-css="tve-u-1713132fc67" data-tcb_hover_state_parent="1" style="">{({tcb_post_comments_number css='tve-u-16eb7bd89fa'})}<div class="thrv_wrapper thrv_icon tcb-icon-display" data-css="tve-u-16eb7bd89fb" style=""><svg class="tcb-icon" viewBox="0 0 512 512" data-id="icon-comment-alt-light" data-name="" style="">
<path d="M448 0H64C28.7 0 0 28.7 0 64v288c0 35.3 28.7 64 64 64h96v84c0 7.1 5.8 12 12 12 2.4 0 4.9-.7 7.1-2.4L304 416h144c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64zm32 352c0 17.6-14.4 32-32 32H293.3l-8.5 6.4L192 460v-76H64c-17.6 0-32-14.4-32-32V64c0-17.6 14.4-32 32-32h384c17.6 0 32 14.4 32 32v288z"></path>
</svg></div></div>
</div></a></div></div></div></div></div></div></div>
<a href="{({tcb_post_the_permalink})}" target="_blank" class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><a href="{({tcb_post_the_permalink})}" class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"></a><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad" data-css="tve-u-171309e9d70" style="">
<div class="tve-content-box-background"></div>
<div class="tve-cb"><a href="{({tcb_post_the_permalink})}" class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="2978"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad" style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;" data-css="tve-u-170aae42b46" data-link-wrap="true">
<div class="tve-content-box-background" style="" data-css="tve-u-170aae40f55"></div>
<div class="tve-cb" data-css="tve-u-170aae452a1" style="--tve-line-height:1px;"></div>
</div></a><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad" data-css="tve-u-171309e5dfc" style="">
<div class="tve-content-box-background" style="" data-css="tve-u-171309ef3fb"></div>
<div class="tve-cb" style="" data-css="tve-u-171309f04cb"><div class="thrv_wrapper thrv_text_element tve-froala fr-box fr-basic" style="" data-css="tve-u-171309fe664"><p style="" data-css="tve-u-171309f24be"><span class="thrive-shortcode-content" data-attr-link="1" data-attr-rel="0" data-attr-target="0" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_categories" data-shortcode-name="List of Categories" data-attr-css="tve-u-171309f6482">{({tcb_post_categories link='1' rel='0' target='0' inline='1' css='tve-u-171309f6482' link-css-attr="tve-u-171309f6482"})}</span></p></div></div>
</div></div>
</div><div class="thrv_wrapper thrv_text_element" style="padding-top: 0px !important; padding-right: 0px !important; padding-left: 0px !important;" data-css="tve-u-16ecb55f946"><h2 class="" data-css="tve-u-171309d2be7"><a class="tve-dynamic-link tve-froala fr-basic" data-css="tve-u-16fa868df06" data-dynamic-link="tcb_post_the_permalink" data-shortcode-id="2978" data-tcb_hover_state_parent="" dynamic-postlink="tcb_post_the_permalink" href="{({tcb_post_the_permalink})}" style="outline: none;"><strong><span class="thrive-shortcode-content" data-attr-link="0" data-attr-rel="0" data-attr-target="1" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_title" data-shortcode-name="Post Title" data-css="tve-u-171309d2ceb">{({tcb_post_title link='0' rel='0' target='1' inline='1'})}</span></strong></a></h2></div>
{({tcb_post_content size='words' read_more='...' words='17' css='tve-u-1713acf18fa'})}<div class="tcb-clear tcb-post-read-more-clear"><div class="thrv_wrapper tcb-post-read-more" data-css="tve-u-16ec6869692" data-tcb_hover_state_parent="" style="">
<a href="{({tcb_post_the_permalink})}" class="tcb-button-link tcb-post-read-more-link">
<span class="tcb-button-texts" style=""><span class="tcb-button-text thrv-inline-text" style="" data-css="tve-u-17859bf38be">Read More</span></span>
</a>
</div></div>
</script>
<script class="tcb-post-list-template" data-identifier="tve-u-16eb7cc1dec" type="text/template">{({tcb_post_list_dynamic_style})}@media (min-width: 300px){.tve-theme-26 .content-section #main #post-{({tcb_the_id})} {({data-css="tve-u-170aae40f55"})}{background-image: url("{({tcb_featured_image_url size=full}")}") !important;}.tve-theme-26 .sidebar-section {({data-css="tve-u-16eb7cc1dec"})}.tcb-post-list #post-{({tcb_the_id})} {({data-css="tve-u-16eb7cc1def"})}{background-image: url("{({tcb_featured_image_url size=medium}")}") !important;}.tve-theme-26 .sidebar-section {({data-css="tve-u-16eb7cc1dec"})}.tcb-post-list #post-{({tcb_the_id})} {({data-css="tve-u-16eb7cc1dee"})}:hover {({data-css="tve-u-16eb7cc1def"})}{background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05)), url("{({tcb_featured_image_url size=post-thumbnail}")}") !important;}}{({/tcb_post_list_dynamic_style})}
<a href="{({tcb_post_the_permalink})}" class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="213"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad" data-css="tve-u-16eb7cc1dee" style="">
<div class="tve-content-box-background" data-css="tve-u-16eb7cc1def" data-tcb_hover_state_parent="1" style=""></div>
<div class="tve-cb" data-css="tve-u-16eb7cc1df0" style=""></div>
</div></a>
{({tcb_post_title css='tve-u-16eb7cc1df1' tcb_hover_state_parent=''})}
</script>
<script
type="text/javascript">var tcb_current_post_lists = JSON.parse('[{\"identifier\":\"#main\",\"template\":\"#main\",\"attr\":{\"query\":\"{&#039;paged&#039;:1,&#039;filter&#039;:&#039;custom&#039;,&#039;post_type&#039;:&#039;post&#039;,&#039;orderby&#039;:&#039;date&#039;,&#039;order&#039;:&#039;DESC&#039;,&#039;posts_per_page&#039;:62,&#039;offset&#039;:&#039;1&#039;,&#039;no_posts_text&#039;:&#039;&#039;,&#039;queried_object&#039;:{&#039;ID&#039;:665,&#039;post_author&#039;:&#039;7&#039;,&#039;post_type&#039;:&#039;page&#039;},&#039;sticky&#039;:[],&#039;rules&#039;:[]}\",\"type\":\"grid\",\"columns-d\":\"2\",\"columns-t\":\"2\",\"columns-m\":\"1\",\"vertical-space-d\":\"40\",\"horizontal-space-d\":\"40\",\"ct\":\"post_list--1\",\"ct-name\":\"Default Post List\",\"pagination-type\":\"none\",\"pages_near_current\":\"1\",\"dynamic_filter\":\"{\'category\':\'category\',\'tag\':\'tag\',\'author\':\'author\',\'search\':\'search\'}\",\"posts_per_page\":\"62\",\"id\":\"main\",\"disabled-links\":\"0\",\"css\":\"tve-u-16eea85aace\",\"featured-content\":\"0\",\"article-tcb_hover_state_parent\":\"\",\"element-name\":\"Blog List\",\"total_post_count\":62,\"vertical-space-m\":\"30\",\"no_posts_text\":\"\",\"class\":\"\"},\"query\":{\"paged\":1,\"filter\":\"custom\",\"related\":[],\"post_type\":\"post\",\"orderby\":\"date\",\"order\":\"DESC\",\"posts_per_page\":62,\"offset\":\"1\",\"no_posts_text\":\"\",\"exclude_current_post\":[\"1\"],\"rules\":[],\"dynamic_filter\":{\"category\":\"category\",\"tag\":\"tag\",\"author\":\"author\",\"search\":\"search\"},\"queried_object\":{\"ID\":665,\"post_author\":\"7\",\"post_type\":\"page\"},\"sticky\":[]}},{\"identifier\":\"[data-css=\\\"tve-u-16eb7cc1dec\\\"]\",\"template\":\"tve-u-16eb7cc1dec\",\"attr\":{\"query\":\"{&#039;paged&#039;:1,&#039;filter&#039;:&#039;custom&#039;,&#039;post_type&#039;:&#039;post&#039;,&#039;orderby&#039;:&#039;title&#039;,&#039;order&#039;:&#039;ASC&#039;,&#039;posts_per_page&#039;:&#039;2&#039;,&#039;offset&#039;:&#039;1&#039;,&#039;no_posts_text&#039;:&#039;There are no posts to display.&#039;,&#039;queried_object&#039;:{&#039;taxonomy&#039;:&#039;category&#039;,&#039;term_id&#039;:14},&#039;sticky&#039;:[],&#039;rules&#039;:[]}\",\"type\":\"list\",\"columns-d\":\"1\",\"columns-t\":\"2\",\"columns-m\":\"1\",\"vertical-space-d\":\"20\",\"horizontal-space-d\":\"35\",\"ct\":\"post_list-43427\",\"ct-name\":\"Image &amp; Text 01\",\"tcb-elem-type\":\"post_list\",\"pagination-type\":\"none\",\"pages_near_current\":\"2\",\"css\":\"tve-u-16eb7cc1dec\",\"article-tcb_hover_state_parent\":\"\",\"element-name\":\"Post List\",\"total_post_count\":62,\"total_sticky_count\":0,\"posts_per_page\":2,\"featured-content\":\"0\",\"disabled-links\":\"1\",\"no_posts_text\":\"\",\"class\":\"\",\"article-permalink\":\"[tcb-article-permalink]\"},\"query\":{\"paged\":1,\"filter\":\"custom\",\"post_type\":\"post\",\"orderby\":\"title\",\"order\":\"ASC\",\"posts_per_page\":2,\"offset\":\"1\",\"no_posts_text\":\"There are no posts to display.\",\"sticky\":[],\"rules\":[]},\"posts\":[4704,4358]}]'); var tcb_post_lists = tcb_post_lists ? [...tcb_post_lists, ...tcb_current_post_lists] : tcb_current_post_lists;</script>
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
type="text/javascript">/*<![CDATA[*/if (!window.TL_Const) { var TL_Const = { "security": "ea42a27cef", "ajax_url": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "forms": [], "action_conversion": "tve_leads_ajax_conversion", "action_impression": "tve_leads_ajax_impression", "ajax_load": 0, "custom_post_data": [], "current_screen": { "screen_type": 2, "screen_id": 0 }, "ignored_fields": ["email", "_captcha_size", "_captcha_theme", "_captcha_type", "_submit_option", "_use_captcha", "g-recaptcha-response", "__tcb_lg_fc", "__tcb_lg_msg", "_state", "_form_type", "_error_message_option", "_back_url", "_submit_option", "url", "_asset_group", "_asset_option", "mailchimp_optin", "tcb_token", "tve_labels", "tve_mapping", "_api_custom_fields", "_sendParams", "_autofill"] }; } else { window.TL_Front && TL_Front.extendConst && TL_Front.extendConst({ "security": "ea42a27cef", "ajax_url": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "forms": [], "action_conversion": "tve_leads_ajax_conversion", "action_impression": "tve_leads_ajax_impression", "ajax_load": 0, "custom_post_data": [], "current_screen": { "screen_type": 2, "screen_id": 0 }, "ignored_fields": ["email", "_captcha_size", "_captcha_theme", "_captcha_type", "_submit_option", "_use_captcha", "g-recaptcha-response", "__tcb_lg_fc", "__tcb_lg_msg", "_state", "_form_type", "_error_message_option", "_back_url", "_submit_option", "url", "_asset_group", "_asset_option", "mailchimp_optin", "tcb_token", "tve_labels", "tve_mapping", "_api_custom_fields", "_sendParams", "_autofill"] }) } /*]]> */</script>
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
var TVE_Ult_Data = { "ajaxurl": "https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php", "ajax_load_action": "tve_ult_ajax_load", "conversion_events_action": "tve_ult_conversion_event", "shortcode_campaign_ids": [], "matched_display_settings": [], "campaign_ids": [], "post_id": 8578, "is_singular": false, "tu_em": "", "evergreen_redirects": [] };
/* ]]> */
</script>
<script src="wp-content/plugins/thrive-ultimatum/js/dist/no-campaign.min__q04f4ffbd.js"
type="text/javascript" defer></script>
<!-- Blog 3x3 Grid + Pagination (9 posts per page) -->
<style id="opt-blog-grid">
.tve-theme-26 .content-section .section-content { max-width: 1240px !important; margin-left: auto !important; margin-right: auto !important; }
html body #content > .main-container { width: 100% !important; max-width: 1280px !important; margin-left: auto !important; margin-right: auto !important; }
html body #content #theme-content-section, html body #content #theme-content-section > .section-content { width: 100% !important; max-width: 1260px !important; }
html body #main.thrive-blog-list > article.post-wrapper.thrv_wrapper { margin: 0 !important; transform: none !important; }
html body #main.thrive-blog-list > article > .thrv_wrapper, html body #main.thrive-blog-list > article .thrv-content-box:not([data-css="tve-u-171309e5dfc"]), html body #main.thrive-blog-list > article .tve-cb > a { width: 100% !important; max-width: 100% !important; box-sizing: border-box; }
html body #main.thrive-blog-list > article .tve-cb > a { display: block; }
html body #main.thrive-blog-list > article [data-css="tve-u-171309e5dfc"] { width: auto !important; max-width: calc(100% - 16px) !important; }
html body #main.thrive-blog-list { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 44px 32px; width: 100% !important; max-width: 1240px !important; }
html body #main.thrive-blog-list > article.post-wrapper { width: auto !important; max-width: none !important; min-width: 0 !important; margin: 0 !important; display: flex; flex-direction: column; }
html body #main.thrive-blog-list > article.post-wrapper.opt-hidden { display: none !important; }
html body #main.thrive-blog-list > article .tcb-post-read-more-clear { margin-top: auto; }
@media (max-width: 1023px) { html body #main.thrive-blog-list { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 36px 24px; } }
@media (max-width: 640px) { html body #main.thrive-blog-list { grid-template-columns: 1fr; gap: 32px; } }
.opt-blog-pagination { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px; margin: 48px auto 24px; padding: 0 16px; font-family: 'Barlow', sans-serif; }
.opt-blog-pagination a, .opt-blog-pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 44px; height: 44px; padding: 0 14px; border-radius: 100px; border: 1px solid #d6dde6; background: #fff; color: #173c63; font-size: 16px; font-weight: 600; text-decoration: none; transition: background .2s, color .2s, border-color .2s; }
.opt-blog-pagination a:hover { border-color: #ff7a14; color: #ff7a14; }
.opt-blog-pagination .opt-current { background: #ff7a14; border-color: #ff7a14; color: #fff; }
.opt-blog-pagination .opt-disabled { opacity: .4; pointer-events: none; }
.opt-blog-pagination .opt-dots { border: none; background: transparent; min-width: 20px; padding: 0; }
@media (max-width: 640px) { .opt-blog-pagination a, .opt-blog-pagination span { min-width: 40px; height: 40px; padding: 0 11px; font-size: 15px; } }
</style>
<script>
(function () {
var PER_PAGE = 9;
function init() {
var list = document.getElementById('main');
if (!list || list.getAttribute('data-opt-paged')) return;
list.setAttribute('data-opt-paged', '1');
var posts = Array.prototype.filter.call(list.children, function (el) { return el.tagName === 'ARTICLE'; });
var total = Math.ceil(posts.length / PER_PAGE);
if (total <= 1) return;
var nav = document.createElement('nav');
nav.className = 'opt-blog-pagination';
nav.setAttribute('aria-label', 'Blog pagination');
list.parentNode.insertBefore(nav, list.nextSibling);

function pageFromUrl() {
var m = /[?&]page=(\d+)/.exec(window.location.search);
var n = m ? parseInt(m[1], 10) : 1;
return Math.min(Math.max(n || 1, 1), total);
}
function href(n) { return n === 1 ? window.location.pathname : window.location.pathname + '?page=' + n; }
function item(label, n, cls, aria) {
if (cls) return '<span class="' + cls + '"' + (aria ? ' aria-current="page"' : '') + '>' + label + '</span>';
return '<a href="' + href(n) + '" data-page="' + n + '">' + label + '</a>';
}
function render(page) {
posts.forEach(function (p, i) {
var show = i >= (page - 1) * PER_PAGE && i < page * PER_PAGE;
p.classList.toggle('opt-hidden', !show);
p.style.setProperty('margin', '0', 'important');
if (show) { p.style.opacity = 1; p.style.transform = 'none'; }
});
var h = '';
h += page > 1 ? item('&larr; Prev', page - 1) : item('&larr; Prev', 0, 'opt-disabled');
for (var n = 1; n <= total; n++) {
if (n === 1 || n === total || Math.abs(n - page) <= 1) {
h += n === page ? item(n, n, 'opt-current', true) : item(n, n);
} else if (n === page - 2 || n === page + 2) {
h += '<span class="opt-dots">&hellip;</span>';
}
}
h += page < total ? item('Next &rarr;', page + 1) : item('Next &rarr;', 0, 'opt-disabled');
nav.innerHTML = h;
}
nav.addEventListener('click', function (e) {
var a = e.target.closest('a[data-page]');
if (!a) return;
e.preventDefault();
var n = parseInt(a.getAttribute('data-page'), 10);
history.pushState({ optPage: n }, '', href(n));
render(n);
var top = list.getBoundingClientRect().top + window.pageYOffset - 140;
window.scrollTo({ top: top, behavior: 'smooth' });
});
window.addEventListener('popstate', function () { render(pageFromUrl()); });
render(pageFromUrl());
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
</script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrha001wojgqrogzwi01" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>