<header class="site-header">
    <nav class="page-width site-nav" aria-label="{{ translate('Main navigation') }}">
        <a class="site-nav__brand" href="#about-section" aria-label="Sergio Marcano">
            <span class="site-nav__monogram" aria-hidden="true">SM<span>.</span></span>
            <span class="site-nav__name" aria-hidden="true">Sergio Marcano</span>
        </a>
        <div class="site-nav__links">
            <a href="#projects">{{ translate('projects') }}</a>
            <a class="site-nav__desktop" href="#about-me">{{ translate('about me') }}</a>
            <a href="#contact">{{ translate('contact') }}</a>
            <details class="language-picker">
            <summary aria-label="{{ translate('languages') }}">{{ strtoupper(\App\Helpers\Translations::currentLocale()) }}</summary>
                <ul>
                    <li><a href="{{ route('change.language', 'es') }}" lang="es" @if (session('locale', 'es') === 'es') aria-current="true" @endif>Español</a></li>
                    <li><a href="{{ route('change.language', 'en') }}" lang="en" @if (session('locale') === 'en') aria-current="true" @endif>English</a></li>
                <li><a href="{{ route('change.language', 'pt-br') }}" lang="pt-BR" @if (session('locale') === 'pt-br') aria-current="true" @endif>Português (Brasil)</a></li>
                </ul>
            </details>
            <a class="site-nav__resume" href="{{ asset('Curriculum.pdf') }}" aria-label="{{ translate('resume') }}">CV</a>
        </div>
    </nav>
</header>
