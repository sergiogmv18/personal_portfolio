@php
    $caseLanguage = session('locale', 'es') === 'en' ? 'en' : 'es';
    $projectsByName = collect($projects)->keyBy('name');
    $caseLabels = [
        'en' => [
            'contribution' => 'My contribution',
            'decision' => 'Technical decision',
            'outcome' => 'Outcome',
            'visit' => 'Visit',
            'more' => 'More project details',
        ],
        'es' => [
            'contribution' => 'Mi aportación',
            'decision' => 'Decisión técnica',
            'outcome' => 'Resultado',
            'visit' => 'Visitar',
            'more' => 'Más detalles del proyecto',
        ],
    ][$caseLanguage];
    $featuredCases = [
        'Cielo De Cebreros' => [
            'slug' => 'cielodecebreros',
            'anchor' => 'cielo-de-cebreros',
            'title' => 'Cielo de Cebreros',
            'en' => [
                'summary' => 'A direct booking channel for a rural guesthouse.',
                'alt' => 'Cielo de Cebreros website on desktop and mobile',
                'contribution' => 'I helped build the responsive website and roll out local SEO, including a technical audit and location-specific content.',
                'decision' => 'We integrated booking into the public site and built a dedicated admin panel for rooms, rates, and promotions.',
                'outcome' => 'Guests can book directly, and the team can update rooms and rates from its own panel.',
                'context' => 'The project account reports these figures over six months. The comparison baseline remains to be documented.',
            ],
            'es' => [
                'summary' => 'Un canal de reservas directas para un alojamiento rural.',
                'alt' => 'Sitio web de Cielo de Cebreros en escritorio y móvil',
                'contribution' => 'Participé en el desarrollo de la web adaptable y en la puesta en marcha del SEO local, con auditoría técnica y contenido orientado a la zona.',
                'decision' => 'Integramos el motor de reservas en la web pública y construimos un panel propio para habitaciones, tarifas y promociones.',
                'outcome' => 'Los huéspedes pueden reservar directamente y el equipo puede actualizar habitaciones y tarifas desde su propio panel.',
                'context' => 'La ficha del proyecto reporta estas cifras en un período de seis meses. La base de comparación queda por documentar.',
            ],
        ],
        'Cebreterra Store' => [
            'slug' => 'cebreterra',
            'anchor' => 'cebreterra',
            'title' => 'Cebreterra Store',
            'en' => [
                'summary' => 'One platform for online and in-store sales.',
                'alt' => 'Cebreterra storefront on desktop and mobile',
                'contribution' => 'I designed the platform that connects the storefront, checkout, receipts, and end-of-day cash reconciliation.',
                'decision' => 'The web storefront uses Stripe Checkout. The platform issues receipts for both sales channels and manages shipping.',
                'outcome' => 'The team can manage both channels in one place, and buyers receive email updates as their shipments progress.',
            ],
            'es' => [
                'summary' => 'Una sola plataforma para vender en línea y en tienda.',
                'alt' => 'Escaparate de Cebreterra en escritorio y móvil',
                'contribution' => 'Diseñé la plataforma que conecta el escaparate, el cobro, la emisión de tickets y el cierre de caja.',
                'decision' => 'El escaparate web usa Stripe Checkout. La plataforma emite tickets para ambos canales de venta y gestiona los envíos.',
                'outcome' => 'El equipo gestiona ambos canales desde un solo lugar y los compradores reciben avisos por correo cuando avanza el envío.',
            ],
        ],
    ];
@endphp

<div class="featured-projects">
    @foreach ($featuredCases as $projectName => $case)
        @continue(!$projectsByName->has($projectName))
        @php
            $project = $projectsByName->get($projectName);
            $copy = $case[$caseLanguage];
            $assetPath = 'img/projects/' . $case['slug'];
            $caseTitleId = 'case-' . $case['slug'];
        @endphp

        <article id="{{ $case['anchor'] }}" class="portfolio-case" aria-labelledby="{{ $caseTitleId }}">
            <figure class="portfolio-case__media">
                <img
                    src="{{ asset($assetPath . '-640.webp') }}"
                    srcset="{{ asset($assetPath . '-640.webp') }} 640w, {{ asset($assetPath . '-1200.webp') }} 1200w"
                    sizes="(min-width: 1440px) 660px, (min-width: 850px) 50vw, calc(100vw - 40px)"
                    width="640"
                    height="320"
                    loading="lazy"
                    decoding="async"
                    alt="{{ $copy['alt'] }}"
                >
            </figure>
            <div class="portfolio-case__body">
                <h3 id="{{ $caseTitleId }}">{{ $case['title'] }}</h3>
                <p class="portfolio-case__summary">{{ $copy['summary'] }}</p>
                <dl class="portfolio-case__details">
                    @foreach (['contribution', 'decision', 'outcome'] as $field)
                        <div>
                            <dt>{{ $caseLabels[$field] }}</dt>
                            <dd>{{ $copy[$field] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <a class="portfolio-case__link" href="{{ $project['urlProject'] }}" target="_blank" rel="noopener noreferrer">
                    {{ $caseLabels['visit'] }} {{ $case['title'] }}
                </a>
                <details class="portfolio-case__more">
                    <summary>{{ $caseLabels['more'] }}</summary>
                    <div class="portfolio-case__detail-copy">
                        @isset($copy['context'])
                            <p class="portfolio-case__context">{{ $copy['context'] }}</p>
                        @endisset
                        {!! $project['description'] !!}
                    </div>
                </details>
            </div>
        </article>
    @endforeach
</div>
