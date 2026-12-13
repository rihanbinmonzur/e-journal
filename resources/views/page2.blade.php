{{-- resources/views/home.blade.php
     JOIRD home page. Pass $issue, $articles, $issues, $indexes from a controller,
     or leave them out and the defaults in the PHP block below are used. --}}
@php
    $site = $site ?? [
        'name'    => 'Journal of One Initiative Research & Development',
        'short'   => 'JOIRD',
        'issn'    => '2958-2776',
        'doi'     => '10.65626',
        'phone'   => '+880 1401-023332',
        'email'   => 'info@joiresearch.com',
        'address' => 'Level 7, Plot 163-164, Sonargaon Road, Hatirpool, Dhanmondi, Dhaka-1205, Bangladesh',
        'cdn'     => 'https://cdn.joiresearch.com',
    ];

    $menu = $menu ?? [
        ['Current Issue', '/current-issue/'],
        ['Archive', '/archive/'],
        ['Editorial Team', '/editorial-team/'],
        ['Authors Guidelines', '/authors-guidelines/'],
        ['Announcements', '/announcements/'],
        ['Indexing', '/indexing/'],
    ];

    $aboutMenu = $aboutMenu ?? [
        ['About JOIRD', '/about-joird/'], ['Advisory Board', '/advisory-board/'],
        ['Editorial Team', '/editorial-team/'], ['Publication policy', '/publication-policy/'],
        ['Submissions', '/submissions/'], ['Privacy Statement', '/privacy-statement/'],
        ['Copyright', '/copyright/'], ['Licensing', '/licensing/'],
        ['Peer Review Process', '/peer-review-process/'],
        ['Article Processing Charge', '/article-processing-charge/'], ['Contact', '/contact/'],
    ];

    $covers = $covers ?? [
        ['Vol. 05, Issue No. 1', '/archive/vol-05-issue-no-1/', 'original_images/51.png'],
        ['Vol. 04, Issue No. 2', '/archive/vol-04-issue-no-2/', 'original_images/v4i2_cover_page_1.jpeg'],
        ['Vol. 04, Issue No. 1', '/archive/vol-04-issue-no-1/', 'original_images/v3-i2-cover.jpg'],
        ['Vol. 03, Issue No. 1', '/archive/vol-03-issue-no-1/', 'original_images/JOIRD-Cover-Vol1-issue1-front_g4lJTyA.jpg'],
    ];

    $stats = $stats ?? [
        ['7', 'Issues published'], ['58', 'Articles published'],
        ['6', 'Registries & indexes'], ['100%', 'Open access, free to download'],
    ];

    $issue = $issue ?? [
        'title' => 'Vol. 05, Issue No. 1',
        'url'   => '/archive/vol-05-issue-no-1/',
        'cover' => 'original_images/51.png',
        'count' => 9,
    ];

    $articles = $articles ?? [
        ['A Comparative Study of AI-Generated and Human-Generated Advertising Content Preferences in Consumer Purchase Decisions: Evidence from Bangladeshi Private University Students', 'Md. Asmaul Hossain, Zulfiqar Hasan', '/archive/vol-05-issue-no-1/v5i1a1/', '#'],
        ['Social Media Promotions, Online Reviews, and Restaurant Service Purchasing Decisions in Bangladesh: A SEM Analysis', 'Meher Neger, Tasmia Mahmud', '/archive/vol-05-issue-no-1/v5i1a2/', '#'],
        ['Contributions of Abdulhamid Ahmad Abusulayman on Child Development', 'Fatimatum Marziya, Thameem Ushama', '/archive/vol-05-issue-no-1/v5i1a3/', '#'],
        ['Said Nursi’s Understanding of Islam and Iman: An Analysis of the Risale-i Nur', 'Muhammad Abdul Mannan', '/archive/vol-05-issue-no-1/v5i1a4/', '#'],
        ['Advancement of Communal Harmony in Yathrib: A Perspective from the Medina Charter', 'Rafia Sultana', '/archive/vol-05-issue-no-1/v5i1a5/', '#'],
        ['Religious Misinformation on Facebook During the July–August 2024 Movement in Bangladesh: A Content Analysis of Communal Framing and Identity Manipulation', 'Mou Das', '/archive/vol-05-issue-no-1/v5i1a6/', '#'],
        ['Human Rights Abuses in Policing During the 2024 July Revolution in Bangladesh', 'Md Imamul Hossain, Saddamul Islam', '/archive/vol-05-issue-no-1/v5i1a7/', '#'],
        ['Graffiti as Resistance during the July 2024 Uprising in Bangladesh: A Postcolonial and Semiotic Analysis', 'Md. Kamal Hossain', '/archive/vol-05-issue-no-1/v5i1a8/', '#'],
        ['The Role of Allama Iqbal’s Philosophy and Poetry in the Muslim Renaissance: Context and Impact', 'Mohammad Ekramol Islam, Mohammad Jashim Uddin', '/archive/vol-05-issue-no-1/v5i1a9/', '#'],
    ];

    $callTypes = $callTypes ?? ['Original research articles', 'Review papers', 'Case studies', 'Thought-provoking essays'];

    $indexes = $indexes ?? [
        ['Open Access', 'original_images/Open_Access_Logo.png'], ['DOI', 'original_images/DOI_logo.png'],
        ['Crossref', 'original_images/crossref-logo-landscape-200.png'], ['ASCI', 'original_images/asci-logo.png'],
        ['OpenAlex', 'original_images/openalex-logo.png'], ['Google Scholar', 'original_images/Google_Scholar_logo.png'],
    ];

    $img = fn ($path) => rtrim($site['cdn'], '/') . '/' . ltrim($path, '/');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') | {{ $site['name'] }}</title>
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="Home">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ $img('images/v3-i2-cover-sq.original.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600&family=Source+Serif+4:ital,wght@0,500;0,700;1,500&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #12263f; --navy-2: #1d3a5f; --mist: #eef2f6; --line: #d5dde6;
            --text: #1c2530; --muted: #5a6877; --amber: #b87410; --white: #fff;
            --serif: "Source Serif 4", Georgia, serif;
            --sans: "Source Sans 3", system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; font: 400 1rem/1.6 var(--sans); color: var(--text); background: var(--white); }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }
        :focus-visible { outline: 3px solid var(--amber); outline-offset: 2px; }
        .wrap { width: min(1160px, 100% - 2.5rem); margin-inline: auto; }

        /* top bar */
        .topbar { background: var(--navy); color: #cfd9e5; font-size: .875rem; }
        .topbar .wrap { display: flex; flex-wrap: wrap; gap: .25rem 1.5rem; justify-content: space-between; padding-block: .5rem; }
        .topbar a:hover { color: #fff; }

        /* header */
        .header { border-bottom: 1px solid var(--line); background: var(--white); position: sticky; top: 0; z-index: 20; }
        .header .wrap { display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; min-height: 72px; }
        .logo img { height: 48px; width: auto; }
        .nav { display: flex; align-items: center; gap: 1.5rem; }
        .nav > ul { display: flex; gap: 1.25rem; list-style: none; margin: 0; padding: 0; }
        .nav a, .nav summary { font-weight: 600; cursor: pointer; }
        .nav a:hover, .nav summary:hover { color: var(--amber); }
        .dropdown { position: relative; }
        .dropdown summary { list-style: none; }
        .dropdown summary::-webkit-details-marker { display: none; }
        .dropdown summary::after { content: " \25BE"; font-size: .75em; }
        .dropdown ul { position: absolute; top: 100%; left: 0; min-width: 240px; margin: .5rem 0 0; padding: .5rem 0; list-style: none; background: var(--white); border: 1px solid var(--line); box-shadow: 0 8px 24px rgba(18,38,63,.12); }
        .dropdown li a { display: block; padding: .4rem 1rem; font-weight: 400; }
        .dropdown li a:hover { background: var(--mist); }
        .btn { display: inline-block; padding: .7rem 1.25rem; font-weight: 600; border: 2px solid var(--navy); border-radius: 4px; transition: background .15s, color .15s; }
        .btn-solid { background: var(--navy); color: var(--white); }
        .btn-solid:hover { background: var(--navy-2); }
        .btn-line:hover { background: var(--navy); color: var(--white); }
        .btn-amber { background: var(--amber); border-color: var(--amber); color: var(--white); }
        .btn-amber:hover { filter: brightness(.92); }
        .menu-toggle { display: none; }

        /* hero */
        .hero { background: var(--mist); padding-block: 4rem; }
        .hero .wrap { display: grid; grid-template-columns: 1.1fr .9fr; gap: 3rem; align-items: center; }
        .hero h1 { font: 700 clamp(2.25rem, 5vw, 3.5rem)/1.1 var(--serif); margin: .5rem 0 1rem; color: var(--navy); }
        .hero h1 em { font-weight: 500; }
        .kicker { color: var(--muted); font-weight: 600; margin: 0; }
        .lede { max-width: 60ch; color: var(--muted); font-size: 1.125rem; }
        .actions { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 1.75rem; }
        .facts { display: grid; grid-template-columns: repeat(4, auto); gap: 1.5rem; margin: 2.5rem 0 0; padding-top: 1.5rem; border-top: 1px solid var(--line); justify-content: start; }
        .facts dt { font-size: .875rem; color: var(--muted); }
        .facts dd { margin: 0; font: 600 1.125rem var(--serif); }
        .covers { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        .covers a:first-child { grid-column: span 2; max-width: 260px; justify-self: center; }
        .covers img { width: 100%; box-shadow: 0 10px 28px rgba(18,38,63,.22); transition: transform .2s; }
        .covers a:hover img { transform: translateY(-4px); }

        /* stats */
        .stats { background: var(--navy); color: var(--white); }
        .stats .wrap { display: grid; grid-template-columns: repeat(4, 1fr); }
        .stats div { padding: 1.75rem 1rem; text-align: center; border-left: 1px solid rgba(255,255,255,.15); }
        .stats div:first-child { border-left: 0; }
        .stats strong { display: block; font: 700 2.25rem/1.1 var(--serif); }
        .stats span { color: #cfd9e5; font-size: .9375rem; }

        /* sections */
        section { padding-block: 4rem; }
        h2 { font: 700 2rem/1.2 var(--serif); color: var(--navy); margin: 0 0 1rem; }
        .call .wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start; }
        .call ul { list-style: none; margin: 0 0 1.5rem; padding: 0; border-top: 1px solid var(--line); }
        .call li { padding: .75rem 0; border-bottom: 1px solid var(--line); font-weight: 600; }

        .issue-head { display: grid; grid-template-columns: 220px 1fr; gap: 2.5rem; align-items: start; }
        .issue-head img { box-shadow: 0 10px 28px rgba(18,38,63,.2); }
        .articles { list-style: none; margin: 0; padding: 0; }
        .article { display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: center; padding: 1.1rem 0; border-bottom: 1px solid var(--line); }
        .article h3 { font: 600 1.125rem/1.35 var(--serif); margin: 0 0 .25rem; }
        .article h3 a:hover { color: var(--amber); }
        .authors { margin: 0; color: var(--muted); }
        .pdf { font-weight: 600; font-size: .875rem; padding: .35rem .75rem; border: 1px solid var(--navy); border-radius: 4px; }
        .pdf:hover { background: var(--navy); color: var(--white); }
        .more { margin-top: 2rem; }

        .indexes { background: var(--mist); }
        .indexes h2 { text-align: center; }
        .logos { display: flex; flex-wrap: wrap; gap: 2rem 3rem; justify-content: center; align-items: center; }
        .logos img { height: 44px; width: auto; filter: grayscale(1); opacity: .8; transition: filter .2s, opacity .2s; }
        .logos img:hover { filter: none; opacity: 1; }

        .cta { background: var(--navy); color: var(--white); text-align: center; }
        .cta h2 { color: var(--white); }
        .cta p { max-width: 55ch; margin: 0 auto 1.75rem; color: #cfd9e5; }
        .cta .actions { justify-content: center; }
        .cta .btn-line { border-color: var(--white); color: var(--white); }
        .cta .btn-line:hover { background: var(--white); color: var(--navy); }

        /* footer */
        .footer { background: #0c1a2c; color: #b7c3d1; padding-block: 3rem 1.5rem; font-size: .9375rem; }
        .footer .grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.3fr; gap: 2.5rem; }
        .footer h4 { color: var(--white); font: 600 1rem var(--serif); margin: 0 0 .75rem; }
        .footer ul { list-style: none; margin: 0; padding: 0; }
        .footer li { margin-bottom: .4rem; }
        .footer a:hover { color: #fff; text-decoration: underline; }
        .footer img { height: 48px; width: auto; margin-bottom: 1rem; }
        .footer address { font-style: normal; }
        .legal { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .75rem; margin-top: 2.5rem; padding-top: 1.25rem; border-top: 1px solid rgba(255,255,255,.12); font-size: .875rem; }
        .legal ul { display: flex; gap: 1.25rem; }

        @@media (max-width: 900px) {
            .hero .wrap, .call .wrap { grid-template-columns: 1fr; }
            .stats .wrap { grid-template-columns: repeat(2, 1fr); }
            .stats div:nth-child(3) { border-left: 0; }
            .footer .grid { grid-template-columns: 1fr 1fr; }
            .menu-toggle { display: inline-block; background: none; border: 1px solid var(--navy); border-radius: 4px; padding: .4rem .8rem; font: 600 1rem var(--sans); }
            .nav { display: none; position: absolute; inset: 100% 0 auto 0; background: var(--white); border-bottom: 1px solid var(--line); flex-direction: column; align-items: flex-start; padding: 1rem 1.25rem; }
            .nav.open { display: flex; }
            .nav > ul { flex-direction: column; }
            .dropdown ul { position: static; box-shadow: none; border: 0; padding-left: .5rem; }
        }
        @@media (max-width: 600px) {
            .facts { grid-template-columns: repeat(2, auto); }
            .issue-head { grid-template-columns: 1fr; }
            .issue-head img { max-width: 200px; }
            .article { grid-template-columns: 1fr; }
            .footer .grid { grid-template-columns: 1fr; }
        }
        @@media (prefers-reduced-motion: reduce) { * { transition: none !important; scroll-behavior: auto !important; } }
    </style>
</head>
<body>

    {{-- Top bar --}}
    <div class="topbar">
        <div class="wrap">
            <span>
                <a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone']) }}">{{ $site['phone'] }}</a> &nbsp;
                <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
            </span>
            <span>ISSN {{ $site['issn'] }} · DOI {{ $site['doi'] }} · Open access</span>
        </div>
    </div>

    {{-- Header --}}
    <header class="header">
        <div class="wrap">
            <a class="logo" href="{{ url('/') }}" aria-label="{{ $site['name'] }}">
                <img src="{{ $img('original_images/JOIRD-Logo-named_1.png') }}" alt="{{ $site['name'] }}">
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav"
                    onclick="const n=document.getElementById('main-nav');const o=n.classList.toggle('open');this.setAttribute('aria-expanded',o)">
                Menu
            </button>

            <nav class="nav" id="main-nav" aria-label="Main">
                <ul>
                    <li class="dropdown">
                        <details>
                            <summary>About</summary>
                            <ul>
                                @foreach ($aboutMenu as [$label, $path])
                                    <li><a href="{{ url($path) }}">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        </details>
                    </li>
                    @foreach ($menu as [$label, $path])
                        <li><a href="{{ url($path) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
                <a class="btn btn-solid" href="{{ url('/submissions/') }}">Submit paper</a>
            </nav>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <div class="hero">
            <div class="wrap">
                <div>
                    <p class="kicker">International · Peer-reviewed · Open access</p>
                    <h1>Journal of One Initiative <em>Research &amp; Development</em></h1>
                    <p class="lede">
                        A half-yearly, trilingual, multidisciplinary journal published by One Initiative Research &amp;
                        Development (OIRD). Scholars, academics and researchers from Bangladesh and abroad publish here in
                        print and online, and every article is free to read and download.
                    </p>
                    <div class="actions">
                        <a class="btn btn-solid" href="{{ url('/submissions/') }}">Submit your paper</a>
                        <a class="btn btn-line" href="{{ url($issue['url']) }}">Read the latest issue</a>
                    </div>
                    <dl class="facts">
                        <div><dt>ISSN</dt><dd>{{ $site['issn'] }}</dd></div>
                        <div><dt>DOI prefix</dt><dd>{{ $site['doi'] }}</dd></div>
                        <div><dt>Frequency</dt><dd>Half-yearly</dd></div>
                        <div><dt>Review</dt><dd>Peer-reviewed</dd></div>
                    </dl>
                </div>

                <div class="covers">
                    @foreach ($covers as [$label, $path, $src])
                        <a href="{{ url($path) }}">
                            <img src="{{ $img($src) }}" alt="Cover: {{ $label }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="stats">
            <div class="wrap">
                @foreach ($stats as [$value, $label])
                    <div><strong>{{ $value }}</strong><span>{{ $label }}</span></div>
                @endforeach
            </div>
        </div>

        {{-- Call for papers --}}
        <section class="call" id="call-for-papers">
            <div class="wrap">
                <div>
                    <h2>Call for Papers</h2>
                    <p>
                        The <strong>Journal of One Initiative Research and Development (JOIRD)</strong> invites submissions
                        for its upcoming issue. Published by the One Initiative Research and Development (OIRD), JOIRD is
                        currently welcoming high-quality, multidisciplinary contributions from researchers and scholars worldwide.
                    </p>
                </div>
                <div>
                    <ul>
                        @foreach ($callTypes as $type)
                            <li>{{ $type }}</li>
                        @endforeach
                    </ul>
                    <a class="btn btn-amber" href="{{ url('/submissions/') }}">Submit your paper</a>
                </div>
            </div>
        </section>

        {{-- Current issue --}}
        <section id="current-issue" style="padding-top:0">
            <div class="wrap">
                <h2>Current Issue</h2>
                <div class="issue-head">
                    <a href="{{ url($issue['url']) }}">
                        <img src="{{ $img($issue['cover']) }}" alt="Journal cover" loading="lazy">
                    </a>
                    <div>
                        <p class="kicker">Journal of One Initiative Research and Development</p>
                        <h3 style="font:700 1.5rem var(--serif);margin:.25rem 0 0">
                            <a href="{{ url($issue['url']) }}">{{ $issue['title'] }}</a>
                        </h3>
                        <p class="authors">{{ $issue['count'] }} articles</p>
                    </div>
                </div>

                <ol class="articles">
                    @foreach ($articles as [$title, $authors, $path, $pdf])
                        <li class="article">
                            <div>
                                <h3><a href="{{ url($path) }}">{{ $title }}</a></h3>
                                <p class="authors">{{ $authors }}</p>
                            </div>
                            <a class="pdf" href="{{ $pdf }}" title="Download PDF" download>PDF</a>
                        </li>
                    @endforeach
                </ol>

                <div class="more"><a class="btn btn-line" href="{{ url('/all-issue/') }}">View all issues</a></div>
            </div>
        </section>

        {{-- Indexing --}}
        <section class="indexes">
            <div class="wrap">
                <h2>JOIRD is registered &amp; indexed in</h2>
                <div class="logos">
                    @foreach ($indexes as [$name, $src])
                        <img src="{{ $img($src) }}" alt="{{ $name }}" loading="lazy">
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Call to action --}}
        <section class="cta">
            <div class="wrap">
                <h2>Publish your research with JOIRD</h2>
                <p>Original research, review papers, case studies and thought-provoking essays. Open access and free to download.</p>
                <div class="actions">
                    <a class="btn btn-amber" href="{{ url('/submissions/') }}">Submit your paper</a>
                    <a class="btn btn-line" href="{{ url('/authors-guidelines/') }}">Author guidelines</a>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="wrap">
            <div class="grid">
                <div>
                    <img src="{{ $img('original_images/joird-logo-solid-white.png') }}" alt="{{ $site['name'] }}">
                    <p>
                        JOIRD is an international, peer-reviewed, half-yearly and trilingual multidisciplinary journal of
                        One Initiative Research &amp; Development (OIRD). Every article is open access, free to read and download.
                    </p>
                </div>
                <div>
                    <h4>The journal</h4>
                    <ul>
                        <li><a href="{{ url('/about-joird/') }}">About JOIRD</a></li>
                        <li><a href="{{ url('/current-issue/') }}">Current Issue</a></li>
                        <li><a href="{{ url('/all-issue/') }}">All Issue</a></li>
                        <li><a href="{{ url('/editorial-team/') }}">Editorial Team</a></li>
                        <li><a href="{{ url('/advisory-board/') }}">Advisory Board</a></li>
                        <li><a href="{{ url('/indexing/') }}">Indexing</a></li>
                    </ul>
                </div>
                <div>
                    <h4>For authors</h4>
                    <ul>
                        <li><a href="{{ url('/submissions/') }}">Submissions</a></li>
                        <li><a href="{{ url('/authors-guidelines/') }}">Authors Guidelines</a></li>
                        <li><a href="{{ url('/peer-review-process/') }}">Peer Review Process</a></li>
                        <li><a href="{{ url('/publication-policy/') }}">Publication policy</a></li>
                        <li><a href="{{ url('/article-processing-charge/') }}">Article Processing Charge</a></li>
                        <li><a href="{{ url('/contact/') }}">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Editorial office</h4>
                    <address>
                        {{ $site['address'] }}<br>
                        <a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone']) }}">{{ $site['phone'] }}</a><br>
                        <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
                    </address>
                </div>
            </div>

            <div class="legal">
                <span>© {{ date('Y') }} {{ $site['name'] }}. All rights reserved.</span>
                <ul>
                    <li><a href="{{ url('/privacy-statement/') }}">Privacy Statement</a></li>
                    <li><a href="{{ url('/terms-and-conditions/') }}">Terms and Conditions</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>
</html>