<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Learn how Bíblia & Caderno handles local Bible study data, advertising, and purchases in its free and paid editions.">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#FFFFFF" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#141416" media="(prefers-color-scheme: dark)">
    <title>Privacy Policy & Terms of Use | Bíblia &amp; Caderno</title>
    <link rel="canonical" href="{{ url()->current() }}">
     <link rel="icon" type="image/webp" href={{ asset("img/logo_biblia_carderno.webp") }} />
    <style>
        :root {
            color-scheme: light dark;
            --bg: #FFFFFF; --surface: #F7F7F8; --ink: #18181B; --muted: #52525B;
            --primary: #164D37; --line: #E4E4E7; --gold: #C5A46D; --soft: #F5F5F5;
        }
        @media (prefers-color-scheme: dark) {
            :root { --bg: #141416; --surface: #1E1E21; --ink: #F4F4F5; --muted: #B8B8C0;
                --primary: #A9D5BA; --line: #323237; --soft: #222225; }
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 28px; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 16px/1.75 system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; -webkit-font-smoothing: antialiased; }
        h1,h2,h3,p { margin: 0; } p,li { color: var(--muted); } strong { color: var(--ink); }
        p + p, ul + p { margin-top: 14px; }
        a { color: var(--primary); text-underline-offset: 4px; overflow-wrap: anywhere; }
        a:focus-visible { outline: 2px solid var(--primary); outline-offset: 4px; border-radius: 3px; }
        .wrap { width: min(1080px, calc(100% - 64px)); margin-inline: auto; }
        .skip { position: absolute; left: 12px; top: 12px; padding: 10px 16px; background: var(--bg); transform: translateY(-160%); z-index: 5; }
        .skip:focus { transform: none; }
        .hero { background: var(--bg); }
        .hero-inner { padding-top: 22px; }
        .topbar { display:flex; align-items:center; justify-content:space-between; gap:16px; padding-bottom:22px; border-bottom:1px solid var(--line); }
        .brand { display:flex; gap:12px; align-items:center; }
        .brand img { width:44px; height:44px; object-fit:contain; }
        .brand-name { font-size: 16px; font-weight: 700; letter-spacing: -.035em; line-height:1.4; }
        .brand-tagline { display:block; font-size:11px; color:var(--muted); line-height:1.5; }
        .top-label { font-size:12px; color:var(--muted); text-align:right; }
        .hero-copy { max-width:780px; margin:0 auto; padding:64px 0 48px; text-align:center; animation: enter .55s ease-out both; }
        .eyebrow { display:inline-flex; align-items:center; gap:8px; color:var(--muted); text-transform:uppercase; font-size:11px; font-weight:700; letter-spacing:.16em; }
        .eyebrow::before { content:''; width:18px; height:2px; background:var(--gold); }
        h1 { font-size:clamp(2.4rem,5.7vw,4rem); font-weight:650; line-height:1.09; letter-spacing:-.06em; margin:16px 0 20px; }
        .hero-copy p { font-size:17px; max-width:600px; margin-inline:auto; }
        .updated { display:inline-block; margin-top:24px; color:var(--muted); font-size:12px; }
        .summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); background:var(--surface); border:1px solid var(--line); border-radius:16px; margin:0 0 54px; padding:20px 0; }
        .summary-item { display:flex; align-items:flex-start; gap:12px; padding:4px 20px; }
        .summary-item + .summary-item { border-left:1px solid var(--line); }
        .glyph { display:grid; place-items:center; width:34px; height:34px; flex-shrink:0; color:var(--primary); }
        .glyph svg,.section-icon { width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:1.6; stroke-linecap:round; stroke-linejoin:round; }
        .summary-item strong { display:block; font-size:14px; line-height:1.45; }
        .summary-item p { font-size:13px; line-height:1.55; margin-top:4px; }
        .layout { display:grid; grid-template-columns:224px minmax(0,1fr); gap:60px; align-items:start; padding-bottom:60px; }
        .toc { position:sticky; top:28px; border-right:1px solid var(--line); padding:2px 20px 14px 0; }
        .toc-title { margin:0 0 14px 9px; font-size:11px; letter-spacing:.14em; text-transform:uppercase; font-weight:700; }
        .toc ol { list-style:none; margin:0; padding:0; }
        .toc a { display:flex; align-items:baseline; gap:12px; font-size:13px; padding:8px 9px; border-radius:7px; color:var(--muted); text-decoration:none; transition:background .18s,color .18s; }
        .toc a:hover,.toc a:focus-visible { background:var(--surface); color:var(--ink); }
        .toc a span { font-size:10px; font-variant-numeric:tabular-nums; color:var(--muted); }
        .sections { min-width:0; }
        .policy { padding:30px 0 32px; border-bottom:1px solid var(--line); }
        .policy:first-child { padding-top:0; } .policy:last-child { border-bottom:0; }
        .section-heading { display:flex; align-items:baseline; gap:14px; margin-bottom:18px; }
        .section-number { font-size:12px; color:var(--muted); font-weight:600; font-variant-numeric:tabular-nums; }
        .policy:target .section-number { color:var(--primary); }
        h2 { font-size:clamp(1.25rem,2.4vw,1.6rem); line-height:1.3; font-weight:650; letter-spacing:-.04em; }
        h3 { font-size:1rem; margin:0 0 6px; letter-spacing:-.02em; }
        ul { margin:12px 0 0; padding-left:22px; } li + li { margin-top:5px; }
        .note { border-left:2px solid var(--gold); padding:12px 18px; background:var(--surface); border-radius:0 8px 8px 0; margin-top:18px; font-size:14px; }
        .note + p { margin-top:14px; }
        .edition-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; margin:18px 0; }
        .edition { border:1px solid var(--line); border-radius:12px; padding:19px; background:var(--bg); }
        .edition.paid { border-top:2px solid var(--gold); }
        .edition-label { display:block; color:var(--muted); font-size:10px; text-transform:uppercase; letter-spacing:.12em; font-weight:700; margin-bottom:8px; }
        .edition p { font-size:14px; }
        .contact-link { display:inline-flex; align-items:center; gap:10px; padding:11px 15px; border:1px solid var(--line); border-radius:8px; font-size:14px; font-weight:600; text-decoration:none; margin-top:18px; max-width:100%; transition:background .2s; }
        .contact-link:hover { background:var(--surface); }
        .contact-link svg { flex-shrink:0; }
        footer { background:var(--surface); border-top:1px solid var(--line); padding:26px 0; font-size:12px; }
        .footer-inner { display:flex; flex-wrap:wrap; justify-content:space-between; gap:12px; align-items:center; }
        .footer-inner a { color:var(--muted); text-decoration:none; }
        @keyframes enter { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
        @media(max-width:800px) {
            .wrap { width:calc(100% - 40px); } .layout { grid-template-columns:1fr; gap:32px; }
            .toc { position:static; border-right:0; border-bottom:1px solid var(--line); padding-bottom:20px; }
            .toc ol { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); }
            .summary { margin-bottom:32px; } .summary-item { flex-direction:column; padding:4px 14px; gap:5px; }
            .hero-copy { padding:48px 0 35px; }
        }
        @media(max-width:480px) {
            .wrap { width:calc(100% - 32px); } .topbar { padding-bottom:16px; } .top-label { display:none; }
            .hero-copy { text-align:left; padding:40px 0 30px; } .hero-copy p { font-size:15px; }
            .summary { grid-template-columns:1fr; padding:0 16px; } .summary-item { flex-direction:row; gap:12px; padding:15px 0; }
            .summary-item + .summary-item { border-left:0; border-top:1px solid var(--line); }
            .toc a { font-size:12px; gap:7px; padding:8px 4px; } .edition-grid { grid-template-columns:1fr; }
            .policy { padding:24px 0; } .section-heading { gap:10px; } body { font-size:15px; }
        }
        @media(prefers-reduced-motion:reduce) { html { scroll-behavior:auto; } *,*::before,*::after { animation:none!important; transition:none!important; } }
        @media print { :root { color-scheme:light; --bg:#fff; --surface:#fff; --ink:#111; --muted:#333; --line:#ddd; --primary:#164D37; } .toc,.summary,.skip { display:none; } .layout { display:block; } .policy { break-inside:avoid; } .hero-copy { padding:20px 0; } }
    </style>
</head>
<body id="top">
    <a class="skip" href="#main">Skip to privacy policy</a>
    <header class="hero">
        <div class="wrap hero-inner">
            <div class="topbar">
            <div class="brand">
                <img src="{{ asset('img/logo_biblia_carderno.webp') }}" alt="" width="54" height="54">
                <div><div class="brand-name">Bíblia &amp; Caderno</div><span class="brand-tagline">Leia. Anote. Viva a Palavra.</span></div>
            </div>
            <span class="top-label">Legal documentation</span>
            </div>
            <div class="hero-copy">
                <span class="eyebrow">Privacy &amp; legal</span>
                <h1>Privacy Policy<br>&amp; Terms of Use</h1>
                <p>Your Bible study is personal. Learn how your notes, reading progress, advertising and purchases are handled in Bíblia &amp; Caderno.</p>
                <time class="updated" datetime="2026-12-06">Last updated: December 6, 2026</time>
            </div>
        </div>
    </header>
    <main class="wrap" id="main">
        <div class="summary" aria-label="Privacy at a glance">
            <div class="summary-item"><div class="glyph"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="3" width="10" height="18" rx="2"/><path d="M10 17h4"/></svg></div><div><strong>Local study data</strong><p>Study data is stored locally by the App.</p></div></div>
            <div class="summary-item"><div class="glyph"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v6c0 4 4 7 8 9 4-2 8-5 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg></div><div><strong>No account required</strong><p>No developer-hosted user profile.</p></div></div>
            <div class="summary-item"><div class="glyph"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m9 12 2 2 4-4"/></svg></div><div><strong>Ad-free paid edition</strong><p>Advertising applies to the free edition.</p></div></div>
        </div>
        <div class="layout">
            <aside class="toc"><nav aria-label="Table of contents">
                <p class="toc-title">On this page</p>
                <ol>
                    <li><a href="#scope"><span>01</span> Overview</a></li>
                    <li><a href="#local"><span>02</span> Local data</a></li>
                    <li><a href="#ads"><span>03</span> Advertising</a></li>
                    <li><a href="#editions"><span>04</span> Editions &amp; purchases</a></li>
                    <li><a href="#services"><span>05</span> Third-party services</a></li>
                    <li><a href="#retention"><span>06</span> Retention &amp; security</a></li>
                    <li><a href="#rights"><span>07</span> Your privacy rights</a></li>
                    <li><a href="#children"><span>08</span> Children's privacy</a></li>
                    <li><a href="#terms"><span>09</span> Terms of use</a></li>
                    <li><a href="#contact"><span>10</span> Changes &amp; contact</a></li>
                </ol>
            </nav></aside>
            <div class="sections">
                <section class="policy" id="scope"><div class="section-heading"><span class="section-number" aria-hidden="true">01</span><h2>Overview</h2></div>
                    <p>This Privacy Policy describes how Bíblia &amp; Caderno (the “App”), a Bible reading and personal note-taking application, handles information in its free and paid editions. “We” refers to the developer of Bíblia &amp; Caderno, who can be contacted using the email address in Section 10.</p>
                    <p>The App is designed to work without a user account or a developer-hosted user database. We do not require your name, email address, telephone number or other personal details to use its core Bible study features.</p>
                </section>
                <section class="policy" id="local"><div class="section-heading"><span class="section-number" aria-hidden="true">02</span><h2>Information stored on your device</h2></div>
                    <p>To provide its core features, the App stores study information and preferences locally on your device, such as:</p>
                    <ul><li>Notes, personal reflections and associated Bible references.</li><li>Highlights, bookmarks or reading positions, where available.</li><li>Reading progress and application settings.</li></ul>
                    <p>This information is used to display and restore your study experience. We do not upload it to our servers, create user profiles from it, sell it, or provide its contents to advertising partners.</p>
                    <div class="note"><p><strong>Your reflections are private.</strong> Bible study content can reveal religious beliefs or other sensitive information. We do not use your notes, highlights or reading history to target advertisements.</p></div>
                    <p>If you choose to export or share information using an available feature or your device's sharing tools, you decide which information leaves your device and where it goes.</p>
                </section>
                <section class="policy" id="ads"><div class="section-heading"><span class="section-number" aria-hidden="true">03</span><h2>Advertising in the free edition</h2></div>
                    <p>The free edition displays advertisements to support the development and maintenance of the App. Advertising is provided by third-party advertising services, which may process information independently of the App's local study data.</p>
                    <p>Depending on the advertising provider, device settings, consent and applicable law, this may include:</p>
                    <ul><li>IP address and approximate location inferred from it.</li><li>Device or advertising identifiers, such as the Android advertising ID.</li><li>Device, operating system and application information.</li><li>Ad impressions, clicks, interactions and technical diagnostics.</li></ul>
                    <p>These services may use information to deliver and measure advertisements, prevent fraud, maintain security and improve ad performance. Where consent is legally required, it must be obtained before the relevant advertising processing takes place. Available advertising privacy choices may also be managed through the advertising provider or device settings.</p>
                    <p>If Google AdMob is the advertising provider, its data practices are described in <a href="https://policies.google.com/privacy" rel="noopener noreferrer">Google's Privacy Policy</a> and <a href="https://policies.google.com/technologies/partner-sites" rel="noopener noreferrer">How Google uses information from sites or apps that use its services</a>.</p>
                    <div class="note"><p>Even non-personalized advertisements may involve limited processing of technical information. Your Bible notes and study history are not provided for advertising.</p></div>
                </section>
                <section class="policy" id="editions"><div class="section-heading"><span class="section-number" aria-hidden="true">04</span><h2>Free and paid editions</h2></div>
                    <p>Bíblia &amp; Caderno is offered in a free edition and a separate paid edition available through Google Play.</p>
                    <div class="edition-grid">
                        <div class="edition"><span class="edition-label">Free</span><h3>Free edition</h3><p>Access to available Bible study features, supported by advertising.</p></div>
                        <div class="edition paid"><span class="edition-label">Paid</span><h3>Ad-free edition</h3><p>No advertisements, with additional features as described in its Google Play listing.</p></div>
                    </div>
                    <p>Purchases of the paid edition are handled by Google Play. We do not directly receive or store your payment card details or Google account credentials. Pricing, availability, payment processing and refunds are subject to the applicable <a href="https://play.google.com/about/play-terms/" rel="noopener noreferrer">Google Play Terms of Service</a> and consumer protection laws.</p>
                    <p>Buying the paid edition does not by itself transfer notes or reading progress from the free edition. Retain a copy of your study data if an export or backup feature is available before changing editions.</p>
                </section>
                <section class="policy" id="services"><div class="section-heading"><span class="section-number" aria-hidden="true">05</span><h2>Third-party services and communications</h2></div>
                    <p>Google Play and any advertising service used by the free edition process information under their own privacy notices. External websites opened through the App are also governed by their own policies. These services may process data outside your country, subject to applicable legal requirements.</p>
                    <p>If you voluntarily contact us by email, we receive your email address and any information you include in your message. We use it to respond, provide support and handle privacy requests. Please do not include unnecessary sensitive information.</p>
                    <p>When you visit this policy page, the web hosting service may process standard connection information, such as an IP address and request logs, for operation and security. This page itself does not include advertising, analytics scripts or external font requests.</p>
                </section>
                <section class="policy" id="retention"><div class="section-heading"><span class="section-number" aria-hidden="true">06</span><h2>Data retention and security</h2></div>
                    <p>Local study data remains on your device until you delete it or remove the App's local storage. You can delete individual notes and other stored items using available in-app controls, or clear app data from your device settings. Uninstalling the App normally removes local app data, but operating system backups, exported files and copies you shared may remain separately.</p>
                    <p>We do not maintain a server copy of your study data to recover or delete. Your device's backup and restore settings may affect whether information is copied or restored. Keep your device secure and maintain any backups you need.</p>
                    <p>Support correspondence is retained only as long as reasonably necessary to respond, resolve issues or meet legal obligations. Third-party services apply their own retention and security practices. No method of storage or transmission can guarantee absolute security.</p>
                </section>
                <section class="policy" id="rights"><div class="section-heading"><span class="section-number" aria-hidden="true">07</span><h2>Your privacy rights and choices</h2></div>
                    <p>Depending on your jurisdiction, including Brazil under the Lei Geral de Proteção de Dados (LGPD), you may have rights to access, correct, delete or obtain information about personal data processing, and to withdraw consent where processing relies on it, subject to legal conditions.</p>
                    <p>You can manage locally stored data using the App or your device settings, and manage advertising choices using available privacy controls. For information held by an independent third-party service, you may also contact that provider directly.</p>
                    <p>You may contact us with privacy requests or concerns using the email address below, or lodge a complaint with the relevant data protection authority.</p>
                </section>
                <section class="policy" id="children"><div class="section-heading"><span class="section-number" aria-hidden="true">08</span><h2>Children's privacy</h2></div>
                    <p>The App does not require children or adults to create a user account or submit personal information to use its core features. We do not knowingly solicit children's personal data. If you are a parent or guardian and believe a child has sent us personal information, please contact us so we can take appropriate action.</p>
                    <p>Parents and guardians should supervise children's use of online services. Advertising and privacy requirements for children depend on the App's declared audience, applicable law and the configuration of its advertising services.</p>
                </section>
                <section class="policy" id="terms"><div class="section-heading"><span class="section-number" aria-hidden="true">09</span><h2>Terms of use</h2></div>
                    <p>The App is provided for personal Bible reading, study and note-taking. Use it lawfully and respect the intellectual property rights of the App and its content providers. Bible translations and other third-party content may be subject to separate copyright or licensing terms.</p>
                    <p>You retain any rights you have in the original personal notes you create. You are responsible for any information you choose to export or share.</p>
                    <p>We aim to keep the App functional and accurate, but features, compatibility and availability may change. To the extent permitted by law, uninterrupted operation or recovery of lost local data is not guaranteed. Nothing in these terms limits mandatory consumer rights or other protections under applicable law.</p>
                </section>
                <section class="policy" id="contact"><div class="section-heading"><span class="section-number" aria-hidden="true">10</span><h2>Changes and contact</h2></div>
                    <p>We may update this policy when App features, privacy practices or applicable requirements change. The revision date at the top of this page identifies the latest published version.</p>
                    <p>If you have questions about Bíblia &amp; Caderno, this Privacy Policy or your privacy rights, contact the developer:</p>
                    <a class="contact-link" href="mailto:u6081997752@gmail.com"><svg class="section-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>u6081997752@gmail.com</a>
                </section>
            </div>
        </div>
    </main>
    <footer><div class="wrap footer-inner"><p>© 2026 Bíblia &amp; Caderno. All rights reserved.</p><a href="#top">Back to top ↑</a></div></footer>
</body>
</html>
