<!DOCTYPE html>

<html lang="en-US" prefix="og: https://ogp.me/ns#">
<head>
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
<link href="wp-content/uploads/thrive/tcb-base-css-2972-1755248066.css" id="tcb-style-base-thrive_template-2972" media="all" rel="stylesheet" type="text/css"/><style class="tcb-lightspeed-style" id="tcb-style-template-thrive_template-2972" onload="typeof window.lightspeedOptimizeStylesheet === 'function' &amp;&amp; window.lightspeedOptimizeStylesheet()" type="text/css">@media (min-width: 300px){.tve-theme-2972 #wrapper{--footer-background-width: 100%;--top-background-width: 100%;--header-background-width: 100%;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c22ba3"]{margin-top: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c2ebc1"]{top: 28px;left: 10px;float: left;z-index: 3;max-width: 673px;position: absolute !important;padding: 4px 10px 4px 0px !important;margin-top: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c467df"]{border-right: 2px solid var(--tcb-skin-color-1) !important;}.tve-theme-2972 .content-section .section-content{padding: 20px 40px 20px 80px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c805e8"]{text-align: right;--tve-line-height: 1.35em;min-height: 22px;--tve-font-weight: var(--g-bold-weight,bold);--tve-font-size: 68px;}.tve-theme-2972 .content-section .section-background{background-color: transparent !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f89e87f26"]{letter-spacing: 2px;text-transform: uppercase !important;font-size: 10px !important;font-weight: var(--g-bold-weight,bold) !important;color: rgba(0,0,0,0.4) !important;--tcb-applied-color: rgba(0,0,0,0.4) !important;padding-top: 0px !important;margin-top: 0px !important;padding-bottom: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89e8f368"]{margin-top: 0px !important;margin-bottom: 0px !important;padding: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89e8f368"] .tve_social_items{font-size: 12px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89e98101"]{padding: 0px !important;margin-bottom: 12px !important;position: relative !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89eb68c9"]{font-size: 14px;width: 14px;height: 14px;position: relative;float: left;z-index: 3;margin-top: 0px !important;margin-bottom: 0px !important;margin-right: 8px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f89eb68c9"] > :first-child{color: rgba(0,0,0,0.25);}.tve-theme-2972 .content-section [data-css="tve-u-16f89edb649"]{padding: 20px 0px !important;margin-bottom: 20px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89ef6441"]::after{clear: both;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper{width: calc(33.3333% - 13.3333px);}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"] .tcb-button-link{border: none;background-color: transparent !important;padding-right: 24px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"]{margin-left: 0px;padding: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a32"]{margin: 0px 0px 10px !important;background-color: rgb(248,248,248) !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"] > .tcb-flex-col > .tcb-col{justify-content: center;min-height: 70px;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"]{--tve-color: rgb(37,37,39);min-width: 100% !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"] > .tcb-flex-col{padding-left: 0px;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a38"]{margin: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"] a,.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"]{font-size: 16px !important;font-weight: normal !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"]{border-top: 1px solid rgba(0,0,0,0.18);border-bottom: 1px solid rgba(0,0,0,0.18);padding-top: 20px !important;padding-bottom: 20px !important;margin-top: 15px !important;margin-bottom: 0px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"]:hover a,:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .tcb-post-title[data-css="tve-u-16f8a014a38"]:hover{color: rgb(0,143,255) !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a34"]{margin-top: 0px !important;margin-bottom: 0px !important;padding: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a35"]{background-image: url("wp-content/uploads/2026/11/holiday-blues-vs-depression-treatment-schedule.webp?v=3") !important;background-size: cover !important;background-position: 50% 50% !important;background-attachment: scroll !important;background-repeat: no-repeat !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .thrv-content-box [data-css="tve-u-16f8a014a36"]{min-height: 75px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(n+4)){margin-top: 0px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(3n)){margin-right: 20px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(3n){margin-right: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a030d58"]{padding: 0px !important;background-image: none !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a0331a3"]{padding-top: 0px !important;margin-top: 0px !important;padding-bottom: 0px !important;margin-bottom: 0px !important;font-weight: var(--g-bold-weight,bold) !important;color: var(--tcb-skin-color-3) !important;--tcb-applied-color: var$(--tcb-skin-color-3) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"] .tcb-button-link span{color: var(--tve-color,rgb(37,37,39));--tcb-applied-color: rgb(37,37,39);}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"]:hover .tcb-button-link span{color: var(--tve-color,var(--tcb-skin-color-0)) !important;--tcb-applied-color: var$(--tcb-skin-color-0) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a37"]:hover{--tve-color: var(--tcb-skin-color-0) !important;}.tve-theme-2972 .content-section [data-css="tve-u-171303f9e88"]{margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-17130612c5d"]{border-top: 1px solid rgba(0,0,0,0.12) !important;}.tve-theme-2972 .content-section [data-css="tve-u-172dc113ef3"]{float: none;padding: 0px !important;margin: 0px auto 40px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48e9"]{margin-top: 0px !important;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ea"]{padding-top: 0px !important;padding-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ea"] > .tcb-flex-col > .tcb-col{justify-content: center;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48eb"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ee"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link{letter-spacing: 2px;border-radius: 100px;overflow: hidden;box-shadow: rgba(203,203,203,0.18) 0px 3px 12px 0px;--tve-applied-box-shadow: 0px 3px 12px 0px rgba(203,203,203,0.18);background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;--tve-applied-background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;background-size: auto !important;background-attachment: scroll !important;padding: 25px 40px !important;background-position: 50% 50% !important;background-repeat: no-repeat !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link span{color: rgb(255,255,255);--tcb-applied-color: #fff;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link{font-size: var(--tve-font-size,13px) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]{--tve-font-size: 13px;--tve-text-transform: uppercase;--tve-color: var(--tcb-local-color-804be);--tve-applied---tve-color: var$(--tcb-local-color-804be);--tcb-local-color-804be: var(--tcb-skin-color-0);--tcb-local-color-63c2f: rgb(34,46,62);float: left;z-index: 3;position: relative;min-width: 250px;--tcb-local-color-62516: var(--tcb-local-color-804be) !important;margin-bottom: 0px !important;margin-top: 0px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link span{text-transform: var(--tve-text-transform,uppercase);color: var(--tve-color,var(--tcb-local-color-804be));--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-804be));--tcb-applied-color: var$(--tcb-local-color-804be);}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]:hover .tcb-button-link span{color: var(--tve-color,var(--tcb-local-color-63c2f) ) !important;--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-63c2f) ) !important;--tcb-applied-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]:hover{--tve-color: var(--tcb-local-color-63c2f) !important;--tve-applied---tve-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]:hover .tcb-button-link{box-shadow: rgba(203,203,203,0.18) 0px 14px 40px 0px !important;--tve-applied-box-shadow: 0px 14px 40px 0px rgba(203,203,203,0.18) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link{letter-spacing: 2px;border-radius: 100px;overflow: hidden;box-shadow: rgba(203,203,203,0.18) 0px 3px 12px 0px;--tve-applied-box-shadow: 0px 3px 12px 0px rgba(203,203,203,0.18);background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;--tve-applied-background-image: linear-gradient(rgb(255,255,255),rgb(255,255,255)) !important;background-size: auto !important;background-attachment: scroll !important;padding: 25px 40px !important;background-position: 50% 50% !important;background-repeat: no-repeat !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link span{color: rgb(255,255,255);--tcb-applied-color: #fff;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link{font-size: var(--tve-font-size,13px) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]{--tve-font-size: 13px;--tve-text-transform: uppercase;--tve-color: var(--tcb-local-color-804be);--tve-applied---tve-color: var$(--tcb-local-color-804be);--tcb-local-color-804be: var(--tcb-skin-color-0);--tcb-local-color-63c2f: rgb(34,46,62);float: right;z-index: 3;position: relative;min-width: 250px;--tcb-local-color-62516: var(--tcb-local-color-804be) !important;margin-bottom: 0px !important;margin-top: 0px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link span{text-transform: var(--tve-text-transform,uppercase);color: var(--tve-color,var(--tcb-local-color-804be));--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-804be));--tcb-applied-color: var$(--tcb-local-color-804be);}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]:hover .tcb-button-link span{color: var(--tve-color,var(--tcb-local-color-63c2f) ) !important;--tve-applied-color: var$(--tve-color,var$(--tcb-local-color-63c2f) ) !important;--tcb-applied-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]:hover{--tve-color: var(--tcb-local-color-63c2f) !important;--tve-applied---tve-color: var$(--tcb-local-color-63c2f) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]:hover .tcb-button-link{box-shadow: rgba(203,203,203,0.18) 0px 14px 40px 0px !important;--tve-applied-box-shadow: 0px 14px 40px 0px rgba(203,203,203,0.18) !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48f0"]{--tcb-local-color-icon: rgb(34,46,62);--tcb-local-color-var: rgb(34,46,62);--tve-icon-size: 13px;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ed"]{--tcb-local-color-icon: rgb(34,46,62);--tcb-local-color-var: rgb(34,46,62);--tve-icon-size: 13px;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(n+4){margin-top: 20px !important;}.tve-theme-2972 .top-section .section-background{background-size: auto,cover !important;background-position: 50% 50%,50% 0% !important;background-attachment: scroll,scroll !important;background-repeat: no-repeat,no-repeat !important;background-image: linear-gradient(rgba(2,3,4,0.1) 22%,rgba(2,3,4,0.55) 100%),url("wp-content/uploads/2026/11/holiday-blues-vs-depression-hero.webp?v=3") !important;}.tve-theme-2972 .top-section .section-content{display: flex;text-align: center;--tve-color: rgb(255,255,255);justify-content: flex-end;flex-direction: column;min-height: 528px !important;padding: 40px 20px 60px !important;}.tve-theme-2972 .top-section [data-css="tve-u-16ed08ce675"]{padding: 0px 0px 100px !important;margin-bottom: 0px !important;}:not(#tve) .tve-theme-2972 .top-section [data-css="tve-u-16f7f4f617e"]{color: rgb(255,255,255) !important;--tcb-applied-color: rgb(255,255,255) !important;padding-bottom: 0px !important;margin-bottom: 0px !important;font-size: 42px !important;font-weight: var(--g-bold-weight,bold) !important;}.tve-theme-2972 .top-section [data-css="tve-u-1707d75f09d"]{height: 75px;bottom: 0px;fill: rgb(255,255,255);}:not(#layout) .tve-theme-2972 #wrapper{--layout-content-width: 1320px;--layout-background-width: 1320px;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87742"]{max-width: 1320px;min-height: 1px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87741"]{--tcb-local-color-1763d: var(--tcb-skin-color-1);--tcb-local-related-1763d: --tcb-skin-color-1;--tcb-local-default-1763d: rgba(47,139,231,0.5);--tcb-local-color-d62ff: var(--tcb-skin-color-0);--tcb-local-related-d62ff: --tcb-skin-color-0;--tcb-local-default-d62ff: rgb(47,138,231);padding: 20px 40px 10px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95704"]{float: left;z-index: 3;position: relative;--tve-alignment: left;margin-top: 0px !important;margin-bottom: 0px !important;padding: 0px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95709"]::after{clear: both;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95d3a"]{max-width: 79.7%;}.tve-theme-2972 .top-section [data-css="tve-u-18016f95d5f"]{max-width: 20.3%;}.tve-theme-2972 .top-section [data-css="tve-u-18016fd96a6"]{background-color: rgb(22,60,99) !important;--background-color: rgb(22,60,99) !important;--tve-applied-background-color: rgb(22,60,99) !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016fdcc48"]{padding-top: 0px !important;padding-bottom: 0px !important;}.tve-theme-2972 .top-section{margin-top: -125px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016fedd95"]{float: right;z-index: 3;position: relative;--tve-alignment: right;--tcb-local-color-f3080: rgb(255,255,255) !important;--tcb-local-color-f2bba: rgba(255,255,255,0.5) !important;--tcb-local-color-trewq: rgba(255,255,255,0.7) !important;--tcb-local-color-poiuy: rgba(255,255,255,0.35) !important;--tcb-local-color-f83d7: rgba(255,255,255,0.4) !important;--tcb-local-color-frty6: rgba(255,255,255,0.2) !important;--tcb-local-color-flktr: rgba(255,255,255,0.8) !important;margin-top: 5px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016ff5240"]::after{clear: both;}.tve-theme-2972 .top-section [data-css="tve-u-18016fedd95"] .tve_social_items{font-size: 13px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016ff74d3"]{font-size: 13px !important;}:not(#tve) .tve-theme-2972 .top-section :not(#tve) [data-css="tve-u-18017074da8"]:hover svg.tcb-icon,:not(#tve) .tve-theme-2972 .top-section :not(#tve) [data-css="tve-u-18017074da8"]:hover .tve_s_icon .tve_sc_icon{color: rgb(255,179,121) !important;--tve-applied-color: rgb(255,179,121) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-180216a551b"]{font-weight: var(--g-bold-weight,bold) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-198aceccf90"]{font-weight: var(--g-bold-weight,bold) !important;font-size: 15px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-198acecd92e"]{font-weight: var(--g-bold-weight,bold) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-198acf15da0"]{font-size: 15px !important;}}@media (max-width: 1023px){.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper{width: calc(33.3333% - 13.3333px);}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a32"]{margin-bottom: 10px !important;}.tve-theme-2972 .content-section .section-content{padding: 20px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(n+4)){margin-top: 0px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(3n)){margin-right: 20px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(3n){margin-right: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c2ebc1"]{float: none;top: 0px;left: 0px;max-width: 100%;padding-left: 14px !important;margin-top: 0px !important;position: relative !important;margin-bottom: 15px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89ef6441"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c467df"]{border-right: none !important;border-left: 2px solid var(--tcb-skin-color-1) !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c22ba3"]{max-width: 100%;margin-top: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-171303f9e88"]{max-width: 100%;float: left;z-index: 3;position: relative;margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-17130439c0e"]::after{clear: both;}.tve-theme-2972 .top-section .section-content{min-height: 487px !important;padding: 40px 40px 60px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87741"]{padding: 40px !important;}}@media (max-width: 767px){.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper{width: calc(100% + 0px);}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(n+2)){margin-top: 30px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list [data-css="tve-u-16f8a014a33"]{flex-wrap: nowrap !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f8a014a2f"].tcb-post-list .post-wrapper{min-width: 100%;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:not(:nth-child(n+2)){margin-top: 0px !important;}.tve-theme-2972 .content-section .tcb-post-list[data-css="tve-u-16f8a014a2f"] .post-wrapper.thrv_wrapper:nth-child(n){margin-right: 0px !important;}.tve-theme-2972 .content-section .section-content{padding: 20px 10px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c22ba3"]{margin-top: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89c2ebc1"]{float: left;z-index: 3;position: relative;margin-left: auto !important;margin-right: auto !important;padding-top: 2px !important;padding-bottom: 2px !important;}.tve-theme-2972 .content-section [data-css="tve-u-16f89ef6441"]::after{clear: both;}.tve-theme-2972 .content-section [data-css="tve-u-171303f9e88"]{margin-bottom: 0px !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"]{float: none;--tve-font-size: 11px;min-width: 100% !important;}.tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"]{float: none;--tve-font-size: 11px;min-width: 100% !important;margin-top: 10px !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ec"] .tcb-button-link{font-size: var(--tve-font-size,11px) !important;}:not(#tve) .tve-theme-2972 .content-section [data-css="tve-u-1746d2d48ef"] .tcb-button-link{font-size: var(--tve-font-size,11px) !important;}.tve-theme-2972 .top-section .section-content{justify-content: flex-end;display: flex;flex-direction: column;padding: 20px 20px 40px !important;min-height: 329px !important;}.tve-theme-2972 .top-section [data-css="tve-u-18016f87741"]{padding: 30px 20px !important;}.tve-theme-2972 .top-section [data-css="tve-u-16ed08ce675"]{padding-bottom: 50px !important;}:not(#tve) .tve-theme-2972 .top-section [data-css="tve-u-18017085d9b"]{font-size: 24px !important;}:not(#tve) .tve-theme-2972 .top-section [data-css="tve-u-16f7f4f617e"]{font-size: 38px !important;}}</style>
<!-- Google Tag Manager for WordPress by gtm4wp.com -->
<script data-cfasync="false" data-pagespeed-no-defer="">
var gtm4wp_datalayer_name = "dataLayer";
var dataLayer = dataLayer || [];
</script>
<!-- End Google Tag Manager for WordPress by gtm4wp.com -->
<!-- Search Engine Optimization by Rank Math - https://rankmath.com/ -->
<title>Holiday Blues or Depression? Knowing the Difference</title>
<meta content="Feeling low this holiday season? How ordinary holiday blues differ from clinical depression, and when it is worth a conversation with a psychiatrist." name="description"/>
<meta content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large" name="robots"/>
<link href="https://www.optionspa.com/holiday-blues-vs-depression" rel="canonical"/>
<meta content="en_US" property="og:locale"/>
<meta content="article" property="og:type"/>
<meta content="Holiday Blues or Depression? Knowing the Difference" property="og:title"/>
<meta content="Feeling low this holiday season? How ordinary holiday blues differ from clinical depression, and when it is worth a conversation with a psychiatrist." property="og:description"/>
<meta content="https://www.optionspa.com/holiday-blues-vs-depression" property="og:url"/>
<meta content="Options Psychiatry" property="og:site_name"/>
<meta content="Depression" property="article:section"/>
<meta content="2026-12-10T14:00:00Z" property="og:updated_time"/>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/06/depressed_vbewsi.webp" property="og:image"/>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/06/depressed_vbewsi.webp" property="og:image:secure_url"/>
<meta content="1400" property="og:image:width"/>
<meta content="931" property="og:image:height"/>
<meta content="Man sitting outdoors against a brick wall with a hand on his forehead" property="og:image:alt"/>
<meta content="image/webp" property="og:image:type"/>
<meta content="2026-12-10T14:00:00Z" property="article:published_time"/>
<meta content="2026-12-10T14:00:00Z" property="article:modified_time"/>
<meta content="summary_large_image" name="twitter:card"/>
<meta content="Holiday Blues or Depression? Knowing the Difference" name="twitter:title"/>
<meta content="Feeling low this holiday season? How ordinary holiday blues differ from clinical depression, and when it is worth a conversation with a psychiatrist." name="twitter:description"/>
<meta content="https://www.optionspa.com/wp-content/uploads/2026/06/depressed_vbewsi.webp" name="twitter:image"/>
<meta content="Written by" name="twitter:label1"/>
<meta content="Options Psychiatry Clinical Team" name="twitter:data1"/>
<meta content="Time to read" name="twitter:label2"/>
<meta content="5 minutes" name="twitter:data2"/>
<!-- /Rank Math WordPress SEO plugin -->
<!-- start Simple Custom CSS and JS -->
<!-- Google Fonts -->

<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="_external/fonts.googleapis.com/css2/index__q179b911d.html" rel="stylesheet"/>
<!-- Font Awesome -->
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_cabdde2a.css" rel="stylesheet" type="text/css"/>

<!-- end Simple Custom CSS and JS -->
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_4e76bc5d.css" rel="stylesheet" type="text/css"/>

<style id="tve_global_variables" type="text/css">:root{--tcb-background-author-image:url("_external/secure.gravatar.com/avatar/0047baa95022e0117a11fdd310da4521de7ab91557a0210496da6c384c404e52/index__qb7b91a31.html");--tcb-background-user-image:url();--tcb-background-featured-image-thumbnail:url("wp-content/uploads/2026/11/holiday-blues-vs-depression-treatment-schedule.webp?v=3");--tcb-skin-color-0:hsla(var(--tcb-theme-main-master-h,210), var(--tcb-theme-main-master-s,77%), var(--tcb-theme-main-master-l,54%), var(--tcb-theme-main-master-a,1));--tcb-skin-color-0-h:var(--tcb-theme-main-master-h,210);--tcb-skin-color-0-s:var(--tcb-theme-main-master-s,77%);--tcb-skin-color-0-l:var(--tcb-theme-main-master-l,54%);--tcb-skin-color-0-a:1;--tcb-skin-color-1:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 2% ), calc(var(--tcb-theme-main-master-l,54%) - 0% ), 0.5);--tcb-skin-color-1-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-1-s:calc(var(--tcb-theme-main-master-s,77%) + 2% );--tcb-skin-color-1-l:calc(var(--tcb-theme-main-master-l,54%) - 0% );--tcb-skin-color-1-a:0.5;--tcb-skin-color-2:rgb(248, 248, 248);--tcb-skin-color-2-h:0;--tcb-skin-color-2-s:0%;--tcb-skin-color-2-l:97%;--tcb-skin-color-2-a:1;--tcb-skin-color-3:hsla(calc(var(--tcb-theme-main-master-h,210) + 30 ), 85%, 13%, 1);--tcb-skin-color-3-h:calc(var(--tcb-theme-main-master-h,210) + 30 );--tcb-skin-color-3-s:85%;--tcb-skin-color-3-l:13%;--tcb-skin-color-3-a:1;--tcb-skin-color-4:rgb(12, 17, 21);--tcb-skin-color-4-h:206;--tcb-skin-color-4-s:27%;--tcb-skin-color-4-l:6%;--tcb-skin-color-4-a:1;--tcb-skin-color-5:rgb(106, 107, 108);--tcb-skin-color-5-h:210;--tcb-skin-color-5-s:0%;--tcb-skin-color-5-l:41%;--tcb-skin-color-5-a:1;--tcb-skin-color-8:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 2% ), calc(var(--tcb-theme-main-master-l,54%) - 0% ), 0.18);--tcb-skin-color-8-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-8-s:calc(var(--tcb-theme-main-master-s,77%) + 2% );--tcb-skin-color-8-l:calc(var(--tcb-theme-main-master-l,54%) - 0% );--tcb-skin-color-8-a:0.18;--tcb-skin-color-9:hsla(calc(var(--tcb-theme-main-master-h,210) - 3 ), 56%, 96%, 1);--tcb-skin-color-9-h:calc(var(--tcb-theme-main-master-h,210) - 3 );--tcb-skin-color-9-s:56%;--tcb-skin-color-9-l:96%;--tcb-skin-color-9-a:1;--tcb-skin-color-10:hsla(calc(var(--tcb-theme-main-master-h,210) - 21 ), calc(var(--tcb-theme-main-master-s,77%) + 23% ), calc(var(--tcb-theme-main-master-l,54%) + 27% ), 1);--tcb-skin-color-10-h:calc(var(--tcb-theme-main-master-h,210) - 21 );--tcb-skin-color-10-s:calc(var(--tcb-theme-main-master-s,77%) + 23% );--tcb-skin-color-10-l:calc(var(--tcb-theme-main-master-l,54%) + 27% );--tcb-skin-color-10-a:1;--tcb-skin-color-13:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 2% ), calc(var(--tcb-theme-main-master-l,54%) - 18% ), 0.5);--tcb-skin-color-13-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-13-s:calc(var(--tcb-theme-main-master-s,77%) + 2% );--tcb-skin-color-13-l:calc(var(--tcb-theme-main-master-l,54%) - 18% );--tcb-skin-color-13-a:0.5;--tcb-skin-color-14:rgb(230, 230, 230);--tcb-skin-color-14-h:0;--tcb-skin-color-14-s:0%;--tcb-skin-color-14-l:90%;--tcb-skin-color-14-a:1;--tcb-skin-color-16:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), 3%, 36%, 1);--tcb-skin-color-16-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-16-s:3%;--tcb-skin-color-16-l:36%;--tcb-skin-color-16-a:1;--tcb-skin-color-18:hsla(calc(var(--tcb-theme-main-master-h,210) - 1 ), calc(var(--tcb-theme-main-master-s,77%) + 1% ), calc(var(--tcb-theme-main-master-l,54%) - 1% ), 0.8);--tcb-skin-color-18-h:calc(var(--tcb-theme-main-master-h,210) - 1 );--tcb-skin-color-18-s:calc(var(--tcb-theme-main-master-s,77%) + 1% );--tcb-skin-color-18-l:calc(var(--tcb-theme-main-master-l,54%) - 1% );--tcb-skin-color-18-a:0.8;--tcb-skin-color-19:hsla(calc(var(--tcb-theme-main-master-h,210) - 3 ), 56%, 96%, 0.85);--tcb-skin-color-19-h:calc(var(--tcb-theme-main-master-h,210) - 3 );--tcb-skin-color-19-s:56%;--tcb-skin-color-19-l:96%;--tcb-skin-color-19-a:0.85;--tcb-skin-color-20:hsla(calc(var(--tcb-theme-main-master-h,210) - 3 ), 56%, 96%, 0.9);--tcb-skin-color-20-h:calc(var(--tcb-theme-main-master-h,210) - 3 );--tcb-skin-color-20-s:56%;--tcb-skin-color-20-l:96%;--tcb-skin-color-20-a:0.9;--tcb-skin-color-21:hsla(calc(var(--tcb-theme-main-master-h,210) - 210 ), calc(var(--tcb-theme-main-master-s,77%) - 77% ), calc(var(--tcb-theme-main-master-l,54%) + 46% ), 1);--tcb-skin-color-21-h:calc(var(--tcb-theme-main-master-h,210) - 210 );--tcb-skin-color-21-s:calc(var(--tcb-theme-main-master-s,77%) - 77% );--tcb-skin-color-21-l:calc(var(--tcb-theme-main-master-l,54%) + 46% );--tcb-skin-color-21-a:1;--tcb-skin-color-22:rgb(255, 255, 255);--tcb-skin-color-22-h:0;--tcb-skin-color-22-s:0%;--tcb-skin-color-22-l:100%;--tcb-skin-color-22-a:1;--tcb-skin-color-23:rgb(32, 65, 71);--tcb-skin-color-23-h:189;--tcb-skin-color-23-s:37%;--tcb-skin-color-23-l:20%;--tcb-skin-color-23-a:1;--tcb-skin-color-24:rgb(59, 59, 59);--tcb-skin-color-24-h:0;--tcb-skin-color-24-s:0%;--tcb-skin-color-24-l:23%;--tcb-skin-color-24-a:1;--tcb-skin-color-25:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 5% ), calc(var(--tcb-theme-main-master-l,54%) + 8% ), 0.04);--tcb-skin-color-25-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-25-s:calc(var(--tcb-theme-main-master-s,77%) + 5% );--tcb-skin-color-25-l:calc(var(--tcb-theme-main-master-l,54%) + 8% );--tcb-skin-color-25-a:0.04;--tcb-skin-color-26:hsla(calc(var(--tcb-theme-main-master-h,210) + 1 ), calc(var(--tcb-theme-main-master-s,77%) + 6% ), calc(var(--tcb-theme-main-master-l,54%) + 9% ), 0.12);--tcb-skin-color-26-h:calc(var(--tcb-theme-main-master-h,210) + 1 );--tcb-skin-color-26-s:calc(var(--tcb-theme-main-master-s,77%) + 6% );--tcb-skin-color-26-l:calc(var(--tcb-theme-main-master-l,54%) + 9% );--tcb-skin-color-26-a:0.12;--tcb-skin-color-27:hsla(calc(var(--tcb-theme-main-master-h,210) + 10 ), calc(var(--tcb-theme-main-master-s,77%) + 6% ), calc(var(--tcb-theme-main-master-l,54%) + 17% ), 1);--tcb-skin-color-27-h:calc(var(--tcb-theme-main-master-h,210) + 10 );--tcb-skin-color-27-s:calc(var(--tcb-theme-main-master-s,77%) + 6% );--tcb-skin-color-27-l:calc(var(--tcb-theme-main-master-l,54%) + 17% );--tcb-skin-color-27-a:1;--tcb-skin-color-28:hsla(calc(var(--tcb-theme-main-master-h,210) + 2 ), calc(var(--tcb-theme-main-master-s,77%) - 34% ), calc(var(--tcb-theme-main-master-l,54%) + 27% ), 1);--tcb-skin-color-28-h:calc(var(--tcb-theme-main-master-h,210) + 2 );--tcb-skin-color-28-s:calc(var(--tcb-theme-main-master-s,77%) - 34% );--tcb-skin-color-28-l:calc(var(--tcb-theme-main-master-l,54%) + 27% );--tcb-skin-color-28-a:1;--tcb-skin-color-29:hsla(calc(var(--tcb-theme-main-master-h,210) - 0 ), calc(var(--tcb-theme-main-master-s,77%) + 6% ), calc(var(--tcb-theme-main-master-l,54%) + 10% ), 0.4);--tcb-skin-color-29-h:calc(var(--tcb-theme-main-master-h,210) - 0 );--tcb-skin-color-29-s:calc(var(--tcb-theme-main-master-s,77%) + 6% );--tcb-skin-color-29-l:calc(var(--tcb-theme-main-master-l,54%) + 10% );--tcb-skin-color-29-a:0.4;--tcb-skin-color-30:hsla(calc(var(--tcb-theme-main-master-h,210) - 1 ), calc(var(--tcb-theme-main-master-s,77%) + 5% ), calc(var(--tcb-theme-main-master-l,54%) + 8% ), 0.85);--tcb-skin-color-30-h:calc(var(--tcb-theme-main-master-h,210) - 1 );--tcb-skin-color-30-s:calc(var(--tcb-theme-main-master-s,77%) + 5% );--tcb-skin-color-30-l:calc(var(--tcb-theme-main-master-l,54%) + 8% );--tcb-skin-color-30-a:0.85;--tcb-main-master-h:210;--tcb-main-master-s:77%;--tcb-main-master-l:54%;--tcb-main-master-a:1;--tcb-theme-main-master-h:210;--tcb-theme-main-master-s:77%;--tcb-theme-main-master-l:54%;--tcb-theme-main-master-a:1;}</style>
<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_3be575df.css" rel="stylesheet" type="text/css"/>

<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_ccc6a6ed.css" rel="stylesheet" type="text/css"/>
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="icon" sizes="32x32"/>
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="icon" sizes="192x192"/>
<link href="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" rel="apple-touch-icon"/>
<meta content="wp-content/uploads/2025/12/OPTIONS-ADDICTION-RECOVERY-2.webp" name="msapplication-TileImage"/>

<link data-perf-bundle="1" href="wp-content/cache/perf/css/b_2b498496.css" rel="stylesheet" type="text/css"/>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-58G8N9XX"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
</script>
</head>
<body class="wp-singular post-template-default single single-post postid-9101 single-format-standard wp-theme-thrive-theme ehf-header ehf-footer ehf-template-thrive-theme ehf-stylesheet-thrive-theme tve-theme-2972 thrive-layout-20 elementor-default elementor-kit-4716">

<div class="hfeed site" id="page">
<?php include __DIR__ . '/includes/header.php'; ?>

<div class="tcb-style-wrap" id="wrapper">
<div class="theme-section top-section" id="theme-top-section">
<div class="section-background">
<svg class="svg-shape-bottom" data-css="tve-u-1707d75f09d" data-ct="38730" data-position="bottom" decoration-type="Rounded Corner" id="Layer_1" preserveaspectratio="none" version="1.1" viewbox="0 0 1000 234.7" width="100%" x="0px" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" y="0px">
<path class="p1707d75f097" d="M1000,2.2L571,172c-60.6,23.6-85.4,22.6-146.2,0L0,0v234.7h1000V2.2z"></path>
</svg>
</div>
<div class="section-content">
<div class="thrv_wrapper thrv-page-section thrv-lp-block tcb-local-vars-root tcb-window-width top-headerbaar" data-css="tve-u-18016f87741" data-inherit-lp-settings="1" data-keep-css_id="1" data-match-lp-colors="1" id="top-headerbaar" style="" tcb-template-id="3651" tcb-template-name="Benefits Area Block 10">
<div class="tve-page-section-out" data-css="tve-u-18016fd96a6"></div>
<div class="tve-page-section-in tve_empty_dropzone" data-css="tve-u-18016f87742">
<div class="thrv_wrapper thrv-columns" style="--tcb-col-el-width: 971;">
<div class="tcb-flex-row v-2 tcb-resized tcb--cols--2" data-css="tve-u-18016fdcc48">
<div class="tcb-flex-col" data-css="tve-u-18016f95d3a">
<div class="tcb-col">
<div class="tcb-clear" data-css="tve-u-18016f95709">
<div class="thrv_wrapper thrv_custom_html_shortcode" data-css="tve-u-18016f95704">
<div class="header-contactlist">
<ul>
<li><a href="tel:6107416567"><i aria-hidden="true" class="fa fa-phone"></i>(610) 741-6567</a></li>
<li><a href="mailto:info@optionspa.com"><i aria-hidden="true" class="fa fa-envelope-o"></i> info@optionspa.com</a></li>
</ul>
</div>
</div>
</div>
</div>
</div>
<div class="tcb-flex-col" data-css="tve-u-18016f95d5f">
<div class="tcb-col">
<div class="tcb-clear" data-css="tve-u-18016ff5240">
<div class="thrv_wrapper thrive_author_links thrv_social_custom thrv_social_follow tcb-local-vars-root tcb-custom-branding-social tve_links_style_5" data-css="tve-u-18016fedd95">
<div class="tve_social_items tve_social_custom tcb-social-follow tve_links_style_5 tve_social_itb tcb-local-vars-root tve-prevent-content-edit">
<div class="tve_s_item tve_s_fb_share thrv_wrapper tcb-local-vars-root" data-css="tve-u-18017074da8" data-href="https://www.facebook.com/OptionsAddiction" data-name="Facebook page" data-network="fb" data-s="fb_share">
<a href="https://www.facebook.com/OptionsAddiction" rel="nofollow" target="_blank">
<span class="tve_s_icon" data-css="tve-u-18016ff74d3">
<svg class="tcb-icon" data-id="facebook" viewbox="0 0 264 512">
<path d="M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229"></path>
</svg>
</span>
</a>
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
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-16ed08ce675">
<h1 class="entry-title" data-css="tve-u-16f7f4f617e"><span class="thrive-shortcode-content" data-attr-link="0" data-css="tve-u-18017085d9b" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_title" data-shortcode-name="Post Title">Holiday Blues or Depression? How to Tell the Difference</span></h1>
</div>
</div>
</div>

<div id="content">
<div class="main-container thrv_wrapper">
<div class="theme-section content-section" id="theme-content-section">
<div class="section-background"></div>
<div class="section-content">
<div class="tcb-clear" data-css="tve-u-16f89ef6441">
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f89c2ebc1">
<div class="tve-content-box-background" data-css="tve-u-16f89c467df"></div>
<div class="tve-cb" data-css="tve-u-16f89c805e8"></div>
</div>
</div>
<div class="tcb-clear" data-css="tve-u-17130439c0e">
<div class="thrv_wrapper thrv_text_element tcb-local-vars-root" data-css="tve-u-171303f9e88">
<h2 class="" data-css="tve-u-180216a551b" style="text-align: left;"><span class="thrive-shortcode-content" data-attr-css="" data-attr-link="1" data-attr-rel="0" data-attr-target="0" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_title" data-shortcode-name="Post title"><a data-css="" href="holiday-blues-vs-depression" title="Holiday Blues or Depression? How to Tell the Difference">Holiday Blues or Depression? How to Tell the Difference</a></span></h2>
</div>
</div>
<div class="thrv_wrapper thrv_text_element">
<div class="tcb-plain-text" data-css="tve-u-198aceccf90"><span class="thrive-shortcode-content" data-attr-date-format="F j, Y" data-attr-date-format-select="F j, Y" data-attr-show-time="0" data-attr-time-format="" data-attr-time-format-select="g:i a" data-attr-type="published" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_published_date" data-shortcode-name="Post date">December 10, 2026 </span></div>
</div>
<div class="thrv_wrapper thrv_text_element">
<div class="tcb-plain-text" data-css="tve-u-198acecd92e"><span class="thrive-shortcode-content" data-attr-link="0" data-attr-rel="0" data-attr-target="0" data-css="tve-u-198acf15da0" data-extra_key="" data-option-inline="1" data-shortcode="tcb_post_author_name" data-shortcode-name="Author name">Options Psychiatry Clinical Team</span></div>
</div>

<section class="tcb-post-content tcb-shortcode thrv_wrapper" data-css="tve-u-16f89c22ba3">
<!-- AEO & Direct Answer Summary Block -->
<div class="wp-block-group direct-answer-callout">
<p><strong>Quick Answer:</strong> <strong>Holiday blues</strong> are a low mood tied to the season. They usually ease within days or a couple of weeks and still let you enjoy some things. <strong>Depression</strong> lasts most of the day, nearly every day, for two weeks or more, and it gets in the way of work, sleep, eating and relationships. If your mood has not lifted after the holidays, or you are having thoughts of hurting yourself, reach out for help.</p>
</div>

<p>By the second week of December a lot of people feel flat, tired or weepy. The days are short, the calendar is packed, money is tight, and family time can stir up old hurts. Most of the time that is the holiday blues. Sometimes it is something more.</p>

<p>This post explains how the two differ, what to watch for, and when to book an appointment. If you are in crisis right now, skip to the last section.</p>

<!-- Table of Contents -->
<div class="wp-block-group toc-block" style="border-color:#e0e0e0;border-style:solid;border-width:1px;background-color:#f8f9fa;padding:20px;border-radius:6px;margin:25px 0;">
<div class="wp-block-group__inner-container is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading" style="font-size:18px;font-weight:700;margin-top:0;color:#173c63;">Table of Contents</h3>
<ul class="wp-block-list" style="margin-bottom:0;line-height:1.7;">
<li><a href="#what-are-the-holiday-blues">What are the holiday blues?</a></li>
<li><a href="#what-does-depression-look-like">What does depression look like?</a></li>
<li><a href="#a-simple-way-to-compare-them">A simple way to compare them</a></li>
<li><a href="#why-the-holidays-can-make-depression-worse">Why the holidays can make depression worse</a></li>
<li><a href="#things-that-help-ordinary-holiday-blues">Things that help ordinary holiday blues</a></li>
<li><a href="#when-it-is-time-to-get-help">When it is time to get help</a></li>
<li><a href="#how-to-support-someone-who-seems-to-be-struggling">How to support someone who seems to be struggling</a></li>
<li><a href="#if-you-are-thinking-about-harming-yourself">If you are thinking about harming yourself</a></li>
<li><a href="#faq">Frequently Asked Questions</a></li>
</ul>
</div>
</div>

<h2 id="what-are-the-holiday-blues">What are the holiday blues?</h2>

<p>The holiday blues are a stress reaction. They show up around specific triggers: a hard anniversary, a crowded schedule, a first holiday after a loss, a tense relative, a long drive in the dark. You may feel sad, irritable, lonely or worn out.</p>

<p>The key feature is that the mood follows the situation. You can still laugh at a good movie. A phone call with a friend may lift you for an hour. Sleep and appetite wobble but do not fall apart. When the season ends, so does the heaviness, usually within days or a couple of weeks.</p>

<h2 id="what-does-depression-look-like">What does depression look like?</h2>

<p>Major depression does not wait for a reason, and it does not lift because something nice happens. Clinicians look for five or more of these symptoms, present most of the day, nearly every day, for at least two weeks:</p>

<ul class="wp-block-list">
<li>A low or empty mood, or irritability</li>
<li>Little interest or pleasure in things you normally enjoy</li>
<li>Sleeping far too much or too little</li>
<li>Big changes in appetite or weight</li>
<li>Slowed down or restless in a way other people notice</li>
<li>Constant fatigue</li>
<li>Feelings of worthlessness or heavy guilt</li>
<li>Trouble concentrating or making simple decisions</li>
<li>Thoughts of death or suicide</li>
</ul>

<p>The word that matters most is "interference." Depression gets in the way of getting to work, caring for kids, answering messages, showering or leaving the house.</p>

<h2 id="a-simple-way-to-compare-them">A simple way to compare them</h2>

<p>Ask yourself four questions.</p>

<p><strong>How long has it lasted?</strong> A rough week around a family event is different from a month of feeling hollow.</p>

<p><strong>Does anything still feel good?</strong> If nothing does, even small things, take that seriously.</p>

<p><strong>What is happening to your daily life?</strong> Missing work, skipping meals or withdrawing from people you love is a sign to get checked.</p>

<p><strong>Has this happened before?</strong> A past depressive episode makes a new one more likely, and earlier treatment tends to make it easier to manage.</p>

<p>None of this is a diagnosis. Only a clinician who has talked with you can do that. But if you answer "yes" to the hard versions of these questions, it is worth a visit.</p>

<h2 id="why-the-holidays-can-make-depression-worse">Why the holidays can make depression worse</h2>

<p>Winter brings less daylight, and that can change sleep and energy in some people. Alcohol is more available, and it often worsens mood and sleep. Cancelled routines mean cancelled therapy and medication refills. Some people also go quiet on purpose, because they do not want to be the one who spoils the party.</p>

<p>If you are already in treatment, do not let the holidays break your routine. Refill medication before the office closes for the holiday, and tell your psychiatrist if you are drinking more than usual. If you are visiting family out of town, our team can talk with you about telehealth visits through our <a href="telepsychiatry-pennsylvania">telepsychiatry service</a>.</p>

<!-- In-Content CTA Card -->
<div class="in-content-cta">
<h3>Not Sure Which One You Are Dealing With?</h3>
<p>A psychiatric evaluation can sort out ordinary seasonal sadness from depression that needs treatment. The team at <strong>Options Psychiatry</strong> in Reading, PA will listen to your history and talk through your options.</p>
<p style="margin-bottom:0;"><a class="cta-link-btn" href="contact">Request a Consultation &rarr;</a></p>
</div>


<h2 id="things-that-help-ordinary-holiday-blues">Things that help ordinary holiday blues</h2>

<p>Small, boring steps work better than big resolutions.</p>

<ul class="wp-block-list">
<li>Keep a regular sleep and wake time, even on days off.</li>
<li>Go outside in daylight for 20 to 30 minutes if you can.</li>
<li>Say no to one thing. You do not have to attend everything.</li>
<li>Plan something simple to look forward to after the holidays.</li>
<li>Cut back on alcohol, which tends to flatten mood the next day.</li>
<li>Reach out to one person you trust, even with a short text.</li>
</ul>

<p>Our earlier post on <a href="coping-with-mental-health-challenges-during-the-holidays">coping with mental health challenges during the holidays</a> has more practical ideas for family gatherings.</p>

<h2 id="when-it-is-time-to-get-help">When it is time to get help</h2>

<p>Book an appointment if the low mood has lasted two weeks or more, if it is clearly affecting work or home, or if you feel hopeless about things getting better. Do not wait for January if you are already struggling. Depression is a medical condition, and it responds to treatment. Care may include talk therapy, medication management, or other options a psychiatrist can discuss with you. You can read more about <a href="depression">depression treatment at Options Psychiatry</a>.</p>

<p>If you have been through several treatments without much relief, we can also talk about <a href="treatment-resistant-depression-reading-pa">treatment-resistant depression</a> and the options that may fit you.</p>

<h2 id="how-to-support-someone-who-seems-to-be-struggling">How to support someone who seems to be struggling</h2>

<p>If a family member or friend is quiet this month, do not wait for them to bring it up. Ask something specific: "You have seemed tired lately. How are you really doing?" Then listen without rushing to fix things. Avoid lines like "just think positive" or "everyone feels this way at the holidays."</p>

<p>Offer a practical hand. Drive them to an appointment, sit with them while they call, or take one task off their list. If they say they are thinking about suicide, take it seriously, stay with them, and help them call or text 988.</p>

<h2 id="if-you-are-thinking-about-harming-yourself">If you are thinking about harming yourself</h2>

<p>You are not a burden, and help is available right now. Call or text <strong>988</strong> to reach the 988 Suicide &amp; Crisis Lifeline, any hour of the day or night. If you are in immediate danger, call 911 or go to the nearest emergency room.</p>

<p>If someone you love is saying they feel hopeless, ask them directly whether they are thinking about suicide. Asking does not plant the idea. It often brings relief. Then stay with them and help them call 988.</p>

<!-- Final Callout CTA Card -->
<div class="final-cta-card">
<h3>Talk With a Psychiatrist in Reading, PA</h3>
<p class="subtext">If the sadness has stayed past the holidays, or it is getting harder to get through the day, an evaluation is a reasonable next step. Our team sees adults in Reading, Wyomissing, West Reading and across Berks County.</p>
<a class="main-cta-btn" href="contact">Schedule a Consultation in Reading, PA</a>
<div class="contact-meta">
<p>Prefer to speak directly? Call our clinic at <a href="tel:6107416567">(610) 741-6567</a> | 2211 Quarry Drive, Suite E56, Reading, PA 19609</p>
</div>
</div>

<!-- FAQ Accordion Section -->
<section class="opt-section-faq" id="faq">
<div class="opt-section-header">
<h2>Frequently Asked Questions</h2>
<p>Quick answers to common questions about this topic.</p>
</div>

<div class="opt-faq-accordion" id="faq-accordion">
<div class="opt-faq-item rank-math-list-item" id="faq-question-1">
<button type="button" class="opt-faq-question rank-math-question" aria-expanded="false">
<span>How long do the holiday blues usually last?</span>
<span class="opt-faq-toggle"><i class="fas fa-chevron-down"></i></span>
</button>
<div class="opt-faq-answer rank-math-answer">
<p>They often ease within a few days to a couple of weeks, once the stress or trigger passes. If low mood lasts two weeks or more and affects daily life, it is worth talking with a clinician.</p>
</div>
</div>

<div class="opt-faq-item rank-math-list-item" id="faq-question-2">
<button type="button" class="opt-faq-question rank-math-question" aria-expanded="false">
<span>Can you have depression only during the holidays?</span>
<span class="opt-faq-toggle"><i class="fas fa-chevron-down"></i></span>
</button>
<div class="opt-faq-answer rank-math-answer">
<p>Some people notice a pattern of low mood every winter, which can be seasonal depression. A psychiatrist can tell whether your symptoms fit that pattern and what treatment options make sense.</p>
</div>
</div>

<div class="opt-faq-item rank-math-list-item" id="faq-question-3">
<button type="button" class="opt-faq-question rank-math-question" aria-expanded="false">
<span>Is feeling sad around the holidays a sign of depression?</span>
<span class="opt-faq-toggle"><i class="fas fa-chevron-down"></i></span>
</button>
<div class="opt-faq-answer rank-math-answer">
<p>Not by itself. Sadness is a normal response to loss, stress and loneliness. It becomes a concern when it is constant, you lose interest in everything, or you cannot function.</p>
</div>
</div>

<div class="opt-faq-item rank-math-list-item" id="faq-question-4">
<button type="button" class="opt-faq-question rank-math-question" aria-expanded="false">
<span>Where can I get help right now if I am in crisis?</span>
<span class="opt-faq-toggle"><i class="fas fa-chevron-down"></i></span>
</button>
<div class="opt-faq-answer rank-math-answer">
<p>Call or text 988 for the 988 Suicide &amp; Crisis Lifeline, available 24 hours a day. In an emergency, call 911.</p>
</div>
</div>

</div>
</section>


<script>
(function() {
function initFaqFloatingAccordion() {
const accordion = document.getElementById('faq-accordion');
if (!accordion) return;

if (accordion.getAttribute('data-init') === '1') return;
accordion.setAttribute('data-init', '1');

accordion.addEventListener('click', function(e) {
const btn = e.target.closest('.opt-faq-question');
if (!btn) return;
e.preventDefault();

const item = btn.closest('.opt-faq-item');
if (!item) return;
const isActive = item.classList.contains('opt-active');

// Close all sibling cards
accordion.querySelectorAll('.opt-faq-item').forEach(function(sibling) {
if (sibling !== item) {
sibling.classList.remove('opt-active');
const b = sibling.querySelector('.opt-faq-question');
if (b) b.setAttribute('aria-expanded', 'false');
}
});

// Toggle selected card
if (isActive) {
item.classList.remove('opt-active');
btn.setAttribute('aria-expanded', 'false');
} else {
item.classList.add('opt-active');
btn.setAttribute('aria-expanded', 'true');
}
});
}

if (document.readyState === 'loading') {
document.addEventListener('DOMContentLoaded', initFaqFloatingAccordion);
} else {
initFaqFloatingAccordion();
}
})();
</script>

<!-- Valid Schema.org JSON-LD (BlogPosting, FAQPage, BreadcrumbList) -->
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "BlogPosting",
   "@id": "https://www.optionspa.com/holiday-blues-vs-depression#article",
   "isPartOf": {
    "@type": "WebPage",
    "@id": "https://www.optionspa.com/holiday-blues-vs-depression"
   },
   "headline": "Holiday Blues or Depression? How to Tell the Difference",
   "description": "Feeling low this holiday season? How ordinary holiday blues differ from clinical depression, and when it is worth a conversation with a psychiatrist.",
   "mainEntityOfPage": "https://www.optionspa.com/holiday-blues-vs-depression",
   "datePublished": "2026-12-10T14:00:00Z",
   "dateModified": "2026-12-10T14:00:00Z",
   "inLanguage": "en-US",
   "articleSection": "Depression",
   "wordCount": 974,
   "author": {
    "@type": "Organization",
    "name": "Options Psychiatry Clinical Team",
    "url": "https://www.optionspa.com/"
   },
   "publisher": {
    "@type": "MedicalClinic",
    "name": "Options Psychiatry",
    "url": "https://www.optionspa.com/",
    "logo": {
     "@type": "ImageObject",
     "url": "https://www.optionspa.com/wp-content/uploads/2022/04/OPTIONS-ADDICTION-RECOVERY.png"
    },
    "address": {
     "@type": "PostalAddress",
     "streetAddress": "2211 Quarry Drive, Suite E56",
     "addressLocality": "Reading",
     "addressRegion": "PA",
     "postalCode": "19609",
     "addressCountry": "US"
    },
    "telephone": "(610) 741-6567"
   },
   "image": {
    "@type": "ImageObject",
    "url": "https://www.optionspa.com/wp-content/uploads/2026/06/depressed_vbewsi.webp",
    "width": 1400,
    "height": 931,
    "caption": "Man sitting outdoors against a brick wall with a hand on his forehead"
   },
   "keywords": [
    "holiday depression help PA"
   ]
  },
  {
   "@type": "FAQPage",
   "@id": "https://www.optionspa.com/holiday-blues-vs-depression#faq",
   "mainEntity": [
    {
     "@type": "Question",
     "name": "How long do the holiday blues usually last?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "They often ease within a few days to a couple of weeks, once the stress or trigger passes. If low mood lasts two weeks or more and affects daily life, it is worth talking with a clinician."
     }
    },
    {
     "@type": "Question",
     "name": "Can you have depression only during the holidays?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Some people notice a pattern of low mood every winter, which can be seasonal depression. A psychiatrist can tell whether your symptoms fit that pattern and what treatment options make sense."
     }
    },
    {
     "@type": "Question",
     "name": "Is feeling sad around the holidays a sign of depression?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Not by itself. Sadness is a normal response to loss, stress and loneliness. It becomes a concern when it is constant, you lose interest in everything, or you cannot function."
     }
    },
    {
     "@type": "Question",
     "name": "Where can I get help right now if I am in crisis?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Call or text 988 for the 988 Suicide & Crisis Lifeline, available 24 hours a day. In an emergency, call 911."
     }
    }
   ]
  },
  {
   "@type": "BreadcrumbList",
   "@id": "https://www.optionspa.com/holiday-blues-vs-depression#breadcrumb",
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
     "name": "Holiday Blues or Depression? Knowing the Difference",
     "item": "https://www.optionspa.com/holiday-blues-vs-depression"
    }
   ]
  }
 ]
}
</script>

<span class="tve-leads-two-step-trigger tl-2step-trigger-0"></span>
</section>

<!-- Previous / Next Navigation -->
<div class="thrv_wrapper thrive_prev_next tcb-compact-element tcb-local-vars-root" data-css="tve-u-172dc113ef3" data-ct="thrive_prev_next-qbebs7" data-ct-name="Previous Next Template 02">
<div class="thrive-prev-next-container">
<div class="thrv_wrapper thrv-columns" data-css="tve-u-1746d2d48e9" style="--tcb-col-el-width: 595.703;">
<div class="tcb-flex-row" data-css="tve-u-1746d2d48ea">
<div class="wrapper-shortcode tcb-flex-col ui-resizable" data-shortcode="thrive_prev_column">
<div class="tcb-col">
<div class="tcb-clear" data-css="tve-u-1746d2d48eb">
<div class="thrv_wrapper thrv-button thrv-button-v2 tcb-local-vars-root thrv-prev-next-button tcb-with-icon tcb_post_prev_link" data-button-style="btn-tpl-61034" data-css="tve-u-1746d2d48ec">
<a class="tcb-button-link tve-dynamic-link" dynamic-postlink="tcb_post_prev_link" href="how-often-is-spravato-administered">
<span class="tcb-button-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display tcb-local-vars-root" data-css="tve-u-1746d2d48ed"><svg class="tcb-icon" data-id="icon-angle-double-left-solid" viewbox="0 0 448 512"><path d="M223.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L319.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L393.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34zm-192 34l136 136c9.4 9.4 24.6 9.4 33.9 0l22.6-22.6c9.4-9.4 9.4-24.6 0-33.9L127.9 256l96.4-96.4c9.4-9.4 9.4-24.6 0-33.9L201.7 103c-9.4-9.4-24.6-9.4-33.9 0l-136 136c-9.5 9.4-9.5 24.6-.1 34z"></path></svg></div>
</span>
<span class="tcb-button-texts">
<span class="tcb-button-text thrv-inline-text">Previous Article</span>
</span>
</a>
</div>
</div>
</div>
</div>
<div class="wrapper-shortcode tcb-flex-col ui-resizable" data-shortcode="thrive_next_column">
<div class="tcb-col">
<div class="tcb-clear" data-css="tve-u-1746d2d48ee">
<div class="thrv_wrapper thrv-button thrv-button-v2 tcb-local-vars-root thrv-prev-next-button tcb-with-icon tcb-excluded-from-group-item tcb-flip tcb_post_next_link" data-button-size="s" data-button-style="btn-tpl-61034" data-css="tve-u-1746d2d48ef">
<a class="tcb-button-link tve-dynamic-link" dynamic-postlink="tcb_post_next_link" href="depression">
<span class="tcb-button-icon">
<div class="thrv_wrapper thrv_icon tve_no_drag tve_no_icons tcb-icon-inherit-style tcb-icon-display tcb-local-vars-root" data-css="tve-u-1746d2d48f0"><svg class="tcb-icon" data-id="icon-angle-double-right-solid" viewbox="0 0 448 512"><path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z"></path></svg></div>
</span>
<span class="tcb-button-texts">
<span class="tcb-button-text thrv-inline-text">Next Article</span>
</span>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- Share Widget -->
<div class="thrv_wrapper thrv_contentbox_shortcode thrv-content-box tve-elem-default-pad tcb-local-vars-root" data-css="tve-u-16f89edb649">
<div class="tve-content-box-background" data-css="tve-u-17130612c5d"></div>
<div class="tve-cb">
<div class="thrv_wrapper thrv_icon tcb-icon-display" data-css="tve-u-16f89eb68c9" data-float-d="1">
<svg class="tcb-icon" data-id="icon-share-alt-solid" viewbox="0 0 448 512">
<path d="M352 320c-22.608 0-43.387 7.819-59.79 20.895l-102.486-64.054a96.551 96.551 0 0 0 0-41.683l102.486-64.054C308.613 184.181 329.392 192 352 192c53.019 0 96-42.981 96-96S405.019 0 352 0s-96 42.981-96 96c0 7.158.79 14.13 2.276 20.841L155.79 180.895C139.387 167.819 118.608 160 96 160c-53.019 0-96 42.981-96 96s42.981 96 96 96c22.608 0 43.387-7.819 59.79-20.895l102.486 64.054A96.301 96.301 0 0 0 256 416c0 53.019 42.981 96 96 96s96-42.981 96-96-42.981-96-96-96z"></path>
</svg>
</div>
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-16f89e98101"><p data-css="tve-u-16f89e87f26">share this</p></div>
<div class="thrv_wrapper thrv_social_custom thrv_social" data-css="tve-u-16f89e8f368">
<div class="tve_social_items tve_social_custom tve_style_4 tve_social_cb">
<div class="tve_s_item tve_s_fb_share" data-href="https://www.optionspa.com/holiday-blues-vs-depression" data-label="Share" data-s="fb_share">
<a class="tve_s_link" href="javascript:void(0)"><span class="tve_s_icon thrv-svg-icon"><svg class="tcb-facebook" viewbox="0 0 16 28" xmlns="http://www.w3.org/2000/svg"><path d="M14.984 0.187v4.125h-2.453q-1.344 0-1.813 0.562t-0.469 1.687v2.953h4.578l-0.609 4.625h-3.969v11.859h-4.781v-11.859h-3.984v-4.625h3.984v-3.406q0-2.906 1.625-4.508t4.328-1.602q2.297 0 3.563 0.187z"></path></svg></span><span class="tve_s_text">Share</span><span class="tve_s_count">0</span></a>
</div>
<div class="tve_s_item tve_s_t_share" data-href="https://www.optionspa.com/holiday-blues-vs-depression" data-label="Tweet" data-s="t_share">
<a class="tve_s_link" href="javascript:void(0)"><span class="tve_s_icon thrv-svg-icon"><svg class="tcb-twitter" viewbox="0 0 26 28" xmlns="http://www.w3.org/2000/svg"><path d="M25.312 6.375q-1.047 1.531-2.531 2.609 0.016 0.219 0.016 0.656 0 2.031-0.594 4.055t-1.805 3.883-2.883 3.289-4.031 2.281-5.047 0.852q-4.234 0-7.75-2.266 0.547 0.063 1.219 0.063 3.516 0 6.266-2.156-1.641-0.031-2.938-1.008t-1.781-2.492q0.516 0.078 0.953 0.078 0.672 0 1.328-0.172-1.75-0.359-2.898-1.742t-1.148-3.211v-0.063q1.062 0.594 2.281 0.641-1.031-0.688-1.641-1.797t-0.609-2.406q0-1.375 0.688-2.547 1.891 2.328 4.602 3.727t5.805 1.555q-0.125-0.594-0.125-1.156 0-2.094 1.477-3.57t3.57-1.477q2.188 0 3.687 1.594 1.703-0.328 3.203-1.219-0.578 1.797-2.219 2.781 1.453-0.156 2.906-0.781z"></path></svg></span><span class="tve_s_text">Tweet</span><span class="tve_s_count">0</span></a>
</div>
<div class="tve_s_item tve_s_pin_share" data-href="https://www.optionspa.com/holiday-blues-vs-depression" data-label="Pin" data-s="pin_share">
<a class="tve_s_link" href="javascript:void(0)"><span class="tve_s_icon thrv-svg-icon"><svg class="tcb-pinterest" viewbox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M16 0c-8.837 0-16 7.163-16 16 0 6.778 4.217 12.568 10.169 14.899-0.14-1.266-0.266-3.208 0.055-4.59 0.291-1.249 1.876-7.953 1.876-7.953s-0.479-0.958-0.479-2.375c0-2.225 1.29-3.886 2.895-3.886 1.365 0 2.024 1.025 2.024 2.254 0 1.373-0.874 3.425-1.325 5.327-0.377 1.593 0.799 2.892 2.369 2.892 2.844 0 5.030-2.999 5.030-7.327 0-3.831-2.753-6.509-6.683-6.509-4.552 0-7.225 3.415-7.225 6.943 0 1.375 0.53 2.85 1.191 3.651 0.131 0.158 0.15 0.297 0.111 0.459-0.121 0.506-0.391 1.593-0.444 1.815-0.070 0.293-0.232 0.355-0.535 0.214-1.998-0.93-3.248-3.852-3.248-6.198 0-5.047 3.667-9.682 10.572-9.682 5.55 0 9.864 3.955 9.864 9.241 0 5.514-3.477 9.952-8.302 9.952-1.621 0-3.145-0.842-3.667-1.837 0 0-0.802 3.055-0.997 3.803-0.361 1.39-1.337 3.132-1.989 4.195 1.497 0.463 3.088 0.713 4.738 0.713 8.836-0 16-7.163 16-16s-7.163-16-16-16z"></path></svg></span><span class="tve_s_text">Pin</span><span class="tve_s_count">0</span></a>
</div>
</div>
</div>
</div>
</div>

<!-- Related Posts Section -->
<div class="thrv_wrapper thrv_text_element" data-css="tve-u-16f8a030d58">
<p data-css="tve-u-16f8a0331a3">Related Reading</p>
</div>
<div class="tcb-post-list tve-content-list thrv_wrapper" data-css="tve-u-16f8a014a2f" data-type="grid">

<article class="post-item post-wrapper thrv_wrapper" style="margin-bottom:20px;">
<div style="background:#ffffff;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);display:flex;flex-direction:column;height:100%;">
<a href="coping-with-mental-health-challenges-during-the-holidays" style="display:block;height:180px;overflow:hidden;">
<img decoding="async" loading="lazy" height="832" width="1248" src="wp-content/uploads/2026/02/Gemini_Generated_Image_yo9gfryo9gfryo9g-Photoroom.webp" alt="Coping With Mental Health Challenges During the Holidays" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;">
</a>
<div style="padding:18px;display:flex;flex-direction:column;flex-grow:1;">
<h4 style="margin:0 0 10px 0;font-size:17px;font-weight:700;line-height:1.4;"><a href="coping-with-mental-health-challenges-during-the-holidays" style="color:#173c63;text-decoration:none;">Coping With Mental Health Challenges During the Holidays</a></h4>
<p style="font-size:14px;color:#555;line-height:1.6;margin-bottom:16px;flex-grow:1;">Holiday stress, grief and loneliness can strain mental health. Learn practical coping strategies and when to seek psychiatric...</p>
<a href="coping-with-mental-health-challenges-during-the-holidays" style="color:#2f8be7;font-weight:700;font-size:14px;text-decoration:none;">Read Article &rarr;</a>
</div>
</div>
</article>

<article class="post-item post-wrapper thrv_wrapper" style="margin-bottom:20px;">
<div style="background:#ffffff;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);display:flex;flex-direction:column;height:100%;">
<a href="depression" style="display:block;height:180px;overflow:hidden;">
<img decoding="async" loading="lazy" height="1024" width="1024" src="wp-content/uploads/2026/06/depression-journey_gk42ae.webp" alt="Depression Treatment in Reading, PA" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;">
</a>
<div style="padding:18px;display:flex;flex-direction:column;flex-grow:1;">
<h4 style="margin:0 0 10px 0;font-size:17px;font-weight:700;line-height:1.4;"><a href="depression" style="color:#173c63;text-decoration:none;">Depression Treatment in Reading, PA</a></h4>
<p style="font-size:14px;color:#555;line-height:1.6;margin-bottom:16px;flex-grow:1;">Compassionate depression treatment in Reading, PA. Options Psychiatry offers therapy, medication management, TMS and Spravato...</p>
<a href="depression" style="color:#2f8be7;font-weight:700;font-size:14px;text-decoration:none;">Read Article &rarr;</a>
</div>
</div>
</article>

<article class="post-item post-wrapper thrv_wrapper" style="margin-bottom:20px;">
<div style="background:#ffffff;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);display:flex;flex-direction:column;height:100%;">
<a href="when-to-talk-to-a-mental-health-professional" style="display:block;height:180px;overflow:hidden;">
<img decoding="async" loading="lazy" height="667" width="1000" src="wp-content/uploads/2025/12/2149175160.webp" alt="When to Talk to a Mental Health Professional: 7 Signs" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;">
</a>
<div style="padding:18px;display:flex;flex-direction:column;flex-grow:1;">
<h4 style="margin:0 0 10px 0;font-size:17px;font-weight:700;line-height:1.4;"><a href="when-to-talk-to-a-mental-health-professional" style="color:#173c63;text-decoration:none;">When to Talk to a Mental Health Professional: 7 Signs</a></h4>
<p style="font-size:14px;color:#555;line-height:1.6;margin-bottom:16px;flex-grow:1;">Not sure when to talk to a mental health professional? Learn 7 signs it may be time to seek help, with guidance from Options...</p>
<a href="when-to-talk-to-a-mental-health-professional" style="color:#2f8be7;font-weight:700;font-size:14px;text-decoration:none;">Read Article &rarr;</a>
</div>
</div>
</article>



</div>

</div>
</div>
</div>
</div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
</div><!-- #page -->

<script id="jquery-core-js" src="wp-includes/js/jquery/jquery.min__qf43b551b.js" type="text/javascript" defer></script>
<script id="jquery-migrate-js" src="wp-includes/js/jquery/jquery-migrate.min__q558973c0.js" type="text/javascript" defer></script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrha001wojgqrogzwi01" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
