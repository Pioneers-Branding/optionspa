<?php
// router.php - clean URLs for the PHP built-in server.
// Mirrors .htaccess so local dev matches production.
//
//   php -S localhost:8000 -t . router.php              (site at the root)
//   php -S localhost:8000 -t .. site/router.php        (site in a subfolder)
//
// Canonical URL form is /spravato-therapy - no .php, no trailing slash.
// Everything else 301s to it. The no-trailing-slash rule matters: page assets
// are directory-relative (wp-content/...), so a URL ending in / would make the
// browser resolve them one level too deep.

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$qs  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
$q   = $qs === null ? '' : '?' . $qs;

// Base path this site is mounted at ('' at the docroot, '/site' in a subfolder).
$norm = function ($p) { return rtrim(str_replace('\\', '/', realpath($p)), '/'); };
$base = substr($norm(__DIR__), strlen($norm($_SERVER['DOCUMENT_ROOT'])));

// Path relative to the site folder.
$path = $uri;
if ($base !== '' && strpos($path, $base) === 0) {
    $path = substr($path, strlen($base));
}
$path = ltrim($path, '/');
$hadSlash = $path !== '' && substr($path, -1) === '/';
$clean = trim($path, '/');

$go = function ($to) use ($base, $q) {
    header('Location: ' . $base . '/' . ltrim($to, '/') . $q, true, 301);
    exit;
};
$serve = function ($file) {
    require __DIR__ . '/' . $file;
    return true;
};
$exists = function ($file) { return is_file(__DIR__ . '/' . $file); };

// includes/ holds HTML fragments, not pages
if (strpos($clean, 'includes/') === 0) { http_response_code(403); echo 'Forbidden'; return true; }

// hacked spam category pages -> 410 Gone, mirrors .htaccess
if (preg_match('#^category[-/]casino(-utan-svensk-licens)?(\.php)?(/.*)?$#i', $clean)) {
    http_response_code(410); echo 'Gone'; return true;
}

// WordPress ?p=<id> query URLs -> canonical post (or home if deleted), strip query string
$postIds = [
    '2933' => 'privacy-policy',
    '2939' => 'terms-of-services',
    '2942' => 'disclaimer',
    '3045' => 'about-us',
    '3169' => 'events',
    '3262' => 'drug-addiction',
    '3267' => 'i-want-to-be-an-addict',
    '3272' => 'recovery',
    '3277' => 'when-you-feel-that-urge-again-lets-fix-it-together',
    '3285' => 'live-and-let-die-your-resolutionary-war',
    '3290' => 'no-you-are-not-in-denial',
    '3296' => 'rebuild-a-career-after-trials-without-forming-destructive-habits',
    '3302' => 'beyond-the-cage',
    '3378' => 'media',
    '3396' => 'how-to-get-help-for-drug-addiction-in-your-kids-what-parents-need-to-know',
    '3405' => 'hipaa-policy',
    '3500' => 'is-marriage-counseling-really-effective',
    '3514' => 'what-type-of-counseling-is-best-for-addiction-and-recovery',
    '3553' => 'location-reading',
    '3577' => 'counseling-center-in-reading',
    '3712' => 'insurances-accepted',
    '3968' => 'rediscover-your-mental-wellness-with-dr-crawford-readings-premier-tms-provider',
    '3984' => 'seasonal-depression-5-critical-treatments-you-can-implement-today',
    '4000' => 'why-psychotherapy-is-essential-alongside-tms-and-why-options-psychiatry-is-the-best-place-to-combine-both',
    '4198' => 'tms-quiz',
    '4312' => 'how-effective-is-tms-therapy',
    '4317' => 'can-you-recover-from-depression-without-treatment',
    '4346' => 'how-effective-is-treatment-in-psychiatry',
    '4358' => '10-symptoms-you-may-need-mental-health-treatment',
    '4388' => 'role-of-tms-therapy-in-improving-mental-health',
    '4413' => 'does-depression-treatment-work',
    '4439' => 'does-tms-therapy-work-for-anxiety',
    '4501' => 'how-long-is-treatment-for-mental-health',
    '4537' => 'when-to-talk-to-a-mental-health-professional',
    '4542' => 'does-medicare-cover-mental-health',
    '4556' => 'psychiatrist-in-reading',
    '4562' => 'mental-health-services-in-reading',
    '4567' => 'pennsylvania-counseling-services',
    '4571' => 'therapist-in-reading-pa',
    '4576' => 'anxiety-treatment',
    '4583' => 'how-long-is-tms-treatment',
    '4610' => 'how-often-do-you-need-tms-treatment',
    '4614' => 'how-does-tms-therapy-help-in-the-treatment-of-depression',
    '4618' => 'what-are-treatment-options-for-anxiety',
    '4628' => 'top-10-psychiatrists-in-pennsylvania',
    '4671' => 'is-tms-therapy-legitimate',
    '4679' => 'is-tms-dip-normal',
    '4704' => 'tms-ruined-my-life',
    '4735' => '',
    '4769' => 'dr-crawford',
    '4777' => 'adhd',
    '4789' => 'anxiety',
    '4800' => 'bipolar-disorder',
    '4808' => 'contact',
    '4816' => 'depression',
    '4824' => 'medication-management-options',
    '4833' => 'ocd',
    '4841' => 'ptsd',
    '4849' => 'tms-therapy-reading',
    '5089' => 'psychiatrists-for-adhd-diagnosis',
    '5116' => 'who-is-eligible-for-tms-therapy',
    '5122' => 'is-tms-therapy-safe',
    '5137' => 'coping-with-mental-health-challenges-during-the-holidays',
    '5148' => 'does-aetna-cover-tms-therapy',
    '5156' => 'what-are-the-symptoms-of-addiction',
    '5163' => 'is-depression-a-disability-understanding-your-rights-diagnosis-support-options',
    '5170' => 'mental-health-first-aid-what-it-is-why-it-matters-how-it-can-save-lives',
    '5228' => 'mental-health-relief-effective-treatments-for-anxiety-depression-and-stress',
    '5243' => 'does-magnesium-help-you-sleep-a-psychiatrist-explains-benefits-dosage-risks',
    '5246' => 'treatment-for-psychological-abuse-therapy-options-and-steps-to-heal',
    '5252' => 'is-anxiety-a-mood-disorder',
    '5504' => 'how-does-tms-work',
    '5513' => 'how-much-does-tms-cost',
    '5522' => 'does-ptsd-cause-memory-loss',
    '5523' => 'does-spravato-help-with-anxiety',
    '5524' => 'mental-health-check-in-7-signs-your-stress-or-anxiety-may-need-professional-support',
    '5525' => 'seasonal-depression-in-fall-and-winter-signs-causes-and-treatment-options',
    '5526' => 'mental-illness-awareness-week-how-to-recognize-when-its-time-to-seek-psychiatric-help',
    '5597' => 'is-tms-a-hoax',
    '5719' => 'is-adhd-a-disability',
    '5734' => 'is-behavioral-health-the-same-as-mental-health-reading-pa',
    '5744' => 'does-tricare-cover-tms-therapy-in-reading-pa',
    '5752' => 'what-are-tms-treatments-a-complete-guide-reading-pa',
    '5968' => 'thank-you',
    '5993' => 'psychiatrist-near-coatesville',
    '6001' => 'psychiatrist-near-wyomissing',
    '6935' => 'psychiatrist-near-birdsboro',
    '7010' => 'psychiatrist-near-kutztown',
    '7023' => 'psychiatrist-near-lancaster',
    '8436' => 'psychiatrist-near-lebanon',
    '8443' => 'psychiatrist-near-oley-valley',
    '8450' => 'psychiatrist-near-pottstown',
    '8457' => 'psychiatrist-near-pottsville',
    '8468' => 'psychiatrist-near-sinking-spring',
    '8475' => 'psychiatrist-near-west-reading',
    '8521' => 'tms-for-bipolar-depression',
    '8538' => 'spravato-therapy',
    '8568' => 'mental-health-awareness-month',
    '8578' => 'tms-therapy-side-effects-explained',
    '8629' => 'tms-therapy-vs-spravato',
    '8798' => 'is-spravato-covered-by-insurance',
    '8814' => 'is-ocd-a-disability',
    '8867' => 'is-bipolar-disorder-a-permanent-disability',
    '8924' => 'how-to-get-evaluated-for-spravato-therapy-a-complete-guide',
    '8960' => 'how-long-does-tms-therapy-last',
    '8970' => 'how-often-is-spravato-administered',
];
if (($clean === '' || $clean === 'index' || $clean === 'index.php') && $qs !== null && preg_match('/(?:^|&)p=(\d+)(?:&|$)/i', $qs, $pm)) {
    $target = isset($postIds[$pm[1]]) ? $postIds[$pm[1]] : '';
    header('Location: ' . $base . '/' . ltrim($target, '/'), true, 301);
    exit;
}
if (($clean === '' || $clean === 'index' || $clean === 'index.php') && $qs !== null && preg_match('/(?:^|&)trk=/i', $qs)) {
    header('Location: ' . $base . '/', true, 301);
    exit;
}
if (preg_match('#^wp-login(?:\.php)?$#i', $clean)) {
    header('Location: ' . $base . '/', true, 301);
    exit;
}
if (preg_match('#^(?:comments/)?feed(?:/.*)?$#i', $clean)) { $go(''); }

// legacy spam / deleted post URLs -> home
$legacySpamPattern = '#^(?:' . implode('|', [
    '1win-skachat-igraite-s-komfortom-v-liuboe-vremia',
    'casino-non-aams-legali-come-riconoscere-una-truffa',
    'casino-non-aams-prelievo-immediato-e-esperienze-di-assistenza-clienti',
    'formirovanie-kultury-pobedy-v-organizatsiiakh',
    'gde-publikuiutsia-ekskliuzivnye-aktsii-pin-up-i-kak-ikh-ispolzovat',
    'glck-fayl-paylasimi-pinco-download-da-inovasiyalar',
    'kak-zaregistrirovatsia-na-mostbet-shagi-i-sovety',
    'mostbet-az-istirak-proqrami-qazanc-imkanlari',
    'mostbet-hesabda-vsait-qaldiqda-silinm-riski-il-bagli-mulahizlr',
    'mostbet-kod-promocyjny-vs-tradycyjne-promocje-bukmacherskie',
    'objevovani-mobilnich-funkci-mostbet-prihlaseni-na-chytrych-telefonech',
    'obzor-kazino-pin-up-igrat-sloty-i-igry-s-bonusami',
    'onlain-kazino-pinko-mnenie-ekspertov-i-otzyvy-igrokov',
    'optimizatsiia-sistemnykh-stavok-sekrety-raschetov-v-1xbet',
    'pinco-yuklm-tcrubsi-uzr-istifadci-rylri-v-geri-donuslr',
    'ponimanie-bonusov-predlagaemykh-dlia-stavok-na-1xbet',
    'preimushchestva-i-nedostatki-1xbet-zerkalo-rabochee-na-segodnia',
    'sovety-po-stavkam-na-ofitsialnom-saite-pin-up-kz-vse-pravila',
    'wybieram-kasyno-online-z-blik-i-doswiadczenia-z-ruletka',
    'zalety-i-wady-platformy-vox-casino-co-warto-wiedziec-przed-gra',
]) . ')(?:-\d+)?(?:\.php)?(?:/.*)?$#i';
if (preg_match($legacySpamPattern, $clean)) { $go(''); }

// real static asset -> let the built-in server handle it
if ($clean !== '' && $exists($clean) && substr($clean, -4) !== '.php') { return false; }

// home
if ($clean === '' && !$hadSlash) { return $serve('index.php'); }
if ($clean === '')               { return $serve('index.php'); }
if ($clean === 'index.php' || $clean === 'index') { $go(''); }

// strip .php
if (substr($clean, -4) === '.php' && strpos($clean, 'wp-') !== 0) { $go(substr($clean, 0, -4)); }

// old WordPress nested URLs -> flat canonical
$nested = [
    'category/adhd' => 'category-adhd',
    'category/anxiety' => 'category-anxiety',
    'category/blog' => 'category-blog',
    'category/mental-health' => 'category-mental-health',
    'category/mental-health/page/2' => 'category-mental-health-page-2',
    'category/ocd' => 'category-ocd',
    'category/psychotherapy' => 'therapist-in-reading-pa',
    'category/spravato' => 'category-spravato',
    'category/tms-therapy' => 'category-tms-therapy',
    'category/tms-therapy/page/2' => 'category-tms-therapy-page-2',
    'category/uncategorized' => 'blog',
    'elementor-hf/footer' => '',
    'elementor-hf/header' => '',
    'location/reading' => 'location-reading',
];
if (isset($nested[$clean])) { $go($nested[$clean]); }

// date archives that were never exported -> home
if (preg_match('#^(?:19|20)\d{2}/\d{2}$#', $clean)) { $go(''); }

// /blog/page/N -> blog
if (preg_match('#^blog/page/\d+$#', $clean)) { $go('blog'); }

// retired URLs -> nearest live page
$retired = [
    'anxiety-treatment-reading-pa' => 'anxiety-treatment',
    'bipolar-affective-disorder'   => 'bipolar-disorder',
    'contact-us'                   => 'contact',
    'depression-treatment-reading-pa' => 'depression',
    'depression-treatment'         => 'depression',
    'get-started'                  => 'getstarted',
    'how-tms-therapy-helps-treat-depression' => 'how-does-tms-therapy-help-in-the-treatment-of-depression',
    'insurance-coverage'           => 'insurances-accepted',
    'insurance-plans'              => 'insurances-accepted',
    'is-spravato-covered-by-insurance-in-reading-pa' => 'is-spravato-covered-by-insurance',
    'new-blog-layout'              => 'blog',
    'ocd-treatment'                => 'ocd',
    'psychiatrist-in-reading-pa'   => 'location-reading',
    'ptsd-treatment'               => 'ptsd',
    'tms-therapy-reading-pa'       => 'tms-therapy-reading',
    // duplicate pages -> one main url (files kept, never served)
    '2026-05' => '', '2026-06' => '', '2026-07' => '', '2026-08' => '', '2026-09' => '',
    'generated-homepage'           => '',
    'elementor-hf-header'          => '',
    'elementor-hf-footer'          => '',
    'addiction-recovery'           => 'drug-addiction',
    'location'                     => 'location-reading',
    'tms-therapy'                  => 'tms-therapy-reading',
    'medication-management'        => 'medication-management-options',
    'med-management'               => 'medication-management-options',
    'anxiety-treatment-centers-in-pennsylvania' => 'anxiety-treatment',
    'does-aetna-cover-tms-therapy-your-complete-guide-to-tms-coverage-at-options-psychiatry' => 'does-aetna-cover-tms-therapy',
    'is-anxiety-a-mood-disorder-understanding-the-difference' => 'is-anxiety-a-mood-disorder',
    'what-are-the-symptoms-of-addiction-when-should-you-seek-mental-health-support' => 'what-are-the-symptoms-of-addiction',
    'blog-old'                     => 'blog',
    'contact-old'                  => 'contact',
    'dr-crawford-old'              => 'dr-crawford',
    'medication-management-options-old' => 'medication-management-options',
    'tms-therapy-reading-old'      => 'tms-therapy-reading',
    'thank-you-old'                => 'thank-you',
];
if (isset($retired[$clean])) { $go($retired[$clean]); }

// Thrive pagination placeholder / single post pagination & feeds -> canonical post
if (preg_match('#^(.*?)/(?:page|feed)(?:/.*)?$#i', urldecode($clean), $m)) {
    if (!isset($nested[$clean])) {
        $target = $m[1];
        if (isset($nested[$target])) {
            $target = $nested[$target];
        } elseif (isset($retired[$target])) {
            $target = $retired[$target];
        } elseif (preg_match('#^(?:19|20)\d{2}/\d{2}$#', $target)) {
            $target = '';
        }
        $go($target);
    }
}

// defunct WordPress REST API -> home
if (preg_match('#^wp-json(?:/.*)?$#i', $clean)) { $go(''); }

// real folder with its own index.php (e.g. lp/tms/) -> serve it with the slash,
// like Apache's DirectoryIndex + DirectorySlash
if ($exists($clean . '/index.php')) {
    if (!$hadSlash) { $go($clean . '/'); }
    return $serve($clean . '/index.php');
}

// drop a trailing slash
if ($hadSlash) { $go($clean); }

// serve the canonical URL from its flat file
if ($exists($clean . '.php')) { return $serve($clean . '.php'); }

http_response_code(404);
return $exists('404.php') ? $serve('404.php') : (print('404 Not Found') && true);
