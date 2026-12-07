<!DOCTYPE html>
<html lang="{{ \App\Helpers\Translations::currentLocale() }}">
@section('title', translate('Sergio Marcano | Senior Full Stack Engineer'))
@section('description', translate('Portfolio of Sergio Marcano, senior full stack engineer building web platforms, APIs and mobile apps with Laravel and Flutter.'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
@endpush
@include('components.head')

<body>
    <a class="skip-link" href="#main">{{ translate('Skip to content') }}</a>
    @include('components.navbar')
    <main id="main" tabindex="-1">
        <section id="about-section" class="hero" aria-labelledby="hero-title">
            <div class="hero__traces" aria-hidden="true"><span></span><span></span><span></span></div>
            <div class="page-width hero__layout">
                <div class="hero__content">
                    <p class="hero__role">{{ translate('Senior Full Stack Engineer') }}</p>
                    <h1 id="hero-title"><span class="hero__title-line"><span>Sergio</span></span>
                        <span class="hero__title-line"><em>Marcano.</em></span></h1>
                    <p class="hero__intro">{{ translate('I build web platforms, APIs and mobile apps, from architecture to production.') }}</p>
                    <div class="hero__actions">
                        <a class="button button--primary" href="#projects">{{ translate('View projects') }}</a>
                        <a class="button button--secondary" href="{{ asset('Curriculum.pdf') }}">{{ translate('resume') }}</a>
                    </div>
                </div>
                <a class="hero__work" href="#cielo-de-cebreros" aria-label="{{ translate('Read the Cielo de Cebreros case study') }}">
                    <div class="hero__work-plane">
                        <div class="hero__image">
                            <div class="hero__visual">
                                <img src="{{ asset('img/projects/cielodecebreros-640.webp') }}"
                                     srcset="{{ asset('img/projects/cielodecebreros-640.webp') }} 640w, {{ asset('img/projects/cielodecebreros-1200.webp') }} 1200w"
                                     sizes="(min-width: 1200px) 520px, (min-width: 801px) 43vw, 90vw"
                                     width="1200" height="600" fetchpriority="high" alt="">
                            </div>
                        </div>
                        <div class="hero__caption">
                            <span>{{ translate('Featured project') }}</span>
                            <strong>Cielo de Cebreros</strong>
                        </div>
                    </div>
                </a>
            </div>
        </section>

        <section id="projects" class="work-section" aria-labelledby="work-title">
            <div class="page-width">
                <header class="section-heading">
                    <h2 id="work-title">{{ translate('Selected work') }}</h2>
                    <p>{{ translate('How I approached bookings, payments and day-to-day operations.') }}</p>
                </header>

                @include('components.featured-projects')

                <div class="work-archive">
                    <h3>{{ translate('More projects') }}</h3>
                    <div class="work-archive__grid">
                        @foreach ($projects as $project)
                            @continue(in_array($project['name'], ['Cielo De Cebreros', 'Cebreterra Store'], true))
                            <article class="archive-project">
                                <div class="archive-project__media">
                                    <img loading="lazy" decoding="async" width="640" height="320" src="{{ $project['img'] }}" alt="">
                                </div>
                                <div class="archive-project__body">
                                    <h4>{{ $project['name'] }}</h4>
                                    <a href="{{ $project['urlProject'] }}" target="_blank" rel="noopener noreferrer"
                                       aria-label="{{ translate('View Project') }} · {{ $project['name'] }}">
                                        {{ translate('View Project') }}
                                    </a>
                                    <details class="project-details">
                                        <summary>{{ translate('Project details') }}</summary>
                                        <div class="project-details__content">{!! $project['description'] !!}</div>
                                    </details>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="about-me" class="about-section" aria-labelledby="about-title">
            <div class="page-width">
                <div class="about-section__layout">
                    <img class="about-section__portrait" src="{{ asset('img/favicon.jpg') }}" loading="lazy" decoding="async"
                         width="400" height="400" alt="Sergio Marcano">
                    <div>
                        <h2 id="about-title">{{ translate('about me') }}</h2>
                        <p>{{ translate('I have over six years of experience building and maintaining software. My work includes API design, code reviews and running applications in production.') }}</p>
                        <p>{{ translate('My experience includes BSG Spain, Pinhão Tecnologia and projects for international clients. I work primarily with Laravel, Flutter and REST APIs.') }}</p>
                        <a class="text-link" href="{{ asset('Curriculum.pdf') }}">{{ translate('View résumé') }}</a>
                    </div>
                </div>
                <div id="skills" class="skills-list">
                    <h3>{{ translate('Technologies and tools') }}</h3>
                    <dl class="skills-list__grid">
                        @foreach ($skills as $category => $skillsList)
                            <div>
                                <dt>{{ translate($category) }}</dt>
                                <dd>{{ implode(' · ', array_column($skillsList, 'name')) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
                <div id="companies" class="clients">
                    <h3>{{ translate("Companies and brands I've worked with") }}</h3>
                    <ul class="clients__list">
                        @foreach ($companies as $company)
                            <li>
                                <img loading="lazy" decoding="async" width="100" height="56"
                                     src="{{ $company['icon'] }}" alt="">
                                <span>{{ $company['name'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <section class="apps-section" aria-labelledby="apps-title">
            <div class="page-width">
                <header class="section-heading">
                    <h2 id="apps-title">{{ translate('Published apps') }}</h2>
                    <p>{{ translate('Available on Google Play.') }}</p>
                </header>
                <ul class="apps-list">
                    <li>
                        <h3>Puzzle Rush</h3>
                        <p>{{ translate('An offline jigsaw puzzle game.') }}</p>
                        <a class="text-link" href="https://play.google.com/store/apps/details?id=com.sgv.puzzle_rush"
                           aria-label="{{ translate('View on Google Play') }} · Puzzle Rush">{{ translate('View on Google Play') }}</a>
                    </li>
                    <li>
                        <h3>SGV QR</h3>
                        <p>{{ translate('An offline QR and barcode scanner.') }}</p>
                        <a class="text-link" href="https://play.google.com/store/apps/details?id=com.sgv.qr_master"
                           aria-label="{{ translate('View on Google Play') }} · SGV QR">{{ translate('View on Google Play') }}</a>
                    </li>
                </ul>
            </div>
        </section>

        <section id="contact" class="contact-section" aria-labelledby="contact-title">
            <div class="page-width contact-section__layout">
                <div>
                    <h2 id="contact-title">{{ translate('contact') }}</h2>
                    <p>{{ translate('Get in touch about a role, a project or a technical conversation.') }}</p>
                    <a class="contact-email" href="mailto:contact@sergiomarcano.com">contact@sergiomarcano.com</a>
                    <ul class="social-links">
                        <li><a class="text-link" href="https://github.com/sergiogmv18">GitHub</a></li>
                        <li><a class="text-link" href="https://www.linkedin.com/in/sergio-giovanny-marcano-villahermosa-15a6861a2/">LinkedIn</a></li>
                    </ul>
                </div>

                <form class="contact-form" action="{{ route('sendContact') }}" method="post"
                      data-sending="{{ translate('Sending message…') }}"
                      data-success="{{ translate('sent successfully, we will be in touch soon') }}"
                      data-error="{{ translate('Unable to send your message. Please try again.') }}">
                    @csrf
                    <div class="contact-form__fields">
                        <div>
                            <label for="first_name">{{ translate('your name') }}</label>
                            <input id="first_name" name="fullName" type="text" autocomplete="name" maxlength="255"
                                   required value="{{ old('fullName') }}">
                        </div>
                        <div>
                            <label for="email">{{ translate('your email') }}</label>
                            <input id="email" name="email" type="email" autocomplete="email" maxlength="255"
                                   required value="{{ old('email') }}">
                        </div>
                        <div class="contact-form__message">
                            <label for="textarea-messagem">{{ translate('your message') }}</label>
                            <textarea id="textarea-messagem" name="comments" rows="5" required>{{ old('comments') }}</textarea>
                        </div>
                    </div>
                    <div class="contact-form__actions">
                        <button class="button button--primary" type="submit">{{ translate('send') }}</button>
                        <p class="contact-form__status" role="status"
                           @if ($errors->any()) data-state="error" @elseif (session('success')) data-state="success" @endif
                        >{{ $errors->first() ?: session('success') }}</p>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer class="page-footer">
        <div class="page-width">
            <p>{{ translate('Designed and built by') }} Sergio Marcano</p>
            <a class="text-link" href="#about-section">{{ translate('Back to top') }}</a>
        </div>
    </footer>
    @include('components.scripts')
</body>
</html>
