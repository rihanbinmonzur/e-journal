{{--
|--------------------------------------------------------------------------
| resources/views/home.blade.php
|--------------------------------------------------------------------------
| Home page (Springer Nature Link style).
|
| Variables this view expects (pass them from the route or a controller):
|
|   $heroImage  string  URL of the hero image        e.g. asset('images/homepage.jpeg')
|   $stats      array   [['value' => '', 'label' => ''], ...]
|   $cards      array   [['title' => '', 'url' => '', 'image' => ''], ...]
|   $calls      array   [['type' => '', 'title' => '', 'text' => '', 'deadline' => '', 'url' => ''], ...]
|
| Images live in public/images/ and are referenced with asset('images/name.jpg').
|--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | {{ config('app.name') }}</title>

    {{-- Font: Fira Sans (falls back to Arial if it fails to load) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ===== Variables ===== */
        :root {
            --navy:      #023955;
            --ink:       #111;
            --muted:     #4a4a4a;
            --line:      #d0d0d0;
            --card-line: #b8d4e8;
            --blue:      #0070a8;
            --soft:      #eef6fc;
        }

        /* ===== Base ===== */
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Fira Sans", "Helvetica Neue", Arial, sans-serif;
            color: var(--ink);
            background: #fff;
            line-height: 1.45;
        }
        a { color: inherit; }
        svg { display: block; }
        a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 3px solid #f5a623;
            outline-offset: 2px;
        }
        .container { width: 100%; max-width: 1000px; margin: 0 auto; padding: 0 20px; }

        /* ===== Top bar (logo + login) ===== */
        .topbar { border-top: 4px solid #fff; border-bottom: 1px solid var(--line); }
        .topbar__inner { display: flex; align-items: center; justify-content: space-between; height: 36px; }
        .logo { display: flex; align-items: baseline; gap: 8px; text-decoration: none; color: var(--navy); }
        .logo__main { font-size: 15px; font-weight: 700; letter-spacing: .3px; text-transform: uppercase; }
        .logo__link { font-family: Georgia, serif; font-size: 20px; }
        .topbar__login { font-size: 11px; font-weight: 600; text-decoration: none; }
        .topbar__login:hover { text-decoration: underline; }

        /* ===== Sub navigation ===== */
        .subnav { border-bottom: 1px solid var(--line); }
        .subnav__inner {
            display: flex; align-items: center; justify-content: space-between;
            height: 33px; font-size: 11px; font-weight: 500;
        }
        .subnav__group { display: flex; align-items: center; gap: 16px; }
        .subnav a { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
        .subnav a:hover { text-decoration: underline; }
        .subnav__divider { width: 1px; height: 22px; background: var(--line); }

        /* ===== Hero ===== */
        .hero { position: relative; overflow: hidden; color: #fff; background: var(--navy); }
        .hero__image {
            position: absolute; top: 0; right: 0; bottom: 0;
            width: 48%; height: 100%;
            object-fit: cover; object-position: left center;
            /* fade the image into the dark background on its left edge */
            -webkit-mask-image: linear-gradient(to right, transparent, #000 45%);
                    mask-image: linear-gradient(to right, transparent, #000 45%);
        }
        .hero__content { position: relative; padding-top: 18px; padding-bottom: 24px; min-height: 160px; }
        .hero__title { margin: 0 0 14px; font-size: 22px; font-weight: 600; }
        .hero__label { display: block; margin-bottom: 4px; font-size: 10px; font-weight: 600; }
        .hero__advanced { display: inline-block; margin: 6px 0 14px; font-size: 10px; font-weight: 600; color: #fff; }

        .search { position: relative; max-width: 383px; }
        .search__input {
            width: 100%; height: 24px; padding: 0 28px 0 6px;
            font: inherit; font-size: 12px; color: #000;
            background: #fff; border: 1px solid #222; border-radius: 0;
        }
        .search__button {
            position: absolute; top: 0; right: 4px; width: 22px; height: 24px;
            padding: 0; border: 0; background: none; color: var(--blue); cursor: pointer;
        }

        .stats { display: flex; flex-wrap: wrap; gap: 28px; }
        .stats__value { display: block; font-size: 12px; font-weight: 600; }
        .stats__label { font-size: 9px; }

        /* ===== Feature cards ===== */
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding-top: 24px; }
        .card {
            display: block; overflow: hidden; text-decoration: none;
            background: #fff; border: 1px solid var(--card-line); border-radius: 3px;
        }
        .card:hover .card__title { text-decoration: underline; }
        .card__image { display: block; width: 100%; height: 113px; object-fit: cover; background: #dfe9f0; }
        .card__title { margin: 0; padding: 10px 8px 12px; font-size: 13px; font-weight: 600; }

        /* ===== Brands ===== */
        .brands { margin-top: 16px; padding: 8px 0 30px; border-top: 1px solid var(--card-line); }
        .brands__title { margin: 0 0 8px; font-size: 10px; font-weight: 600; }
        .brands__list {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 12px; margin: 0; padding: 0; list-style: none;
        }
        .brands__item { font-size: 14px; color: #333; white-space: nowrap; }

        /* ===== Call for papers ===== */
        .calls { padding: 22px 0 28px; background: var(--soft); }
        .calls__title { margin: 0 0 4px; font-size: 15px; font-weight: 600; }
        .calls__intro { margin: 0 0 12px; font-size: 10px; }
        .calls__intro a { text-decoration: underline; text-decoration-color: var(--blue); text-underline-offset: 2px; }
        .calls__grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }

        .paper {
            display: flex; flex-direction: column; min-height: 183px; padding: 8px;
            text-decoration: none; background: #fff;
            border: 1px solid var(--card-line); border-radius: 3px;
        }
        .paper:hover .paper__title { text-decoration: underline; }
        .paper__type  { margin-bottom: 8px; font-size: 8px; font-weight: 600; }
        .paper__title { margin-bottom: 8px; font-size: 13px; font-weight: 600; line-height: 1.25; }
        .paper__text  { font-size: 8px; line-height: 1.35; color: var(--muted); }
        .paper__footer { margin-top: auto; padding-top: 10px; border-top: 1px solid var(--card-line); font-size: 8px; }
        .paper__footer span { display: block; margin-bottom: 2px; color: var(--muted); }
        .paper__footer b { font-weight: 600; }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 6px; margin-top: 14px; padding: 7px 14px;
            font-size: 9px; font-weight: 600; text-decoration: none; color: var(--navy);
            border: 1px solid var(--navy); border-radius: 999px;
        }
        .btn-outline:hover { background: var(--navy); color: #fff; }

        /* ===== Footer ===== */
        .footer { padding: 22px 0; font-size: 11px; color: #dbe6ee; background: var(--navy); }
        .footer__links { display: flex; flex-wrap: wrap; gap: 18px; margin-bottom: 10px; }
        .footer a { color: #fff; }

        /* ===== Mobile ===== */
        @media (max-width: 760px) {
            .cards, .calls__grid { grid-template-columns: 1fr; }
            .hero__image { width: 100%; opacity: .35; -webkit-mask-image: none; mask-image: none; }
            .subnav__inner { height: auto; padding: 6px 0; flex-wrap: wrap; gap: 6px; }
        }
    </style>
</head>
<body>

    {{-- ============================== Top bar ============================== --}}
    <div class="topbar">
        <div class="container topbar__inner">
            <a class="logo" href="{{ url('/') }}" aria-label="Home">
                <span class="logo__main">Springer Nature</span>
                <span class="logo__link">Link</span>
            </a>

            {{-- TODO: point to your login route, e.g. route('login') once auth exists --}}
            <a class="topbar__login" href="#">Log in</a>
        </div>
    </div>

    {{-- ============================ Sub navigation ============================ --}}
    <div class="subnav">
        <div class="container subnav__inner">
            <nav class="subnav__group" aria-label="Main">
                <a href="#">Find a journal</a>
                <a href="{{ route('publish')}}" >Publish with us</a>
                <a href="#">Track your research</a>
                <span class="subnav__divider" aria-hidden="true"></span>
                <a href="#">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    Search
                </a>
            </nav>

            <div class="subnav__group">
                <a href="#">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
                    Saved research
                </a>
                <a href="#">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l3 12h11l2-8H6"/></svg>
                    Cart
                </a>
            </div>
        </div>
    </div>

    {{-- ================================ Hero ================================ --}}
    <header class="hero">
        {{-- Decorative image, so alt is empty on purpose --}}
        <img class="hero__image" src="{{ $heroImage }}" alt="">

        <div class="container hero__content">
            <h1 class="hero__title">Home for all research</h1>

            {{-- Search form: GET /search?query=... (create the /search route when ready) --}}
            <form action="{{ url('/search') }}" method="GET" role="search">
                <label class="hero__label" for="query">Search for articles, journals, books, authors</label>
                <div class="search">
                    <input class="search__input" id="query" type="search" name="query" value="{{ request('query') }}">
                    <button class="search__button" type="submit" aria-label="Search">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    </button>
                </div>
                <a class="hero__advanced" href="#">Advanced search</a>
            </form>

            {{-- Stats: $stats comes from the route/controller --}}
            <div class="stats">
                @foreach ($stats as $stat)
                    <div>
                        <strong class="stats__value">{{ $stat['value'] }}</strong>
                        <span class="stats__label">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </header>

    <main>
        <div class="container">

            {{-- ========================= Feature cards ========================= --}}
            <div class="cards">
                @forelse ($cards as $card)
                    <a class="card" href="{{ $card['url'] }}">
                        <img class="card__image" src="{{ $card['image'] }}" alt="" loading="lazy">
                        <h2 class="card__title">{{ $card['title'] }}</h2>
                    </a>
                @empty
                    {{-- Nothing to show if $cards is empty --}}
                @endforelse
            </div>

            {{-- ============================== Brands ============================== --}}
            {{-- Static text for now. Swap each <li> for an <img src="{{ asset('images/brand-x.svg') }}"> when you have the logos. --}}
            <section class="brands" aria-labelledby="brands-title">
                <h3 class="brands__title" id="brands-title">Our brands</h3>
                <ul class="brands__list">
                    <li class="brands__item">Springer</li>
                    <li class="brands__item">nature portfolio</li>
                    <li class="brands__item">BMC</li>
                    <li class="brands__item">palgrave macmillan</li>
                    <li class="brands__item">Discover</li>
                    <li class="brands__item">Apress</li>
                </ul>
            </section>
        </div>

        {{-- ========================= Call for papers ========================= --}}
        <section class="calls" aria-labelledby="calls-title">
            <div class="container">
                <h2 class="calls__title" id="calls-title">Call for papers</h2>
                <p class="calls__intro"><a href="#">Log in</a> for personalised recommendations.</p>

                <div class="calls__grid">
                    @forelse ($calls as $call)
                        <a class="paper" href="{{ $call['url'] }}">
                            <div class="paper__type">{{ $call['type'] }}</div>
                            <div class="paper__title">{{ $call['title'] }}</div>
                            <div class="paper__text">{{ $call['text'] }}</div>
                            <div class="paper__footer">
                                <span>Submission deadline</span>
                                <b>{{ $call['deadline'] }}</b>
                            </div>
                        </a>
                    @empty
                        <p>No calls for papers right now.</p>
                    @endforelse
                </div>

                <a class="btn-outline" href="#">
                    See all calls for papers
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 12h16m-6-6 6 6-6 6"/></svg>
                </a>
            </div>
        </section>
    </main>

    {{-- ============================== Footer ============================== --}}
    <footer class="footer">
        <div class="container">
            <div class="footer__links">
                <a href="#">About us</a>
                <a href="#">Help</a>
                <a href="#">Contact us</a>
                <a href="#">Privacy policy</a>
                <a href="#">Terms and conditions</a>
            </div>
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </footer>

</body>
</html>
