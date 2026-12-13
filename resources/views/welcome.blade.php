<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal of One Initiative Research & Development | Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased">

    {{-- Top Utility Bar --}}
    <div class="bg-gray-900 text-gray-300 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-9">
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-white transition">Springer Link</a>
                <span class="hidden sm:inline text-gray-600">|</span>
                <span class="hidden sm:inline">ISSN: 2958-2776</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-white transition">Log in</a>
                <a href="#" class="hover:text-white transition">Register</a>
            </div>
        </div>
    </div>

    {{-- Main Header / Nav --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-700 rounded flex items-center justify-center text-white font-bold text-lg">
                        JO
                    </div>
                    <div>
                        <a href="{{ url('/') }}" class="text-lg font-bold text-gray-900 leading-tight">
                            Journal of One Initiative
                        </a>
                        <p class="text-xs text-gray-500">Research &amp; Development</p>
                    </div>
                </div>

                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-gray-700">
                    <a href="{{ url('/issues/current') }}" class="hover:text-blue-700 transition">Journals</a>
                    <a href="{{ url('/issues/archive') }}" class="hover:text-blue-700 transition">Articles</a>
                    <a href="{{ url('/about') }}" class="hover:text-blue-700 transition">Books</a>
                    <a href="{{ url('/guidelines') }}" class="hover:text-blue-700 transition">Authors</a>
                    <a href="{{ url('/editorial-board') }}" class="hover:text-blue-700 transition">Editors</a>
                    <a href="{{ url('/contact') }}" class="hover:text-blue-700 transition">Contact</a>
                </nav>

                <div class="flex items-center gap-3">
                    <button class="hidden md:inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Search
                    </button>
                    <a href="{{ url('/submissions/create') }}"
                       class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded transition">
                        Submit Manuscript
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="max-w-3xl">
                <p class="text-blue-200 text-sm font-semibold tracking-wide uppercase mb-3">
                    International · Peer-reviewed · Open Access
                </p>
                <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight mb-4">
                    Home for all research
                </h1>
                <p class="text-blue-100 text-lg leading-relaxed mb-8">
                    A half-yearly, trilingual, multidisciplinary journal connecting scholars, academics and researchers from Bangladesh and abroad. Every article is free to read and download.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ url('/issues/current') }}"
                       class="bg-white text-blue-800 font-semibold px-6 py-3 rounded-md hover:bg-blue-50 transition">
                        Browse Current Issue
                    </a>
                    <a href="{{ url('/submissions/create') }}"
                       class="border border-white/60 text-white font-semibold px-6 py-3 rounded-md hover:bg-white/10 transition">
                        Submit Your Paper
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Big Stats Strip --}}
    <section class="bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div>
                    <div class="text-3xl font-extrabold text-blue-700">7</div>
                    <div class="text-sm text-gray-600 mt-1">Issues published</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-blue-700">58</div>
                    <div class="text-sm text-gray-600 mt-1">Articles published</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-blue-700">6</div>
                    <div class="text-sm text-gray-600 mt-1">Registries &amp; indexes</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-blue-700">100%</div>
                    <div class="text-sm text-gray-600 mt-1">Open access</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Call for Papers --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="text-xs font-bold tracking-widest text-blue-700 uppercase mb-2">Open Collections</p>
                <h2 class="text-3xl font-bold text-gray-900">Call for papers</h2>
            </div>
            <a href="{{ url('/submissions/create') }}" class="hidden sm:inline text-sm font-semibold text-blue-700 hover:text-blue-800">
                View all calls →
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            {{-- Card 1 --}}
            <article class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <span class="inline-block text-xs font-semibold bg-blue-50 text-blue-700 px-2 py-1 rounded mb-3">
                    Collection
                </span>
                <h3 class="text-lg font-bold text-gray-900 leading-snug mb-3">
                    Hidden diversity: deep divergence, phylogenetics, and new insights into species delimitation
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed mb-4 line-clamp-3">
                    The intricacies of biodiversity are often concealed beneath the surface, with many species remaining unidentified, particularly those classified as cryptic species—organisms that are morphologically similar but genetically distinct.
                </p>
                <a href="{{ url('/issues/current') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">
                    Read more →
                </a>
            </article>

            {{-- Card 2 --}}
            <article class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <span class="inline-block text-xs font-semibold bg-blue-50 text-blue-700 px-2 py-1 rounded mb-3">
                    Collection
                </span>
                <h3 class="text-lg font-bold text-gray-900 leading-snug mb-3">
                    Pluripotency, differentiation, and reprogramming
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed mb-4 line-clamp-3">
                    This Collection highlights the molecular and cellular mechanisms that establish, maintain, and relinquish pluripotency, drive differentiation in vivo and in vitro, and enable reprogramming.
                </p>
                <a href="{{ url('/issues/current') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">
                    Read more →
                </a>
            </article>

            {{-- Card 3 --}}
            <article class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <span class="inline-block text-xs font-semibold bg-blue-50 text-blue-700 px-2 py-1 rounded mb-3">
                    Collection
                </span>
                <h3 class="text-lg font-bold text-gray-900 leading-snug mb-3">
                    Transformative Innovations for Agricultural and Ecosystem Sustainability
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed mb-4 line-clamp-3">
                    Agriculture and ecosystems are facing unprecedented challenges due to climate change, biodiversity loss, land degradation, and increasing pressure on natural resources.
                </p>
                <a href="{{ url('/issues/current') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">
                    Read more →
                </a>
            </article>
        </div>
    </section>

    {{-- Featured Journals --}}
    <section class="bg-gray-50 border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="flex items-end justify-between mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Featured journals</h2>
                <a href="{{ url('/issues/archive') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">
                    View all journals →
                </a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    ['title' => 'Journal of Multidisciplinary Studies', 'issn' => '2958-2776', 'issues' => '12 issues'],
                    ['title' => 'Bangladesh Journal of Science', 'issn' => '2958-2777', 'issues' => '8 issues'],
                    ['title' => 'Review of Social Sciences', 'issn' => '2958-2778', 'issues' => '6 issues'],
                    ['title' => 'Journal of Applied Engineering', 'issn' => '2958-2779', 'issues' => '9 issues'],
                ] as $j)
                    <div class="bg-white border border-gray-200 rounded-lg p-5 hover:shadow-md transition">
                        <div class="w-full h-24 bg-gradient-to-br from-blue-100 to-blue-50 rounded mb-4 flex items-center justify-center text-blue-700 font-bold text-sm">
                            {{ Str::limit($j['title'], 20) }}
                        </div>
                        <h3 class="font-semibold text-gray-900 text-sm leading-snug mb-2">{{ $j['title'] }}</h3>
                        <p class="text-xs text-gray-500">ISSN: {{ $j['issn'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $j['issues'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Books --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-end justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Featured books</h2>
            <a href="#" class="text-sm font-semibold text-blue-700 hover:text-blue-800">View all books →</a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ([
                ['title' => 'Research Methods in Multidisciplinary Studies', 'author' => 'OIRD Editorial Board'],
                ['title' => 'Open Access Publishing: A Practical Guide', 'author' => 'JOIRD Publications'],
                ['title' => 'Data Science for Social Good', 'author' => 'Contributing Authors'],
                ['title' => 'Advances in Sustainable Agriculture', 'author' => 'OIRD Press'],
            ] as $b)
                <div class="bg-white border border-gray-200 rounded-lg p-5 hover:shadow-md transition">
                    <div class="w-full h-24 bg-gradient-to-br from-amber-100 to-amber-50 rounded mb-4 flex items-center justify-center text-amber-700 font-bold text-sm">
                        {{ Str::limit($b['title'], 20) }}
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm leading-snug mb-2">{{ $b['title'] }}</h3>
                    <p class="text-xs text-gray-500">{{ $b['author'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- About Strip --}}
    <section class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="max-w-3xl">
                <h2 class="text-2xl font-bold mb-4">About JOIRD</h2>
                <p class="text-gray-300 leading-relaxed mb-6">
                    As part of One Initiative Research &amp; Development, the Journal of One Initiative Research &amp; Development (JOIRD) delivers fast access to the depth and breadth of our online collection of journals, eBooks, reference works and protocols across a vast range of subject disciplines.
                </p>
                <p class="text-gray-300 leading-relaxed mb-8">
                    JOIRD is the reading platform of choice for hundreds of thousands of researchers worldwide. Find out how to publish your research with us.
                </p>
                <a href="{{ url('/about') }}" class="inline-block bg-white text-gray-900 font-semibold px-6 py-3 rounded-md hover:bg-gray-100 transition">
                    Learn more about JOIRD
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-gray-400 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h4 class="text-white font-semibold mb-3">JOIRD</h4>
                    <p class="leading-relaxed">
                        A half-yearly, trilingual, multidisciplinary journal published by OIRD.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Explore</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/issues/current') }}" class="hover:text-white transition">Current Issue</a></li>
                        <li><a href="{{ url('/issues/archive') }}" class="hover:text-white transition">Archives</a></li>
                        <li><a href="{{ url('/guidelines') }}" class="hover:text-white transition">Author Guidelines</a></li>
                        <li><a href="{{ url('/editorial-board') }}" class="hover:text-white transition">Editorial Board</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Journal Info</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/about') }}" class="hover:text-white transition">About JOIRD</a></li>
                        <li><a href="{{ url('/peer-review') }}" class="hover:text-white transition">Peer Review Process</a></li>
                        <li><a href="{{ url('/fees') }}" class="hover:text-white transition">Publication Fees</a></li>
                        <li><a href="{{ url('/contact') }}" class="hover:text-white transition">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Contact</h4>
                    <p class="leading-relaxed">
                        One Initiative Research &amp; Development<br>
                        Email: info@joiresearch.com
                    </p>
                    <p class="mt-4 text-xs text-gray-500">ISSN: 2958-2776 · DOI: 10.65626</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-10 pt-6 text-xs text-gray-500 text-center">
                &copy; {{ date('Y') }} Journal of One Initiative Research &amp; Development. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>