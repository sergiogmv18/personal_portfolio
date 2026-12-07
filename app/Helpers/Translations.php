<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;

class Translations
{
    /*
    * Translate 
    * @author SGV
    * @version 1.0 - 20230215 - initial release
    * @param <String> language - code iso of language selected
    * @return <void>
    **/
    public static function translate($key)
    {
        $language = self::currentLocale();

        if ($language === 'pt-br' && array_key_exists($key, self::$ptBrTranslations)) {
            return self::$ptBrTranslations[$key];
        }

        foreach (self::$translations as $translation) {
            if ($translation['placeholder'] === $key) {
                return $translation[$language] ?? $key;
            }
        }
        return $key; // Retorna la clave si no se encuentra una traducción
    }

    public static function supportedLocales(): array
    {
        return ['en', 'es', 'pt-br'];
    }

    public static function currentLocale(): string
    {
        if (Session::has('locale')) {
            $locale = self::normalizeLocale(Session::get('locale'));

            if (in_array($locale, self::supportedLocales(), true)) {
                Session::put('locale', $locale);
                return $locale;
            }
        }

        $locale = self::localeFromBrowser();
        Session::put('locale', $locale);

        return $locale;
    }

    public static function normalizeLocale(?string $locale): string
    {
        return strtolower(str_replace('_', '-', trim((string) $locale)));
    }

    private static function localeFromBrowser(): string
    {
        if (!function_exists('request') || !app()->bound('request')) {
            return 'en';
        }

        foreach (request()->getLanguages() as $browserLocale) {
            $normalizedLocale = self::normalizeLocale($browserLocale);

            if ($normalizedLocale === 'pt-br') {
                return 'pt-br';
            }

            $language = explode('-', $normalizedLocale)[0];

            if (in_array($language, ['en', 'es'], true)) {
                return $language;
            }
        }

        return 'en';
    }

    protected static $ptBrTranslations = [
        "Sergio Marcano | Senior Full Stack Engineer" => "Sergio Marcano | Engenheiro de Software Sênior Full Stack",
        "Portfolio of Sergio Marcano, senior full stack engineer building web platforms, APIs and mobile apps with Laravel and Flutter." => "Portfólio de Sergio Marcano, engenheiro de software sênior Full Stack que desenvolve plataformas web, APIs e aplicativos móveis com Laravel e Flutter.",
        "Senior Full Stack Engineer" => "Engenheiro de Software Sênior Full Stack",
        "I build web platforms, APIs and mobile apps, from architecture to production." => "Desenvolvo plataformas web, APIs e aplicativos móveis, da arquitetura à produção.",
        "View projects" => "Ver projetos",
        "Read the Cielo de Cebreros case study" => "Ler o case de Cielo de Cebreros",
        "Featured project" => "Projeto em destaque",
        "Selected work" => "Trabalhos selecionados",
        "How I approached bookings, payments and day-to-day operations." => "Como resolvi reservas, pagamentos e operações do dia a dia.",
        "More projects" => "Mais projetos",
        "Project details" => "Detalhes do projeto",
        "I have over six years of experience building and maintaining software. My work includes API design, code reviews and running applications in production." => "Tenho mais de seis anos de experiência desenvolvendo e mantendo software. Meu trabalho inclui design de APIs, revisões de código e operação de aplicações em produção.",
        "My experience includes BSG Spain, Pinhão Tecnologia and projects for international clients. I work primarily with Laravel, Flutter and REST APIs." => "Minha experiência inclui BSG Spain, Pinhão Tecnologia e projetos para clientes internacionais. Trabalho principalmente com Laravel, Flutter e APIs REST.",
        "View résumé" => "Ver currículo",
        "Technologies and tools" => "Tecnologias e ferramentas",
        "frontend" => "Frontend",
        "backend" => "Backend",
        "mobile" => "Mobile",
        "other" => "Outras ferramentas",
        "Published apps" => "Aplicativos publicados",
        "Available on Google Play." => "Disponíveis no Google Play.",
        "An offline jigsaw puzzle game." => "Um jogo de quebra-cabeças que funciona offline.",
        "An offline QR and barcode scanner." => "Um leitor de QR Code e código de barras que funciona offline.",
        "View on Google Play" => "Ver no Google Play",
        "Get in touch about a role, a project or a technical conversation." => "Entre em contato para falar sobre uma vaga, um projeto ou uma conversa técnica.",
        "Sending message…" => "Enviando mensagem…",
        "Unable to send your message. Please try again." => "Não foi possível enviar sua mensagem. Tente novamente.",
        "Main navigation" => "Navegação principal",
        "Skip to content" => "Ir para o conteúdo",
        "Back to top" => "Voltar ao topo",
        "please enter your name." => "Digite seu nome.",
        "please enter your email." => "Digite seu e-mail.",
        "please enter a valid email." => "Digite um e-mail válido.",
        "please write a message." => "Digite uma mensagem.",
        "Please enter no more than 255 characters." => "Digite no máximo 255 caracteres.",
        "home" => "início",
        "Sergio Marcano's portfolio – Full Stack Developer specialized in web and mobile apps using Laravel, Flutter, and custom APIs. Scalable, tailored solutions for your business." => "Portfólio de Sergio Marcano – Desenvolvedor Full Stack especializado em aplicativos web e móveis com Laravel, Flutter e APIs personalizadas. Soluções escaláveis e sob medida para o seu negócio.",
        "Sergio Marcano Portfolio | Full Stack Developer (Web & Mobile)" => "Portfólio de Sergio Marcano | Desenvolvedor Full Stack (Web e Mobile)",
        "hello, my name is" => "olá, meu nome é",
        "full Stack Developer (Web and Mobile)" => "Desenvolvedor Full Stack (Web e Mobile)",
        "Got a project? Let’s build it together" => "Tem um projeto? Vamos construir juntos",
        "about me" => "sobre mim",
        "I'm a Full-Stack Developer specializing in web and mobile solutions. With over 6 years of experience, I build scalable, responsive applications using PHP, Laravel, Flutter, and modern front-end technologies. My international experience across Switzerland, Chile, and the USA allows me to bring a global perspective to every project. Curious about my work? Explore my projects — let’s collaborate!" => "Sou um desenvolvedor Full Stack especializado em soluções web e móveis. Com mais de 6 anos de experiência, desenvolvo aplicações escaláveis e responsivas usando PHP, Laravel, Flutter e tecnologias modernas de frontend. Minha experiência internacional na Suíça, no Chile e nos Estados Unidos me permite trazer uma visão global para cada projeto. Quer conhecer meu trabalho? Explore meus projetos — vamos colaborar!",
        "featured Web & App Development Projects" => "Projetos relevantes de desenvolvimento web e aplicativos",
        "For this project, we designed an all-in-one platform that unifies physical and online sales in a single environment, easy to manage from any device. Our all-in-one solution streamlines every step of the purchasing and business control process, from storefront to cash register closure." => "Para este projeto, desenvolvemos uma plataforma completa que unifica as vendas físicas e online em um único ambiente, fácil de gerenciar de qualquer dispositivo. Nossa solução completa agiliza cada etapa do processo de compra e do controle do negócio, da vitrine ao fechamento do caixa.",
        "Responsive storefront + Stripe Checkout" => "Vitrine responsiva + Stripe Checkout",
        "Interface optimized for mobile and desktop, with integrated secure payment that speeds up checkout and enhances user experience." => "Interface adaptada para celular e desktop, com pagamento seguro integrado que acelera o checkout e melhora a experiência do usuário.",
        "Automatic ticket generator" => "Gerador automático de tickets",
        "Instant ticket issuance for both physical store and online platform, reducing manual errors and speeding up customer service." => "Emissão instantânea de tickets para a loja física e a plataforma online, reduzindo erros manuais e agilizando o atendimento.",
        "Shipping module with notifications" => "Módulo de envios com notificações",
        "Complete shipping management with email notifications at every stage, ensuring transparency and reducing inquiries." => "Gestão completa dos envios com notificações por e-mail em cada etapa, garantindo transparência e reduzindo dúvidas.",
        "View Project" => "Ver projeto",
        "For this charming rural guesthouse, we designed a fully responsive website, adapted to all types of devices, integrating an intuitive and secure booking engine. We also developed a personalized admin panel that simplifies the daily management of rooms, rates, and promotions without relying on third parties." => "Para esta charmosa hospedagem rural, desenvolvemos um site totalmente responsivo, adaptado a todos os dispositivos, com um motor de reservas intuitivo e seguro. Também desenvolvemos um painel administrativo personalizado que simplifica a gestão diária de quartos, tarifas e promoções sem depender de terceiros.",
        "In parallel, we deployed a 360° local SEO strategy: technical audit, on-page optimization, geo-targeted content creation, and management of listings on Google My Business and tourism directories. In just six months, we achieved outstanding results:" => "Em paralelo, implementamos uma estratégia de SEO local 360°: auditoria técnica, otimização on-page, criação de conteúdo geolocalizado e gestão de perfis no Google Meu Negócio e em diretórios de turismo. Em apenas seis meses, alcançamos resultados expressivos:",
        "+120% in direct bookings" => "+120% nas reservas diretas",
        "reducing reliance on intermediaries." => "reduzindo a dependência de intermediários.",
        "–30% in commission costs" => "–30% nos custos de comissão",
        "from OTAs, resulting in significant operational savings." => "das OTAs, gerando uma economia operacional significativa.",
        "we developed an all-in-one solution that centralizes and automates all accommodation procedures in a single control panel. With a clear interface accessible from any device, InspixTravelers streamlines everything from the official traveler registry to invoicing and availability management, allowing the team to focus on the guest rather than the paperwork." => "desenvolvemos uma solução completa que centraliza e automatiza todos os procedimentos de hospedagem em um único painel de controle. Com uma interface clara, acessível de qualquer dispositivo, o InspixTravelers agiliza tudo, desde o registro oficial de hóspedes até o faturamento e a gestão de disponibilidade, permitindo que a equipe se concentre no hóspede em vez da burocracia.",
        "key features and outcomes" => "principais recursos e resultados",
        "Automatic traveler report" => "Relatório automático de hóspedes",
        "Generates the official Guardia Civil form in real time, ready to download or send with a single click." => "Gera o formulário oficial da Guardia Civil em tempo real, pronto para baixar ou enviar com um único clique.",
        "Linked billing" => "Faturamento integrado",
        "Creates and links invoices to each stay, speeding up the accounting process and preventing manual errors." => "Cria e vincula faturas a cada estadia, agilizando o processo contábil e evitando erros manuais.",
        "Calendar synchronization" => "Sincronização do calendário",
        "Two-way link with Booking.com that eliminates the risk of overbooking and keeps availability always up to date." => "Integração bidirecional com o Booking.com que elimina o risco de overbooking e mantém a disponibilidade sempre atualizada.",
        "Time saving" => "Economia de tempo",
        "Reduces up to 80% of the time spent on administrative tasks, freeing up resources for customer service." => "Reduz em até 80% o tempo gasto em tarefas administrativas, liberando recursos para o atendimento aos clientes.",
        "Companies and brands I've worked with" => "Empresas e marcas com as quais trabalhei",
        "Full Website Development for On Wheels Auto Sales – Car Dealership Platform" => "Desenvolvimento completo do site da On Wheels Auto Sales – plataforma para concessionária",
        "Complete design and development of a professional website for" => "Desenvolvimento completo de um site profissional para",
        "a car dealership. The platform includes a user-friendly interface that allows potential customers to" => "uma concessionária. A plataforma inclui uma interface fácil de usar que permite aos clientes em potencial",
        "browse the vehicle inventory, submit inquiries" => "consultar o estoque de veículos e enviar solicitações",
        "and view detailed car information. Additionally, an" => "e visualizar informações detalhadas dos veículos. Além disso, um",
        "admin dashboard" => "painel administrativo",
        "was built using" => "foi desenvolvido usando",
        "Flutter and Laravel" => "Flutter e Laravel",
        "enabling efficient" => "permitindo uma gestão eficiente do",
        "inventory management, user administration," => "estoque, dos usuários,",
        "ensuring seamless operations for the business." => "garantindo operações integradas para o negócio.",
        "projects" => "projetos",
        "skills" => "habilidades",
        "contact" => "contato",
        "I designed and developed the InspixWorks website with a strategic focus on conversion and digital positioning. The platform was built from scratch using Laravel (PHP) and a SQL database, combining a modern design with a solid and scalable architecture that reflects the agency’s core values: innovation, technology, and results." => "Desenvolvi o site da InspixWorks com foco estratégico em conversão e posicionamento digital. A plataforma foi criada do zero usando Laravel (PHP) e um banco de dados SQL, combinando um design moderno com uma arquitetura sólida e escalável que reflete os valores centrais da agência: inovação, tecnologia e resultados.",
        "Key features and technical approach" => "Principais recursos e abordagem técnica",
        "Responsive design and conversion-focused UX/UI" => "Design responsivo e UX/UI focado em conversão",
        "Leveraged HTML5, CSS3, and JavaScript to ensure a smooth experience across all devices, with clean interfaces and strategically placed calls to action." => "Utilizei HTML5, CSS3 e JavaScript para garantir uma experiência fluida em todos os dispositivos, com interfaces limpas e chamadas para ação posicionadas estrategicamente.",
        "Modular architecture with Laravel" => "Arquitetura modular com Laravel",
        "Implemented service-based controllers (SEO, branding, web development, etc.) and reusable Blade views, making the project easy to scale and maintain." => "Implementei controllers baseados em serviços (SEO, branding, desenvolvimento web etc.) e views Blade reutilizáveis, tornando o projeto fácil de escalar e manter.",
        "Custom admin panel" => "Painel administrativo personalizado",
        "Developed an internal dashboard to manage clients, contracted services, and accounting processes, streamlining operations and improving project tracking." => "Desenvolvi um dashboard interno para gerenciar clientes, serviços contratados e processos financeiros, simplificando as operações e melhorando o acompanhamento dos projetos.",
        "Technical SEO optimization" => "Otimização técnica para SEO",
        "Structured the site with dynamic meta tags, clean URLs, and semantic content to improve search engine visibility from day one." => "Estruturei o site com metatags dinâmicas, URLs limpas e conteúdo semântico para melhorar a visibilidade nos mecanismos de busca desde o primeiro dia.",
        "Strategic copywriting" => "Copywriting estratégico",
        "Wrote persuasive content aimed at attracting potential clients by clearly showcasing the benefits and use cases of each service offered by the agency." => "Escrevi conteúdo persuasivo para atrair potenciais clientes, apresentando com clareza os benefícios e casos de uso de cada serviço oferecido pela agência.",
        "If you're looking for someone who can turn your vision into a professional, scalable, and results-driven digital solution, I'd be happy to help. Feel free to reach out to discuss your project, ask questions, or just share ideas." => "Se você procura alguém capaz de transformar sua visão em uma solução digital profissional, escalável e orientada a resultados, terei prazer em ajudar. Entre em contato para discutir seu projeto, tirar dúvidas ou simplesmente compartilhar ideias.",
        "email address" => "endereço de e-mail",
        "send" => "enviar",
        "your message" => "sua mensagem",
        "your email" => "seu e-mail",
        "your name" => "seu nome",
        "sent successfully, we will be in touch soon" => "Enviado com sucesso, entrarei em contato em breve",
        "resume" => "currículo",
        "spanish" => "espanhol",
        "english" => "inglês",
        "i can" => "posso",
        "languages" => "idiomas",
        "Designed and built by" => "Projetado e desenvolvido por",
    ];

    protected static $translations =  [
        [
            "placeholder" => "Sergio Marcano | Senior Full Stack Engineer",
            "en" => "Sergio Marcano | Senior Full Stack Engineer",
            "es" => "Sergio Marcano | Ingeniero de software sénior Full Stack",
        ],
        [
            "placeholder" => "Portfolio of Sergio Marcano, senior full stack engineer building web platforms, APIs and mobile apps with Laravel and Flutter.",
            "en" => "Portfolio of Sergio Marcano, senior full stack engineer building web platforms, APIs and mobile apps with Laravel and Flutter.",
            "es" => "Portafolio de Sergio Marcano, ingeniero de software sénior Full Stack. Plataformas web, APIs y apps móviles con Laravel y Flutter.",
        ],
        [
            "placeholder" => "Senior Full Stack Engineer",
            "en" => "Senior Full Stack Engineer",
            "es" => "Ingeniero de software sénior Full Stack",
        ],
        [
            "placeholder" => "I build web platforms, APIs and mobile apps, from architecture to production.",
            "en" => "I build web platforms, APIs and mobile apps, from architecture to production.",
            "es" => "Desarrollo plataformas web, APIs y apps móviles, desde la arquitectura hasta producción.",
        ],
        [
            "placeholder" => "View projects",
            "en" => "View projects",
            "es" => "Ver proyectos",
        ],
        [
            "placeholder" => "Read the Cielo de Cebreros case study",
            "en" => "Read the Cielo de Cebreros case study",
            "es" => "Leer el caso de Cielo de Cebreros",
        ],
        [
            "placeholder" => "Featured project",
            "en" => "Featured project",
            "es" => "Proyecto destacado",
        ],
        [
            "placeholder" => "Selected work",
            "en" => "Selected work",
            "es" => "Proyectos seleccionados",
        ],
        [
            "placeholder" => "How I approached bookings, payments and day-to-day operations.",
            "en" => "How I approached bookings, payments and day-to-day operations.",
            "es" => "Cómo resolví reservas, pagos y gestión operativa.",
        ],
        [
            "placeholder" => "More projects",
            "en" => "More projects",
            "es" => "Más proyectos",
        ],
        [
            "placeholder" => "Project details",
            "en" => "Project details",
            "es" => "Detalles del proyecto",
        ],
        [
            "placeholder" => "I have over six years of experience building and maintaining software. My work includes API design, code reviews and running applications in production.",
            "en" => "I have over six years of experience building and maintaining software. My work includes API design, code reviews and running applications in production.",
            "es" => "Llevo más de seis años desarrollando y manteniendo software. Mi trabajo incluye el diseño de APIs, las revisiones de código y la operación de aplicaciones en producción.",
        ],
        [
            "placeholder" => "My experience includes BSG Spain, Pinhão Tecnologia and projects for international clients. I work primarily with Laravel, Flutter and REST APIs.",
            "en" => "My experience includes BSG Spain, Pinhão Tecnologia and projects for international clients. I work primarily with Laravel, Flutter and REST APIs.",
            "es" => "Mi experiencia incluye BSG Spain, Pinhão Tecnologia y proyectos para clientes internacionales. Trabajo principalmente con Laravel, Flutter y APIs REST.",
        ],
        [
            "placeholder" => "View résumé",
            "en" => "View résumé",
            "es" => "Ver currículum",
        ],
        [
            "placeholder" => "Technologies and tools",
            "en" => "Technologies and tools",
            "es" => "Tecnologías y herramientas",
        ],
        [
            "placeholder" => "frontend",
            "en" => "Frontend",
            "es" => "Frontend",
        ],
        [
            "placeholder" => "backend",
            "en" => "Backend",
            "es" => "Backend",
        ],
        [
            "placeholder" => "mobile",
            "en" => "Mobile",
            "es" => "Desarrollo móvil",
        ],
        [
            "placeholder" => "other",
            "en" => "Other",
            "es" => "Otras herramientas",
        ],
        [
            "placeholder" => "Published apps",
            "en" => "Published apps",
            "es" => "Apps publicadas",
        ],
        [
            "placeholder" => "Available on Google Play.",
            "en" => "Available on Google Play.",
            "es" => "Disponibles en Google Play.",
        ],
        [
            "placeholder" => "An offline jigsaw puzzle game.",
            "en" => "An offline jigsaw puzzle game.",
            "es" => "Juego de rompecabezas sin conexión.",
        ],
        [
            "placeholder" => "An offline QR and barcode scanner.",
            "en" => "An offline QR and barcode scanner.",
            "es" => "Escáner de códigos QR y de barras sin conexión.",
        ],
        [
            "placeholder" => "View on Google Play",
            "en" => "View on Google Play",
            "es" => "Ver en Google Play",
        ],
        [
            "placeholder" => "Get in touch about a role, a project or a technical conversation.",
            "en" => "Get in touch about a role, a project or a technical conversation.",
            "es" => "Escríbeme para hablar de una oportunidad, un proyecto o una consulta técnica.",
        ],
        [
            "placeholder" => "Sending message…",
            "en" => "Sending message…",
            "es" => "Enviando mensaje…",
        ],
        [
            "placeholder" => "Unable to send your message. Please try again.",
            "en" => "Unable to send your message. Please try again.",
            "es" => "No se pudo enviar tu mensaje. Inténtalo de nuevo.",
        ],
        [
            "placeholder" => "Main navigation",
            "en" => "Main navigation",
            "es" => "Navegación principal",
        ],
        [
            "placeholder" => "Skip to content",
            "en" => "Skip to content",
            "es" => "Saltar al contenido",
        ],
        [
            "placeholder" => "Back to top",
            "en" => "Back to top",
            "es" => "Volver arriba",
        ],
        [
            "placeholder" => "please enter your name.",
            "en" => "Please enter your name.",
            "es" => "Escribe tu nombre.",
        ],
        [
            "placeholder" => "please enter your email.",
            "en" => "Please enter your email.",
            "es" => "Escribe tu correo electrónico.",
        ],
        [
            "placeholder" => "please enter a valid email.",
            "en" => "Please enter a valid email.",
            "es" => "Escribe un correo electrónico válido.",
        ],
        [
            "placeholder" => "please write a message.",
            "en" => "Please write a message.",
            "es" => "Escribe un mensaje.",
        ],
        [
            "placeholder" => "Please enter no more than 255 characters.",
            "en" => "Please enter no more than 255 characters.",
            "es" => "Escribe un máximo de 255 caracteres.",
        ],
        [
            "placeholder" => "home",
            "en" => "home",
            "es" => "inicio",
        ],
        [
            "placeholder" => "Sergio Marcano's portfolio – Full Stack Developer specialized in web and mobile apps using Laravel, Flutter, and custom APIs. Scalable, tailored solutions for your business.",
            "en" => "Sergio Marcano's portfolio – Full Stack Developer specialized in web and mobile apps using Laravel, Flutter, and custom APIs. Scalable, tailored solutions for your business.",
            "es" => "Portfolio de Sergio Marcano, Desarrollador Full Stack especializado en aplicaciones web y móviles con Laravel, Flutter y APIs. Soluciones a medida para tu negocio.",
        ],
        [
            "placeholder" => "Sergio Marcano Portfolio | Full Stack Developer (Web & Mobile)",
            "en" => "Sergio Marcano Portfolio | Full Stack Developer (Web & Mobile)",
            "es" => "Portafolio de Sergio Marcano | Desarrollo Web y Móvil Full Stack",
        ],
        [
            "placeholder" => "hello, my name is",
            "en" => "hello, my name is",
            "es" => "hola, mi nombre es",
        ],
        [
            "placeholder" => "full Stack Developer (Web and Mobile)",
            "en" => "full Stack Developer (Web and Mobile)",
            "es" => "Desarrollador Full Stack (Web y Móvil)",
        ],
        [
            "placeholder" => "Got a project? Let’s build it together",
            "en" => "Got a project? Let’s build it together",
            "es" => "¿Tienes un proyecto? Construyámoslo juntos",
        ],
        [
            "placeholder" => "about me",
            "en" => "about me",
            "es" => "sobre mí",
        ],
        [
            "placeholder" => "I'm a Full-Stack Developer specializing in web and mobile solutions. With over 6 years of experience, I build scalable, responsive applications using PHP, Laravel, Flutter, and modern front-end technologies. My international experience across Switzerland, Chile, and the USA allows me to bring a global perspective to every project. Curious about my work? Explore my projects — let’s collaborate!",
            "en" => "I'm a Full-Stack Developer specializing in web and mobile solutions. With over 6 years of experience, I build scalable, responsive applications using PHP, Laravel, Flutter, and modern front-end technologies. My international experience across Switzerland, Chile, and the USA allows me to bring a global perspective to every project. Curious about my work? Explore my projects — let’s collaborate!",
            "es" => "Soy un desarrollador Full Stack especializado en soluciones web y móviles. Con más de 6 años de experiencia, creo aplicaciones escalables y responsivas utilizando PHP, Laravel, Flutter y tecnologías modernas de frontend. Mi experiencia internacional en Suiza, Chile y Estados Unidos me permite aportar una visión global a cada proyecto. ¿Tienes curiosidad por mi trabajo? Explora mis proyectos y trabajemos juntos.",
        ],
        [
            "placeholder" => "featured Web & App Development Projects",
            "en" => "featured Web & App Development Projects",
            "es" => "Proyectos Relevantes en Desarrollo Web y Aplicaciones Móviles",
        ],
        [
            "placeholder" => "For this project, we designed an all-in-one platform that unifies physical and online sales in a single environment, easy to manage from any device. Our all-in-one solution streamlines every step of the purchasing and business control process, from storefront to cash register closure.",
            "en" => "For this project, we designed an all-in-one platform that unifies physical and online sales in a single environment, easy to manage from any device. Our all-in-one solution streamlines every step of the purchasing and business control process, from storefront to cash register closure.",
            "es" => "Para este proyecto diseñé una plataforma integral que unifica la venta física y online en un solo entorno, fácil de gestionar desde cualquier dispositivo. Nuestra solución “todo en uno” agiliza cada paso del proceso de compra y control de negocio, desde el escaparate hasta el cierre de caja.",
        ],
        [
            "placeholder" => "Responsive storefront + Stripe Checkout",
            "en" => "Responsive storefront + Stripe Checkout",
            "es" => "Escaparate responsive + Stripe Checkout",
        ],
        [
            "placeholder" => "Interface optimized for mobile and desktop, with integrated secure payment that speeds up checkout and enhances user experience.",
            "en" => "Interface optimized for mobile and desktop, with integrated secure payment that speeds up checkout and enhances user experience.",
            "es" => "interfaz adaptada a móviles y escritorio, con pago seguro integrado que acelera la compra y mejora la experiencia del usuario.",
        ],
        [
            "placeholder" => "Automatic ticket generator",
            "en" => "Automatic ticket generator",
            "es" => "Generador automático de tickets",
        ],
        [
            "placeholder" => "Instant ticket issuance for both physical store and online platform, reducing manual errors and speeding up customer service.",
            "en" => "Instant ticket issuance for both physical store and online platform, reducing manual errors and speeding up customer service.",
            "es" => "emisión inmediata de tiques tanto en tienda física como en la web, evitando errores manuales y agilizando la atención al cliente.",
        ],
        [
            "placeholder" => "Shipping module with notifications",
            "en" => "Shipping module with notifications",
            "es" => "Módulo de envíos con notificaciones",
        ],
        [
            "placeholder" => "Complete shipping management with email notifications at every stage, ensuring transparency and reducing inquiries.",
            "en" => "Complete shipping management with email notifications at every stage, ensuring transparency and reducing inquiries.",
            "es" => "gestión completa de envíos y avisos por correo electrónico en cada etapa, garantizando transparencia y reduciendo consultas.",
        ],
        [
            "placeholder" => "View Project",
            "en" => "View Project",
            "es" => "Ver Proyecto",
        ],
        [
            "placeholder" => "For this charming rural guesthouse, we designed a fully responsive website, adapted to all types of devices, integrating an intuitive and secure booking engine. We also developed a personalized admin panel that simplifies the daily management of rooms, rates, and promotions without relying on third parties.",
            "en" => "For this charming rural guesthouse, we designed a fully responsive website, adapted to all types of devices, integrating an intuitive and secure booking engine. We also developed a personalized admin panel that simplifies the daily management of rooms, rates, and promotions without relying on third parties.",
            "es" => "Para este encantador hostal rural, diseñamos una plataforma web completamente responsive, adaptada a todo tipo de dispositivo, donde integramos un motor de reservas intuitivo y seguro. Además, desarrollamos un área administrativa personalizada que facilita la gestión diaria de habitaciones, precios y promociones sin depender de terceros.",
        ],
        [
            "placeholder" => "In parallel, we deployed a 360° local SEO strategy: technical audit, on-page optimization, geo-targeted content creation, and management of listings on Google My Business and tourism directories. In just six months, we achieved outstanding results:",
            "en" => "In parallel, we deployed a 360° local SEO strategy: technical audit, on-page optimization, geo-targeted content creation, and management of listings on Google My Business and tourism directories. In just six months, we achieved outstanding results:",
            "es" => "Paralelamente, desplegamos una estrategia SEO local 360°: auditoría técnica, optimización on-page, creación de contenido geo-orientado y gestión de fichas en Google My Business y directorios turísticos. En apenas seis meses alcanzamos resultados sobresalientes:",
        ],
        [
            "placeholder" => "+120% in direct bookings",
            "en" => "+120% in direct bookings",
            "es" => "+120 % de reservas directas",
        ],
        [
            "placeholder" => "reducing reliance on intermediaries.",
            "en" => "reducing reliance on intermediaries.",
            "es" => "reduciendo la dependencia de intermediarios.",
        ],
        [
            "placeholder" => "–30% in commission costs",
            "en" => "–30% in commission costs",
            "es" => "–30 % en costes de comisiones",
        ],
        [
            "placeholder" => "from OTAs, resulting in significant operational savings.",
            "en" => "from OTAs, resulting in significant operational savings.",
            "es" => "de OTAs, lo que se tradujo en un notable ahorro operativo.",
        ],
        [
            "placeholder" => "we developed an all-in-one solution that centralizes and automates all accommodation procedures in a single control panel. With a clear interface accessible from any device, InspixTravelers streamlines everything from the official traveler registry to invoicing and availability management, allowing the team to focus on the guest rather than the paperwork.",
            "en" => "we developed an all-in-one solution that centralizes and automates all accommodation procedures in a single control panel. With a clear interface accessible from any device, InspixTravelers streamlines everything from the official traveler registry to invoicing and availability management, allowing the team to focus on the guest rather than the paperwork.",
            "es" => "Desarrollé una solución integral que centraliza y automatiza todos los trámites de alojamiento en un único panel de control. Con una interfaz clara y accesible desde cualquier dispositivo, InspixTravelers simplifica desde el parte de viajeros oficial hasta la facturación y la gestión de disponibilidad, permitiendo al equipo centrarse en el huésped en lugar de en el papeleo.",
        ],
        [
            "placeholder" => "key features and outcomes",
            "en" => "key features and outcomes",
            "es" => "Características clave y resultados",
        ],
        [
            "placeholder" => "Automatic traveler report",
            "en" => "Automatic traveler report",
            "es" => "Parte de viajeros automático",
        ],
        [
            "placeholder" => "Generates the official Guardia Civil form in real time, ready to download or send with a single click.",
            "en" => "Generates the official Guardia Civil form in real time, ready to download or send with a single click.",
            "es" => "genera el formulario oficial para la Guardia Civil en tiempo real, listo para descargar o enviar con un clic.",
        ],
        [
            "placeholder" => "Linked billing",
            "en" => "Linked billing",
            "es" => "Facturación vinculada:",
        ],
        [
            "placeholder" => "Creates and links invoices to each stay, speeding up the accounting process and preventing manual errors.",
            "en" => "Creates and links invoices to each stay, speeding up the accounting process and preventing manual errors.",
            "es" => "crea y asocia facturas a cada estancia, acelerando el proceso contable y evitando errores manuales.",
        ],
        [
            "placeholder" => "Calendar synchronization",
            "en" => "Calendar synchronization",
            "es" => "Sincronización de calendario:",
        ],
        [
            "placeholder" => "Two-way link with Booking.com that eliminates the risk of overbooking and keeps availability always up to date.",
            "en" => "Two-way link with Booking.com that eliminates the risk of overbooking and keeps availability always up to date.",
            "es" => "Enlace bidireccional con Booking.com que elimina el riesgo de overbooking y mantiene la disponibilidad siempre actualizada.",
        ],
        [
            "placeholder" => "Time saving",
            "en" => "Time saving",
            "es" => "Ahorro de tiempo:",
        ],
        [
            "placeholder" => "Reduces up to 80% of the time spent on administrative tasks, freeing up resources for customer service.",
            "en" => "Reduces up to 80% of the time spent on administrative tasks, freeing up resources for customer service.",
            "es" => "reduce hasta un 80 % del tiempo dedicado a gestiones administrativas, liberando recursos para atención al cliente.",
        ],
        [
            "placeholder" => "Companies and brands I've worked with",
            "en" => "Companies and brands I've worked with",
            "es" => "Empresas y marcas con las que he trabajado",
        ],
        [
            "placeholder" => "Full Website Development for On Wheels Auto Sales – Car Dealership Platform",
            "en" => "Full Website Development for On Wheels Auto Sales – Car Dealership Platform",
            "es" => "Desarrollo Completo de Sitio Web para On Wheels Auto Sales – Plataforma de Concesionaria de Autos",
        ],
        [
            "placeholder" => "Complete design and development of a professional website for",
            "en" => "Complete design and development of a professional website for",
            "es" => "Diseño y desarrollo integral de un sitio web profesional para",
        ],
        [
            "placeholder" => "a car dealership. The platform includes a user-friendly interface that allows potential customers to",
            "en" => "a car dealership. The platform includes a user-friendly interface that allows potential customers to",
            "es" => "una concesionaria de autos. La plataforma cuenta con una interfaz intuitiva que permite a los clientes potenciales",
        ],
        [
            "placeholder" => "browse the vehicle inventory, submit inquiries",
            "en" => "browse the vehicle inventory, submit inquiries",
            "es" => "navegar por el inventario de vehículos, realizar consultas",
        ],
        [
            "placeholder" => "and view detailed car information. Additionally, an",
            "en" => "and view detailed car information. Additionally, an",
            "es" => "y ver información detallada de cada coche. Además, se implementó un",
        ],
        [
            "placeholder" => "admin dashboard",
            "en" => "admin dashboard",
            "es" => "panel administrativo",
        ],
        [
            "placeholder" => "was built using",
            "en" => "was built using",
            "es" => "desarrollado con",
        ],
        [
            "placeholder" => "Flutter and Laravel",
            "en" => "Flutter and Laravel",
            "es" => "Flutter y Laravel",
        ],
        [
            "placeholder" => "enabling efficient",
            "en" => "enabling efficient",
            "es" => "para una gestión eficiente del",
        ],
        [
            "placeholder" => "inventory management, user administration,",
            "en" => "inventory management, user administration,",
            "es" => "inventario, usuarios y transacciones,",
        ],
        [
            "placeholder" => "ensuring seamless operations for the business.",
            "en" => "ensuring seamless operations for the business.",
            "es" => "optimizando así las operaciones del negocio.",
        ],
        [
            "placeholder" => "projects",
            "en" => "Projects",
            "es" => "Proyectos",
        ],
        [
            "placeholder" => "skills",
            "en" => "skills",
            "es" => "Habilidades",
        ],
        [
            "placeholder" => "contact",
            "en" => "contact",
            "es" => "contacto",
        ],
        [
            "placeholder" => "I designed and developed the InspixWorks website with a strategic focus on conversion and digital positioning. The platform was built from scratch using Laravel (PHP) and a SQL database, combining a modern design with a solid and scalable architecture that reflects the agency’s core values: innovation, technology, and results.",
            "en" => "I designed and developed the InspixWorks website with a strategic focus on conversion and digital positioning. The platform was built from scratch using Laravel (PHP) and a SQL database, combining a modern design with a solid and scalable architecture that reflects the agency’s core values: innovation, technology, and results.",
            "es" => "Diseñé y desarrollé el sitio web de InspixWorks con un enfoque estratégico orientado a conversión y posicionamiento digital. La plataforma fue creada desde cero utilizando Laravel (PHP) y base de datos SQL, combinando un diseño moderno con una estructura sólida y escalable que refleja los valores de la agencia: innovación, tecnología y resultados.",
        ],
        [
            "placeholder" => "Key features and technical approach",
            "en" => "Key features and technical approach",
            "es" => "Características clave y enfoque técnico",
        ],
        [
            "placeholder" => "Responsive design and conversion-focused UX/UI",
            "en" => "Responsive design and conversion-focused UX/UI",
            "es" => "Diseño responsivo y UX/UI centrada en la conversión",
        ],
        [
            "placeholder" => "Leveraged HTML5, CSS3, and JavaScript to ensure a smooth experience across all devices, with clean interfaces and strategically placed calls to action.",
            "en" => "Leveraged HTML5, CSS3, and JavaScript to ensure a smooth experience across all devices, with clean interfaces and strategically placed calls to action.",
            "es" => "Aprovechó HTML5, CSS3 y JavaScript para garantizar una experiencia fluida en todos los dispositivos, con interfaces limpias y llamadas a la acción estratégicamente ubicadas.",
        ],
        [
            "placeholder" => "Modular architecture with Laravel",
            "en" => "Modular architecture with Laravel",
            "es" => "Arquitectura modular con Laravel",
        ],
        [
            "placeholder" => "Implemented service-based controllers (SEO, branding, web development, etc.) and reusable Blade views, making the project easy to scale and maintain.",
            "en" => "Implemented service-based controllers (SEO, branding, web development, etc.) and reusable Blade views, making the project easy to scale and maintain.",
            "es" => "Se implementaron controladores basados en servicios (SEO, branding, desarrollo web, etc.) y vistas de Blade reutilizables, lo que facilita la escalabilidad y el mantenimiento del proyecto.",
        ],
        [
            "placeholder" => "Custom admin panel",
            "en" => "Custom admin panel",
            "es" => "Gestor administrativo personalizado",
        ],
        [
            "placeholder" => "Developed an internal dashboard to manage clients, contracted services, and accounting processes, streamlining operations and improving project tracking.",
            "en" => "Developed an internal dashboard to manage clients, contracted services, and accounting processes, streamlining operations and improving project tracking.",
            "es" => "Desarrollé un panel interno para gestionar clientes, servicios contratados y procesos contables, optimizando las operaciones y mejorando el seguimiento de proyectos.",
        ],
        [
            "placeholder" => "Technical SEO optimization",
            "en" => "Technical SEO optimization",
            "es" => "Optimización técnica de SEO",
        ],
        [
            "placeholder" => "Structured the site with dynamic meta tags, clean URLs, and semantic content to improve search engine visibility from day one.",
            "en" => "Structured the site with dynamic meta tags, clean URLs, and semantic content to improve search engine visibility from day one.",
            "es" => "Estructuré el sitio con metaetiquetas dinámicas, URLs limpias y contenido semántico para mejorar la visibilidad en los motores de búsqueda desde el primer día.",
        ],
        [
            "placeholder" => "Strategic copywriting",
            "en" => "Strategic copywriting",
            "es" => "Redacción estratégica",
        ],
        [
            "placeholder" => "Wrote persuasive content aimed at attracting potential clients by clearly showcasing the benefits and use cases of each service offered by the agency.",
            "en" => "Wrote persuasive content aimed at attracting potential clients by clearly showcasing the benefits and use cases of each service offered by the agency.",
            "es" => "Escribí contenido persuasivo destinado a atraer clientes potenciales al mostrar claramente los beneficios y casos de uso de cada servicio ofrecido por la agencia.",
        ],
        [
            "placeholder" => "If you're looking for someone who can turn your vision into a professional, scalable, and results-driven digital solution, I'd be happy to help. Feel free to reach out to discuss your project, ask questions, or just share ideas.",
            "en" => "If you're looking for someone who can turn your vision into a professional, scalable, and results-driven digital solution, I'd be happy to help. Feel free to reach out to discuss your project, ask questions, or just share ideas.",
            "es" => "Si buscas a alguien que pueda convertir tu visión en una solución digital profesional, escalable y orientada a resultados, estaré encantado de ayudar. No dudes en ponerte en contacto para discutir tu proyecto, hacer preguntas o simplemente compartir ideas.",
        ],
        [
            "placeholder" => "email address",
            "en" => "Email address",
            "es" => "Dirección de correo electrónico",
        ],
        [
            "placeholder" => "send",
            "en" => "send",
            "es" => "enviar",
        ],
        [
            "placeholder" => "your message",
            "en" => "Your message",
            "es" => "Tu mensaje",
        ],
        [
            "placeholder" => "your email",
            "en" => "Your email",
            "es" => "Tu correo electrónico",
        ],
        [
            "placeholder" => "your name",
            "en" => "Your name",
            "es" => "Tu nombre",
        ],
        [
            "placeholder" => "sent successfully, we will be in touch soon",
            "en" => "Sent successfully, we will be in touch soon",
            "es" => "Enviado con éxito, me pondré en contacto pronto",
        ],
        [
            "placeholder" => "resume",
            "en" => "Resume",
            "es" => "Currículum",
        ],
        [
            "placeholder" => "spanish",
            "en" => "spanish",
            "es" => "español",
        ],
        [
            "placeholder" => "english",
            "en" => "english",
            "es" => "ingles",
        ],
        [
            "placeholder" => "i can",
            "en" => "i can",
            "es" => "puedo",
        ],
        [
            "placeholder" => "languages",
            "en" => "languages",
            "es" => "idiomas",
        ],
        [
            "placeholder" => "Designed and built by",
            "en" => "Designed and built by",
            "es" => "Diseñado y construido por",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],
        [
            "placeholder" => "",
            "en" => "",
            "es" => "",
        ],


    ];
}
