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
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<link href="_external/gmpg.org/xfn/11/index.html" rel="profile"/>

<script type="text/javascript">
window.flatStyles = window.flatStyles || ''

window.lightspeedOptimizeStylesheet = function () {
const currentStylesheet = document.querySelector( '.tcb-lightspeed-style:not([data-ls-optimized])' )

if ( currentStylesheet ) {
try {
if ( currentStylesheet.sheet && currentStylesheet.sheet.cssRules ) {
if ( window.flatStyles ) {
if ( this.optimizing ) {
setTimeout( window.lightspeedOptimizeStylesheet.bind( this ), 24 )
} else {
this.optimizing = true;

let rulesIndex = 0;

while ( rulesIndex < currentStylesheet.sheet.cssRules.length ) {
const rule = currentStylesheet.sheet.cssRules[ rulesIndex ]
/* remove rules that already exist in the page */
if ( rule.type === CSSRule.STYLE_RULE && window.flatStyles.includes( `${rule.selectorText}{` ) ) {
currentStylesheet.sheet.deleteRule( rulesIndex )
} else {
rulesIndex ++
}
}
/* optimize, mark it such, move to the next file, append the styles we have until now */
currentStylesheet.setAttribute( 'data-ls-optimized', '1' )

window.flatStyles += currentStylesheet.innerHTML

this.optimizing = false
}
} else {
window.flatStyles = currentStylesheet.innerHTML
currentStylesheet.setAttribute( 'data-ls-optimized', '1' )
}
}
} catch ( error ) {
console.warn( error )
}

if ( currentStylesheet.parentElement.tagName !== 'HEAD' ) {
/* always make sure that those styles end up in the head */
const stylesheetID = currentStylesheet.id;
/**
* make sure that there is only one copy of the css
* e.g display CSS
*/
if ( ( ! stylesheetID || ( stylesheetID && ! document.querySelector( `head #${stylesheetID}` ) ) ) ) {
document.head.prepend( currentStylesheet )
} else {
currentStylesheet.remove();
}
}
}
}

window.lightspeedOptimizeFlat = function ( styleSheetElement ) {
if ( document.querySelectorAll( 'link[href*="thrive_flat.css"]' ).length > 1 ) {
/* disable this flat if we already have one */
styleSheetElement.setAttribute( 'disabled', true )
} else {
/* if this is the first one, make sure he's in head */
if ( styleSheetElement.parentElement.tagName !== 'HEAD' ) {
document.head.append( styleSheetElement )
}
}
}
</script>
<link href="wp-content/uploads/thrive/tcb-base-css-2972-1755248066.css" id="tcb-style-base-thrive_template-2972" media="all" rel="stylesheet" type="text/css"/><style class="tcb-lightspeed-style" id="tcb-style-template-thrive_template-2972" onload="typeof window.lightspeedOptimizeStylesheet === 'function' &amp;&amp; window.lightspeedOptimizeStylesheet()" type="text/css">@media (min-width: 300px){.tve-theme-2972 #wrapper{--footer-background-width: 100%;--top-background-width: 100%;--header-background-width: 100%;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c22ba3"]{margin-top: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c2ebc1"]{top: 28px;left: 10px;float: left;z-index: 3;max-width: 673px;position: absolute !important;padding: 4px 10px 4px 0px !important;margin-top: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c467df"]{border-right: 2px solid var(--tcb-skin-color-1) !important;}.tve-theme-2972 .content-section .section-content{padding: 20px 40px 20px 80px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c805e8"]{text-align: right;--tve-line-height: 1.35em;min-height: 22px;--tve-font-weight: var(--g-bold-weight,bold);--tve-font-size: 68px;}.tve-theme-2972 .content-section .section-background{background-color: transparent !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f89e87f26"]{letter-spacing: 2px;text-transform: uppercase !important;font-size: 10px !important;font-weight: var(--g-bold-weight,bold) !important;color: rgba(0,0,0,0.4) !important;--tcb-applied-color: rgba(0,0,0,0.4) !important;padding-top: 0px !important;margin-top: 0px !important;padding-bottom: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89e8f368"]{margin-top: 0px !important;margin-bottom: 0px !important;padding: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89e8f368"] .tve_social_items{font-size: 12px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89e98101"]{padding: 0px !important;margin-bottom: 12px !important;position: relative !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89eb68c9"]{font-size: 14px;width: 14px;height: 14px;position: relative;float: left;z-index: 3;margin-top: 0px !important;margin-bottom: 0px !important;margin-right: 8px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f89eb68c9"] > :first-child{color: rgba(0,0,0,0.25);}.tve-theme-2972 .content-section [data-css="tve-u-16f89edb649"]{padding: 20px 0px !important;margin-bottom: 20px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89ef6441"]::after{clear: both;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper{width: calc(33.3333% - 13.3333px);}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"] .tcb-button-link{border: none;background-color: transparent !important;padding-right: 24px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"]{margin-left: 0px;padding: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a32"]{margin: 0px 0px 10px !important;background-color: rgb(248,248,248) !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"] > .tcb-flex-col > .tcb-col{justify-content: center;min-height: 70px;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"]{--tve-color: rgb(37,37,39);min-width: 100% !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"] > .tcb-flex-col{padding-left: 0px;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a38"]{margin: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"] a,.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"]{font-size: 16px !important;font-weight: normal !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"]{border-top: 1px solid rgba(0,0,0,0.18);border-bottom: 1px solid rgba(0,0,0,0.18);padding-top: 20px !important;padding-bottom: 20px !important;margin-top: 15px !important;margin-bottom: 0px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"]:hover a,:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"]:hover{color: rgb(0,143,255) !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a34"]{margin-top: 0px !important;margin-bottom: 0px !important;padding: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a35"]{background-image: url("wp-content/uploads/thrive-theme/images/Post-4_featured-150x150-3__q4fd8cb9a.jpg") !important;background-size: cover !important;background-position: 50% 50% !important;background-attachment: scroll !important;background-repeat: no-repeat !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .thrv-content-box [data-css="tve-u-16f8a014a36"]{min-height: 75px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(n+4)){margin-top: 0px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(3n)){margin-right: 20px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(3n){margin-right: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a030d58"]{padding: 0px !important;background-image: none !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a0331a3"]{padding-top: 0px !important;margin-top: 0px !important;padding-bottom: 0px !important;margin-bottom: 0px !important;font-weight: var(--g-bold-weight,bold) !important;color: var(--tcb-skin-color-3) !important;--tcb-applied-color: var$(--tcb-skin-color-3) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"] .tcb-button-link span{color: var(--tve-color,rgb(37,37,39));--tcb-applied-color: rgb(37,37,39);}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"]:hover .tcb-button-link span{color: var(--tve-color,var(--tcb-skin-color-0)) !important;--tcb-applied-color: var$(--tcb-skin-color-0) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"]:hover{--tve-color: var(--tcb-skin-color-0) !important;}.tve-theme-2972 .content-section [data-css="tve-u-171303f9e88"]{margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-17130612c5d"]{border-top: 1px solid rgba(0,0,0,0.12) !important;}.tve-theme-2972 .content-section [data-css="tve-u-172dc113ef3"]{float: none;padding: 0px !important;margin: 0px auto 40px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48e9"]{margin-top: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ea"]{padding-top: 0px !important;padding-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ea"] > .tcb-flex-col > .tcb-col{justify-content: center;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48eb"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ee"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link{letter-spacing: 2px;border-radius: 100px;overflow: hidden;box-shadow: rgba(203,203,203,0.18) 0px 3px 12px 0px;--tve-applied-box-shadow: 0px 3px 12px 0px rgba(203,203,203,0.18);background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;--tve-applied-background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;background-size: auto !important;background-attachment: scroll !important;padding: 25px 40px !important;background-position: 50% 50% !important;background-repeat: no-repeat !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link span{color: rgb(255,255,255);--tcb-applied-color: #fff;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link{font-size: var(--tve-font-size,13px) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]{--tve-font-size: 13px;--tve-text-transform: uppercase;--tve-color: var(--tcb-local-color-804be);--tve-applied---tve-color: var$(--tcb-local-color-804be);--tcb-local-color-804be: var(--tcb-skin-color-0);--tcb-local-color-63c2f: rgb(34,46,62);float: left;z-index: 3;position: relative;min-width: 250px;--tcb-local-color-62516: var(--tcb-local-color-804be) !important;margin-bottom: 0px !important;margin-top: 0px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link span{text-transform: var(--tve-text-transform,uppercase);color: var(--tve-color,var(--tcb-local-color-804be));--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-804be));--tcb-applied-color: var$(--tcb-local-color-804be);}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]:hover .tcb-button-link span{color: var(--tve-color,var(--tcb-local-color-63c2f) ) !important;--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-63c2f) ) !important;--tcb-applied-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]:hover{--tve-color: var(--tcb-local-color-63c2f) !important;--tve-applied---tve-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]:hover .tcb-button-link{box-shadow: rgba(203,203,203,0.18) 0px 14px 40px 0px !important;--tve-applied-box-shadow: 0px 14px 40px 0px rgba(203,203,203,0.18) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link{letter-spacing: 2px;border-radius: 100px;overflow: hidden;box-shadow: rgba(203,203,203,0.18) 0px 3px 12px 0px;--tve-applied-box-shadow: 0px 3px 12px 0px rgba(203,203,203,0.18);background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;--tve-applied-background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;background-size: auto !important;background-attachment: scroll !important;padding: 25px 40px !important;background-position: 50% 50% !important;background-repeat: no-repeat !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link span{color: rgb(255,255,255);--tcb-applied-color: #fff;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link{font-size: var(--tve-font-size,13px) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]{--tve-font-size: 13px;--tve-text-transform: uppercase;--tve-color: var(--tcb-local-color-804be);--tve-applied---tve-color: var$(--tcb-local-color-804be);--tcb-local-color-804be: var(--tcb-skin-color-0);--tcb-local-color-63c2f: rgb(34,46,62);float: right;z-index: 3;position: relative;min-width: 250px;--tcb-local-color-62516: var(--tcb-local-color-804be) !important;margin-bottom: 0px !important;margin-top: 0px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link span{text-transform: var(--tve-text-transform,uppercase);color: var(--tve-color,var(--tcb-local-color-804be));--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-804be));--tcb-applied-color: var$(--tcb-local-color-804be);}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]:hover .tcb-button-link span{color: var(--tve-color,var(--tcb-local-color-63c2f) ) !important;--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-63c2f) ) !important;--tcb-applied-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]:hover{--tve-color: var(--tcb-local-color-63c2f) !important;--tve-applied---tve-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]:hover .tcb-button-link{box-shadow: rgba(203,203,203,0.18) 0px 14px 40px 0px !important;--tve-applied-box-shadow: 0px 14px 40px 0px rgba(203,203,203,0.18) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48f0"]{--tcb-local-color-icon: rgb(34,46,62);--tcb-local-color-var: rgb(34,46,62);--tve-icon-size: 13px;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ed"]{--tcb-local-color-icon: rgb(34,46,62);--tcb-local-color-var: rgb(34,46,62);--tve-icon-size: 13px;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(n+4){margin-top: 20px !important;}.tve-theme-2972 .top-section .section-background{background-size: auto,cover !important;background-position: 50% 50%,50% 50% !important;background-attachment: scroll,scroll !important;background-repeat: no-repeat,no-repeat !important;background-image: linear-gradient(rgba(2,3,4,0.14) 22%,rgba(2,3,4,0.65) 100%),url("wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg") !important;}.tve-theme-2972 .top-section .section-content{display: flex;text-align: center;--tve-color: rgb(255,255,255);justify-content: flex-end;flex-direction: column;min-height: 528px !important;padding: 40px 20px 60px !important;}.tve-theme-2972 .top-section [data-css="tve-u-16ed08ce675"]{padding: 0px 0px 100px !important;margin-bottom: 0px !important;}:not(#tve) .tve-theme-2972 .top-section [data-css="tve-u-16f7f4f617e"]{color: rgb(255,255,255) !important;--tcb-applied-color: rgb(255,255,255) !important;padding-bottom: 0px !important;margin-bottom: 0px !important;font-size: 42px !important;font-weight: var(--g-bold-weight,bold) !important;}.tve-theme-2972 .top-section [data-css="tve-u-1707d75f09d"]{height: 75px;bottom: 0px;fill: rgb(255,255,255);}:not(#layout) .tve-theme-2972 #wrapper{--layout-content-width: 1320px;--layout-background-width: 1320px;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87742"]{max-width: 1320px;min-height: 1px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87741"]{--tcb-local-color-1763d: var(--tcb-skin-color-1);--tcb-local-related-1763d: --tcb-skin-color-1;--tcb-local-default-1763d: rgba(47,139,231,0.5);--tcb-local-color-d62ff: var(--tcb-skin-color-0);--tcb-local-related-d62ff: --tcb-skin-color-0;--tcb-local-default-d62ff: rgb(47,138,231);padding: 20px 40px 10px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95704"]{float: left;z-index: 3;position: relative;--tve-alignment: left;margin-top: 0px !important;margin-bottom: 0px !important;padding: 0px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95709"]::after{clear: both;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95d3a"]{max-width: 79.7%;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95d5f"]{max-width: 20.3%;}.tve-theme-2972 .top-section [data-css="tve-u-18016fd96a6"]{background-color: rgb(22,60,99) !important;--background-color: rgb(22,60,99) !important;--tve-applied-background-color: rgb(22,60,99) !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016fdcc48"]{padding-top: 0px !important;padding-bottom: 0px !important;}.tve-theme-2972 .top-section{margin-top: -125px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016fedd95"]{float: right;z-index: 3;position: relative;--tve-alignment: right;--tcb-local-color-f3080: rgb(255,255,255) !important;--tcb-local-color-f2bba: rgba(255,255,255,0.5) !important;--tcb-local-color-trewq: rgba(255,255,255,0.7) !important;--tcb-local-color-poiuy: rgba(255,255,255,0.35) !important;--tcb-local-color-f83d7: rgba(255,255,255,0.4) !important;--tcb-local-color-frty6: rgba(255,255,255,0.2) !important;--tcb-local-color-flktr: rgba(255,255,255,0.8) !important;margin-top: 5px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016ff5240"]::after{clear: both;}.tve-theme-2972 .top-section [data-css="tve-u-18016fedd95"] .tve_social_items{font-size: 13px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016ff74d3"]{font-size: 13px !important;}:not(#tve) .tve-theme-2972 .top-section :not(#tve) [data-css="tve-u-18017074da8"]:hover svg.tcb-icon,:not(#tve) .tve-theme-2972 .top-section :not(#tve) [data-css="tve-u-18017074da8"]:hover .tve_s_icon .tve_sc_icon{color: rgb(255,179,121) !important;--tve-applied-color: rgb(255,179,121) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-180216a551b"]{font-weight: var(--g-bold-weight,bold) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-198aceccf90"]{font-weight: var(--g-bold-weight,bold) !important;font-size: 15px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-198acecd92e"]{font-weight: var(--g-bold-weight,bold) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-198acf15da0"]{font-size: 15px !important;}}@media (max-width: 1023px){.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper{width: calc(33.3333% - 13.3333px);}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a32"]{margin-bottom: 10px !important;}.tve-theme-2972 .content-section .section-content{padding: 20px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(n+4)){margin-top: 0px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(3n)){margin-right: 20px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(3n){margin-right: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c2ebc1"]{float: none;top: 0px;left: 0px;max-width: 100%;padding-left: 14px !important;margin-top: 0px !important;position: relative !important;margin-bottom: 15px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89ef6441"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c467df"]{border-right: none !important;border-left: 2px solid var(--tcb-skin-color-1) !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c22ba3"]{max-width: 100%;margin-top: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-171303f9e88"]{max-width: 100%;float: left;z-index: 3;position: relative;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-17130439c0e"]::after{clear: both;}.tve-theme-2972 .top-section .section-content{min-height: 487px !important;padding: 40px 40px 60px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87741"]{padding: 40px !important;}}@media (max-width: 767px){.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper{width: calc(100% + 0px);}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(n+2){margin-top: 30px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"]{flex-wrap: nowrap !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .post-wrapper{min-width: 100%;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(n+2)){margin-top: 0px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(n){margin-right: 0px !important;}.tve-theme-2972 .content-section .section-content{padding: 20px 10px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c22ba3"]{margin-top: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c2ebc1"]{float: left;z-index: 3;position: relative;margin-left: auto !important;margin-right: auto !important;padding-top: 2px !important;padding-bottom: 2px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89ef6441"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-171303f9e88"]{margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]{float: none;--tve-font-size: 11px;min-width: 100% !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]{float: none;--tve-font-size: 11px;min-width: 100% !important;margin-top: 10px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link{font-size: var(--tve-font-size,11px) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link{font-size: var(--tve-font-size,11px) !important;}.tve-theme-2972 .top-section .section-content{justify-content: flex-end;display: flex;flex-direction: column;padding: 20px 20px 40px !important;min-height: 329px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87741"]{padding: 30px 20px !important;}.tve-theme-2972 .top-section [data-css="tve-u-16ed08ce675"]{padding-bottom: 50px !important;}:not(#tve) .tve-theme-2972 .top-section [data-css="tve-u-18017085d9b"]{font-size: 24px !important;}:not(#tve) .tve-theme-2972 .top-section [data-css="tve-u-16f7f4f617e"]{font-size: 44px !important;}}</style>
<!-- Google Tag Manager for WordPress by gtm4wp.com -->
<script data-cfasync="false" data-pagespeed-no-defer="">
var gtm4wp_datalayer_name = "dataLayer";
var dataLayer = dataLayer || [];
</script>
<!-- End Google Tag Manager for WordPress by gtm4wp.com -->
<!-- Search Engine Optimization by Rank Math - https://rankmath.com/ -->
<title>Does Spravato Help with Anxiety? What to Expect</title>
<meta content="Does Spravato help with anxiety? Learn how esketamine treats severe anxiety at Options Psychiatry in Reading, PA. Book a confidential consultation today." name="description"/>
<meta content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large" name="robots"/>
<link href="https://www.optionspa.com/does-spravato-help-with-anxiety" rel="canonical"/>
<meta content="en_US" property="og:locale"/>
<meta content="article" property="og:type"/>
<meta content="Does Spravato Help with Anxiety? What to Expect" property="og:title"/>
<meta content="Does Spravato help with anxiety? Learn how esketamine treats severe anxiety at Options Psychiatry in Reading, PA. Book a confidential consultation today." property="og:description"/>
<meta content="https://www.optionspa.com/does-spravato-help-with-anxiety" property="og:url"/>
<meta content="Options Psychiatry" property="og:site_name"/>
<meta content="Spravato" property="article:section"/>
<meta content="2026-09-26T08:00:00-04:00" property="og:updated_time"/>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg" property="og:image"/>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg" property="og:image:secure_url"/>
<meta content="1376" property="og:image:width"/>
<meta content="768" property="og:image:height"/>
<meta content="A stressed woman holding her forehead in front of a laptop while sitting on a couch, dealing with severe anxiety and exhaustion, seeking psychiatric care at Options Psychiatry in Reading, PA" property="og:image:alt"/>
<meta content="image/jpeg" property="og:image:type"/>
<meta content="2026-09-26T08:00:00-04:00" property="article:published_time"/>
<meta content="2026-09-26T08:00:00-04:00" property="article:modified_time"/>
<meta content="summary_large_image" name="twitter:card"/>
<meta content="Does Spravato Help with Anxiety? What to Expect" name="twitter:title"/>
<meta content="Does Spravato help with anxiety? Learn how esketamine treats severe anxiety at Options Psychiatry in Reading, PA. Book a confidential consultation today." name="twitter:description"/>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg" name="twitter:image"/>
<meta content="Written by" name="twitter:label1"/>
<meta content="Dr. Cyntrell Crawford" name="twitter:data1"/>
<meta content="Time to read" name="twitter:label2"/>
<meta content="9 minutes" name="twitter:data2"/>
<!-- /Rank Math WordPress SEO plugin -->
<link href="//fonts.googleapis.com" rel="dns-prefetch"/>





<style id="wp-img-auto-sizes-contain-inline-css" type="text/css">
img:is([sizes=auto i],[sizes^="auto," i]){contain-intrinsic-size:3000px 1500px}
/*# sourceURL=wp-img-auto-sizes-contain-inline-css */
</style>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_6c8df40a.css" rel="stylesheet" type="text/css"/>

<style id="wp-emoji-styles-inline-css" type="text/css">

img.wp-smiley, img.emoji {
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
<link href="wp-includes/css/dist/block-library/style.min__q98f937dc.css" id="wp-block-library-css" media="all" rel="stylesheet" type="text/css"/>
<style id="classic-theme-styles-inline-css" type="text/css">
/*! This file is auto-generated */
.wp-block-button__link{color:#fff;background-color:#32373c;border-radius:9999px;box-shadow:none;text-decoration:none;padding:calc(.667em + 2px) calc(1.333em + 2px);font-size:1.125em}.wp-block-file__button{background:#32373c;color:#fff;text-decoration:none}
/*# sourceURL=/wp-includes/css/classic-themes.min.css */
</style>
<link href="wp-content/plugins/wp-blog-post-layouts/includes/assets/css/build__q8daf52c7.css" id="wpblog-post-layouts-block-style-css" media="all" rel="stylesheet" type="text/css"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_6e650262.css" rel="stylesheet" type="text/css"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_53dc18b2.css" rel="stylesheet" type="text/css"/>





















<script id="jquery-core-js" src="wp-includes/js/jquery/jquery.min__qf43b551b.js" type="text/javascript" defer></script>
<script id="jquery-migrate-js" src="wp-includes/js/jquery/jquery-migrate.min__q558973c0.js" type="text/javascript" defer></script>
<script id="jquery-js-after" type="text/javascript">document.addEventListener('DOMContentLoaded',function(){
/* <![CDATA[ */
!function($){"use strict";$(document).ready(function(){$(this).scrollTop()>100&&$(".hfe-scroll-to-top-wrap").removeClass("hfe-scroll-to-top-hide"),$(window).scroll(function(){$(this).scrollTop()<100?$(".hfe-scroll-to-top-wrap").fadeOut(300):$(".hfe-scroll-to-top-wrap").fadeIn(300)}),$(".hfe-scroll-to-top-wrap").on("click",function(){$("html, body").animate({scrollTop:0},300);return!1})})}(jQuery);
!function($){'use strict';$(document).ready(function(){var bar=$('.hfe-reading-progress-bar');if(!bar.length)return;$(window).on('scroll',function(){var s=$(window).scrollTop(),d=$(document).height()-$(window).height(),p=d? s/d*100:0;bar.css('width',p+'%')});});}(jQuery);

/* ]]> */

});</script>
<script id="jquery-ui-core-js" src="wp-includes/js/jquery/ui/core.min__qb37ee774.js" type="text/javascript" defer></script>
<script id="jquery-ui-menu-js" src="wp-includes/js/jquery/ui/menu.min__qb37ee774.js" type="text/javascript" defer></script>
<script id="wp-dom-ready-js" src="wp-includes/js/dist/dom-ready.min__q5346137b.js" type="text/javascript" defer></script>
<script id="wp-hooks-js" src="wp-includes/js/dist/hooks.min__qaf5f3db4.js" type="text/javascript" defer></script>
<script id="wp-i18n-js" src="wp-includes/js/dist/i18n.min__q1cde93bb.js" type="text/javascript" defer></script>
<script id="wp-i18n-js-after" type="text/javascript">document.addEventListener('DOMContentLoaded',function(){
/* <![CDATA[ */
wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );

/* ]]> */

});</script>
<script id="wp-a11y-js" src="wp-includes/js/dist/a11y.min__q1b1cf71c.js" type="text/javascript" defer></script>
<script id="jquery-ui-autocomplete-js" src="wp-includes/js/jquery/ui/autocomplete.min__qb37ee774.js" type="text/javascript" defer></script>
<script id="imagesloaded-js" src="wp-includes/js/imagesloaded.min__qbb938083.js" type="text/javascript" defer></script>
<script id="masonry-js" src="wp-includes/js/masonry.min__q3a0508bb.js" type="text/javascript" defer></script>
<script id="jquery-masonry-js" src="wp-includes/js/jquery/jquery.masonry.min__qef703437.js" type="text/javascript" defer></script>
<script id="tve_frontend-js-extra" type="text/javascript">
/* <![CDATA[ */
var tve_frontend_options = {"ajaxurl":"https://www.optionspa.com/wp-admin/admin-ajax.php","is_editor_page":"","page_events":"","is_single":"1","social_fb_app_id":"","dash_url":"https://www.optionspa.com/wp-content/plugins/thrive-ultimatum/thrive-dashboard","queried_object":{"ID":5523,"post_author":"4"},"query_vars":{"page":"","name":"how-much-does-tms-cost","certificate_u":""},"$_POST":[],"translations":{"Copy":"Copy","empty_username":"ERROR: The username field is empty.","empty_password":"ERROR: The password field is empty.","empty_login":"ERROR: Enter a username or email address.","min_chars":"At least %s characters are needed","no_headings":"No headings found","registration_err":{"required_field":"\u003Cstrong\u003EError\u003C/strong\u003E: This field is required","required_email":"\u003Cstrong\u003EError\u003C/strong\u003E: Please type your email address","invalid_email":"\u003Cstrong\u003EError\u003C/strong\u003E: The email address isn&#8217;t correct","passwordmismatch":"\u003Cstrong\u003EError\u003C/strong\u003E: Password mismatch"}},"routes":{"posts":"https://www.optionspa.com/wp-json/tcb/v1/posts","video_reporting":"https://www.optionspa.com/wp-json/tcb/v1/video-reporting","courses":"https://www.optionspa.com/wp-json/tva/v1/course_list_element","certificate_search":"https://www.optionspa.com/wp-json/tva/v1/certificate/search","assessments":"https://www.optionspa.com/wp-json/tva/v1/user/assessment","testimonials":"https://www.optionspa.com/wp-json/tcb/v1/testimonials"},"nonce":"52d3aee43c","allow_video_src":"","google_client_id":null,"google_api_key":null,"facebook_app_id":null,"lead_generation_custom_tag_apis":["activecampaign","aweber","convertkit","drip","klicktipp","mailchimp","sendlane","zapier"],"post_request_data":[],"user_profile_nonce":"4c5041a2b9","ip":"14.195.188.138","current_user":[],"post_id":"5523","post_title":"Does Spravato Help with Anxiety? What to Expect","post_url":"https://www.optionspa.com/how-much-does-tms-cost","is_lp":"","conditional_display":{"is_tooltip_dismissed":false}};
//# sourceURL=tve_frontend-js-extra
/* ]]> */
</script>
<script id="tve_frontend-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/general.min__qe79741bf.js" type="text/javascript" defer></script>
<script id="tve_frontend_post-list-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/post-list.min__q011b470d.js" type="text/javascript" defer></script>
<script id="theme-frontend-js-extra" type="text/javascript">
/* <![CDATA[ */
var thrive_front_localize = {"comments_form":{"error_defaults":{"email":"Email address invalid","url":"Website address invalid","required":"Required field missing"}},"routes":{"posts":"https://www.optionspa.com/wp-json/tcb/v1/posts","frontend":"https://www.optionspa.com/wp-json/ttb/v1/frontend"},"tar_post_url":"?tve=true&action=architect&from_theme=1","is_editor":"","ID":"2972","template_url":"?tve=true&action=architect&from_tar=5522","pagination_url":{"template":"https://www.optionspa.com/how-much-does-tms-cost","base":"https://www.optionspa.com/how-much-does-tms-cost"},"sidebar_visibility":[],"is_singular":"1","is_user_logged_in":""};
//# sourceURL=theme-frontend-js-extra
/* ]]> */
</script>
<script id="theme-frontend-js" src="wp-content/themes/thrive-theme/inc/assets/dist/frontend.min__q784709ed.js" type="text/javascript" defer></script>
<script id="libs-frontend-js" src="wp-content/plugins/thrive-comments/assets/js/libs-frontend.min__qe79741bf.js" type="text/javascript" defer></script>
<script id="display-testimonials-tcb-js" src="wp-content/plugins/thrive-ovation/tcb-bridge/frontend/js/display-testimonials-tcb.min__qe79741bf.js" type="text/javascript" defer></script>


<script type="application/ld+json">
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "BlogPosting",
"@id": "https://www.optionspa.com/does-spravato-help-with-anxiety#article",
"isPartOf": {
"@type": "WebPage",
"@id": "https://www.optionspa.com/does-spravato-help-with-anxiety"
},
"headline": "Does Spravato Help with Anxiety? What to Expect",
"description": "Does Spravato help with anxiety? Learn how esketamine treats severe anxiety at Options Psychiatry in Reading, PA. Book a confidential consultation today.",
"mainEntityOfPage": "https://www.optionspa.com/does-spravato-help-with-anxiety",
"datePublished": "2026-09-26T08:00:00-04:00",
"dateModified": "2026-09-26T08:00:00-04:00",
"author": {
"@type": "Person",
"name": "Dr. Cyntrell Crawford",
"jobTitle": "Psychiatrist & Medical Director",
"url": "https://www.optionspa.com/dr-crawford"
},
"publisher": {
"@type": "MedicalBusiness",
"name": "Options Psychiatry",
"url": "https://www.optionspa.com/",
"logo": {
"@type": "ImageObject",
"url": "https://www.optionspa.com/wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY.png"
},
"address": {
"@type": "PostalAddress",
"addressLocality": "Reading",
"addressRegion": "PA",
"addressCountry": "US"
},
"telephone": "(610) 741-6567"
},
"image": {
"@type": "ImageObject",
"url": "https://www.optionspa.com/wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg",
"caption": "A stressed woman holding her forehead in front of a laptop while sitting on a couch, dealing with severe anxiety and exhaustion, seeking psychiatric care at Options Psychiatry in Reading, PA"
},
"keywords": [
"does spravato help with anxiety",
"spravato for anxiety",
"esketamine for anxiety",
"spravato off label anxiety",
"spravato for generalized anxiety disorder",
"esketamine nasal spray for anxiety",
"spravato anxiety relief timeline",
"spravato reading pa",
"spravato therapy berks county",
"can spravato cure anxiety",
"spravato vs ssri for anxiety",
"how does spravato work for anxiety",
"spravato clinic reading pa",
"psychiatrist reading pa",
"options psychiatry reading pa"
]
},
{
"@type": "FAQPage",
"@id": "https://www.optionspa.com/does-spravato-help-with-anxiety#faq",
"mainEntity": [
{
"@type": "Question",
"name": "Is Spravato FDA-approved for anxiety disorders?",
"acceptedAnswer": {
"@type": "Answer",
"text": "No, Spravato is not currently FDA-approved specifically for Generalized Anxiety Disorder or Panic Disorder alone. It is FDA-approved for adults with Treatment-Resistant Depression (TRD) and Major Depressive Disorder with acute suicidal ideation. However, psychiatrists frequently prescribe Spravato off-label for severe anxiety, and patients with comorbid anxiety and depression regularly experience profound anxiety relief during clinical TRD treatment."
}
},
{
"@type": "Question",
"name": "How fast does Spravato reduce anxiety symptoms?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Unlike standard SSRIs and SNRIs that require 4 to 8 weeks to alter monoamine neurotransmitters, Spravato targets the glutamate NMDA pathway. Many patients experience noticeable calming, reduced dread, and lifting of anxious distress within 4 to 24 hours following initial doses, with cumulative benefits building across a standard 8-week treatment protocol."
}
},
{
"@type": "Question",
"name": "Can Spravato make anxiety worse during or after treatment?",
"acceptedAnswer": {
"@type": "Answer",
"text": "During the first 40 to 60 minutes after administration, some patients experience temporary mild dissociation, lightheadedness, or floating sensations. Under medical supervision in a calm environment, these effects are peaceful and resolve within the mandatory 2-hour observation window. Overall, Spravato produces sustained reductions in chronic baseline anxiety."
}
},
{
"@type": "Question",
"name": "Is Spravato therapy covered by insurance for anxiety?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Most commercial health insurance plans and Medicare cover Spravato when prescribed for its FDA-approved indication: Treatment-Resistant Depression (failing two or more antidepressant trials). Because over 70% of TRD patients suffer from severe comorbid anxiety, insurance coverage is commonly secured under the depressive diagnosis after a thorough psychiatric evaluation."
}
},
{
"@type": "Question",
"name": "How does Spravato differ from IV ketamine infusions for anxiety?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Spravato contains esketamine, the purified S-enantiomer of ketamine, delivered as an FDA-approved nasal spray covered by many insurance plans in a certified REMS facility. IV ketamine delivers racemic ketamine intravenously; while clinically effective, IV ketamine remains off-label for psychiatric care and is rarely covered by insurance, requiring substantial out-of-pocket costs."
}
},
{
"@type": "Question",
"name": "Can I take Spravato if I am already taking anxiety medications like SSRIs or Buspar?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. Spravato is FDA-indicated to be administered in conjunction with an oral antidepressant. Many patients remain on their existing maintenance SSRI, SNRI, or buspirone regimen. However, high-dose sedatives or benzodiazepines may be adjusted on treatment days under the guidance of your supervising psychiatrist to avoid blunting neuroplastic effects."
}
},
{
"@type": "Question",
"name": "How do I get evaluated for Spravato treatment at Options Psychiatry in Reading, PA?",
"acceptedAnswer": {
"@type": "Answer",
"text": "You can schedule a comprehensive psychiatric assessment directly with Options Psychiatry in Reading, PA by calling (610) 741-6567 or submitting our online contact form. Our medical team, led by Dr. Cyntrell Crawford, will review your clinical history, prior medication trials, and diagnostic criteria to determine if Spravato or TMS therapy is the ideal path for your recovery."
}
}
]
},
{
"@type": "BreadcrumbList",
"@id": "https://www.optionspa.com/does-spravato-help-with-anxiety#breadcrumb",
"itemListElement": [
{
"@type": "ListItem",
"position": 1,
"name": "Home",
"item": "https://www.optionspa.com/"
},
{
"@type": "ListItem",
"position": 2,
"name": "Blog",
"item": "https://www.optionspa.com/blog"
},
{
"@type": "ListItem",
"position": 3,
"name": "Does Spravato Help with Anxiety?",
"item": "https://www.optionspa.com/does-spravato-help-with-anxiety"
}
]
}
]
}
</script>
<meta content="IQ1dcuJ47hx3D0nkl5e3QOOCEIZ_UU7NBBkRGBNuLN4" name="google-site-verification"/>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_e8c549ae.css" rel="stylesheet" type="text/css"/>


<!-- start Simple Custom CSS and JS -->
<!-- Add HTML code to the header or the footer.

For example, you can use the following code for loading the jQuery library from Google CDN:


or the following one for loading the Bootstrap library from jsDelivr:
<link rel="stylesheet" href="assets-ext/cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<!-- Google Fonts -->

<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="_external/fonts.googleapis.com/css2/index__q179b911d.html" rel="stylesheet"/>
<!-- Font Awesome -->
<link href="_external/cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" media="print" onload="this.media='all'"/>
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
<link href="_external/cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" media="print" onload="this.media='all'"/>
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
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
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());

gtag('config', 'AW-16883360986');
</script>
<!-- Event snippet for Submit lead form conversion page -->
<script>
gtag('event', 'conversion', {'send_to': 'AW-16883360986/kOsaCIuwsqAaENrJzvI-'});
</script>
<!-- Google tag (gtag.js) -->

<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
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
background-color: #03a9f4    }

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
background-color: #03a9f4    }

</style>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-T79WRWW');</script>
<!-- End Google Tag Manager -->
<!-- Google Tag Manager for WordPress by gtm4wp.com -->
<!-- GTM Container placement set to off -->
<script data-cfasync="false" data-pagespeed-no-defer="">
var dataLayer_content = {"pagePostType":"post","pagePostType2":"single-post","pageCategory":["tms-therapy"],"pageAttributes":["options-psychiatry","tms-therapy-for-depression","tms-therapy-in-reading","transcranial-magnetic-stimulation","treatment-resistant-depression"],"pagePostAuthor":"Dr. Cyntrell Crawford"};
dataLayer.push( dataLayer_content );
</script>
<script data-cfasync="false" data-pagespeed-no-defer="">
console.warn && console.warn("[GTM4WP] Google Tag Manager container code placement set to OFF !!!");
console.warn && console.warn("[GTM4WP] Data layer codes are active but GTM container must be loaded using custom coding !!!");
</script>
<!-- End Google Tag Manager for WordPress by gtm4wp.com --><!-- Google Tag Manager -->

<!-- End Google Tag Manager --><style id="thrive-dynamic-css" type="text/css">@media (min-width: 300px){.tve-theme-2972 .top-section .section-background{background-image: linear-gradient(rgba(2, 3, 4, 0.14) 22%, rgba(2, 3, 4, 0.65) 100%), url("wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg") !important;}}</style><style id="tve_global_variables" type="text/css">:root{--tcb-background-author-image:url("_external/secure.gravatar.com/avatar/0047baa95022e0117a11fdd310da4521de7ab91557a0210496da6c384c404e52/index__qb7b91a31.html");--tcb-background-user-image:url();--tcb-background-featured-image-thumbnail:url("wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg");--tcb-skin-color-0:hsla(var(--tcb-theme-main-master-h,210), var(--tcb-theme-main-master-s,77%), var(--tcb-theme-main-master-l,54%), var(--tcb-theme-main-master-a,1));--tcb-skin-color-0-h:var(--tcb-theme-main-master-h,210);--tcb-skin-color-0-s:var(--tcb-theme-main-master-s,77%);--tcb-skin-color-0-l:var(--tcb-theme-main-master-l,54%);--tcb-skin-color-0-a:var(--tcb-theme-main-master-a,1);--tcb-skin-color-1:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 2% ), calc(var(--tcb-theme-main-master-l,54%) - 0% ), 0.5);--tcb-skin-color-1-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-1-s:calc(var(--tcb-theme-main-master-s,77%) + 2% );--tcb-skin-color-1-l:calc(var(--tcb-theme-main-master-l,54%) - 0% );--tcb-skin-color-1-a:0.5;--tcb-skin-color-2:rgb(248, 248, 248);--tcb-skin-color-2-h:0;--tcb-skin-color-2-s:0%;--tcb-skin-color-2-l:97%;--tcb-skin-color-2-a:1;--tcb-skin-color-3:hsla(calc(var(--tcb-theme-main-master-h,210) + 30 ), 85%, 13%, 1);--tcb-skin-color-3-h:calc(var(--tcb-theme-main-master-h,210) + 30 );--tcb-skin-color-3-s:85%;--tcb-skin-color-3-l:13%;--tcb-skin-color-3-a:1;--tcb-skin-color-4:rgb(12, 17, 21);--tcb-skin-color-4-h:206;--tcb-skin-color-4-s:27%;--tcb-skin-color-4-l:6%;--tcb-skin-color-4-a:1;--tcb-skin-color-5:rgb(106, 107, 108);--tcb-skin-color-5-h:210;--tcb-skin-color-5-s:0%;--tcb-skin-color-5-l:41%;--tcb-skin-color-5-a:1;--tcb-skin-color-8:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 2% ), calc(var(--tcb-theme-main-master-l,54%) - 0% ), 0.18);--tcb-skin-color-8-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-8-s:calc(var(--tcb-theme-main-master-s,77%) + 2% );--tcb-skin-color-8-l:calc(var(--tcb-theme-main-master-l,54%) - 0% );--tcb-skin-color-8-a:0.18;--tcb-skin-color-9:hsla(calc(var(--tcb-theme-main-master-h,210) - 3 ), 56%, 96%, 1);--tcb-skin-color-9-h:calc(var(--tcb-theme-main-master-h,210) - 3 );--tcb-skin-color-9-s:56%;--tcb-skin-color-9-l:96%;--tcb-skin-color-9-a:1;--tcb-skin-color-10:hsla(calc(var(--tcb-theme-main-master-h,210) - 21 ), calc(var(--tcb-theme-main-master-s,77%) + 23% ), calc(var(--tcb-theme-main-master-l,54%) + 27% ), 1);--tcb-skin-color-10-h:calc(var(--tcb-theme-main-master-h,210) - 21 );--tcb-skin-color-10-s:calc(var(--tcb-theme-main-master-s,77%) + 23% );--tcb-skin-color-10-l:calc(var(--tcb-theme-main-master-l,54%) + 27% );--tcb-skin-color-10-a:1;--tcb-skin-color-13:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 2% ), calc(var(--tcb-theme-main-master-l,54%) - 18% ), 0.5);--tcb-skin-color-13-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-13-s:calc(var(--tcb-theme-main-master-s,77%) + 2% );--tcb-skin-color-13-l:calc(var(--tcb-theme-main-master-l,54%) - 18% );--tcb-skin-color-13-a:0.5;--tcb-skin-color-14:rgb(230, 230, 230);--tcb-skin-color-14-h:0;--tcb-skin-color-14-s:0%;--tcb-skin-color-14-l:90%;--tcb-skin-color-14-a:1;--tcb-skin-color-16:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), 3%, 36%, 1);--tcb-skin-color-16-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-16-s:3%;--tcb-skin-color-16-l:36%;--tcb-skin-color-16-a:1;--tcb-skin-color-18:hsla(calc(var(--tcb-theme-main-master-h,210) - 1 ), calc(var(--tcb-theme-main-master-s,77%) + 1% ), calc(var(--tcb-theme-main-master-l,54%) - 1% ), 0.8);--tcb-skin-color-18-h:calc(var(--tcb-theme-main-master-h,210) - 1 );--tcb-skin-color-18-s:calc(var(--tcb-theme-main-master-s,77%) + 1% );--tcb-skin-color-18-l:calc(var(--tcb-theme-main-master-l,54%) - 1% );--tcb-skin-color-18-a:0.8;--tcb-skin-color-19:hsla(calc(var(--tcb-theme-main-master-h,210) - 3 ), 56%, 96%, 0.85);--tcb-skin-color-19-h:calc(var(--tcb-theme-main-master-h,210) - 3 );--tcb-skin-color-19-s:56%;--tcb-skin-color-19-l:96%;--tcb-skin-color-19-a:0.85;--tcb-skin-color-20:hsla(calc(var(--tcb-theme-main-master-h,210) - 3 ), 56%, 96%, 0.9);--tcb-skin-color-20-h:calc(var(--tcb-theme-main-master-h,210) - 3 );--tcb-skin-color-20-s:56%;--tcb-skin-color-20-l:96%;--tcb-skin-color-20-a:0.9;--tcb-skin-color-21:hsla(calc(var(--tcb-theme-main-master-h,210) - 210 ), calc(var(--tcb-theme-main-master-s,77%) - 77% ), calc(var(--tcb-theme-main-master-l,54%) + 46% ), 1);--tcb-skin-color-21-h:calc(var(--tcb-theme-main-master-h,210) - 210 );--tcb-skin-color-21-s:calc(var(--tcb-theme-main-master-s,77%) - 77% );--tcb-skin-color-21-l:calc(var(--tcb-theme-main-master-l,54%) + 46% );--tcb-skin-color-21-a:1;--tcb-skin-color-22:rgb(255, 255, 255);--tcb-skin-color-22-h:0;--tcb-skin-color-22-s:0%;--tcb-skin-color-22-l:100%;--tcb-skin-color-22-a:1;--tcb-skin-color-23:rgb(32, 65, 71);--tcb-skin-color-23-h:189;--tcb-skin-color-23-s:37%;--tcb-skin-color-23-l:20%;--tcb-skin-color-23-a:1;--tcb-skin-color-24:rgb(59, 59, 59);--tcb-skin-color-24-h:0;--tcb-skin-color-24-s:0%;--tcb-skin-color-24-l:23%;--tcb-skin-color-24-a:1;--tcb-skin-color-25:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 5% ), calc(var(--tcb-theme-main-master-l,54%) + 8% ), 0.04);--tcb-skin-color-25-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-25-s:calc(var(--tcb-theme-main-master-s,77%) + 5% );--tcb-skin-color-25-l:calc(var(--tcb-theme-main-master-l,54%) + 8% );--tcb-skin-color-25-a:0.04;--tcb-skin-color-26:hsla(calc(var(--tcb-theme-main-master-h,210) + 1 ), calc(var(--tcb-theme-main-master-s,77%) + 6% ), calc(var(--tcb-theme-main-master-l,54%) + 9% ), 0.12);--tcb-skin-color-26-h:calc(var(--tcb-theme-main-master-h,210) + 1 );--tcb-skin-color-26-s:calc(var(--tcb-theme-main-master-s,77%) + 6% );--tcb-skin-color-26-l:calc(var(--tcb-theme-main-master-l,54%) + 9% );--tcb-skin-color-26-a:0.12;--tcb-skin-color-27:hsla(calc(var(--tcb-theme-main-master-h,210) + 10 ), calc(var(--tcb-theme-main-master-s,77%) + 6% ), calc(var(--tcb-theme-main-master-l,54%) + 17% ), 1);--tcb-skin-color-27-h:calc(var(--tcb-theme-main-master-h,210) + 10 );--tcb-skin-color-27-s:calc(var(--tcb-theme-main-master-s,77%) + 6% );--tcb-skin-color-27-l:calc(var(--tcb-theme-main-master-l,54%) + 17% );--tcb-skin-color-27-a:1;--tcb-skin-color-28:hsla(calc(var(--tcb-theme-main-master-h,210) + 2 ), calc(var(--tcb-theme-main-master-s,77%) - 34% ), calc(var(--tcb-theme-main-master-l,54%) + 27% ), 1);--tcb-skin-color-28-h:calc(var(--tcb-theme-main-master-h,210) + 2 );--tcb-skin-color-28-s:calc(var(--tcb-theme-main-master-s,77%) - 34% );--tcb-skin-color-28-l:calc(var(--tcb-theme-main-master-l,54%) + 27% );--tcb-skin-color-28-a:1;--tcb-skin-color-29:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 6% ), calc(var(--tcb-theme-main-master-l,54%) + 10% ), 0.4);--tcb-skin-color-29-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-29-s:calc(var(--tcb-theme-main-master-s,77%) + 6% );--tcb-skin-color-29-l:calc(var(--tcb-theme-main-master-l,54%) + 10% );--tcb-skin-color-29-a:0.4;--tcb-skin-color-30:hsla(calc(var(--tcb-theme-main-master-h,210) - 1 ), calc(var(--tcb-theme-main-master-s,77%) + 5% ), calc(var(--tcb-theme-main-master-l,54%) + 8% ), 0.85);--tcb-skin-color-30-h:calc(var(--tcb-theme-main-master-h,210) - 1 );--tcb-skin-color-30-s:calc(var(--tcb-theme-main-master-s,77%) + 5% );--tcb-skin-color-30-l:calc(var(--tcb-theme-main-master-l,54%) + 8% );--tcb-skin-color-30-a:0.85;--tcb-main-master-h:210;--tcb-main-master-s:77%;--tcb-main-master-l:54%;--tcb-main-master-a:1;--tcb-theme-main-master-h:210;--tcb-theme-main-master-s:77%;--tcb-theme-main-master-l:54%;--tcb-theme-main-master-a:1;}</style><meta content="Elementor 3.35.3; features: e_font_icon_svg, additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-swap" name="generator"/>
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
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_3be575df.css" rel="stylesheet" type="text/css"/><link data-perf-bundle="1" href="wp-content/cache/perf/css/b_ccc6a6ed.css" rel="stylesheet" type="text/css"/><link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="icon" sizes="32x32"/>
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="icon" sizes="192x192"/>
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="apple-touch-icon"/>
<meta content="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" name="msapplication-TileImage"/>
<style id="wp-custom-css" type="text/css">

#testi button, input[type="button"], input[type="reset"], input[type="submit"] {
background: #ff7a14 !important;
color: #fff;

}




@media (min-width: 300px) {
.tve-theme-2972 .top-section {
margin-top: 1px !important;
}
}

#top-headerbaar{
margin-top: -125px !important;
}
</style>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-58G8N9XX"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BlogPosting", "headline": "Does Spravato Help with Anxiety? What to Expect", "mainEntityOfPage": {"@type": "WebPage", "@id": "https://www.optionspa.com/does-spravato-help-with-anxiety"}, "datePublished": "2026-09-26T08:00:00-04:00", "dateModified": "2026-09-26T08:00:00-04:00", "author": {"@type": "Person", "name": "Dr. Cyntrell Crawford", "honorificSuffix": "MD", "jobTitle": "Board-Certified Psychiatrist", "url": "https://www.optionspa.com/dr-crawford"}, "reviewedBy": {"@type": "Person", "name": "Dr. Cyntrell Crawford", "honorificSuffix": "MD", "jobTitle": "Board-Certified Psychiatrist", "url": "https://www.optionspa.com/dr-crawford"}, "publisher": {"@type": "MedicalOrganization", "name": "Options Psychiatry", "url": "https://www.optionspa.com/"}, "image": "https://www.optionspa.com/wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg"}</script>
</head>
<body class="wp-singular post-template-default single single-post postid-5523 single-format-standard wp-theme-thrive-theme ehf-header ehf-footer ehf-template-thrive-theme ehf-stylesheet-thrive-theme tve-theme-2972 thrive-layout-20 elementor-default elementor-kit-4716">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe loading="lazy" height="0" src="https://www.googletagmanager.com/ns.html?id=GTM-T79WRWW" style="display:none;visibility:hidden" width="0"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="hfeed site" id="page">
<?php include __DIR__ . '/includes/header.php'; ?>
<!-- Google Tag Manager (noscript) -->

<!-- End Google Tag Manager (noscript) --><!-- Google Tag Manager (noscript) -->
<noscript><iframe loading="lazy" height="0" src="https://www.googletagmanager.com/ns.html?id=GTM-T79WRWW" style="display:none;visibility:hidden" width="0"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_881bd679.css" rel="stylesheet" type="text/css"/><div class="tcb-style-wrap" id="wrapper"><header class="thrv_wrapper thrv_symbol thrv_header thrv_symbol_65 tve-default-state" id="thrive-header" role="banner"><div class="thrive-shortcode-html thrive-symbol-shortcode tve-default-state" data-symbol-id="65"><link data-perf-bundle="1" href="wp-content/cache/perf/css/b_f1535d5c.css" rel="stylesheet" type="text/css"/><link data-perf-bundle="1" href="wp-content/cache/perf/css/b_3ff09711.css" rel="stylesheet" type="text/css"/><div class="symbol-section-out tve-default-state" data-selector=".symbol-section-out" data-tcb_hover_state_parent="" style=""></div> <div class="symbol-section-in tve-default-state" data-selector=".symbol-section-in" style=""><div class="thrv_wrapper thrv-columns resqurstoapp" data-css="tve-u-17c5a985619" style="--tcb-col-el-width: 165.203;"><div class="tcb-flex-row v-2 tcb--cols--1" data-css="tve-u-17c5a96578d" style=""><div class="tcb-flex-col" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_custom_html_shortcode" data-css="tve-u-17c5a9a8d32" style=""><div class="mobile-booking"> <div class="col-sm-4 col-xs-4"> <div class="book-ap book-ap-bg"><a href="contact">REQUEST A<br/>CONSULTATION</a></div> </div> <div class="col-sm-4 col-xs-4"> <div class="book-ap book-ap-icon"> <a href="" target="_blank" tcxhref="tel:+16107416567" title="Call 6107416567 via 3CX">CALL <i aria-hidden="true" class="fa fa-phone"></i></a> </div> </div> </div></div></div></div></div></div><div class="thrv_wrapper thrv-columns" data-css="tve-u-16eff064345" style="--tcb-col-el-width: 1280;"><div class="tcb-flex-row v-2 m-edit tcb-medium-no-wrap tcb-resized tcb-mobile-wrap tcb--cols--2" data-css="tve-u-16eff063edc" style="padding: 0px !important;"><div class="tcb-flex-col" data-css="tve-u-16eff067282" style=""><div class="tcb-col" style=""><a class="tcb-logo thrv_wrapper" data-css="tve-u-17076c6b956" data-img-style="width: 100%;" href="./" target="_blank"><picture><source media="(min-width:1024px)" srcset="wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY-300x112.png 300w, wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY.png 463w"/><img decoding="async" alt="options logo" height="173" loading="lazy" src="wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY.png" style="width: 100%;" width="463"/></picture></a></div></div><div class="tcb-flex-col" data-css="tve-u-16eff067395" style=""><div class="tcb-col" data-css="tve-u-17c5a1f9ea9" style=""><div class="tcb-clear" data-css="tve-u-177c90d50a6"><div class="thrv_wrapper thrv_widget_menu tve-custom-menu-upgrade tve-menu-template-light-tmp-first da-fold tcb-local-vars-root tve-mobile-side-right tve-regular tve_ea_thrive_lightbox" data-css="tve-u-177c90ace6c" data-tve-switch-icon="tablet,mobile" style=""> <div class="thrive-shortcode-config" style="display: none !important"></div><div class="thrive-shortcode-html thrive-shortcode-html-editable tve_clearfix"> <a class="tve-m-trigger t_tve_horizontal" href="javascript:void(0)"><div class="thrv_wrapper thrv_icon tcb-icon-open"><svg class="tcb-icon" data-name="align-justify" viewbox="0 0 32 32"><path class="st0" d="M0,0v32h32V0H0z M23.5,23.1h-15c-0.7,0-1.3-0.6-1.3-1.3s0.6-1.3,1.3-1.3h15c0.7,0,1.3,0.6,1.3,1.3 S24.2,23.1,23.5,23.1z M23.5,17.3h-15c-0.7,0-1.3-0.6-1.3-1.3s0.6-1.3,1.3-1.3h15c0.7,0,1.3,0.6,1.3,1.3S24.2,17.3,23.5,17.3z M23.5,11.4h-15c-0.7,0-1.3-0.6-1.3-1.3s0.6-1.3,1.3-1.3h15c0.7,0,1.3,0.6,1.3,1.3S24.2,11.4,23.5,11.4z"></path></svg></div><div class="thrv_wrapper thrv_icon tcb-icon-close"><svg class="tcb-icon" data-name="close" viewbox="0 0 32 32"><path class="st0" d="M0,0v32h32V0H0z M22.2,20.4c0.5,0.5,0.5,1.3,0,1.8c-0.2,0.2-0.6,0.4-0.9,0.4s-0.6-0.1-0.9-0.4L16,17.8l-4.4,4.4 c-0.2,0.2-0.6,0.4-0.9,0.4s-0.6-0.1-0.9-0.4c-0.5-0.5-0.5-1.3,0-1.8l4.4-4.4l-4.4-4.4c-0.5-0.5-0.5-1.3,0-1.8s1.3-0.5,1.8,0l4.4,4.4 l4.4-4.4c0.5-0.5,1.3-0.5,1.8,0s0.5,1.3,0,1.8L17.8,16L22.2,20.4z"></path></svg></div></a> <ul class="tve_w_menu tve_horizontal" id="m-177c90ace6b"><li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-74 lvl-0 tcb-excluded-from-group-item" data-id="74" data-item-display-desktop="text" id="menu-item-74"><a class="tcb-menu-item-container tcb--row" href="./"><span class="tcb-menu-item-image menu-item-74-img tve_editable tcb-elem-placeholder">
<span class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image"><use xlink:href="#tcb-icon-image"></use></svg> </span>
</span>
<span class="tve-disabled-text-inner">HOME</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-3052 lvl-0" data-id="3052" data-item-display-desktop="text" id="menu-item-3052"><a class="tcb-menu-item-container tcb--row" href="about-us"><span class="tcb-menu-item-image menu-item-3052-img tve_editable tcb-elem-placeholder">
<span class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image"><use xlink:href="#tcb-icon-image"></use></svg> </span>
</span>
<span class="tve-disabled-text-inner">About Us</span><span class="tve-item-dropdown-trigger"><svg class="tve-dropdown-icon-up" viewbox="0 0 320 512"><path d="M151.5 347.8L3.5 201c-4.7-4.7-4.7-12.3 0-17l19.8-19.8c4.7-4.7 12.3-4.7 17 0L160 282.7l119.7-118.5c4.7-4.7 12.3-4.7 17 0l19.8 19.8c4.7 4.7 4.7 12.3 0 17l-148 146.8c-4.7 4.7-12.3 4.7-17 0z"></path></svg></span></a>
<ul class="sub-menu menu-item-3052-ul">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2983 lvl-1" data-id="2983" data-item-display-desktop="text" id="menu-item-2983"><a href="dr-crawford"><span class="tve-disabled-text-inner">Meet Dr. Crawford Old</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3386 lvl-1" data-id="3386" data-item-display-desktop="text" id="menu-item-3386"><a href="media"><span class="tve-disabled-text-inner">Media</span></a></li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-3036 lvl-0" data-id="3036" data-item-display-desktop="text" id="menu-item-3036"><a class="tcb-menu-item-container tcb--row" href="#"><span class="tcb-menu-item-image menu-item-3036-img tve_editable tcb-elem-placeholder">
<span class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image"><use xlink:href="#tcb-icon-image"></use></svg> </span>
</span>
<span class="tve-disabled-text-inner">Services</span><span class="tve-item-dropdown-trigger"><svg class="tve-dropdown-icon-up" viewbox="0 0 320 512"><path d="M151.5 347.8L3.5 201c-4.7-4.7-4.7-12.3 0-17l19.8-19.8c4.7-4.7 12.3-4.7 17 0L160 282.7l119.7-118.5c4.7-4.7 12.3-4.7 17 0l19.8 19.8c4.7 4.7 4.7 12.3 0 17l-148 146.8c-4.7 4.7-12.3 4.7-17 0z"></path></svg></span></a>
<ul class="sub-menu menu-item-3036-ul">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3039 lvl-1" data-id="3039" data-item-display-desktop="text" id="menu-item-3039"><a href="tms-therapy-reading"><span class="tve-disabled-text-inner">TMS Therapy at Options Old</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3038 lvl-1" data-id="3038" data-item-display-desktop="text" id="menu-item-3038"><a href="medication-management-options"><span class="tve-disabled-text-inner">Medication Management at Options Old</span></a></li>
</ul>
</li>
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-3756 lvl-0" data-id="3756" data-item-display-desktop="text" id="menu-item-3756"><a class="tcb-menu-item-container tcb--row" href="#"><span class="tcb-menu-item-image menu-item-3756-img tve_editable tcb-elem-placeholder">
<span class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image"><use xlink:href="#tcb-icon-image"></use></svg> </span>
</span>
<span class="tve-disabled-text-inner">Patients</span><span class="tve-item-dropdown-trigger"><svg class="tve-dropdown-icon-up" viewbox="0 0 320 512"><path d="M151.5 347.8L3.5 201c-4.7-4.7-4.7-12.3 0-17l19.8-19.8c4.7-4.7 12.3-4.7 17 0L160 282.7l119.7-118.5c4.7-4.7 12.3-4.7 17 0l19.8 19.8c4.7 4.7 4.7 12.3 0 17l-148 146.8c-4.7 4.7-12.3 4.7-17 0z"></path></svg></span></a>
<ul class="sub-menu menu-item-3756-ul">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3751 lvl-1" data-id="3751" data-item-display-desktop="text" id="menu-item-3751"><a href="getstarted"><span class="tve-disabled-text-inner">Get Started</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3755 lvl-1" data-id="3755" data-item-display-desktop="text" id="menu-item-3755"><a href="insurances-accepted"><span class="tve-disabled-text-inner">Insurances Accepted</span></a></li>
</ul>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2982 lvl-0" data-id="2982" data-item-display-desktop="text" id="menu-item-2982"><a class="tcb-menu-item-container tcb--row" href="blog"><span class="tcb-menu-item-image menu-item-2982-img tve_editable tcb-elem-placeholder">
<span class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image"><use xlink:href="#tcb-icon-image"></use></svg> </span>
</span>
<span class="tve-disabled-text-inner">Blog Old</span></a></li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2984 lvl-0" data-id="2984" data-item-display-desktop="text" id="menu-item-2984"><a class="tcb-menu-item-container tcb--row" href="contact"><span class="tcb-menu-item-image menu-item-2984-img tve_editable tcb-elem-placeholder">
<span class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image"><use xlink:href="#tcb-icon-image"></use></svg> </span>
</span>
<span class="tve-disabled-text-inner">Contact Old</span></a></li>
<li class="popmake-3346 menu-item menu-item-type-custom menu-item-object-custom menu-item-80 lvl-0 tcb-excluded-from-group-item" data-id="80" data-item-display-desktop="text" id="menu-item-80"><a class="tcb-menu-item-container tcb--row tve_evt_manager_listen tve_et_click" data-tcb-events='__TCB_EVENT_[{"config":{"l_anim":"instant","l_id":"3952"},"a":"thrive_lightbox","t":"click"}]_TNEVE_BCT__'><span class="tcb-menu-item-image menu-item-80-img tve_editable tcb-elem-placeholder">
<span class="tcb-inline-placeholder-action with-icon">
<svg class="tcb-icon tcb-icon-image"><use xlink:href="#tcb-icon-image"></use></svg> </span>
</span>
<span class="tve-disabled-text-inner">REQUEST A CONSULTATION</span></a></li>
</ul> <div class="tcb-menu-overlay"></div> </div> </div></div></div></div></div></div></div></div></header><div class="theme-section top-section" id="theme-top-section"><div class="section-background"><svg class="svg-shape-bottom" data-css="tve-u-1707d75f09d" data-ct="38730" data-position="bottom" decoration-type="Rounded Corner" id="Layer_1" preserveaspectratio="none" style="" version="1.1" viewbox="0 0 1000 234.7" width="100%" x="0px" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" y="0px">
<style type="text/css">
</style>
<path class="p1707d75f097" d="M1000,2.2L571,172c-60.6,23.6-85.4,22.6-146.2,0L0,0v234.7h1000V2.2z"></path>
</svg></div><div class="section-content"><div class="thrv_wrapper thrv-page-section thrv-lp-block tcb-local-vars-root tcb-window-width top-headerbaar" data-css="tve-u-18016f87741" data-inherit-lp-settings="1" data-keep-css_id="1" data-match-lp-colors="1" id="top-headerbaar" style="" tcb-template-id="3651" tcb-template-name="Benefits Area Block 10"><div class="thrive-group-edit-config" style="display: none !important"></div><div class="thrive-local-colors-config" style="display: none !important"></div>
<div class="tve-page-section-out" data-css="tve-u-18016fd96a6" style=""></div>
<div class="tve-page-section-in tve_empty_dropzone" data-css="tve-u-18016f87742" style=""><div class="thrv_wrapper thrv-columns" style="--tcb-col-el-width: 971;"><div class="tcb-flex-row v-2 tcb-resized tcb--cols--2" data-css="tve-u-18016fdcc48" style=""><div class="tcb-flex-col" data-css="tve-u-18016f95d3a" style=""><div class="tcb-col"><div class="tcb-clear" data-css="tve-u-18016f95709"><div class="thrv_wrapper thrv_custom_html_shortcode" data-css="tve-u-18016f95704" style=""><div class="header-contactlist">
<ul>
<li><a href="tel:6107416567"><i aria-hidden="true" class="fa fa-phone"></i>(610) 741-6567</a></li>
<li><a href="mailto:info@optionspa.com"><i aria-hidden="true" class="fa fa-envelope-o"></i> info@optionspa.com</a></li>
</ul>
</div></div></div></div></div><div class="tcb-flex-col" data-css="tve-u-18016f95d5f" style=""><div class="tcb-col"><div class="tcb-clear" data-css="tve-u-18016ff5240"><div class="thrv_wrapper thrive_author_links thrv_social_custom thrv_social_follow tcb-local-vars-root tcb-custom-branding-social tve_links_style_5" data-css="tve-u-18016fedd95" data-custom-networks="{}" data-icons-identifiers='{"fb":"&lt;svg class="tcb-icon" viewBox="0 0 264 512" data-id="facebook" data-name="" style=""&gt;n            &lt;path d="M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229"&gt;&lt;/path&gt;n        &lt;/svg&gt;"}' style=""><div class="thrive-colors-palette-config" style="display: none !important"></div><div class="tve_social_items tve_social_custom tcb-social-follow tve_links_style_5 tve_social_itb tcb-local-vars-root tve-prevent-content-edit" style="">
<div class="tve_s_item tve_s_fb_share thrv_wrapper tcb-local-vars-root" data-css="tve-u-18017074da8" data-href="https://www.facebook.com/OptionsAddiction" data-name="Facebook page" data-network="fb" data-s="fb_share" data-tcb_hover_state_parent="">
<a class="" data-id="facebook" href="https://www.facebook.com/OptionsAddiction" rel="nofollow" target="_blank">
<span class="tve_s_icon" data-css="tve-u-18016ff74d3" style="">
<svg class="tcb-icon" data-id="facebook" data-name="" style="" viewbox="0 0 264 512">
<path d="M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229"></path>
</svg>
</span>
</a>
</div>
</div>
</div></div></div></div></div></div></div>
</div><div class="thrv_wrapper thrv_text_element" data-css="tve-u-16ed08ce675" style=""><h1 class="" data-css="tve-u-16f7f4f617e" style=""><span class="thrive-shortcode-content" data-attr-link="0" data-css="tve-u-18017085d9b" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_title" data-shortcode-name="Post Title">Does Spravato Help with Anxiety? What to Expect</span></h1></div></div></div><div id="content">
<div class="main-container thrv_wrapper"><div class="theme-section content-section" id="theme-content-section"><div class="section-background"></div><div class="section-content"><grammarly-extension class="dnXmp" data-grammarly-shadow-root="true" style="position: absolute; top: 0px; left: 0px; pointer-events: none; --rem: 16;"></grammarly-extension><grammarly-extension class="dnXmp" data-grammarly-shadow-root="true" style="position: absolute; top: 0px; left: 0px; pointer-events: none; --rem: 16;"></grammarly-extension><grammarly-extension class="dnXmp" data-grammarly-shadow-root="true" style="position: absolute; top: 0px; left: 0px; pointer-events: none; --rem: 16;"></grammarly-extension><grammarly-extension class="dnXmp" data-grammarly-shadow-root="true" style="position: absolute; top: 0px; left: 0px; pointer-events: none; --rem: 16;"></grammarly-extension><div class="tcb-clear" data-css="tve-u-16f89ef6441"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f89c2ebc1" style="">
<div class="tve-content-box-background" data-css="tve-u-16f89c467df" style=""></div>
<div class="tve-cb" data-css="tve-u-16f89c805e8" style=""></div>
</div></div><div class="tcb-clear" data-css="tve-u-17130439c0e"><div class="thrv_wrapper thrv_text_element tcb-local-vars-root" data-css="tve-u-171303f9e88" style=""><h2 class="" data-css="tve-u-180216a551b" style="text-align: left;"><span class="thrive-shortcode-content" data-attr-css="" data-attr-link="1" data-attr-rel="0" data-attr-static-link='{"className":"","href":"#","title":"10 Symptoms You May Need Mental Health Treatment","class":""}' data-attr-target="0" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_title" data-shortcode-name="Post title"><a class="" data-css="" href="#" title="Does Spravato Help with Anxiety? What to Expect">Does Spravato Help with Anxiety? What to Expect</a></span></h2></div></div><div class="thrv_wrapper thrv_text_element op-byline"><div class="tcb-plain-text" data-css="tve-u-198acecd92e" style="">Written and medically reviewed by <a href="/dr-crawford">Dr. Cyntrell Crawford, MD</a> · Updated <time datetime="2026-09-26">Sep 26, 2026</time></div></div><figure class="op-lead-image" style="margin: 0 0 24px;"><img src="https://www.optionspa.com/wp-content/uploads/2026/09/does-spravato-help-with-anxiety.jpg" alt="A stressed woman holding her forehead in front of a laptop while sitting on a couch, dealing with severe anxiety and exhaustion, seeking psychiatric care at Options Psychiatry in Reading, PA" width="2560" height="1440" decoding="async" style="display: block; width: 100%; height: auto; border-radius: 8px;"/></figure><section class="tcb-post-content tcb-shortcode thrv_wrapper" data-css="tve-u-16f89c22ba3">
<div class="kk-star-ratings kksr-auto kksr-align-left kksr-valign-top" data-payload='{"align":"left","id":"5523","slug":"default","valign":"top","ignore":"","reference":"auto","class":"","count":"1","legendonly":"","readonly":"","score":"5","starsonly":"","best":"5","gap":"5","greet":"Rate this post","legend":"5/5 - (1 vote)","size":"24","title":"Does Spravato Help with Anxiety? What to Expect","width":"142.5","_legend":"{score}/{best} - ({count} {votes})","font_factor":"1.25"}'>
<div class="kksr-stars">
<div class="kksr-stars-inactive">
<div class="kksr-star" data-star="1" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" data-star="2" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" data-star="3" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" data-star="4" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" data-star="5" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
</div>
<div class="kksr-stars-active" style="width: 142.5px;">
<div class="kksr-star" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
<div class="kksr-star" style="padding-right: 5px"><div class="kksr-icon" style="width: 24px; height: 24px;"></div></div>
</div>
</div>
<div class="kksr-legend" style="font-size: 19.2px;">5/5 - (1 vote)</div>
</div>

<p>Living with chronic anxiety is deeply exhausting. When your nervous system is stuck in persistent alarm—causing racing thoughts, chest tightness, restlessness, and sudden panic—daily life becomes exhausting. For many adults, standard treatments like Selective Serotonin Reuptake Inhibitors (SSRIs) and benzodiazepines fail to provide lasting relief or carry side effects like emotional blunting and dependence.</p>

<p>As innovative interventional treatments transform psychiatric medicine, patients frequently visit <a href="psychiatrist-in-reading">Options Psychiatry in Reading, PA</a> asking: <strong><em>Does Spravato help with anxiety?</em></strong></p>

<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" style="background-color: #f8f9fa; border-left: 4px solid #163c63; padding: 20px 24px; margin: 25px 0; border-radius: 6px;">
<p style="margin-bottom: 0;"><strong>Quick Answer:</strong> Yes, clinical studies and real-world psychiatric practice show that <strong>Spravato (esketamine nasal spray) can significantly reduce anxiety symptoms</strong>, especially for patients with chronic anxiety alongside treatment-resistant depression (TRD) or generalized anxiety disorder (GAD). While officially FDA-approved for Treatment-Resistant Depression and Major Depressive Disorder with acute suicidal ideation, Spravato targets glutamate NMDA receptors. This repairs damaged synapses, calms hyperactive amygdala fear circuits, and interrupts repetitive worry loops within hours or days rather than weeks. In Pennsylvania, patients can receive certified Spravato therapy under medical supervision at <a href="spravato-therapy">Options Psychiatry in Reading, PA</a>.</p>
</div>

<p>To determine if Spravato is appropriate for you, explore how esketamine differs from traditional antidepressants, the role of off-label clinical practice, and our treatment protocols under board-certified psychiatrist <a href="dr-crawford">Dr. Cyntrell Crawford</a>.</p>

<h2 class="wp-block-heading">Understanding Spravato (Esketamine): FDA Approval vs. Off-Label Anxiety Use</h2>

<p>Spravato is the commercial brand name for <strong>esketamine</strong>, the S-enantiomer of ketamine. In 2019, the U.S. Food and Drug Administration (FDA) approved Spravato for adults with <a href="https://en.wikipedia.org/wiki/Esketamine" target="_blank" rel="noopener noreferrer">Treatment-Resistant Depression (TRD)</a>—defined as depression that has failed to improve after trying at least two different antidepressant medications. In 2020, the FDA approved Spravato for Major Depressive Disorder with acute suicidal thoughts.</p>

<p>Where does anxiety fit into this clinical framework?</p>

<p>In clinical psychiatry, mood and anxiety disorders frequently co-occur. Research indicates that between <strong>60% and 75% of adults diagnosed with depression also experience clinically significant anxiety</strong>, including <a href="anxiety">Generalized Anxiety Disorder (GAD)</a>, Social Anxiety Disorder, or Panic Disorder. Psychiatrists classify this condition as <em>anxious depression</em>. Individuals with anxious depression face greater impairment and medication resistance.</p>

<p>While the pharmaceutical manufacturer has not sought an isolated FDA approval exclusively for GAD, psychiatrists regularly prescribe Spravato for anxious depression. Clinicians also utilize evidence-based <strong>off-label prescribing</strong> for refractory anxiety when first-line medications fail. Off-label prescribing is a lawful, established psychiatric practice where an FDA-approved drug is prescribed based on peer-reviewed clinical research and neurobiological rationale.</p>

<h2 class="wp-block-heading">The Neurobiology: How Spravato Works in the Anxious Brain</h2>

<p>The reason Spravato succeeds where traditional medications often fail lies in its unique neurochemical target. Traditional medications and esketamine utilize fundamentally different biological pathways:</p>

<h3 class="wp-block-heading">1. Moving Beyond the Monoamine Hypothesis</h3>
<p>For decades, psychiatry focused on the monoamine hypothesis, assuming anxiety stemmed solely from serotonin or norepinephrine deficits. Medications like Lexapro, Zoloft, or Effexor attempt to boost these neurotransmitters slowly, often requiring 4 to 8 weeks, with roughly one-third of patients never achieving remission. Learn more in our article on <a href="does-anxiety-get-worse-over-time">whether anxiety gets worse over time</a>.</p>

<h3 class="wp-block-heading">2. NMDA Receptor Antagonism &amp; Glutamate Signaling</h3>
<p>Spravato bypasses monoamines entirely. It acts as an antagonist at <strong>N-methyl-D-aspartate (NMDA) receptors</strong> on GABAergic interneurons. By temporarily blocking these receptors, Spravato triggers a controlled surge of <strong>glutamate</strong>—the brain's primary excitatory neurotransmitter responsible for synaptic plasticity and emotional regulation.</p>

<h3 class="wp-block-heading">3. AMPA Activation and BDNF Synaptogenesis</h3>
<p>This transient glutamate burst stimulates post-synaptic <strong>AMPA receptors</strong>, prompting the release of <strong>Brain-Derived Neurotrophic Factor (BDNF)</strong>. BDNF acts as molecular fertilizer for neurons, stimulating rapid <em>synaptogenesis</em>—the physical repair and regrowth of dendritic spines that chronic stress, elevated cortisol, and anxiety have damaged in the prefrontal cortex and hippocampus.</p>

<h3 class="wp-block-heading">4. Calming the Amygdala and Resetting the Default Mode Network (DMN)</h3>
<p>Chronic anxiety causes functional dysregulation in two critical brain regions: the <strong>amygdala</strong> (the fear alarm center) and the <strong>Default Mode Network (DMN)</strong> (the neural network responsible for rumination and catastrophic self-talk). Neuroimaging demonstrates that Spravato rapidly quiets DMN hyper-connectivity while restoring prefrontal cortical oversight of the amygdala, breaking entrenched panic loops within hours.</p>

<h2 class="wp-block-heading">Types of Anxiety That May Benefit from Spravato</h2>

<p>Because Spravato rebuilds neural pathways and dampens fear reactivity, clinical benefits appear across several anxiety disorders:</p>

<ul class="wp-block-list">
<li><strong>Comorbid Anxious Depression:</strong> For patients whose depression is accompanied by psychic agitation, motor restlessness, and panic, Spravato frequently produces rapid, concurrent reductions in both mood and anxiety scales.</li>
<li><strong>Treatment-Resistant Generalized Anxiety Disorder (GAD):</strong> Patients who have tried multiple SSRIs, SNRIs, and buspirone without relief often find that esketamine significantly decreases constant muscle tension, racing thoughts, and persistent dread.</li>
<li><strong>Social Anxiety Disorder (SAD):</strong> Severe social phobia stems from rigid fear conditioning. By enhancing neuroplasticity, esketamine helps soften threat overestimation and facilitates social comfort.</li>
<li><strong>Trauma-Related Anxiety and PTSD:</strong> Chronic psychological trauma compromises cognitive processing and hyper-activates the nervous system—a reality we explore in our guide on <a href="does-ptsd-cause-memory-loss">whether PTSD causes memory loss</a>. Spravato helps calm trauma-induced hyperarousal and panic.</li>
</ul>

<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" style="background: linear-gradient(135deg, #163c63 0%, #2f8be7 100%); color: #ffffff; padding: 28px 24px; border-radius: 8px; text-align: center; margin: 30px 0; box-shadow: 0 4px 15px rgba(22, 60, 99, 0.2);">
<h3 style="color: #ffffff; margin-top: 0; font-size: 22px;">Struggling with Severe Anxiety That Hasn't Responded to Medication?</h3>
<p style="color: #e6f0fa; font-size: 16px; max-width: 720px; margin: 0 auto 15px;">You don't have to navigate persistent anxiety alone. Options Psychiatry in Reading, PA offers certified Spravato therapy and comprehensive psychiatric assessments.</p>
<p style="margin-bottom: 0;"><a href="contact" style="background-color: #ff9d42; color: #ffffff; padding: 12px 30px; border-radius: 50px; font-weight: bold; font-size: 15px; text-decoration: none; display: inline-block; transition: all 0.3s ease;">Schedule a Confidential Consultation</a></p>
</div>

<h2 class="wp-block-heading">Spravato vs. Traditional Anxiety Treatments: A Clinical Comparison</h2>

<p>Understanding where Spravato fits alongside existing psychiatric treatments helps clarify its unique therapeutic value:</p>

<div class="thrv_wrapper" style="overflow-x: auto; margin: 25px 0;">
<table style="width: 100%; border-collapse: collapse; font-size: 15px; text-align: left; background-color: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden;">
<thead>
<tr style="background-color: #163c63; color: #ffffff;">
<th style="padding: 12px 16px; border: 1px solid #dee2e6; font-weight: 600;">Treatment Modality</th>
<th style="padding: 12px 16px; border: 1px solid #dee2e6; font-weight: 600;">Primary Mechanism</th>
<th style="padding: 12px 16px; border: 1px solid #dee2e6; font-weight: 600;">Onset of Action</th>
<th style="padding: 12px 16px; border: 1px solid #dee2e6; font-weight: 600;">Dependency Risk</th>
<th style="padding: 12px 16px; border: 1px solid #dee2e6; font-weight: 600;">Clinical Setting</th>
</tr>
</thead>
<tbody>
<tr style="border-bottom: 1px solid #dee2e6;">
<td style="padding: 11px 16px; font-weight: bold; color: #163c63;">Spravato (Esketamine)</td>
<td style="padding: 11px 16px;">NMDA antagonism, glutamate release, rapid BDNF synaptogenesis.</td>
<td style="padding: 11px 16px; color: #0d8a4e; font-weight: bold;">Hours to Days</td>
<td style="padding: 11px 16px;">Low (tightly monitored in-office medical protocol)</td>
<td style="padding: 11px 16px;">In-office nasal spray with 2-hour medical observation.</td>
</tr>
<tr style="background-color: #fbfcfd; border-bottom: 1px solid #dee2e6;">
<td style="padding: 11px 16px; font-weight: bold; color: #163c63;">SSRIs / SNRIs</td>
<td style="padding: 11px 16px;">Inhibits serotonin and norepinephrine reuptake.</td>
<td style="padding: 11px 16px;">4 to 8 Weeks</td>
<td style="padding: 11px 16px;">Low (discontinuation syndrome possible)</td>
<td style="padding: 11px 16px;">Daily oral medication taken at home.</td>
</tr>
<tr style="border-bottom: 1px solid #dee2e6;">
<td style="padding: 11px 16px; font-weight: bold; color: #163c63;">Benzodiazepines (e.g. Xanax)</td>
<td style="padding: 11px 16px;">GABA-A receptor positive modulation (CNS depressant).</td>
<td style="padding: 11px 16px; color: #0d8a4e; font-weight: bold;">20 to 45 Minutes</td>
<td style="padding: 11px 16px; color: #c0392b; font-weight: bold;">High (tolerance, dependence, addiction risks)</td>
<td style="padding: 11px 16px;">Oral tablet; risk of cognitive impairment and rebound panic.</td>
</tr>
<tr style="background-color: #fbfcfd; border-bottom: 1px solid #dee2e6;">
<td style="padding: 11px 16px; font-weight: bold; color: #163c63;">TMS Therapy</td>
<td style="padding: 11px 16px;">Pulsed magnetic fields stimulate underactive prefrontal cortex.</td>
<td style="padding: 11px 16px;">2 to 4 Weeks</td>
<td style="padding: 11px 16px; color: #0d8a4e; font-weight: bold;">Zero (non-pharmacological neuromodulation)</td>
<td style="padding: 11px 16px;">In-office daily sessions (~20 min); no downtime.</td>
</tr>
<tr style="border-bottom: 1px solid #dee2e6;">
<td style="padding: 11px 16px; font-weight: bold; color: #163c63;">Buspirone (Buspar)</td>
<td style="padding: 11px 16px;">Serotonin 5-HT1A partial receptor agonist.</td>
<td style="padding: 11px 16px;">2 to 4 Weeks</td>
<td style="padding: 11px 16px;">Zero</td>
<td style="padding: 11px 16px;">Daily oral tablet taken two to three times daily.</td>
</tr>
</tbody>
</table>
</div>

<p>Spravato delivers the <strong>rapid relief</strong> associated with acute sedatives, but achieves this by <strong>repairing neural pathways</strong> without dependency risks. Learn more in our comparison of <a href="tms-therapy-vs-spravato">TMS Therapy vs. Spravato</a>.</p>

<h2 class="wp-block-heading">What to Expect During a Spravato Treatment Session</h2>

<p>Because Spravato is regulated under an FDA Risk Evaluation and Mitigation Strategy (REMS), it is never dispensed at a retail pharmacy for home use. Every session occurs in a certified psychiatric center under medical supervision.</p>

<p>Here is what patients experience during a Spravato session at our <a href="psychiatrist-in-reading">Reading, PA mental health clinic</a>:</p>

<h3 class="wp-block-heading">1. Baseline Assessment &amp; Suite Preparation</h3>
<p>Upon arrival, clinical staff check your baseline vital signs. You are escorted into a quiet, private comfort suite with dimmed lighting and reclining seating designed to minimize sensory stimulation.</p>

<h3 class="wp-block-heading">2. Guided Self-Administration</h3>
<p>Under medical supervision, you self-administer the nasal spray device (delivering 56 mg or 84 mg across two or three devices spaced five minutes apart), guided by our clinical team.</p>

<h3 class="wp-block-heading">3. Two-Hour In-Office Observation</h3>
<p>You rest comfortably during the mandatory two-hour monitoring period while peak therapeutic effects occur. Patients experience deep relaxation and mild perceptual softening that peaks at 40 minutes and resolves prior to departure.</p>

<h3 class="wp-block-heading">4. Safe Discharge &amp; Timeline</h3>
<p>After vitals are rechecked and alertness is confirmed, you are discharged to a designated driver (no driving until the next morning). The standard protocol includes two sessions weekly for weeks 1–4, one weekly for weeks 5–8, and maintenance thereafter. Learn more in our guide on <a href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide">how to get evaluated for Spravato therapy</a>.</p>

<h2 class="wp-block-heading">Who Is a Good Candidate for Spravato?</h2>

<p>Spravato is intended for moderate to severe psychiatric symptoms that have resisted conventional care. You may be an ideal candidate if:</p>

<ul class="wp-block-list">
<li>You are an adult aged 18+ diagnosed with Major Depressive Disorder or treatment-resistant depression with prominent anxiety or panic features.</li>
<li>You have tried at least two different antidepressant medications without achieving adequate relief.</li>
<li>You seek a rapid-acting intervention that avoids daily sedative dependence.</li>
<li>You can commit to the in-office treatment protocol and arrange safe transportation home.</li>
</ul>

<p><strong>Medical Contraindications:</strong> Spravato is not clinically appropriate for individuals with aneurysmal vascular disease, arteriovenous malformations, history of intracerebral hemorrhage, uncontrolled severe hypertension, or current pregnancy/breastfeeding. A comprehensive psychiatric evaluation with <a href="dr-crawford">Dr. Cyntrell Crawford</a> ensures all medical factors are safely assessed.</p>

<h2 class="wp-block-heading">Does Health Insurance Cover Spravato for Anxiety?</h2>

<p>Insurance coverage depends on formal diagnostic coding. Because Spravato holds official FDA approval for <strong>Treatment-Resistant Depression (TRD)</strong>, commercial insurers and Medicare cover the medication and observation when TRD criteria are met (failure of 2+ antidepressants).</p>

<p>Because most individuals with severe anxiety also meet clinical criteria for depression, our intake team helps verify eligibility under TRD guidelines, securing coverage while alleviating anxiety. For complete details, see our guide on <a href="is-spravato-covered-by-insurance">whether Spravato is covered by insurance</a>.</p>

<h2 class="wp-block-heading">Comprehensive Mental Health Care at Options Psychiatry in Reading, PA</h2>

<p>Lasting emotional stability is best achieved through integrated care. At Options Psychiatry, we combine Spravato with comprehensive psychiatric support:</p>

<ul class="wp-block-list">
<li><strong>Integrative Psychotherapy:</strong> Following Spravato, the brain enters a window of heightened neuroplasticity. Partnering with counselors, such as through our community partners at <a href="pennsylvania-counseling-services">Pennsylvania Counseling Services</a>, helps reinforce new coping patterns and emotional resilience.</li>
<li><strong>Expert Medication Management:</strong> Our psychiatric team provides ongoing <a href="medication-management-options">medication management</a> to ensure your oral medications complement your Spravato protocol.</li>
<li><strong>Transcranial Magnetic Stimulation (TMS):</strong> For patients who prefer a non-pharmacological neuromodulation option, <a href="tms-therapy-reading">TMS Therapy</a> uses magnetic pulses to stimulate prefrontal networks. Learn more at our specialized <a href="tms-therapy-reading">TMS therapy clinic in Reading, PA</a>.</li>
<li><strong>Somatic and Lifestyle Strategies:</strong> We assist patients in establishing restorative sleep routines, breathwork grounding, and stress-reduction habits that maintain autonomic stability.</li>
</ul>

<h2 class="wp-block-heading">Frequently Asked Questions About Spravato and Anxiety</h2>

<h3 class="wp-block-heading">1. Is Spravato FDA-approved for anxiety disorders?</h3>
<p>No. Spravato is FDA-approved for Treatment-Resistant Depression (TRD) and Major Depressive Disorder with acute suicidal ideation. However, because over 70% of TRD patients suffer from severe anxiety, psychiatrists frequently prescribe Spravato off-label for refractory anxiety, and patients consistently experience significant anxiety reduction during treatment.</p>

<h3 class="wp-block-heading">2. How fast does Spravato reduce anxiety symptoms?</h3>
<p>Unlike standard SSRIs and SNRIs that require 4 to 8 weeks, Spravato targets glutamate receptors to stimulate rapid synaptogenesis. Many patients report marked reductions in physical panic and racing thoughts within 4 to 24 hours of their initial sessions, with cumulative benefits building over 8 weeks.</p>

<h3 class="wp-block-heading">3. Can Spravato make anxiety worse during or after treatment?</h3>
<p>During the first 45 minutes of a session, patients may experience mild, transient dissociative sensations. In our calming clinical suites under continuous medical supervision, these sensations are peaceful and resolve within the mandatory 2-hour observation window. Overall, Spravato substantially decreases baseline anxiety over time.</p>

<h3 class="wp-block-heading">4. Is Spravato therapy covered by insurance for anxiety?</h3>
<p>Insurers cover Spravato when prescribed for Treatment-Resistant Depression (failing two or more antidepressants). Because most individuals with severe anxiety also meet clinical criteria for TRD, patients routinely qualify for insurance coverage while achieving major anxiety symptom relief.</p>

<h3 class="wp-block-heading">5. How does Spravato differ from IV Ketamine infusions for anxiety?</h3>
<p>Spravato contains esketamine nasal spray, which is FDA-approved and covered by most major health insurance plans in certified REMS clinics. In contrast, IV ketamine infusions remain off-label for psychiatric conditions and are rarely covered by insurance, requiring thousands in out-of-pocket expenses.</p>

<h3 class="wp-block-heading">6. Can I take Spravato if I am already taking anxiety medications like SSRIs or Buspar?</h3>
<p>Yes. Spravato is FDA-indicated to be taken alongside an oral antidepressant. Patients generally maintain their current maintenance medications, though high-dose sedatives or benzodiazepines may be adjusted on treatment days to ensure optimal neuroplastic benefits.</p>

<h3 class="wp-block-heading">7. How do I get evaluated for Spravato treatment at Options Psychiatry in Reading, PA?</h3>
<p>Contact Options Psychiatry in Reading, PA by calling <a href="tel:6107416567">(610) 741-6567</a> or submitting our online confidential form. Our clinical team will evaluate your treatment history, confirm insurance eligibility, and create a personalized recovery roadmap.</p>

<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" style="background: linear-gradient(135deg, #163c63 0%, #2f8be7 100%); color: #ffffff; padding: 32px 28px; border-radius: 10px; text-align: center; margin: 38px 0; box-shadow: 0 4px 20px rgba(22, 60, 99, 0.25);">
<h3 style="color: #ffffff; margin-top: 0; font-size: 24px;">Reclaim Calm &amp; Freedom from Chronic Anxiety</h3>
<p style="color: #e6f0fa; font-size: 17px; max-width: 760px; margin: 0 auto 18px;">You do not have to spend another day overwhelmed by anxiety and failed medications. At Options Psychiatry in Reading, PA, Dr. Cyntrell Crawford and our dedicated clinical team provide advanced, FDA-compliant Spravato therapy in a warm, supportive setting.</p>
<p style="margin-bottom: 0;"><a href="contact" style="background-color: #ff9d42; color: #ffffff; padding: 13px 32px; border-radius: 50px; font-weight: bold; font-size: 16px; text-decoration: none; display: inline-block; box-shadow: 0 4px 10px rgba(0,0,0,0.15); transition: transform 0.2s ease;">Schedule Your Spravato Consultation Today</a></p>
</div>
</section><div class="thrv_wrapper thrive_prev_next tcb-compact-element tcb-local-vars-root" data-css="tve-u-172dc113ef3" data-ct="thrive_prev_next-qbebs7" data-ct-name="Previous Next Template 02" style="">
<div class="thrive-colors-palette-config" style="display: none !important"></div>
<div class="thrive-prev-next-container">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-1746d2d48e9" style="--tcb-col-el-width: 595.703;">
<div class="tcb-flex-row" data-css="tve-u-1746d2d48ea" style="">
<div class="wrapper-shortcode tcb-flex-col ui-resizable" data-shortcode="thrive_prev_column">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-1746d2d48eb"><div class="thrv_wrapper thrv-button thrv-button-v2 tcb-local-vars-root thrv-prev-next-button tcb-with-icon tcb_post_prev_link" data-button-style="btn-tpl-61034" data-css="tve-u-1746d2d48ec" data-tcb_hover_state_parent="" style=""><div class="thrive-colors-palette-config" style="display: none !important"></div>
<a class="tcb-button-link tve-dynamic-link" dynamic-postlink="tcb_post_prev_link" href="does-ptsd-cause-memory-loss" style=""><span class="tcb-button-icon" style="">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display tcb-local-vars-root" data-css="tve-u-1746d2d48ed" data-tcb_hover_state_parent="" style=""><svg class="tcb-icon" data-id="icon-angle-double-left-solid" data-name="" viewbox="0 0 448 512"><path d="M223.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L319.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L393.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34zm-192 34l136 136c9.4 9.4 24.6 9.4 33.9 0l22.6-22.6c9.4-9.4 9.4-24.6 0-33.9L127.9 256l96.4-96.4c9.4-9.4 9.4-24.6 0-33.9L201.7 103c-9.4-9.4-24.6-9.4-33.9 0l-136 136c-9.5 9.4-9.5 24.6-.1 34z"></path></svg></div>
</span>
<span class="tcb-button-texts" style="">
<span class="tcb-button-text thrv-inline-text" style="">Previous Article</span>
</span>
</a>
</div></div>
</div>
</div>
<div class="wrapper-shortcode tcb-flex-col ui-resizable" data-shortcode="thrive_next_column">
<div class="tcb-col" style="">
<div class="tcb-clear" data-css="tve-u-1746d2d48ee"><div class="thrv_wrapper thrv-button thrv-button-v2 tcb-local-vars-root thrv-prev-next-button tcb-with-icon tcb-excluded-from-group-item tcb-flip tcb_post_next_link" data-button-size="s" data-button-style="btn-tpl-61034" data-css="tve-u-1746d2d48ef" data-tcb_hover_state_parent="" style=""><div class="thrive-colors-palette-config" style="display: none !important"></div>
<a class="tcb-button-link tve-dynamic-link" dynamic-postlink="tcb_post_next_link" href="how-to-get-evaluated-for-spravato-therapy-a-complete-guide" style=""><span class="tcb-button-icon" style="">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display tcb-local-vars-root" data-css="tve-u-1746d2d48f0" data-tcb_hover_state_parent="" style=""><svg class="tcb-icon" data-id="icon-angle-double-right-solid" data-name="" viewbox="0 0 448 512"><path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z"></path></svg></div>
</span>
<span class="tcb-button-texts" style="">
<span class="tcb-button-text thrv-inline-text" style="">Next Article</span>
</span>
</a>
</div></div>
</div>
</div>
</div>
</div>
</div>
</div><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f89edb649" style="">
<div class="tve-content-box-background" data-css="tve-u-17130612c5d" style=""></div>
<div class="tve-cb"><div class="thrv_wrapper thrv_icon tcb-icon-display" data-css="tve-u-16f89eb68c9" data-float-d="1" style=""><svg class="tcb-icon" data-id="icon-share-alt-solid" data-name="" style="" viewbox="0 0 448 512">
<path d="M352 320c-22.608 0-43.387 7.819-59.79 20.895l-102.486-64.054a96.551 96.551 0 0 0 0-41.683l102.486-64.054C308.613 184.181 329.392 192 352 192c53.019 0 96-42.981 96-96S405.019 0 352 0s-96 42.981-96 96c0 7.158.79 14.13 2.276 20.841L155.79 180.895C139.387 167.819 118.608 160 96 160c-53.019 0-96 42.981-96 96s42.981 96 96 96c22.608 0 43.387-7.819 59.79-20.895l102.486 64.054A96.301 96.301 0 0 0 256 416c0 53.019 42.981 96 96 96s96-42.981 96-96-42.981-96-96-96z"></path>
</svg></div><div class="thrv_wrapper thrv_text_element" data-css="tve-u-16f89e98101" style=""><p data-css="tve-u-16f89e87f26">share this</p></div><div class="thrv_wrapper thrv_social_custom thrv_social" data-counts="" data-css="tve-u-16f89e8f368" data-min_shares="0" style="">
<div class="tve_social_items tve_social_custom tve_style_4 tve_social_cb">
<div class="tve_s_item tve_s_fb_share" data-href="https://www.optionspa.com/how-much-does-tms-cost" data-label="Share" data-s="fb_share">
<a class="tve_s_link" href="javascript:void(0)"><span class="tve_s_icon thrv-svg-icon"><svg class="tcb-facebook" viewbox="0 0 16 28" xmlns="http://www.w3.org/2000/svg"><path d="M14.984 0.187v4.125h-2.453q-1.344 0-1.813 0.562t-0.469 1.687v2.953h4.578l-0.609 4.625h-3.969v11.859h-4.781v-11.859h-3.984v-4.625h3.984v-3.406q0-2.906 1.625-4.508t4.328-1.602q2.297 0 3.563 0.187z"></path></svg></span><span class="tve_s_text">Share</span><span class="tve_s_count">0</span></a>
</div><div class="tve_s_item tve_s_t_share" data-href="https://www.optionspa.com/how-much-does-tms-cost" data-label="Tweet" data-s="t_share">
<a class="tve_s_link" href="javascript:void(0)"><span class="tve_s_icon thrv-svg-icon"><svg class="tcb-twitter" viewbox="0 0 26 28" xmlns="http://www.w3.org/2000/svg"><path d="M25.312 6.375q-1.047 1.531-2.531 2.609 0.016 0.219 0.016 0.656 0 2.031-0.594 4.055t-1.805 3.883-2.883 3.289-4.031 2.281-5.047 0.852q-4.234 0-7.75-2.266 0.547 0.063 1.219 0.063 3.516 0 6.266-2.156-1.641-0.031-2.938-1.008t-1.781-2.492q0.516 0.078 0.953 0.078 0.672 0 1.328-0.172-1.75-0.359-2.898-1.742t-1.148-3.211v-0.063q1.062 0.594 2.281 0.641-1.031-0.688-1.641-1.797t-0.609-2.406q0-1.375 0.688-2.547 1.891 2.328 4.602 3.727t5.805 1.555q-0.125-0.594-0.125-1.156 0-2.094 1.477-3.57t3.57-1.477q2.188 0 3.687 1.594 1.703-0.328 3.203-1.219-0.578 1.797-2.219 2.781 1.453-0.156 2.906-0.781z"></path></svg></span><span class="tve_s_text">Tweet</span><span class="tve_s_count">0</span></a>
</div><div class="tve_s_item tve_s_pin_share" data-href="https://www.optionspa.com/how-much-does-tms-cost" data-label="Pin" data-s="pin_share">
<a class="tve_s_link" href="javascript:void(0)"><span class="tve_s_icon thrv-svg-icon"><svg class="tcb-pinterest" viewbox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M16 0c-8.837 0-16 7.163-16 16 0 6.778 4.217 12.568 10.169 14.899-0.14-1.266-0.266-3.208 0.055-4.59 0.291-1.249 1.876-7.953 1.876-7.953s-0.479-0.958-0.479-2.375c0-2.225 1.29-3.886 2.895-3.886 1.365 0 2.024 1.025 2.024 2.254 0 1.373-0.874 3.425-1.325 5.327-0.377 1.593 0.799 2.892 2.369 2.892 2.844 0 5.030-2.999 5.030-7.327 0-3.831-2.753-6.509-6.683-6.509-4.552 0-7.225 3.415-7.225 6.943 0 1.375 0.53 2.85 1.191 3.651 0.131 0.158 0.15 0.297 0.111 0.459-0.121 0.506-0.391 1.593-0.444 1.815-0.070 0.293-0.232 0.355-0.535 0.214-1.998-0.93-3.248-3.852-3.248-6.198 0-5.047 3.667-9.682 10.572-9.682 5.55 0 9.864 3.955 9.864 9.241 0 5.514-3.477 9.952-8.302 9.952-1.621 0-3.145-0.842-3.667-1.837 0 0-0.802 3.055-0.997 3.803-0.361 1.39-1.337 3.132-1.989 4.195 1.497 0.463 3.088 0.713 4.738 0.713 8.836-0 16-7.163 16-16s-7.163-16-16-16z"></path></svg></span><span class="tve_s_text">Pin</span><span class="tve_s_count">0</span></a>
</div>
</div>
</div></div>
</div>
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-16f8a030d58" style=""><p data-css="tve-u-16f8a0331a3">Related Posts</p></div><div class="tcb-post-list tve-content-list thrv_wrapper" data-css="tve-u-16f8a014a2f" data-no_posts_text="There are no posts to display." data-pages_near_current="2" data-pagination-type="none" data-total_post_count="19" data-total_sticky_count="0" data-type="grid"><article class="post-8629 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy category-spravato post-wrapper thrv_wrapper thrive-animated-item" data-id="8629" data-selector=".post-wrapper" id="post-8629"><style class="tcb-post-list-dynamic-style" type="text/css">@media (min-width: 300px){.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list #post-8629 [data-css="tve-u-16f8a014a35"]{background-image: url("wp-content/uploads/2026/06/Jun-12-2026-02_07_51-PM-300x200.png") !important;}}</style>
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16f8a014a32" style="--tcb-col-el-width: 0;"><div class="tcb-flex-row v-2 tcb-mobile-no-wrap m-edit tcb--cols--2" data-css="tve-u-16f8a014a33"><div class="tcb-flex-col"><div class="tcb-col"><a class="tve-dynamic-link" data-shortcode-id="4187" dynamic-postlink="tcb_post_the_permalink" href="psychiatrists-for-adhd-diagnosis"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f8a014a34">
<div class="tve-content-box-background" data-css="tve-u-16f8a014a35" style=""></div>
<div class="tve-cb" data-css="tve-u-16f8a014a36"></div>
</div></a></div></div><div class="tcb-flex-col"><div class="tcb-col">
<div class="tcb-post-read-more thrv_wrapper tcb-with-icon tcb-flip tve_ea_thrive_animation tve_anim_forward" data-css="tve-u-16f8a014a37" data-tcb_hover_state_parent="" style="">
<a class="tcb-button-link tcb-post-read-more-link tve_evt_manager_listen tve_et_mouseover" data-tcb-events='__TCB_EVENT_[{"t":"mouseover","config":{"anim":"forward","loop":1},"a":"thrive_animation"}]_TNEVE_BCT__' href="psychiatrists-for-adhd-diagnosis"><span class="tcb-button-icon" style="">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display"><svg class="tcb-icon" data-id="icon-angle-right-light" data-name="" viewbox="0 0 192 512">
<path d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path>
</svg></div>
</span>
<span class="tcb-button-texts" style="">
<span class="tcb-button-text thrv-inline-text show-placeholder" style=""><br/></span>
</span>
</a>
</div>
</div></div></div></div>
<h2 class="tcb-post-title tcb-shortcode thrv_wrapper" data-css="tve-u-16f8a014a38"><a data-css="tve-u-16f8a014a38" href="psychiatrists-for-adhd-diagnosis" title="Psychiatrists for ADHD Diagnosis: Comprehensive Evaluation &amp; Treatment">Psychiatrists for ADHD Diagnosis: Comprehensive Evaluation &amp; Treatment</a></h2>
</article><article class="post-8578 post type-post status-publish format-standard has-post-thumbnail hentry category-tms-therapy post-wrapper thrv_wrapper thrive-animated-item" data-id="8578" data-selector=".post-wrapper" id="post-8578"><style class="tcb-post-list-dynamic-style" type="text/css">@media (min-width: 300px){.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list #post-8578 [data-css="tve-u-16f8a014a35"]{background-image: url("wp-content/uploads/2025/12/2149175160.webp") !important;}}</style>
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16f8a014a32" style="--tcb-col-el-width: 0;"><div class="tcb-flex-row v-2 tcb-mobile-no-wrap m-edit tcb--cols--2" data-css="tve-u-16f8a014a33"><div class="tcb-flex-col"><div class="tcb-col"><a class="tve-dynamic-link" data-shortcode-id="4187" dynamic-postlink="tcb_post_the_permalink" href="when-to-talk-to-a-mental-health-professional"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f8a014a34">
<div class="tve-content-box-background" data-css="tve-u-16f8a014a35" style=""></div>
<div class="tve-cb" data-css="tve-u-16f8a014a36"></div>
</div></a></div></div><div class="tcb-flex-col"><div class="tcb-col">
<div class="tcb-post-read-more thrv_wrapper tcb-with-icon tcb-flip tve_ea_thrive_animation tve_anim_forward" data-css="tve-u-16f8a014a37" data-tcb_hover_state_parent="" style="">
<a class="tcb-button-link tcb-post-read-more-link tve_evt_manager_listen tve_et_mouseover" data-tcb-events='__TCB_EVENT_[{"t":"mouseover","config":{"anim":"forward","loop":1},"a":"thrive_animation"}]_TNEVE_BCT__' href="when-to-talk-to-a-mental-health-professional"><span class="tcb-button-icon" style="">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display"><svg class="tcb-icon" data-id="icon-angle-right-light" data-name="" viewbox="0 0 192 512">
<path d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path>
</svg></div>
</span>
<span class="tcb-button-texts" style="">
<span class="tcb-button-text thrv-inline-text show-placeholder" style=""><br/></span>
</span>
</a>
</div>
</div></div></div></div>
<h2 class="tcb-post-title tcb-shortcode thrv_wrapper" data-css="tve-u-16f8a014a38"><a data-css="tve-u-16f8a014a38" href="when-to-talk-to-a-mental-health-professional" title="When to Talk to a Mental Health Professional">When to Talk to a Mental Health Professional</a></h2>
</article><article class="post-8521 post type-post status-publish format-standard has-post-thumbnail hentry category-depression tag-tms-therapy-for-depression tag-tms-therapy-in-reading tag-transcranial-magnetic-stimulation post-wrapper thrv_wrapper thrive-animated-item" data-id="8521" data-selector=".post-wrapper" id="post-8521"><style class="tcb-post-list-dynamic-style" type="text/css">@media (min-width: 300px){.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list #post-8521 [data-css="tve-u-16f8a014a35"]{background-image: url("wp-content/uploads/2025/08/Mental-Health.jpg") !important;}}</style>
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16f8a014a32" style="--tcb-col-el-width: 0;"><div class="tcb-flex-row v-2 tcb-mobile-no-wrap m-edit tcb--cols--2" data-css="tve-u-16f8a014a33"><div class="tcb-flex-col"><div class="tcb-col"><a class="tve-dynamic-link" data-shortcode-id="4187" dynamic-postlink="tcb_post_the_permalink" href="10-symptoms-you-may-need-mental-health-treatment"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f8a014a34">
<div class="tve-content-box-background" data-css="tve-u-16f8a014a35" style=""></div>
<div class="tve-cb" data-css="tve-u-16f8a014a36"></div>
</div></a></div></div><div class="tcb-flex-col"><div class="tcb-col">
<div class="tcb-post-read-more thrv_wrapper tcb-with-icon tcb-flip tve_ea_thrive_animation tve_anim_forward" data-css="tve-u-16f8a014a37" data-tcb_hover_state_parent="" style="">
<a class="tcb-button-link tcb-post-read-more-link tve_evt_manager_listen tve_et_mouseover" data-tcb-events='__TCB_EVENT_[{"t":"mouseover","config":{"anim":"forward","loop":1},"a":"thrive_animation"}]_TNEVE_BCT__' href="10-symptoms-you-may-need-mental-health-treatment"><span class="tcb-button-icon" style="">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display"><svg class="tcb-icon" data-id="icon-angle-right-light" data-name="" viewbox="0 0 192 512">
<path d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path>
</svg></div>
</span>
<span class="tcb-button-texts" style="">
<span class="tcb-button-text thrv-inline-text show-placeholder" style=""><br/></span>
</span>
</a>
</div>
</div></div></div></div>
<h2 class="tcb-post-title tcb-shortcode thrv_wrapper" data-css="tve-u-16f8a014a38"><a data-css="tve-u-16f8a014a38" href="10-symptoms-you-may-need-mental-health-treatment" title="10 Symptoms You May Need Mental Health Treatment">10 Symptoms You May Need Mental Health Treatment</a></h2>
</article></div>
<grammarly-extension-vbars class="dnXmp" data-grammarly-shadow-root="true" style="display: contents; --rem: 16;"></grammarly-extension-vbars><grammarly-extension-vbars class="dnXmp" data-grammarly-shadow-root="true" style="display: contents; --rem: 16;"></grammarly-extension-vbars><div class="thrv_wrapper thrv_text_element"><div class="tcb-plain-text"><span class="thrive-shortcode-content" data-attr-date-format="F j, Y" data-attr-date-format-select="F j, Y" data-attr-show-time="0" data-attr-time-format="" data-attr-time-format-select="g:i a" data-attr-type="published" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_published_date" data-shortcode-name="Post date">September 26, 2026 </span></div></div></div></div><aside class="theme-section sidebar-section" data-display-type="" id="theme-sidebar-section" role="complementary"><div class="section-background"></div><div class="section-content"><button class="tve-sidebar-close-icon"><svg class="tcb-icon" data-id="icon-close-solid" data-name="" viewbox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg></button><div class="thrv_wrapper thrv-search-form" data-css="" data-ct="search_form-56234" data-ct-name="Default Template" data-display-d="none" data-list="" data-position-d="left" data-tcb-events=""><form action="./" class="tve-prevent-content-edit" method="get" role="search">
<div class="thrv-sf-submit" data-button-layout="icon_text" data-css="">
<button type="submit">
<span class="tcb-sf-button-icon">
<span class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display" data-css=""><svg class="tcb-icon" data-id="icon-search-regular" viewbox="0 0 512 512"><path d="M508.5 468.9L387.1 347.5c-2.3-2.3-5.3-3.5-8.5-3.5h-13.2c31.5-36.5 50.6-84 50.6-136C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c52 0 99.5-19.1 136-50.6v13.2c0 3.2 1.3 6.2 3.5 8.5l121.4 121.4c4.7 4.7 12.3 4.7 17 0l22.6-22.6c4.7-4.7 4.7-12.3 0-17zM208 368c-88.4 0-160-71.6-160-160S119.6 48 208 48s160 71.6 160 160-71.6 160-160 160z"></path></svg></span>
</span>
<span class="tve_btn_txt">Search</span>
</button>
</div>
<div class="thrv-sf-input thrv-sf-input-hide" data-css="">
<input name="s" placeholder="Search" type="search" value=""/>
</div>
<input class="tcb_sf_post_type" data-label="Post" name="tcb_sf_post_type[]" type="hidden" value="post"/>
<input class="tcb_sf_post_type" data-label="Page" name="tcb_sf_post_type[]" type="hidden" value="page"/>
</form></div>
<div class="thrv_wrapper thrv_text_element theme-style" data-tag="h6"> <h6 class="">Categories</h6></div>
<div class="thrv_wrapper theme-sidebar-divider thrv-divider" data-color="rgb(10, 10, 10)" data-style="tve_sep-1" data-thickness="1">
<hr class="tve_sep tve_sep-1"/>
</div>
<div class="thrive-shortcode thrive-dynamic-list thrv_wrapper" data-type="categories"><ul class="theme-dynamic-list">
<li class="thrive-dynamic-styled-list-item dynamic-item-with-icon tve_no_icons" data-selector=".thrive-dynamic-styled-list-item">
<div class="tcb-styled-list-icon">
<span class="dynamic-list-icon">
<div class="thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display thrv_wrapper"><svg class="tcb-icon" data-id="icon-angle-right-light" data-name="" viewbox="0 0 192 512"><path d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path></svg></div> </span>
</div>
<div class="thrive-dynamic-styled-list-text" data-selector=".thrive-dynamic-styled-list-text a">
<a class="tcb-plain-text" href="category-adhd">ADHD</a>
</div>
</li>
<li class="thrive-dynamic-styled-list-item dynamic-item-with-icon tve_no_icons" data-selector=".thrive-dynamic-styled-list-item">
<div class="tcb-styled-list-icon">
<span class="dynamic-list-icon">
<div class="thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display thrv_wrapper"><svg class="tcb-icon" data-id="icon-angle-right-light" data-name="" viewbox="0 0 192 512"><path d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path></svg></div> </span>
</div>
<div class="thrive-dynamic-styled-list-text" data-selector=".thrive-dynamic-styled-list-text a">
<a class="tcb-plain-text" href="category-anxiety">Anxiety</a>
</div>
</li>
<li class="thrive-dynamic-styled-list-item dynamic-item-with-icon tve_no_icons" data-selector=".thrive-dynamic-styled-list-item">
<div class="tcb-styled-list-icon">
<span class="dynamic-list-icon">
<div class="thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display thrv_wrapper"><svg class="tcb-icon" data-id="icon-angle-right-light" data-name="" viewbox="0 0 192 512"><path d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path></svg></div> </span>
</div>
<div class="thrive-dynamic-styled-list-text" data-selector=".thrive-dynamic-styled-list-text a">
<a class="tcb-plain-text" href="category-blog">blog</a>
</div>
</li>
</ul></div>
<div class="thrv_wrapper theme-sidebar-divider thrv-divider" data-color="rgb(10, 10, 10)" data-style="tve_sep-1" data-thickness="1">
<hr class="tve_sep tve_sep-1"/>
</div>
</div></aside><div class="main-columns-separator"></div></div>
<div class="main-content-background"></div></div><footer class="thrv_wrapper thrv_symbol thrv_footer thrv_symbol_68" id="thrive-footer" role="contentinfo"><div class="thrive-shortcode-html thrive-symbol-shortcode" data-symbol-id="68"><link data-perf-bundle="1" href="wp-content/cache/perf/css/b_ce536731.css" rel="stylesheet" type="text/css"/><link data-perf-bundle="1" href="wp-content/cache/perf/css/b_28238d0d.css" rel="stylesheet" type="text/css"/><div class="symbol-section-out" data-tcb_hover_state_parent="" style=""></div> <div class="symbol-section-in" style=""><div class="thrv_wrapper thrv-columns" data-css="tve-u-17c5a1c4ec1" style="--tcb-col-el-width: 1178.8;"><div class="tcb-flex-row v-2 tcb-resized tcb--cols--4" data-css="tve-u-17c5a1cb239" style=""><div class="tcb-flex-col" data-css="tve-u-17c5a123d1b" style=""><div class="tcb-col"><div class="thrv_wrapper tve_image_caption" data-css="tve-u-17c5a0d61bd" style=""><span class="tve_image_frame"><a href="./"><img decoding="async" alt="Options Psychiatry logo" class="tve_image wp-image-3085" data-css="tve-u-17c5a0d7558" data-height="66" data-id="3085" data-init-height="159" data-init-width="420" data-link-wrap="true" data-width="175" height="66" loading="lazy" src="wp-content/uploads/2022/04/OPTI.png" style="aspect-ratio: auto 420 / 159;" title="OPTI" width="175"/></a></span></div><div class="thrv_wrapper thrv_text_element"><p data-css="tve-u-180179dac0f" style="text-align: center;">Options provides education, support, and therapeutic options to those who are suffering from mental health disorders and symptoms. Our focus on TMS Therapy, Medications &amp; Counseling helps us provide comprehensive and quality care. </p></div><div class="thrv_wrapper thrive_author_links thrv_social_custom thrv_social_follow tcb-local-vars-root tcb-custom-branding-social tve_links_style_3" data-css="tve-u-180173c80f6" data-custom-networks="{}" data-icons-identifiers='{"fb":"&lt;svg class=\"tcb-icon\" viewBox=\"0 0 264 512\" data-id=\"facebook\" data-name=\"\"&gt; &lt;path d=\"M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229\"&gt;&lt;/path&gt; &lt;/svg&gt;","yt":"&lt;svg class=\"tcb-icon\" viewBox=\"0 0 576 512\" data-id=\"youtube\" data-name=\"\"&gt;\n &lt;path d=\"M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z\"&gt;&lt;/path&gt;\n &lt;/svg&gt;","t":"&lt;svg class=\"tcb-icon\" viewBox=\"0 0 512 512\" data-id=\"twitter\" data-name=\"twitter\"&gt;\n &lt;path d=\"M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z\"&gt;&lt;/path&gt;\n &lt;/svg&gt;"}' style=""><div class="thrive-colors-palette-config" style="display: none !important"></div><div class="tve_social_items tve_social_custom tcb-social-follow tve-prevent-content-edit tve_links_style_3 tve_social_itb tcb-local-vars-root" style=""> <div class="tve_s_item tve_s_fb_share thrv_wrapper" data-css="tve-u-18ab921fa2e" data-href="https://www.facebook.com/OptionsPsychiatry" data-name="Facebook page" data-network="fb" data-s="fb_share"> <a class="" data-id="icon-facebook" href="https://www.facebook.com/OptionsPsychiatry" rel="nofollow" target="_blank"> <span class="tve_s_icon" data-css="tve-u-18ab921fa32"> <svg class="tcb-icon" data-id="facebook" data-name="" viewbox="0 0 264 512"> <path d="M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229"></path> </svg> </span> </a> </div> </div> </div></div></div><div class="tcb-flex-col" data-css="tve-u-17c5a12567f" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5a12abb1" style=""><h4 class="" data-css="tve-u-17c5a12801d" style=""><strong>QUICK LINKS</strong></h4></div><div class="thrv_wrapper thrv-styled_list" data-css="tve-u-17c5a144078" data-icon-code="icon-check" style=""><ul class="tcb-styled-list"><li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-local-vars-root" data-css="tve-u-19419cc1988" style=""><svg class="tcb-icon tcb-local-vars-root" data-id="icon-check" data-name="" viewbox="0 0 32 32"><path d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17c5a13235d" style=""><a class="" data-css="tve-u-1801809aa7f" data-tcb_hover_state_parent="" href="./" style="outline: none;">Home</a></span></li><li class="thrv-styled-list-item" data-css="tve-u-1997fadbea5" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style" data-css="tve-u-19419cc1988" style=""><svg class="tcb-icon tcb-local-vars-root" data-id="icon-check" data-name="" viewbox="0 0 32 32"><path d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17c5a13235d" style=""><a class="" data-css="tve-u-1801809aa7f" data-tcb_hover_state_parent="" href="about-us" style="outline: none;">About Us</a></span></li><li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style" data-css="tve-u-19419cc1988" style=""><svg class="tcb-icon tcb-local-vars-root" data-id="icon-check" data-name="" viewbox="0 0 32 32"><path d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17c5a13235d" style=""><a class="" data-css="tve-u-1801809aa7f" data-tcb_hover_state_parent="" href="blog" style="outline: none;">Blog</a></span></li><li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-local-vars-root" data-css="tve-u-19419cc1988" style=""><svg class="tcb-icon tcb-local-vars-root" data-id="icon-check" data-name="" viewbox="0 0 32 32"><path d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17c5a13235d" style=""><a class="" data-css="tve-u-1801809c59d" data-tcb_hover_state_parent="" href="tms-therapy-reading" style="outline: none;">TMS Therapy in Reading </a></span></li><li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style" data-css="tve-u-19419cc1988" style=""><svg class="tcb-icon tcb-local-vars-root" data-id="icon-check" data-name="" viewbox="0 0 32 32"><path d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17c5a13235d" style=""><a class="" data-css="tve-u-17fb66e61df" data-tcb_hover_state_parent="" href="medication-management-options" style="outline: none;">﻿﻿Medication Management in Reading</a></span></li><li class="thrv-styled-list-item" data-css="tve-u-17c5a13399f" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style" data-css="tve-u-19419cc1988" style=""><svg class="tcb-icon tcb-local-vars-root" data-id="icon-check" data-name="" viewbox="0 0 32 32"><path d="M29.333 10.267c0 0.4-0.133 0.8-0.533 1.2l-14.8 14.8c-0.267 0.267-0.667 0.4-1.067 0.4s-0.933-0.133-1.2-0.533l-2.4-2.267-6.267-6.267c-0.267-0.267-0.4-0.667-0.4-1.2s0.133-0.8 0.533-1.2l2.4-2.4c0.267-0.133 0.667-0.4 1.067-0.4s0.8 0.133 1.2 0.533l5.067 5.067 11.2-11.333c0.267-0.267 0.667-0.533 1.2-0.533 0.4 0 0.8 0.133 1.2 0.533l2.4 2.4c0.267 0.267 0.4 0.667 0.4 1.2z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17c5a13235d" style=""><a class="" data-css="tve-u-17fb66d52a6" data-tcb_hover_state_parent="" href="contact" style="outline: none;">Contact Us</a></span></li></ul></div></div></div><div class="tcb-flex-col" data-css="tve-u-17c5a18c072" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5a12abb1" style=""><h4 class="" data-css="tve-u-17c5a12801d" style=""><strong>CONTACT INFO</strong></h4></div><div class="thrv_wrapper thrv-styled_list" data-css="tve-u-17fb674bed5" data-icon-code="icon-check" style=""><ul class="tcb-styled-list"><li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display" data-css="tve-u-17fb67427c8" style=""><svg class="tcb-icon" data-id="icon-location-arrow-solid" data-name="" style="" viewbox="0 0 512 512"><path d="M444.52 3.52L28.74 195.42c-47.97 22.39-31.98 92.75 19.19 92.75h175.91v175.91c0 51.17 70.36 67.17 92.75 19.19l191.9-415.78c15.99-38.39-25.59-79.97-63.97-63.97z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17fb6740657" data-tcb_hover_state_parent="" style="">2211 Quarry Drive, Suite E56 Reading PA 19609 United States</span></li><li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display" data-css="tve-u-180173b4c83" style=""><svg class="tcb-icon" data-id="icon-phone-solid" data-name="" viewbox="0 0 24 24"><path d="M6.62,10.79C8.06,13.62 10.38,15.94 13.21,17.38L15.41,15.18C15.69,14.9 16.08,14.82 16.43,14.93C17.55,15.3 18.75,15.5 20,15.5A1,1 0 0,1 21,16.5V20A1,1 0 0,1 20,21A17,17 0 0,1 3,4A1,1 0 0,1 4,3H7.5A1,1 0 0,1 8.5,4C8.5,5.25 8.7,6.45 9.07,7.57C9.18,7.92 9.1,8.31 8.82,8.59L6.62,10.79Z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17fb6740657" data-tcb_hover_state_parent="" style=""><a class="" data-css="tve-u-17ff8c060ef" data-tcb_hover_state_parent="" href="tel:6107416567" style="outline: none;" target="_blank" tcxhref="tel:+16107416567" title="Call 6107416567 via 3CX">(610) 741-6567</a></span></li><li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display" data-css="tve-u-17fb6745797" style=""><svg class="tcb-icon" data-id="icon-fax-solid" data-name="" viewbox="0 0 512 512"><path d="M480 160V77.25a32 32 0 0 0-9.38-22.63L425.37 9.37A32 32 0 0 0 402.75 0H160a32 32 0 0 0-32 32v448a32 32 0 0 0 32 32h320a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32zM288 432a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm128 128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-128a16 16 0 0 1-16 16h-32a16 16 0 0 1-16-16v-32a16 16 0 0 1 16-16h32a16 16 0 0 1 16 16zm0-112H192V64h160v48a16 16 0 0 0 16 16h48zM64 128H32a32 32 0 0 0-32 32v320a32 32 0 0 0 32 32h32a32 32 0 0 0 32-32V160a32 32 0 0 0-32-32z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17fb6740657" data-tcb_hover_state_parent="" style=""><a class="" data-css="tve-u-19ad3c9e2f3" href="tel:6107416312" style="outline: none;" target="_blank"><tcxspan tcxhref="tel:+16107416312" title="Call (610) 741-6312 via 3CX">(610) 741-6312</tcxspan></a></span></li><li class="thrv-styled-list-item" data-css="tve-u-17fb674c7d7" style=""><div class="tcb-styled-list-icon"><div class="thrv_wrapper thrv_icon tve_no_drag tcb-no-delete tcb-no-clone tcb-no-save tcb-icon-inherit-style tcb-excluded-from-group-item tcb-local-vars-root tcb-icon-display" data-css="tve-u-17fb674844c" style=""><svg class="tcb-icon" data-id="icon-email-duotone" data-name="" style="" viewbox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"></path><path d="M20 8l-8 5-8-5v10h16zm0-2H4l8 4.99z" opacity=".3"></path><path d="M4 20h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2zM20 6l-8 4.99L4 6h16zM4 8l8 5 8-5v10H4V8z"></path></svg></div></div><span class="thrv-advanced-inline-text tve_editable tcb-styled-list-icon-text tcb-no-delete tcb-no-save" data-css="tve-u-17fb6740657" data-tcb_hover_state_parent="" style=""><a class="" data-css="tve-u-17fb672b064" data-tcb_hover_state_parent="" href="mailto:help@optionpsychiatry.com" style="outline: none;" target="_blank">help@optionspsychiatry.com</a></span></li></ul></div></div></div><div class="tcb-flex-col" data-css="tve-u-17c5a18c0b8" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5a12abb1" style=""><h4 class="" data-css="tve-u-17c5a12801d" style=""><strong>OFFICE HOURS</strong></h4></div><div class="thrv_wrapper thrv_custom_html_shortcode" data-css="tve-u-17c5a1bea0b" style=""><div class="wpb_wrapper"> <div class="business-day"> <div class="xt-left"><i aria-hidden="true" class="fa fa-clock-o"></i> Monday</div> <div class="xt-right">9:00 AM - 5:00 PM</div> </div> <div class="business-day"> <div class="xt-left"><i aria-hidden="true" class="fa fa-clock-o"></i> Tuesday</div> <div class="xt-right">9:00 AM - 5:00 PM</div> </div> <div class="business-day"> <div class="xt-left"><i aria-hidden="true" class="fa fa-clock-o"></i> Wednesday</div> <div class="xt-right">9:00 AM - 5:00 PM</div> </div> <div class="business-day"> <div class="xt-left"><i aria-hidden="true" class="fa fa-clock-o"></i> Thursday</div> <div class="xt-right">9:00 AM - 5:00 PM</div> </div> <div class="business-day"> <div class="xt-left"><i aria-hidden="true" class="fa fa-clock-o"></i> Friday</div> <div class="xt-right">9:00 AM - 5:00 PM</div> </div> <div class="business-day"> <div class="xt-left"><i aria-hidden="true" class="fa fa-clock-o"></i> Saturday</div> <div class="xt-right">Closed</div> </div> <div class="business-day"> <div class="xt-left"><i aria-hidden="true" class="fa fa-clock-o"></i> Sunday</div> <div class="xt-right">Closed</div> </div> </div></div></div></div></div></div><div class="thrv_wrapper thrv-columns" data-css="tve-u-17c5a1e5cb9" style="--tcb-col-el-width: 1178.8;"><div class="tcb-flex-row v-2 tcb--cols--2 tcb-resized tcb-medium-wrap" data-css="tve-u-17c5aab58db"><div class="tcb-flex-col" data-css="tve-u-17c5a2936f1" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-17c5aab8d6e"><p data-css="tve-u-17c5a1d326f" style="">© Copyright 2026  Options Addiction &amp; Recovery</p></div></div></div><div class="tcb-flex-col" data-css="tve-u-17c5a1d35e2" style=""><div class="tcb-col"><div class="thrv_wrapper thrv-columns" data-css="tve-u-17c5a1e280a" style="--tcb-col-el-width: 435.062;"><div class="tcb-flex-row v-2 tcb-medium-no-wrap tcb-mobile-wrap m-edit tcb--cols--4 tcb-resized" data-css="tve-u-17c5a1e2dab" style=""><div class="tcb-flex-col" data-css="tve-u-18193d806b1" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-18017a01082" style=""><p data-css="tve-u-17c5a1d9444" style="text-align: center; color: rgb(255, 255, 255) !important; --tcb-applied-color:rgb(255, 255, 255) !important;"><a class="" data-css="tve-u-17fb66c169d" href="hipaa-policy" style="outline: none;">HIPAA Policy</a></p></div></div></div><div class="tcb-flex-col" data-css="tve-u-18193d807ad" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-18017a01082" style=""><p data-css="tve-u-17c5a1d9444" style="text-align: center; color: rgb(255, 255, 255) !important; --tcb-applied-color:rgb(255, 255, 255) !important;"><a class="" data-css="tve-u-17fb66c169d" href="privacy-policy" style="outline: none;">Privacy Policy</a></p></div></div></div><div class="tcb-flex-col" data-css="tve-u-18193d80873" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-18017a0310e" style=""><p data-css="tve-u-17c5a1df383" style="text-align: center;"><a class="" data-css="tve-u-17fb66c902c" href="terms-of-services" style="outline: none;">Terms of Service</a></p></div></div></div><div class="tcb-flex-col" data-css="tve-u-18193d808df" style=""><div class="tcb-col"><div class="thrv_wrapper thrv_text_element" data-css="tve-u-18017a03f86" style=""><p data-css="tve-u-17c5a1e0643" style="text-align: center;"><a class="" data-css="tve-u-17fb66cee59" href="disclaimer">Disclaimer</a></p></div></div></div></div></div></div></div></div></div></div></div></footer></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
</div><!-- #page -->
<script id="comments-conversion" type="text/template"><# if ( html_switch === 'tcm_live_update' ) { #>
<div class="tcm-thank-you-submited tcm-border-color-ac">
<#= custom_message #>
</div>
<# } #>
<# if ( html_switch === 'tcm_related_posts' ) { #>
<div class="tcm-posts tcm-border-color-ac">
<#= custom_message #>
<div class="tcm-posts-list <# if ( ! show_featured_image ) { #> no-featured-image <# } #> clear-this posts-length-<#= ThriveComments.related_posts.length #>">
<# ThriveComments.related_posts.forEach( function ( value ) { #>
<div class="tcm-post tcm-color-ac <# if ( ! show_featured_image ) { #> tcm-border-bottom-color-ac <# } #>">
<# if ( show_featured_image ) { #>
<div>
<a href="<#= value.guid #>" style="background-image: url(<#= value.featured_image #>)" class="tcm-related-thumbnail <# if ( ! value.featured_image ) { #>tcm-no-featured-image<# } #>">
</a>
</div>
<# } #>
<h3><a href="<#= value.guid #>">

<span>
<svg class="related-posts-arrow tcm-svg-fill-ac"><use xlink:href="#tcm-related-posts-arrow"></use></svg>								</span>


<#= value.post_title #>

</#></a></h3>
</div>
<# } ) #>
</div>
</div>
<# } #>
<# if ( html_switch === 'tcm_social_share' ) { #>
<div class="tcm-share-post tcm-border-color-ac">
<#= custom_message #>
<div class="share-buttons">
<# if ( share_btns.fb_share ) { #>
<div class="fb-button" data-href="https://www.facebook.com/share.php"></div>
<# } #>
<# if ( share_btns.tw_share ) { #>
<div class="x-button" data-href="https://twitter.com/intent/tweet"></div>
<# } #>
<# if ( share_btns.lk_share ) { #>
<div class="in-button" data-href="https://www.linkedin.com/cws/share"></div>
<# } #>
<# if ( share_btns.pt_share ) { #>
<div class="pt-button" data-href="https://www.pinterest.com/pin/create/button"></div>
<# } #>
<# if ( share_btns.xi_share ) { #>
<div class="xi-button" data-href="https://www.xing.com/spi/shares/new"></div>
<# } #>
</div>
</div>
<# } #>
</script><script id="comments-create" type="text/template"><# if ( ! current_user_id && comment_registration ) { #>
<div class="tcm-error-heading">
<p><#= ThriveComments.util.render_label('login_submit_comment') #></p>
</div>
<# } #>
<div class="tcm-comment-wrapper">
<# if ( ! close_comments ) { #>
<div class="tcm-create-post-container comment-id-<#= id #>" data-position="<#= position #>" data-comment-id="<#= id #>">
<# if ( gravatarActive ) { #>
<div class="left">
<div class="tcm-client-avatar"
<# if(typeof (ThriveComments.social_user) !== 'undefined'){#>style="background-image: url('<#= ThriveComments.social_user.picture #>')"<#}else{#>style="background-image: url('<#= photo_src #>')"<#}#>>
</div>
</div>
<# } #>
<div class="right">
<div class="tcm-post-input-container">
<div class="tcm-error-message"></div>
<textarea tabindex="1" <# if ( mainInput ) { #> class='mainInput' <# } #> id='tcm-post-content' name="tcm-post-content" placeholder="<#= ThriveComments.util.render_label('enter_comment') #>"><#= comment_content #></textarea>
</div>
<div class="tcm-extra-fields">
</div>
<div class="tcm-comment-additional-fields">
<div class="inner clear-this">
<# if ( ThriveComments.current_user.ID || typeof (ThriveComments.social_user) !== 'undefined') { #>
<div class="tcm-comment-as">
<div class="tcm-comment-as-label">
<p><#= ThriveComments.util.render_label('commenting_as',ThriveComments.current_user.display_name || ( ThriveComments.social_user && ThriveComments.social_user.name ) ) #></p>
</div>
<div class="tcm-logout-label">
<a <# if(ThriveComments.current_user.ID){#>href="https://www.optionspa.com/wp-login.php?action=logout&amp;_wpnonce=0e52379e9c"<#}#>><#= ThriveComments.util.render_label('logout_change') #></a>
</div>
</div>

<div class="tcm-btn-div">
<button tabindex="1" class="tcm-save-btn tcm-save-btn-right tcm-truncate tcm-transparent tcm-border-color-ac-h " id="tcm-submit-comment" data-parent="<#= id #>" data-level="<#= level #>" type="submit">
<#= ThriveComments.util.render_label('submit_comment') #>
</button>
</div>

<# if ( ! ThriveComments.close_comments && ThriveComments.email_services.length !== 0 ) { #>
<label class="tcm_receive_notif_container">
<#= ThriveComments.util.render_label('tcm_receive_notifications') #>
<# if ( ThriveComments.settings.tcm_moderators_notifications && ThriveComments.current_user.is_moderator ) { #>
<input id="tcm_receive_notifications" class="form-input" type="checkbox" name="tcm_receive_notifications" checked/>
<# } else { #>
<input id="tcm_receive_notifications" class="form-input" type="checkbox" name="tcm_receive_notifications"/>
<# } #>
<span class="checkmark"></span>
</label>
<# } #>

<# if ( ThriveComments.settings.remember_me === '1' && ! ThriveComments.current_user.ID && ! ThriveComments.social_user ) { #>
<label class="tcm_remember_me">
<#= ThriveComments.util.render_label('remember_me') #>
<input id="tcm_remember_me" class="form-input" type="checkbox" name="tcm_remember_me"/>
<span class="checkmark"></span>
</label>
<# } #>

<# } else if( ThriveComments.settings.comment_registration && !ThriveComments.current_user.ID) { #>

<# if ( ! current_user_id ) { #>
<# if ( ! ThriveComments.close_comments && ThriveComments.email_services.length !== 0 ) { #>
<label class="tcm_receive_notif_container">
<#= ThriveComments.util.render_label('tcm_receive_notifications') #>
<input id="tcm_receive_notifications" class="form-input" type="checkbox" name="tcm_receive_notifications"/>
<span class="checkmark"></span>
</label>
<# } #>
<button class="tcm-show-login tcm-save-btn-center" id="tcm-login-up" data-parent="<#= id #>" data-level="<#= level #>" type="submit">
<#= ThriveComments.util.render_label('login_on_website') #>
</button>
<# } #>
<# } else {#>
<div class="tcm-guest">
<# if ( !ThriveComments.settings.comment_registration && !ThriveComments.current_user.ID ) {#>
<p><#= ThriveComments.util.render_label('guest_comment') #></p>
<div class="tcm-error-message"></div>
<input tabindex="1" id="tcm-guest-name" class="form-input" type="text" name="name" placeholder="<#= ThriveComments.util.render_label('name') #>"/>
<div class="tcm-error-message"></div>
<input tabindex="1" id="tcm-guest-email" class="form-input" type="text" name="email" placeholder="<#= ThriveComments.util.render_label('email') #>"/>
<# if(ThriveComments.settings.tcm_show_url == 1){#>
<div class="tcm-error-message"></div>
<input tabindex="1" id="tcm-author-url" class="form-input" type="text" name="url" placeholder="<#= ThriveComments.util.render_label('website') #>"/>
<# } #>
<# } #>


<# if ( ! ThriveComments.close_comments && ThriveComments.email_services.length !== 0 ) { #>
<label class="tcm_receive_notif_container">
<#= ThriveComments.util.render_label('tcm_receive_notifications') #>
<input id="tcm_receive_notifications" class="form-input" type="checkbox" name="tcm_receive_notifications"/>
<span class="checkmark"></span>
</label>
<# } #>

<# if ( ThriveComments.settings.remember_me === '1' ) { #>
<label class="tcm_remember_me">
<#= ThriveComments.util.render_label('remember_me') #>
<input id="tcm_remember_me" class="form-input" type="checkbox" name="tcm_remember_me"/>
<span class="checkmark"></span>
</label>
<# } #>

<# if ( ThriveComments.settings.storing_consent === '1' && !ThriveComments.current_user.ID ) { #>
<label class="tcm_remember_me tcm_last_label">
<span class="tcm-consent-text"><#= ThriveComments.util.render_label('storing_consent') #></span>
<div class="tcm-error-message"></div>
<input id="tcm_storing_consent" class="form-input" type="checkbox" name="tcm_storing_consent"/>
<span class="checkmark"></span>
</label>
<# } #>

<button tabindex="1" class="tcm-save-btn tcm-truncate tcm-transparent tcm-border-color-ac-h" id="tcm-submit-comment" data-parent="<#= id #>" data-level="<#= level #>" type="submit">
<#= ThriveComments.util.render_label('submit_comment') #>
</button>
</div>

<# if ( ( ! current_user_id && ThriveComments.settings.login_activation ) || ( ThriveComments.settings.tcm_enable_social_signin === '1' &&
( ( ThriveComments.settings.tcm_api_status.google === 1 && ThriveComments.settings.tcm_api_status.google_api === 1 ) ||
( ThriveComments.settings.tcm_api_status.facebook === 1 && ThriveComments.settings.tcm_api_status.facebook_api === 1 ) ) ) ) { #>
<div class="tcm-separator">
<span>or</span>
</div>
<# } #>
<div class="tcm-user-details">
<# if ( ! current_user_id && ThriveComments.settings.tcm_enable_social_signin === '1' && ( ThriveComments.social_user === undefined &&
( ThriveComments.settings.tcm_api_status.google === 1 && ThriveComments.settings.tcm_api_status.google_api === 1 ) ||
( ThriveComments.settings.tcm_api_status.facebook === 1 && ThriveComments.settings.tcm_api_status.facebook_api === 1 ) ) ) { #>
<div class="tcm-social-accounts">
<p>
<#= ThriveComments.util.render_label('social_account') #>
</p>
<# if( ThriveComments.settings.tcm_api_status.facebook === 1 && ThriveComments.settings.tcm_api_status.facebook_api === 1 ){#>
<a href="javascript:void(0)" id="tcm-fb-logo" class="tcm-social-share-logo">
<span class="tcm-share-info">
<#= ThriveComments.util.render_label( 'signin_facebook' ) #>
</span>
</a>
<# } #>
<# if( ThriveComments.settings.tcm_api_status.google === 1 && ThriveComments.settings.tcm_api_status.google_api === 1 ){#>
<div id="tcm-google-sign-in-<#= id #>" class="tcm-social-share-logo"></div>
<# } #>
</div>
<# } #>
<# if ( ! current_user_id && ThriveComments.settings.login_activation ) { #>

<button class="tcm-show-login tcm-truncate" id="tcm-login-down" data-parent="<#= id #>" data-level="<#= level #>" type="submit"
<# if(ThriveComments.settings.tcm_enable_social_signin == 1){#>style="margin-top: 20px;"<#}#>>
<#= ThriveComments.util.render_label('login_on_website') #>
</button>
<# } #>
</div>
<# }#>
</div>
</div>
</div>
<div class="clear"></div>
</div>

<# } #>
</div>
</script><script id="comments-deleted" type="text/template"><div class="tcm-deleted-comment clear-this">
<div class="deleted-header">
<div class="moderation-img no-image" data-social-avatar="<#= comment.get('social_avatar') #>" data-email="<#= comment.get('comment_author_email') #>" data-src="<#= comment.get('photo_src') #>" style="background-image: url('<#= comment.get('author_avatar_urls') #>);"></div>
<div class="deleted-header-text">
<strong>
<#= comment.get('author_name') #>
</strong>
<span>
<#= comment.get('formatted_date') #>
</span>
</div>
</div>
<div class="deleted-text">
<p class="deleted-info-text tcm-color-ac">
<# if ( comment.get('status') === 'spam' ) { #>
<span>This comment was marked as spam</span>
<# } else { #>
<span>This comment was marked as trash</span>
<# } #>
<a href="#" data-key="z" class="undo-action">Undo</a>
</p>

<p>
<#= comment.get('comment_content') #>
</p>
</div>
</div>
</script><script id="comments-item" type="text/template"><div class="deleted-state"></div>
<div class="tcm-comment-content <# if ( parseInt( comment.get('tcm_featured') ) === 1 ) { #> tcm-featured <# } #><# if ( comment.get('comment_approved') == 0 )  { #> tcm-comment-awaiting-moderation <# } #> level-<#= comment.get('level') #>"
data-comment-id="<#= comment.get('comment_ID') #>">
<div id="tcm-moderate-front" class="tcm-moderate-front"></div>

<# if ( comment.isPostAuthor() ) { #>
<svg class="author-icon-svg"><use xlink:href="#tcm-author-icon"></use></svg>	<# } #>
<div class="tcm-comment-header">
<# if ( gravatarActive ) { #>
<div class="tcm-comment-author-img no-image" title="Comment Author Image" data-social-avatar="<#= comment.get('social_avatar') #>" data-email-hash="<#= comment.get('email_hash') #>" data-comment-id="<#= comment.get('comment_ID') #>" data-src="<#= comment.get('photo_src') #>"
style="background-image: url('<#= comment.get('photo_src') #>)"></div>
<# } #>
<div class="tcm-author-content">
<div class="tcm-user-info">
<div class="tcm-comment-author-name">
<strong>
<#= comment.get('display_name') #>
</strong>
<# if ( comment.get('show_badge') ) { #>
<# var badges_object = comment.get('user_achieved_badges');#>
<# if(badges_object != undefined && badges_object.length === undefined && ThriveComments.settings.tcm_badges_option == '1'){#>
<div class="tcm-author-badges">
<# _.each(badges_object,function(badge,key){
if(badge.image_url.indexOf('all_badges.svg') !== -1){#>
<span class="tcm-badge svg-badge">
<span class="text"><#= badge.name #></span>
<svg><use xlink:href="<#= badge.image_url #>"/></svg>
</span>
<#}else{#>
<span class="tcm-badge" style="background-image: url('<#= badge.image_url #>')">
<span class="text"><#= badge.name #></span>
</span>
<#}#>
<# });#>
</div>
<# } #>
<# } #>
</div>

<# if ( ThriveComments.settings['comment_date'] != 0) { #>
<div class="tcm-date-container">
<span>
<#= comment.get('formatted_date') #>
</span>
</div>
<# } #>
</div>
</div>
</div>


<div class="tcm-comment-text">
<p class="tcm-moderation tcm-color-ac">This comment is awaiting moderation</p>
<div class="tcm-comment-text-content">
<#= comment.get('comment_content') #>
</div>
</div>

<div class="clearfix" style="position: relative;">
<div class="tcm-left">
<# var can_vote = true;
if(ThriveComments.current_user.display_name == undefined && ThriveComments.settings.tcm_voting_only_register == 1){
can_vote = false;
}
if(ThriveComments.settings.tcm_vote_type != 'no_vote' && (comment.get('comment_approved') == 1) && can_vote){#>
<div class="tcm-voting-container">
<span>
<#= ThriveComments.util.render_label('vote') #>
</span>
<button class="tcm-voting-input tcm-upvote <# if(last_vote == 'upvote'){#> active <# } #>" data-type="upvote">
<div class="tcm-thumb_up">
<svg class=""><use xlink:href="#tcm-icon-thumb_up"></use></svg>					</div>
<span class="tcm-votes-count"><#= comment.get('upvote') #></span>
</button>
<# if(ThriveComments.settings.tcm_vote_type != 'up_only'){#>
<button class="tcm-voting-input tcm-downvote <# if(last_vote == 'downvote'){#> active <# } #>" data-type="downvote">
<div class="tcm-thumb_down">
<svg class=""><use xlink:href="#tcm-icon-thumb_down"></use></svg>					</div>
<span class="tcm-votes-count"><#= comment.get('downvote') #> </span>
</button>
<# } #>
</div>
<# } #>
<# if ( share_individual_comments && (comment.get('comment_approved') == 1 ) ) { #>
<div class="tcm-dropdown tcm-share-dropdown">
<span class="tcm-toggle-button">
<#= ThriveComments.util.render_label('share') #>

<svg class="bulk-action-arrow-svg"><use xlink:href="#tcm-bulk-action-arrow"></use></svg>
</span>
<div class="tcm-dropdown-content">
<div class="tcm-dropdown-element">
<a href="https://www.facebook.com/share.php" class="tcm-fb-icon tcm-share-facebook"
data-url="https://www.optionspa.com/how-much-does-tms-cost/#comments/<#= comment.get('comment_ID') #>">
Facebook						</a>
</div>
<div class="tcm-dropdown-element">
<a href="https://twitter.com/intent/tweet" class="tcm-tw-icon tcm-share-twitter"
data-url="https://www.optionspa.com/how-much-does-tms-cost/#comments/<#= comment.get('comment_ID') #>">
X						</a>
</div>
<div class="tcm-dropdown-element tcm-copy-input-content">
<a id="tcm-click-to-copy"
class="tcm-left  tcm-copy-url tcm-cu-icon"
href="javascript:void(0)" data-clipboard-text="https://www.optionspa.com/how-much-does-tms-cost/#comments/<#= comment.get('comment_ID') #>">
<#= ThriveComments.util.render_label('copy_url') #>
</a>
</div>
</div>
</div>
<# } #>
</div>
<# if ( ! close_comments ) { #>
<# if ( comment.get('comment_approved') == 1 || ( ThriveComments.current_user.is_moderator && comment.get('comment_approved') !== 1 ) ) { #>
<div class="tcm-reply-container">
<button class='tcm-reply-btn tcm-right tcm-truncate tcm-border-color-ac' data-id="<#= comment.get('comment_ID') #>"
data-level="<#= comment.get('level') #>" type="submit"><span class="reply-icon-container">
<svg class="tcm-svg-fill-ac"><use xlink:href="#tcm-reply"></use></svg>					</span>
<#= ThriveComments.util.render_label('reply_to_user', comment.get('comment_author')) #>
</button>
<div class="clear"></div>
<div class="tcm-create-comment-fields"></div>
</div>
<# } #>
<# } #>
</div>

<div class="clear"></div>

</div>
</script><script id="comments-lazy-loading" type="text/template"><button class="tcm-loader">
<div style="display: inline-block" class="tcm-dot-loader done">
<span class="inner1"></span>
<span class="inner2"></span>
<span class="inner3"></span>
</div>
<p>
<#= ThriveComments.util.render_label('load_comments') #>
</p>
</button>
<# if ( comments_rendered > 2 && ! ThriveComments.close_comments ) { #>
<div class="add-comment tcm-background-color-ac">
<p>
<span class="add-comment-icon">
<svg class="add-comment-svg"><use xlink:href="#tcm-add-comment"></use></svg>			</span>
<#= ThriveComments.util.render_label('add_comment') #></#></p>
</div>
<# } #>
<# if ( showPoweredBy ) { #>
<div class="tcm-powered-by">
<a href="https://thrivethemes.com/comments/" title="Powered by Thrive Comments" target="_blank">
<span class="tcm-footer-logo">
<svg class="logo-footer-svg"><use xlink:href="#tcm-logo-footer"></use></svg>			</span>

<span>
Powered by 		</span>
<span>
Thrive Comments		</span>
</a>
</div>
<# } #>

<# if ( ! ThriveComments.close_comments && ThriveComments.email_services.length !== 0 ) { #>
<div class="tcm-align-right">

<a href="javascript:void(0)" class="tcm-link-unsubscribe" title="<#= ThriveComments.util.render_label('unsubscribe') #>"
<# if ( - 1 === ThriveComments.util.get_cookie( 'subscribed_posts' ).indexOf( ThriveComments.post.ID ) || ( typeof ThriveComments.current_user.ID === 'undefined' ) ) { #> hidden <# } #> >
<#= ThriveComments.util.render_label('unsubscribe') #></a>

<a href="javascript:void(0)" class="tcm-link-subscribe" title="<#= ThriveComments.util.render_label('subscribe') #>"
<# if ( - 1 !== ThriveComments.util.get_cookie( 'subscribed_posts' ).indexOf( ThriveComments.post.ID ) ) { #> hidden <# } #> >
<#= ThriveComments.util.render_label('subscribe') #></a>

<div id="tcm-subscribe-form" class="tcm-subscribe-form" hidden>
<div class="tcm-error-message"></div>
<input class="form-input tcm-subscriber-email" type="text" name="Email" placeholder="<#= ThriveComments.util.render_label('email') #>"/>
<button class="submit-subscribe-post"><#= ThriveComments.util.render_label('subscribe') #></a></button>
</div>

<# if ( typeof ThriveComments.current_user.ID === 'undefined' ) { #>
<div id="tcm-unsubscribe-form" class="tcm-subscribe-form"
<# if ( - 1 === ThriveComments.util.get_cookie( 'subscribed_posts' ).indexOf( ThriveComments.post.ID ) ) { #> hidden <# } #> >
<div class="tcm-error-message"></div>
<input class="form-input tcm-unsubscriber-email" type="text" name="Email" placeholder="<#= ThriveComments.util.render_label('email') #>"/>
<button class="submit-unsubscribe-post"><#= ThriveComments.util.render_label('unsubscribe') #></a></button>
</div>
<# } #>
<p class="tcm-already-subscribed" hidden> Already subscribed! </p>

</div>
<# } #>
<div class="clear"></div>
</script><script id="comments-list" type="text/template"><div id="tcm-comments-filter" class="tcm-comments-filter">
<div class="tcm-lazy-loader"></div>
</div></script><script id="comments-moderation" type="text/template"><div class="tcm-moderate-dots tcm-background-color-ac-h">
<span class="moderate-dot"></span>
<span class="moderate-dot"></span>
<span class="moderate-dot"></span>
</div>

<div class="tcm-dropdown-moderate">
<# _.each( actions, function( action, key ){ #>
<div class="tcm-dropdown-moderate-element" data-fn="<#= action.fn #>" data-value="<#= action.value #>"><#= action.text #></div>
<# }) #>
</div></script><script id="comments-sort" type="text/template"><div class="tcm-comments-filters">
<div class="left">
<div class="tcm-comments-number">
<#= ThriveComments.util.render_label( 'number_of_comments', 'comment_count' ) #>
</div>
</div>
<div class="right">
<label for="sort-by">
<#= ThriveComments.util.render_label('show_comments_first','','before') #>
</label>
<div name="sort-by" id="tcm-sort-by" class="tcm-dropdown tcm-filter-dropdown tcm-really-random">
<span class="tcm-toggle-button current-sorting">
<# if ( ThriveComments.settings.comment_order === 'desc') { #>
<#= ThriveComments.util.render_label( 'newest') #>
<# } else if( ThriveComments.settings.comment_order === 'asc') { #>
<#= ThriveComments.util.render_label( 'oldest') #>
<# } else {#>
<# if( ThriveComments.settings.tcm_vote_type != 'no_vote' ) {#>
<#= ThriveComments.util.render_label( 'top_rated') #>
<# } #>
<# } #>
</span>

<span class="dropdown-arrow-comments">
<svg class="sort-by-dropdown-svg"><use xlink:href="#tcm-sort-by-dropdown"></use></svg>			</span>

<div class="tcm-dropdown-content">

<div data-value="desc" class="tcm-dropdown-element tcm-sort-by">
<#= ThriveComments.util.render_label( 'newest') #>
</div>
<div data-value="asc" class="tcm-dropdown-element tcm-sort-by">
<#= ThriveComments.util.render_label( 'oldest') #>
</div>
<# if(ThriveComments.settings.tcm_vote_type != 'no_vote'){#>
<div data-value="top-rated" class="tcm-dropdown-element tcm-sort-by">
<#= ThriveComments.util.render_label( 'top_rated') #>
</div>

<# } #>

</div>
</div>
<label for="sort-by">
<#= ThriveComments.util.render_label('show_comments_first','','after') #>
</label>
</div>
</div>
<div class="clear"></div>
<# if ( ThriveComments.close_comments ) { #>
<div class="tcm-closed-comments" style="text-align: center">
<p>
<#= ThriveComments.util.render_label('close_comments') #>
</p>
</div>
<# } #></script> <div class="hidden" id="wp-auth-check-wrap">
<div id="wp-auth-check-bg"></div>
<div id="wp-auth-check">
<button class="wp-auth-check-close button-link" type="button"><span class="screen-reader-text">
Close dialog	</span></button>
<div class="loading" data-src="https://www.optionspa.com/wp-login.php?interim-login=1&amp;wp_lang=en_US" id="wp-auth-check-form"></div>
<div class="wp-auth-fallback">
<p><b class="wp-auth-fallback-expired" tabindex="0">Session expired</b></p>
<p><a href="#" target="_blank">Please log in again.</a>
The login page will open in a new tab. After logging in you can close it and return to this page.</p>
</div>
</div>
</div>
<script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/thrive-theme/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>
<div style="display: none;">
<svg style="position: absolute; width: 0; height: 0; overflow: hidden;" version="1.1" x="0px" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" y="0px">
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
<path d="M23.016 9.984l-0.047 0.094h0.047v1.922c0 0.281-0.047 0.516-0.141 0.75l-3.047 7.031c-0.281 0.703-0.984
1.219-1.828 1.219h-9c-1.078 0-2.016-0.938-2.016-2.016v-9.984c0-0.563 0.234-1.031 0.609-1.406l6.563-6.609 1.078
1.078c0.281 0.281 0.422 0.609 0.422 1.031v0.328l-0.984 4.594h6.328c1.078 0 2.016 0.891 2.016 1.969zM0.984 21v-12h4.031v12h-4.031z"></path>
</g>&gt;

</symbol>
<symbol id="tcm-add-comment" viewbox="0 0 267.3 245">
<path class="st0" d="M265.7,61C259.6,27.5,230.3,2,195.1,2H72.5C33,2,0.8,34.2,0.8,73.8v77c0,0.1,0,0.1,0,0.2v81.6
c0,0-1.8,11.1,9.7,11.1c0,0,4.2,1,13.1-4.6l46.8-43.2h124.6c39.5,0,71.7-32.2,71.7-71.7V83.8L265.7,61z M78.4,114
c-8.1,0-14.6-6.5-14.6-14.6c0-8.1,6.5-14.6,14.6-14.6S93,91.4,93,99.5C93,107.5,86.5,114,78.4,114z M137.5,114
c-8.1,0-14.6-6.5-14.6-14.6c0-8.1,6.5-14.6,14.6-14.6c8.1,0,14.6,6.5,14.6,14.6C152.1,107.5,145.5,114,137.5,114z M196.5,114
c-8.1,0-14.6-6.5-14.6-14.6c0-8.1,6.5-14.6,14.6-14.6c8.1,0,14.6,6.5,14.6,14.6C211.1,107.5,204.6,114,196.5,114z" style="fill:#FFFFFF;"></path>
</symbol>
<symbol id="tcm-logo-footer" viewbox="0 0 130 100">
<path class="st0" d="M108.8,26.5C106.7,14.9,96.5,6.1,84.4,6.1H41.9C28.2,6.1,17,17.2,17,30.9v26.7c0,0,0,0,0,0.1v28.2
c0,0-0.6,3.8,3.4,3.8c0,0,1.5,0.4,4.6-1.6l16.2-14.9h12.1c0.1-0.2,0.3-0.4,0.4-0.6l2.2-3.1c0.4-0.6,1.9-2.3,3.1-3.6H37.6
c-1.1,0-2.1,0.6-2.8,1.4l0,0L24.1,78.6V58.2c0-0.2,0.1-0.4,0.1-0.6V30.9c0-9.7,7.9-17.6,17.6-17.6h42.5c9.7,0,17.6,7.9,17.6,17.6
v16.9c2.6-0.4,5.3-0.6,7.2-0.7V34.4L108.8,26.5z" style="fill:#434343;"></path>
<path class="st1" d="M43.7,39.9c-3.3,0-6-2.7-6-6c0-3.3,2.7-6,6-6h38.9c3.3,0,6,2.7,6,6c0,3.3-2.7,6-6,6H43.7z" style="fill:#57A245;"></path>
<path class="st0" d="M43.7,52.2h38.9c2.4,0,4.3-1.9,4.3-4.3s-1.9-4.3-4.3-4.3H43.7c-2.4,0-4.3,1.9-4.3,4.3S41.3,52.2,43.7,52.2" style="fill:#434343;"></path>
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
c3.5-0.7,12.3-2.3,16.6-2.3h0.9C114,51.2,117.4,51.2,118.2,52.4z" style="fill-rule:evenodd;clip-rule:evenodd;fill:#57A245;"></path>
<path class="st3" d="M99.5,58.5c0.4,0,0.2,0,0.2-0.1C99.4,58.4,99.6,58.4,99.5,58.5z M99.5,58.5c0.1-0.1-0.1-0.1,0.2-0.1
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
c0.1-0.1,0.2-0.1,0.3-0.2c0.2-0.2,0.3-0.3,0.5-0.4l3.7-2.5c1.3-0.8,2.6-1.6,3.8-2.3l4-2.1c1.5-0.8,4-2.1,5.5-2.7L99.5,58.5" style="fill:none;"></path>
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
</div><script type="text/javascript">document.addEventListener('DOMContentLoaded',function(){( $ => {
/**
* Displays toast message from storage, it is used when the user is redirected after login
*/
if ( window.sessionStorage ) {
$( window ).on( 'tcb_after_dom_ready', () => {
const message = sessionStorage.getItem( 'tcb_toast_message' );

if ( message ) {
tcbToast( sessionStorage.getItem( 'tcb_toast_message' ), false );
sessionStorage.removeItem( 'tcb_toast_message' );
}
} );
}

/**
* Displays toast message
*
* @param {string}   message  - message to display
* @param {Boolean}  error    - whether the message is an error or not
* @param {Function} callback - callback function to be called after the message is closed
*/
function tcbToast( message, error, callback ) {
/* Also allow "message" objects */
if ( typeof message !== 'string' ) {
message = message.message || message.error || message.success;
}
if ( ! error ) {
error = false;
}
TCB_Front.notificationElement.toggle( message, error ? 'error' : 'success', callback );
}
} )( typeof ThriveGlobal === 'undefined' ? jQuery : ThriveGlobal.$j );

});</script><style id="tve_notification_styles" type="text/css"></style>
<div class="tvd-toast tve-fe-message" style="display: none">
<div class="tve-toast-message tve-success-message">
<div class="tve-toast-icon-container">
<span class="tve_tick thrv-svg-icon"></span>
</div>
<div class="tve-toast-message-container"></div>
</div>
</div> <script>
const lazyloadRunObserver = () => {
const lazyloadBackgrounds = document.querySelectorAll( `.e-con.e-parent:not(.e-lazyloaded)` );
const lazyloadBackgroundObserver = new IntersectionObserver( ( entries ) => {
entries.forEach( ( entry ) => {
if ( entry.isIntersecting ) {
let lazyloadBackground = entry.target;
if( lazyloadBackground ) {
lazyloadBackground.classList.add( 'e-lazyloaded' );
}
lazyloadBackgroundObserver.unobserve( entry.target );
}
});
}, { rootMargin: '200px 0px 200px 0px' } );
lazyloadBackgrounds.forEach( ( lazyloadBackground ) => {
lazyloadBackgroundObserver.observe( lazyloadBackground );
} );
};
const events = [
'DOMContentLoaded',
'elementor/lazyload/observe',
];
events.forEach( ( event ) => {
document.addEventListener( event, lazyloadRunObserver );
} );
</script>
<script type="text/javascript">document.addEventListener('DOMContentLoaded',function(){window.TVE_Event_Manager_Registered_Callbacks = window.TVE_Event_Manager_Registered_Callbacks || {};window.TVE_Event_Manager_Registered_Callbacks.thrive_lightbox = function(t,a,c){var $t=jQuery("#tve_thrive_lightbox_"+c.l_id);if(t==="exit"&&$t.data("shown-on-exit")){return;}$t.css("display", "");$t.data("shown-on-"+t, true);var a=c.l_anim||"instant";TCB_Front.openLightbox($t,a);return false;};;window.TVE_Event_Manager_Registered_Callbacks.thrive_animation = function(trigger, action, config) {var $element = jQuery( this ),
$at = $element.closest( '.tcb-col, .thrv_wrapper' );
if ( $at.length === 0 ) {
$at = $element;
}
if ( ! config.loop && $at.data( 'a-done' ) ) {
return;
}
$at.data( 'a-done', 1 );
const hadAnimStart = $at.hasClass( 'tve_anim_start' );
$at.removeClass( function ( i, cls ) {
return cls.split( ' ' ).filter( function ( item ) {
return item.indexOf( 'tve_anim_' ) === 0;
} ).join( ' ' );
} ).addClass( 'tve_anim_' + config.anim ).removeClass( 'tve_anim_start' );
if ( config.loop ) {
setTimeout( function () {
$at.addClass( 'tve_anim_start' );
}, hadAnimStart ? 50 : 0 );
if ( trigger === 'mouseover' ) {
$element.one( 'mouseleave', function () {
$at.removeClass( 'tve_anim_start' );
} );
}
if ( trigger === 'tve-viewport' ) {
$element.one( 'tve-viewport-leave', function () {
/**
* double check for viewport
* animation in animation triggers weird behaviors
*/
if ( ! TCB_Front.isInViewport( $element ) ) {
$at.removeClass( 'tve_anim_start' );
}
} );
}
} else {
setTimeout( function () {
$at.addClass( 'tve_anim_start' );
}, 50 );
}
return false;
};
});</script><link data-perf-bundle="1" href="wp-content/cache/perf/css/b_881bd679.css" rel="stylesheet" type="text/css"/><link data-perf-bundle="1" href="wp-content/cache/perf/css/b_468c21c4.css" rel="stylesheet" type="text/css"/><div id="tve_thrive_lightbox_3952" style="display: none"><div class="tve_p_lb_overlay" data-style="" style=""></div><div class="tve_p_lb_content bSe cnt tcb-lp-lb" style=""><div class="tve_p_lb_inner" id="tve-p-scroller" style=""><article><div class="tve_flt tcb-style-wrap" id="tve_flt"><div class="tve_shortcode_editor tar-main-content" data-post-id="3952" id="tve_editor"><div class="thrv_wrapper thrv_lead_generation tve-lead-generation-template tcb-local-vars-root tcb-file-style-applied" data-connection="api" data-css="tve-u-194871ae697" data-element-name="Form" data-keep-css_id="1" data-settings-id="3954" data-templateconfig='{"checkbox":{"option":{"data-value":"default"}},"radio":{"option":{"data-value":"style-1"}},"select":{"_class":"","data-show-placeholder":"1","data-style":"style-2","data-icon":"style_1"}}' id="lg-m65z1506" style="" tcb-template-id="64192" tcb-template-name="Contact Form 02"><div class="thrive-colors-palette-config" style="display: none !important"></div><input class="tve-lg-err-msg" type="hidden" value='{"email":"Email address invalid","phone":"Phone number invalid","password":"Password invalid","passwordmismatch":"Password mismatch error","required":"Required field missing"}'/>
<div class="thrv_lead_generation_container tve_clearfix">
<form _lpchecked="1" action="#" autocomplete="new-password" method="post" novalidate="novalidate">
<div class="tve_lead_generated_inputs_container tve_clearfix">
<div class="thrv_text_element tve-froala" data-css="tve-u-194871b535f" data-label-for="tve-lg-173765cfede" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)" style=""><div class="tcb-plain-text" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text" style="">Full Name*</div></div><div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text tcb-no-clone" data-css="tve-u-194871ae55a" data-label="tve-lg-173765cfede" data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)" data-tcb_hover_state_parent="" style="">
<input class="tcb-plain-text" data-field="name" data-placeholder="Full Name" data-required="1" name="name" placeholder="Full Name" style="" type="text"/>
</div>
<div class="thrv_text_element" data-css="tve-u-194871b535f" data-label-for="tve-lg-194871ca4aa" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)" style=""><div class="tcb-plain-text" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text" style="">Phone</div></div><div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text" data-css="tve-u-194871ae55a" data-label="tve-lg-194871ca4aa" data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)" style="">
<input class="tcb-plain-text" data-field="phone" data-name="Phone" data-placeholder="Phone" data-required="1" data-validation="" name="phone" placeholder="Phone" style="" type="text"/>
</div>
<div class="thrv_text_element" data-css="tve-u-194871b535f" data-label-for="tve-lg-173758fee5f" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)" style=""><div class="tcb-plain-text" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item) .tcb-plain-text" style="">Email *</div></div><div class="tve_lg_input_container tve_lg_input tve_lg_regular_input tcb-plain-text tcb-no-clone tcb-no-delete" data-css="tve-u-194871ae55a" data-label="tve-lg-173758fee5f" data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)" data-tcb_hover_state_parent="" style="">
<input class="tcb-plain-text" data-field="email" data-placeholder="Email*" data-required="1" data-validation="email" name="email" placeholder="Email*" style="" type="email"/>
</div><div class="thrv_text_element" data-css="tve-u-194871b535f" data-label-for="tve-lg-194871f5c49" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)" style=""><div class="tcb-plain-text" data-css="tve-u-19487210229" style=""><label>Are you currently a patient? *</label></div></div><div class="tve_lg_input_container tcb-plain-text tve-new-checkbox tve_lg_checkbox" data-columns="4" data-css="tve-u-194871ae55a" data-label="tve-lg-194871f5c49" data-selector="#lg-m65z1506 .tve_lg_checkbox:not(.tcb-excluded-from-group-item)" style="">
<div class="tve-checkbox-grid" data-css="tve-u-194871efe14">
<div class="tve_lg_checkbox_wrapper tve-updated-dom tcb-local-vars-root" data-css="tve-u-1948720260a" data-selector="#lg-m65z1506 .tve_lg_checkbox:not(.tcb-excluded-from-group-item) .tve_lg_checkbox_wrapper:not(.tcb-excluded-from-group-item)" data-value="default">
<div class="thrive-colors-palette-config" style="display: none !important"></div>
<input data-field="mapping_checkbox" data-label-value="true" data-mapping="YTowOnt9" data-name="Checkbox" data-placeholder="Checkbox" data-required="1" data-validation="" id="tve-lg-checkbox-194871efe05" name="mapping_checkbox_274[]" placeholder="Checkbox" type="checkbox" value="Yes"/>
<label for="tve-lg-checkbox-194871efe05">
<span class="tve-checkmark">
<svg viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>
</span>
<span class="tve-input-option-text tcb-plain-text">Yes</span>
</label>
</div>
<div class="tve_lg_checkbox_wrapper tve-updated-dom tcb-local-vars-root" data-css="tve-u-1948720260a" data-selector="#lg-m65z1506 .tve_lg_checkbox:not(.tcb-excluded-from-group-item) .tve_lg_checkbox_wrapper:not(.tcb-excluded-from-group-item)" data-value="default">
<div class="thrive-colors-palette-config" style="display: none !important"></div>
<input data-field="mapping_checkbox" data-label-value="true" data-mapping="YTowOnt9" data-name="Checkbox" data-placeholder="Checkbox" data-required="1" data-validation="" id="tve-lg-checkbox-194871efe06" name="mapping_checkbox_274[]" placeholder="Checkbox" type="checkbox" value="No"/>
<label for="tve-lg-checkbox-194871efe06">
<span class="tve-checkmark">
<svg viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>
</span>
<span class="tve-input-option-text tcb-plain-text">No</span>
</label>
</div>
</div>
</div><div class="thrv_text_element" data-css="tve-u-194871b535f" data-label-for="tve-lg-17434de2944" data-selector="#lg-m65z1506 .thrv_text_element[data-label-for]:not(.tcb-excluded-from-group-item)" style=""><div class="tcb-plain-text" data-css="tve-u-194871faae3" style=""><label>Are you currently a patient? *</label></div></div><div class="tve_lg_input_container tve_lg_textarea tve_lg_regular_input tve-lg-show-counter tcb-plain-text no-resize" data-css="tve-u-194871ae55a" data-label="tve-lg-17434de2944" data-selector="#lg-m65z1506 .tve_lg_regular_input:not(.tcb-excluded-from-group-item)" style="">
<textarea class="tcb-plain-text" data-field="mapping_textarea" data-mapping="YTowOnt9" data-min="10" data-name="Comment" data-placeholder="Comment*" data-required="1" data-validation="" maxlength="300" name="mapping_textarea_927" placeholder="Comment*" rows="4" style=""></textarea>
<div class="thrv_wrapper thrv_text_element tve-lg-textarea-counter"> <div class="tcb-plain-text" data-css="tve-u-194871ae55c" style=""><span class="tve-fill-text-dynamic">0 of 300</span></div> </div>
</div><div class="thrv_wrapper tve-form-button tcb-local-vars-root tve-color-set tcb-with-icon tcb-flip" data-button-style="btn-tpl-58405" data-selector="#lg-m65z1506 .tve-form-button" data-tcb_hover_state_parent=""><div class="thrive-colors-palette-config" style="display: none !important"></div>
<a class="tcb-button-link tve-form-button-submit tcb-plain-text" href="#" style=""><span class="tcb-button-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-local-vars-root tcb-icon-display" data-selector="#lg-m65z1506 .tve-form-button .thrv_icon" style=""><svg class="tcb-icon" data-id="icon-send-solid" data-name="" viewbox="0 0 24 24"><path d="M2,21L23,12L2,3V10L17,12L2,14V21Z"></path></svg></div>
</span>
<span class="tcb-button-texts"><span class="tcb-button-text thrv-inline-text">Request Consultation</span></span>
</a>
<input style="display: none !important;" type="submit"/>
</div>
<div class="tve-thrive-sp-container tve-sp-tool-container" data-tool-name="thrive-sp" id="tve-1948723ebf0"><input name="first_name_4n6tj" type="text"/></div></div>
<input id="_submit_option" name="_submit_option" type="hidden" value="message"/>
<input id="_sendParams" name="_sendParams" type="hidden" value="1"/>
<input id="_api_custom_fields" name="_api_custom_fields" type="hidden" value="YToyOntpOjA7YToyOntzOjI6ImlkIjtzOjQ6Im5hbWUiO3M6MTE6InBsYWNlaG9sZGVyIjtzOjQ6Ik5hbWUiO31pOjE7YToyOntzOjI6ImlkIjtzOjU6InBob25lIjtzOjExOiJwbGFjZWhvbGRlciI7czo1OiJQaG9uZSI7fX0="/><input id="__tcb_lg_msg" name="__tcb_lg_msg" type="hidden" value="YToyOntzOjU6ImVycm9yIjtzOjY6IkVycm9yISI7czo3OiJzdWNjZXNzIjtzOjE4OiJTaWduIHVwIHN1Y2Nlc3NmdWwiO30="/><input id="tve_mapping" name="tve_mapping" type="hidden" value="YToyOntzOjIyOiJtYXBwaW5nX2NoZWNrYm94XzI3NFtdIjthOjE6e3M6NjoiX2ZpZWxkIjtzOjE2OiJtYXBwaW5nX2NoZWNrYm94Ijt9czoyMDoibWFwcGluZ190ZXh0YXJlYV85MjciO2E6MTp7czo2OiJfZmllbGQiO3M6MTY6Im1hcHBpbmdfdGV4dGFyZWEiO319"/><input id="tve_labels" name="tve_labels" type="hidden" value="YTo1OntzOjQ6Im5hbWUiO3M6OToiRnVsbCBOYW1lIjtzOjU6InBob25lIjtzOjU6IlBob25lIjtzOjU6ImVtYWlsIjtzOjY6IkVtYWlsKiI7czoyMjoibWFwcGluZ19jaGVja2JveF8yNzRbXSI7czo4OiJDaGVja2JveCI7czoyMDoibWFwcGluZ190ZXh0YXJlYV85MjciO3M6NzoiQ29tbWVudCI7fQ=="/></form>
</div>
</div></div></div><div class="tcb_flag" style="display: none"></div><span class="tve-leads-two-step-trigger tl-2step-trigger-0"></span><span class="tve-leads-two-step-trigger tl-2step-trigger-0"></span></article></div><a class="tve_p_lb_close" href="javascript:void(0)" style="" title="Close">x</a></div></div><script id="kk-star-ratings-js-extra" type="text/javascript">
/* <![CDATA[ */
var kk_star_ratings = {"action":"kk-star-ratings","endpoint":"https://www.optionspa.com/wp-admin/admin-ajax.php","nonce":"5a73145632"};
//# sourceURL=kk-star-ratings-js-extra
/* ]]> */
</script>
<script id="kk-star-ratings-js" src="wp-content/plugins/kk-star-ratings/src/core/public/js/kk-star-ratings.min__qf503e290.js" type="text/javascript" defer></script>
<script id="wpblog-post-layouts-elements-scripts-js" src="wp-content/plugins/wp-blog-post-layouts/includes/assets/js/elementor-frontend__q8daf52c7.js" type="text/javascript" defer></script>
<script id="wpblog-post-layouts-public-script-js" src="wp-content/plugins/wp-blog-post-layouts/includes/assets/js/frontend__q8daf52c7.js" type="text/javascript" defer></script>
<script id="tve-dash-frontend-js-extra" type="text/javascript">
/* <![CDATA[ */
var tve_dash_front = {"ajaxurl":"https://www.optionspa.com/wp-admin/admin-ajax.php","force_ajax_send":"1","is_crawler":"","recaptcha":[],"turnstile":[],"post_id":"5523"};
//# sourceURL=tve-dash-frontend-js-extra
/* ]]> */
</script>
<script id="tve-dash-frontend-js" src="wp-content/plugins/thrive-ultimatum/thrive-dashboard/js/dist/frontend.min__qe79741bf.js" type="text/javascript" defer></script>
<script id="tve_frontend_search-form-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/search-form.min__q011b470d.js" type="text/javascript" defer></script>
<script id="tve_frontend_divider-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/divider.min__q011b470d.js" type="text/javascript" defer></script>
<script id="tve_frontend_social-share-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/social-share.min__q011b470d.js" type="text/javascript" defer></script>
<script id="tve_frontend_post-grid-compat-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/post-grid-compat.min__q011b470d.js" type="text/javascript" defer></script>
<script id="tve_frontend_dropdown-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/dropdown.min__q011b470d.js" type="text/javascript" defer></script>
<script id="tve_frontend_menu-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/menu.min__q011b470d.js" type="text/javascript" defer></script>
<script async="async" data-wp-strategy="async" fetchpriority="low" id="comment-reply-js" src="wp-includes/js/comment-reply.min__q98f937dc.js" type="text/javascript"></script>
<script id="underscore-js" src="wp-includes/js/underscore.min__q3ab81072.js" type="text/javascript" defer></script>
<script id="backbone-js" src="wp-includes/js/backbone.min__qaff7fff4.js" type="text/javascript" defer></script>
<script id="tcm-frontend-js-js-extra" type="text/javascript">
/* <![CDATA[ */
var ThriveComments = {"current_user":{"photo_url":"wp-content/plugins/thrive-comments/assets/images/placeholder_avatar_icon.svg","is_admin":false},"translations":{"isRequired":"Please enter a valid email address","author_name_required":"Please add your name before submitting the comment","comment_content_missing":"Please add your comment text in the field below","choose_avatar":"Choose an avatar","choose_avatar_button":"Select","settings_saved_success_toast":"Settings saved successfully.","settings_saved_fail_toast":"There seems to be a problem in changing the settings. Please, try again and if the error persists contact our support team.","options_saved_success_toast":"Option changed successfully.","options_saved_fail_toast":"There seems to be a problem in changing this option. Please, try again and if the error persists contact our support team.","comments_saved_error":"There was a problem in saving your comment. Please, try again!.","tcm_duplicate_comment_error":"Duplicate comment detected, it looks as though you've already said that!","tcm_get_comments_error":"The comments could not be retrieved","change_image":"Change image","choose_image":"Choose image","default_avatar":"Selected image: default placeholder","selected_image":"Selected image","comment_to_fast":"You are posting comments too quickly. Slow down.","link_copied":"Link copied to clipboard","conversion_leads_availabe":"Option available only if you have ","conversion_leads_installed":"installed","badge_default_title":"Badge title","badge_no_empty_name":"Badge name field can't be empty","badge_reaches_only_number":"Reaches input can only be a positive number and can't be empty.","badge_select_image":"Please select a badge image before saving","badge_same_settings":"You have already set a badge with the same conditions.","approved":"Approved","unapproved":"Unapproved","reply_needed":"Reply Needed","not_reply_needed":"No Reply Needed","spam":"spam","trash":"trash","entire_website":"Entire Website","reply_failed":"Failed to submit reply!","label_enabled":"Enabled","label_disabled":"Disabled","invalid_website_url":"Invalid website url","accept_privacy_checkbox":"Please accept the privacy checkbox","email_copied":"Email copied to clipboard","autolink_added":"Auto-Link added successfully!","autolink_changed":"Changes on Auto-Link were saved successfully!","autolink_error":"Error while creating Auto-Link!","copy_input":"Copied","tcb_prevent_insert_element":"You cannot add two Thrive Comments sections on the same page","comment_by":"Comment by","moderation_approved":"was approved","moderation_unapproved":"was unapproved","moderation_no_replied":"was marked as No Reply Needed","moderation_replied":"was replied","moderation_featured":"was marked as Featured comment","moderation_no_featured":"is no longer featured","moderation_delegate":"was delegated to","moderation_not_spam":"is not spam","moderation_spam":"was marked as spam","moderation_trash":"was marked as trash","moderation_restored":"was restored","approve_text":"Approve","unapprove_text":"Unapprove","feature_text":"Feature","stop_feature_text":"Stop Featuring","spam_text":"Mark as Spam","trash_text":"Mark as Trash","comment_sending":"Sending...","comment_pending":"Pending...","nr_votes":"Number of Votes","nr_comments":"Number of Comments","moderation_expand":"Expand","moderation_error":"Error encountered for the following action","edit":"Edit","delegate":"Delegate","reply":"Reply","no_reply_needed":"No Reply Needed","error":"Error","see_comment_reply":"Click here to see the reply.","see_comment_edit":"Click here to see the edited comment."},"nonce":"52d3aee43c","routes":{"comments":"https://www.optionspa.com/wp-json/tcm/v1/comments","gravatar":"https://www.optionspa.com/wp-json/tcm/v1/comments/gravatar","live_update":"https://www.optionspa.com/wp-json/tcm/v1/comments/live_update","update_post_subscriber":"https://www.optionspa.com/wp-json/tcm/v1/comments/update_post_subscriber","generate_nonce":"https://www.optionspa.com/wp-admin/admin-ajax.php"},"post":{"ID":5523,"post_author":"4","post_date":"2026-03-21 06:20:25","post_title":"How Much Does TMS Cost? A Complete Guide to Pricing in 2026","post_excerpt":"","post_status":"publish","comment_status":"open","post_name":"how-much-does-tms-cost","to_ping":"","pinged":"","post_parent":0,"guid":"https://www.optionspa.com/how-much-does-tms-cost","menu_order":0,"post_type":"post","post_mime_type":"","comment_count":"0","filter":"raw","featured_image":"wp-content/uploads/2026/03/Gemini_Generated_Image_70e9an70e9an70e9.webp","permalink":"https://www.optionspa.com/how-much-does-tms-cost","ancestors":[],"post_category":[39],"tags_input":["Options Psychiatry","tms therapy for depression","TMS Therapy in Reading","transcranial magnetic stimulation","treatment resistant depression"]},"related_posts":[{"post_id":8629,"post_title":"Psychiatrists for ADHD Diagnosis: Comprehensive Evaluation &amp; Treatment","guid":"https://www.optionspa.com/tms-therapy-vs-spravato","featured_image":"wp-content/uploads/2026/06/Jun-12-2026-02_07_51-PM.webp"},{"post_id":8578,"post_title":"When to Talk to a Mental Health Professional","guid":"https://www.optionspa.com/tms-therapy-side-effects-explained","featured_image":"wp-content/uploads/2026/05/ChatGPT-Image-May-20-2026-12_59_54-PM.webp"},{"post_id":8521,"post_title":"10 Symptoms You May Need Mental Health Treatment","guid":"https://www.optionspa.com/tms-for-bipolar-depression","featured_image":"wp-content/uploads/2026/05/ChatGPT-Image-May-5-2026-03_12_13-PM.webp"},{"post_id":5752,"post_title":"What Are TMS Treatments? A Complete Guide for Reading Residents","guid":"https://www.optionspa.com/what-are-tms-treatments-a-complete-guide-reading-pa","featured_image":"wp-content/uploads/2026/04/Gemini_Generated_Image_iqux5ziqux5ziqux.webp"}],"const":{"toast_timeout":4000,"wp_content":"https://www.optionspa.com/wp-content/","ajax_dash":["tcm_ajax_dash"],"site_url":"https://www.optionspa.com","post_url":"https://www.optionspa.com/how-much-does-tms-cost","moderation":{"approve":"approved","unapprove":"hold","spam":"spam","unspam":"unspam","trash":"trash","untrash":"untrash","unreplied":"tcm_unreplied","tcm_delegate":"tcm_delegate","tcm_featured":"tcm_featured","tcm_keyboard_tooltip":"tcm_display_keyboard_notification_tooltip","featured":1,"not_featured":0}},"settings":{"activate_comments":1,"comment_registration":"0","close_comments_for_old_posts":"0","close_comments_days_old":"14","comments_per_page":"50","page_comments":"0","is_dynamic":0,"comment_order":"asc","gravatar_active":1,"tcm_default_picture":"","powered_by":1,"comment_date":"1","share_individual_comments":1,"comment_style_template":1,"lazy_load":1,"lazy_load_avatar":0,"tcm_labels_option":{"number_of_comments":{"default":"{number_of_comments} comments","text":"{number_of_comments} comments"},"show_comments_first":{"default":"{dropdown_option} comments first","text":"{dropdown_option} comments first"},"newest":{"default":"Newest","text":"Newest"},"oldest":{"default":"Oldest","text":"Oldest"},"top_rated":{"default":"Top rated","text":"Top rated"},"enter_comment":{"default":"Enter your comment...","text":"Enter your comment..."},"load_comments":{"default":"Load more comments","text":"Load more comments"},"add_comment":{"default":"Add your comment...","text":"Add your comment..."},"reply_to_user":{"default":"Reply to {username}","text":"Reply to {username}"},"commenting_as":{"default":"Commenting as {username}","text":"Commenting as {username}"},"social_account":{"default":"Log in with:","text":"Log in with:"},"guest_comment":{"default":"Comment as a guest:","text":"Comment as a guest:"},"name":{"default":"Name","text":"Name"},"email":{"default":"Email (not displayed publicly)","text":"Email (not displayed publicly)"},"website":{"default":"Website","text":"Website"},"submit_comment":{"default":"Submit comment","text":"Submit comment"},"vote":{"default":"Vote:","text":"Vote:"},"share":{"default":"Share","text":"Share"},"copy_url":{"default":"Copy link to comment","text":"Copy link to comment"},"close_comments":{"default":"Comments are closed","text":"Comments are closed"},"email_address":{"default":"Email address","text":"Email address"},"subscribe":{"default":"Subscribe to comments","text":"Subscribe to comments"},"unsubscribe":{"default":"Unsubscribe","text":"Unsubscribe"},"logout_change":{"default":"Logout/Change","text":"Logout/Change"},"login_on_website":{"default":"Login on website","text":"Login on website"},"signin_facebook":{"default":"Sign in with Facebook","text":"Sign in with Facebook"},"signin_google":{"default":"Sign in with Google","text":"Sign in with Google"},"comment_content_missing":{"default":"Please add your comment text in the field below","text":"Please add your comment text in the field below"},"author_name_required":{"default":"Please add your name before submitting the comment","text":"Please add your name before submitting the comment"},"isRequired":{"default":"Please enter a valid email address","text":"Please enter a valid email address"},"need_register":{"default":"The comment could not be saved. You must be registered in order to comment","text":"The comment could not be saved. You must be registered in order to comment"},"login_submit_comment":{"default":"You need to be logged in to submit a comment","text":"You need to be logged in to submit a comment"},"comment_duplicate":{"default":"Duplicate comment detected, it looks as though you've already said that!","text":"Duplicate comment detected, it looks as though you've already said that!"},"comment_flood":{"default":"You are posting comments too quickly. Slow down.","text":"You are posting comments too quickly. Slow down."},"spam_comment":{"default":"Your comment was marked as spam","text":"Your comment was marked as spam"},"rest_cookie_invalid_nonce":{"default":"Cookie nonce is invalid","text":"Cookie nonce is invalid"},"tcm_receive_notifications":{"default":"Notify me when someone replies to my comment","text":"Notify me when someone replies to my comment"},"remember_me":{"default":"Save the details above in this browser for the next time I comment","text":"Save the details above in this browser for the next time I comment"},"storing_consent":{"default":"By using this form you agree with the storage and handling of your data by this website","text":"By using this form you agree with the storage and handling of your data by this website"}},"tcm_color_picker_value":"#03a9f4","tcm_notification_labels":{"email_subject":{"default":"New reply to your comment {comment_start}","text":"New reply to your comment {comment_start}"},"content_title":{"default":"A reply to your comment was posted on {site_title}","text":"A reply to your comment was posted on {site_title}"},"comment_posted":{"default":"Comment posted on {site_title}","text":"Comment posted on {site_title}"},"reply_to":{"default":"Reply to {source_commenter_name}","text":"Reply to {source_commenter_name}"},"signed_up":{"default":"You are signed up to be notified of replies to your comment on {source_page}","text":"You are signed up to be notified of replies to your comment on {source_page}"},"unsubscribe":{"default":"You can {unsubscribe_link} from these notifications. Please note that this will unsubscribe you only from this notification thread. If you have signed up to receive notifications to other comments or comment threads on {site_title}, you will still receive those.","text":"You can {unsubscribe_link} from these notifications. Please note that this will unsubscribe you only from this notification thread. If you have signed up to receive notifications to other comments or comment threads on {site_title}, you will still receive those."},"replied_comment":{"default":"{source_commenter_name} wrote this reply in response to the comment by {comment_author} on {source_page}","text":"{source_commenter_name} wrote this reply in response to the comment by {comment_author} on {source_page}"},"unsubscribe_text":{"default":"click here to unsubscribe","text":"click here to unsubscribe"},"post_email_subject":{"default":"New comment posted on {source_page}","text":"New comment posted on {source_page}"},"post_content_title":{"default":"A new comment was posted on {site_title}","text":"A new comment was posted on {site_title}"},"post_comment_posted":{"default":"Comment posted on {site_title}","text":"Comment posted on {site_title}"},"post_reply_to":{"default":"Reply to {source_commenter_name}","text":"Reply to {source_commenter_name}"},"post_signed_up":{"default":"You are signed up to be notified of replies to your comment on {source_page}","text":"You are signed up to be notified of replies to your comment on {source_page}"},"post_unsubscribe":{"default":"You can {unsubscribe_link} from these notifications. Please note that this will unsubscribe you only from this notification  thread. If you have signed up to receive notifications to other comments or comment threads on {site_title}, you will still receive those.","text":"You can {unsubscribe_link} from these notifications. Please note that this will unsubscribe you only from this notification  thread. If you have signed up to receive notifications to other comments or comment threads on {site_title}, you will still receive those."},"post_unsubscribe_text":{"default":"click here to unsubscribe","text":"click here to unsubscribe"}},"tcm_keywords":"","tcm_live_update":0,"tcm_live_update_refresh_rate":20,"tcm_enable_social_signin":0,"tcm_show_url":1,"login_activation":0,"tcm_badges":"","tcm_badges_option":false,"tcm_badges_custom_images":"","tcm_voting_only_register":false,"tcm_conversion":"","tcm_roles":"","tcm_mod_administrator":"1","tcm_mod_editor":"1","tcm_mod_author":"1","tcm_mod_contributor":"0","tcm_mod_subscriber":"0","tcm_exclude_moderators":0,"tcm_vote_type":"no_vote","tcm_email_service":"","tcm_api_status":{"facebook":1,"google":1,"facebook_api":0,"google_api":0},"badges_to_moderators":1,"tcm_mark_upvoted":1,"comment_moderation":"0","comment_max_links":"2","moderation_keys":"","tcm_meta_tags":0,"tcm_moderators_notifications":1,"remember_me":0,"storing_consent":0,"comment_previously_approved":"1","disallowed_keys":""},"close_comments":"","sorting":{"sort_name":"oldest","sort_field":"comment_ID","order":1},"tcm_customize_labels":{"number_of_comments":{"default":"{number_of_comments} comments","text":"{number_of_comments} comments"},"show_comments_first":{"default":"{dropdown_option} comments first","text":"{dropdown_option} comments first"},"newest":{"default":"Newest","text":"Newest"},"oldest":{"default":"Oldest","text":"Oldest"},"top_rated":{"default":"Top rated","text":"Top rated"},"enter_comment":{"default":"Enter your comment...","text":"Enter your comment..."},"load_comments":{"default":"Load more comments","text":"Load more comments"},"add_comment":{"default":"Add your comment...","text":"Add your comment..."},"reply_to_user":{"default":"Reply to {username}","text":"Reply to {username}"},"commenting_as":{"default":"Commenting as {username}","text":"Commenting as {username}"},"social_account":{"default":"Log in with:","text":"Log in with:"},"guest_comment":{"default":"Comment as a guest:","text":"Comment as a guest:"},"name":{"default":"Name","text":"Name"},"email":{"default":"Email (not displayed publicly)","text":"Email (not displayed publicly)"},"website":{"default":"Website","text":"Website"},"submit_comment":{"default":"Submit comment","text":"Submit comment"},"vote":{"default":"Vote:","text":"Vote:"},"share":{"default":"Share","text":"Share"},"copy_url":{"default":"Copy link to comment","text":"Copy link to comment"},"close_comments":{"default":"Comments are closed","text":"Comments are closed"},"email_address":{"default":"Email address","text":"Email address"},"subscribe":{"default":"Subscribe to comments","text":"Subscribe to comments"},"unsubscribe":{"default":"Unsubscribe","text":"Unsubscribe"},"logout_change":{"default":"Logout/Change","text":"Logout/Change"},"login_on_website":{"default":"Login on website","text":"Login on website"},"signin_facebook":{"default":"Sign in with Facebook","text":"Sign in with Facebook"},"signin_google":{"default":"Sign in with Google","text":"Sign in with Google"},"comment_content_missing":{"default":"Please add your comment text in the field below","text":"Please add your comment text in the field below"},"author_name_required":{"default":"Please add your name before submitting the comment","text":"Please add your name before submitting the comment"},"isRequired":{"default":"Please enter a valid email address","text":"Please enter a valid email address"},"need_register":{"default":"The comment could not be saved. You must be registered in order to comment","text":"The comment could not be saved. You must be registered in order to comment"},"login_submit_comment":{"default":"You need to be logged in to submit a comment","text":"You need to be logged in to submit a comment"},"comment_duplicate":{"default":"Duplicate comment detected, it looks as though you've already said that!","text":"Duplicate comment detected, it looks as though you've already said that!"},"comment_flood":{"default":"You are posting comments too quickly. Slow down.","text":"You are posting comments too quickly. Slow down."},"spam_comment":{"default":"Your comment was marked as spam","text":"Your comment was marked as spam"},"rest_cookie_invalid_nonce":{"default":"Cookie nonce is invalid","text":"Cookie nonce is invalid"},"tcm_receive_notifications":{"default":"Notify me when someone replies to my comment","text":"Notify me when someone replies to my comment"},"remember_me":{"default":"Save the details above in this browser for the next time I comment","text":"Save the details above in this browser for the next time I comment"},"storing_consent":{"default":"By using this form you agree with the storage and handling of your data by this website","text":"By using this form you agree with the storage and handling of your data by this website"}},"tcm_social_apis":{"facebook":[],"google":[]},"email_services":[],"tcm_accent_color":"#03a9f4","has_plugin_cache":"thrive-leads","default_author_picture_url":"wp-content/plugins/thrive-comments/assets/images/placeholder_avatar_icon.svg","recaptcha_enabled":"","recaptcha":{"site_key":""}};
//# sourceURL=tcm-frontend-js-js-extra
/* ]]> */
</script>
<script id="tcm-frontend-js-js" src="wp-content/plugins/thrive-comments/assets/js/frontend.min__qe79741bf.js" type="text/javascript" defer></script>
<script id="tve_leads_frontend-js" src="wp-content/plugins/thrive-leads/js/frontend.min__qe79741bf.js" type="text/javascript" defer></script>
<script id="elementor-webpack-runtime-js" src="wp-content/plugins/elementor/assets/js/webpack.runtime.min__q5be56f11.js" type="text/javascript" defer></script>
<script id="elementor-frontend-modules-js" src="wp-content/plugins/elementor/assets/js/frontend-modules.min__q5be56f11.js" type="text/javascript" defer></script>
<script id="elementor-frontend-js-before" type="text/javascript">
/* <![CDATA[ */
var elementorFrontendConfig = {"environmentMode":{"edit":false,"wpPreview":false,"isScriptDebug":false},"i18n":{"shareOnFacebook":"Share on Facebook","shareOnTwitter":"Share on Twitter","pinIt":"Pin it","download":"Download","downloadImage":"Download image","fullscreen":"Fullscreen","zoom":"Zoom","share":"Share","playVideo":"Play Video","previous":"Previous","next":"Next","close":"Close","a11yCarouselPrevSlideMessage":"Previous slide","a11yCarouselNextSlideMessage":"Next slide","a11yCarouselFirstSlideMessage":"This is the first slide","a11yCarouselLastSlideMessage":"This is the last slide","a11yCarouselPaginationBulletMessage":"Go to slide"},"is_rtl":false,"breakpoints":{"xs":0,"sm":480,"md":768,"lg":1025,"xl":1440,"xxl":1600},"responsive":{"breakpoints":{"mobile":{"label":"Mobile Portrait","value":767,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":880,"default_value":880,"direction":"max","is_enabled":false},"tablet":{"label":"Tablet Portrait","value":1024,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1200,"default_value":1200,"direction":"max","is_enabled":false},"laptop":{"label":"Laptop","value":1366,"default_value":1366,"direction":"max","is_enabled":false},"widescreen":{"label":"Widescreen","value":2400,"default_value":2400,"direction":"min","is_enabled":false}},"hasCustomBreakpoints":false},"version":"3.35.3","is_static":false,"experimentalFeatures":{"e_font_icon_svg":true,"additional_custom_breakpoints":true,"container":true,"e_optimized_markup":true,"e_pro_free_trial_popup":true,"nested-elements":true,"home_screen":true,"global_classes_should_enforce_capabilities":true,"e_variables":true,"cloud-library":true,"e_opt_in_v4_page":true,"e_components":true,"e_interactions":true,"e_editor_one":true,"import-export-customization":true},"urls":{"assets":"https:\/\/www.optionspa.com\/wp-content\/plugins\/elementor\/assets\/","ajaxurl":"https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php","uploadUrl":"https:\/\/www.optionspa.com\/wp-content\/uploads"},"nonces":{"floatingButtonsClickTracking":"7448d0d352"},"swiperClass":"swiper","settings":{"page":[],"editorPreferences":[]},"kit":{"active_breakpoints":["viewport_mobile","viewport_tablet"],"global_image_lightbox":"yes","lightbox_enable_counter":"yes","lightbox_enable_fullscreen":"yes","lightbox_enable_zoom":"yes","lightbox_enable_share":"yes","lightbox_title_src":"title","lightbox_description_src":"description"},"post":{"id":5513,"title":"How%20Much%20Does%20TMS%20Cost%20in%202026%3F%20Full%20Price%20Breakdown","excerpt":"","featuredImage":"wp-content/uploads/2026/03/Gemini_Generated_Image_70e9an70e9an70e9-1024x683.webp"}};
//# sourceURL=elementor-frontend-js-before
/* ]]> */
</script>
<script id="elementor-frontend-js" src="wp-content/plugins/elementor/assets/js/frontend.min__q5be56f11.js" type="text/javascript" defer></script>
<script id="tve_frontend_lead-generation-js" src="wp-content/plugins/thrive-ultimatum/tcb/editor/js/dist/modules/lead-generation.min__q011b470d.js" type="text/javascript" defer></script>
<script class="tcb-post-list-template" data-identifier="tve-u-16f8a014a2f" type="text/template">{({tcb_post_list_dynamic_style})}@media (min-width: 300px){.tve-theme-2972 .content-section {({data-css="tve-u-16f8a014a2f"})}.tcb-post-list #post-{({tcb_the_id})} {({data-css="tve-u-16f8a014a35"})}{background-image: url("{({tcb_featured_image_url size=medium}")}") !important;}}{({/tcb_post_list_dynamic_style})}
<div class="thrv_wrapper thrv-columns" data-css="tve-u-16f8a014a32" style="--tcb-col-el-width: 0;"><div class="tcb-flex-row v-2 tcb-mobile-no-wrap m-edit tcb--cols--2" data-css="tve-u-16f8a014a33"><div class="tcb-flex-col"><div class="tcb-col"><a href="{({tcb_post_the_permalink})}" class="tve-dynamic-link" dynamic-postlink="tcb_post_the_permalink" data-shortcode-id="4187"><div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f8a014a34">
<div class="tve-content-box-background" data-css="tve-u-16f8a014a35" style=""></div>
<div class="tve-cb" data-css="tve-u-16f8a014a36"></div>
</div></a></div></div><div class="tcb-flex-col"><div class="tcb-col">
<div class="tcb-post-read-more thrv_wrapper tcb-with-icon tcb-flip tve_ea_thrive_animation tve_anim_forward" data-css="tve-u-16f8a014a37" style="" data-tcb_hover_state_parent="">
<a href="{({tcb_post_the_permalink})}" class="tcb-button-link tcb-post-read-more-link tve_evt_manager_listen tve_et_mouseover" data-tcb-events="__TCB_EVENT_{({{&quot;t&quot;:&quot;mouseover&quot;,&quot;config&quot;:{&quot;anim&quot;:&quot;forward&quot;,&quot;loop&quot;:1},&quot;a&quot;:&quot;thrive_animation&quot;}})}_TNEVE_BCT__"><span class="tcb-button-icon" style="">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display"><svg class="tcb-icon" viewBox="0 0 192 512" data-id="icon-angle-right-light" data-name="">
<path d="M166.9 264.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L127.3 256 25.1 155.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path>
</svg></div>
</span>
<span class="tcb-button-texts" style="">
<span class="tcb-button-text thrv-inline-text show-placeholder" style=""><br></span>
</span>
</a>
</div>
</div></div></div></div>
{({tcb_post_title css='tve-u-16f8a014a38' tcb_hover_state_parent=''})}
</script><script type="text/javascript">var tcb_current_post_lists=JSON.parse('[{\"identifier\":\"[data-css=\\\"tve-u-16f8a014a2f\\\"]\",\"template\":\"tve-u-16f8a014a2f\",\"attr\":{\"query\":\"{&#039;paged&#039;:1,&#039;filter&#039;:&#039;related&#039;,&#039;related&#039;:[&#039;category&#039;,&#039;post_tag&#039;],&#039;orderby&#039;:&#039;date&#039;,&#039;order&#039;:&#039;DESC&#039;,&#039;posts_per_page&#039;:&#039;3&#039;,&#039;offset&#039;:&#039;1&#039;,&#039;no_posts_text&#039;:&#039;There are no posts to display.&#039;,&#039;exclude_current_post&#039;:[&#039;1&#039;],&#039;queried_object&#039;:{&#039;ID&#039;:2507,&#039;post_author&#039;:&#039;1002&#039;,&#039;post_type&#039;:&#039;post&#039;}}\",\"type\":\"grid\",\"columns-d\":\"3\",\"columns-t\":\"3\",\"columns-m\":\"1\",\"vertical-space-d\":\"20\",\"horizontal-space-d\":\"20\",\"ct\":\"post_list-43439\",\"ct-name\":\"Small size 06\",\"tcb-elem-type\":\"post_list\",\"pagination-type\":\"none\",\"pages_near_current\":\"2\",\"element-name\":\"Post List\",\"css\":\"tve-u-16f8a014a2f\",\"vertical-space-t\":\"30\",\"horizontal-space-m\":\"0\",\"vertical-space-m\":\"30\",\"no_posts_text\":\"There are no posts to display.\",\"total_post_count\":19,\"total_sticky_count\":0,\"posts_per_page\":3,\"featured-content\":\"0\",\"class\":\"\"},\"query\":{\"paged\":1,\"filter\":\"related\",\"related\":[\"category\",\"post_tag\"],\"orderby\":\"date\",\"order\":\"DESC\",\"posts_per_page\":3,\"offset\":\"1\",\"no_posts_text\":\"There are no posts to display.\",\"exclude_current_post\":[\"1\"]},\"posts\":[8629,8578,8521]}]'); var tcb_post_lists=tcb_post_lists?[...tcb_post_lists,...tcb_current_post_lists]:tcb_current_post_lists;</script><script id="wp-emoji-settings" type="application/json">
{"baseUrl":"https://s.w.org/images/core/emoji/17.0.2/72x72/","ext":".png","svgUrl":"https://s.w.org/images/core/emoji/17.0.2/svg/","svgExt":".svg","source":{"concatemoji":"wp-includes/js/wp-emoji-release.min__q98f937dc.js"}}
</script>
<script type="module">
/* <![CDATA[ */
/*! This file is auto-generated */
var e="script#wp-emoji-settings",t=document.querySelector(e);if(!(t instanceof HTMLScriptElement))throw new Error("Element missing: "+e);const r=JSON.parse(t.text),s=(window._wpemojiSettings=r,"wpEmojiSettingsSupports"),o=["flag","emoji"];function i(e){try{var t={supportTests:e,timestamp:(new Date).valueOf()};sessionStorage.setItem(s,JSON.stringify(t))}catch(e){}}function c(e,t,n){e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(t,0,0);t=new Uint32Array(e.getImageData(0,0,e.canvas.width,e.canvas.height).data);e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(n,0,0);const r=new Uint32Array(e.getImageData(0,0,e.canvas.width,e.canvas.height).data);return t.every((e,t)=>e===r[t])}function p(e,t){e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(t,0,0);var n=e.getImageData(16,16,1,1);for(let e=0;e<n.data.length;e++)if(0!==n.data[e])return!1;return!0}function u(e,t,n,r){switch(t){case"flag":return n(e,"\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f","\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f")?!1:!n(e,"\ud83c\udde8\ud83c\uddf6","\ud83c\udde8\u200b\ud83c\uddf6")&&!n(e,"\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f","\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f");case"emoji":return!r(e,"\ud83e\u1fac8")}return!1}function f(e,t,n,r){let a;const s=(a="undefined"!=typeof WorkerGlobalScope&&self instanceof WorkerGlobalScope?new OffscreenCanvas(300,150):document.createElement("canvas")).getContext("2d",{willReadFrequently:!0}),o=(s.textBaseline="top",s.font="600 32px Arial",{});return e.forEach(e=>{o[e]=t(s,e,n,r)}),o}function a(e){var t=document.createElement("script");t.src=e,t.defer=!0,document.head.appendChild(t)}r.supports={everything:!0,everythingExceptFlag:!0},new Promise(t=>{let n=function(){try{var e=JSON.parse(sessionStorage.getItem(s));if("object"==typeof e&&"number"==typeof e.timestamp&&(new Date).valueOf()<e.timestamp+604800&&"object"==typeof e.supportTests)return e.supportTests}catch(e){}return null}();if(!n){if("undefined"!=typeof Worker&&"undefined"!=typeof OffscreenCanvas&&"undefined"!=typeof URL&&URL.createObjectURL&&"undefined"!=typeof Blob)try{var e="postMessage("+f.toString()+"("+[JSON.stringify(o),u.toString(),c.toString(),p.toString()].join(",")+"));",r=new Blob([e],{type:"text/javascript"});const a=new Worker(URL.createObjecturl(r),{name:"wpTestEmojiSupports"});return void(a.onmessage=e=>{i(n=e.data),a.terminate(),t(n)})}catch(e){}i(n=f(o,u,c,p))}t(n)}).then(e=>{for(const n in e)r.supports[n]=e[n],r.supports.everything=r.supports.everything&&r.supports[n],"flag"!==n&&(r.supports.everythingExceptFlag=r.supports.everythingExceptFlag&&r.supports[n]);var t;r.supports.everythingExceptFlag=r.supports.everythingExceptFlag&&!r.supports.flag,r.supports.everything||((t=r.source||{}).concatemoji?a(t.concatemoji):t.wpemoji&&t.twemoji&&(a(t.twemoji),a(t.wpemoji)))});
//# sourceURL=/wp-includes/js/wp-emoji-loader.min.js
/* ]]> */
</script>
<script type="text/javascript">/*<![CDATA[*/if ( !window.TL_Const ) {var TL_Const={"security":"ea42a27cef","ajax_url":"https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php","forms":[],"action_conversion":"tve_leads_ajax_conversion","action_impression":"tve_leads_ajax_impression","ajax_load":0,"custom_post_data":[],"current_screen":{"screen_type":4,"screen_id":5513},"ignored_fields":["email","_captcha_size","_captcha_theme","_captcha_type","_submit_option","_use_captcha","g-recaptcha-response","__tcb_lg_fc","__tcb_lg_msg","_state","_form_type","_error_message_option","_back_url","_submit_option","url","_asset_group","_asset_option","mailchimp_optin","tcb_token","tve_labels","tve_mapping","_api_custom_fields","_sendParams","_autofill"]};} else { window.TL_Front && TL_Front.extendConst && TL_Front.extendConst({"security":"ea42a27cef","ajax_url":"https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php","forms":[],"action_conversion":"tve_leads_ajax_conversion","action_impression":"tve_leads_ajax_impression","ajax_load":0,"custom_post_data":[],"current_screen":{"screen_type":4,"screen_id":5513},"ignored_fields":["email","_captcha_size","_captcha_theme","_captcha_type","_submit_option","_use_captcha","g-recaptcha-response","__tcb_lg_fc","__tcb_lg_msg","_state","_form_type","_error_message_option","_back_url","_submit_option","url","_asset_group","_asset_option","mailchimp_optin","tcb_token","tve_labels","tve_mapping","_api_custom_fields","_sendParams","_autofill"]})} /*]]> */</script><div></div><!-- start Simple Custom CSS and JS -->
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
var TVE_Ult_Data = {"ajaxurl":"https:\/\/www.optionspa.com\/wp-admin\/admin-ajax.php","ajax_load_action":"tve_ult_ajax_load","conversion_events_action":"tve_ult_conversion_event","shortcode_campaign_ids":[],"matched_display_settings":[],"campaign_ids":[],"post_id":5513,"is_singular":true,"tu_em":"","evergreen_redirects":[]};
/* ]]> */
</script>
<script src="wp-content/plugins/thrive-ultimatum/js/dist/no-campaign.min__q04f4ffbd.js" type="text/javascript" defer></script><script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrha001wojgqrogzwi01" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
