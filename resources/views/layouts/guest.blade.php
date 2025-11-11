<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Pengaturan Meta Tag Dinamis --}}
    <title>{{ config('settings.meta_title', config('app.name')) }}</title>
    <meta name="description" content="{{ config('settings.meta_description') }}">
    <meta name="keywords" content="{{ config('settings.meta_keywords') }}">

    <meta property="og:title" content="Virtual EHEF Indonesia - Study in Europe">
    <meta property="og:description" content="Discover European universities, study programs, and scholarship opportunities through Virtual EHEF Indonesia — the online education fair for Indonesian students.">
    <meta property="og:image" content="{{ asset('storage/' . config('settings.app_favicon')) }}">
    <meta property="og:url" content="https://virtual.ehef.id">
    <meta property="og:type" content="website">

    {{-- Favicon Dinamis --}}
    @if(config('settings.app_favicon'))
    <link rel="icon" href="{{ asset('storage/' . config('settings.app_favicon')) }}">
    @endif

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-WCV5WQ3L');</script>
    <!-- End Google Tag Manager -->
    
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1505315150401472');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1505315150401472&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-PEYYJN9D0P"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-PEYYJN9D0P');
    </script>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17612750256"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'AW-17612750256');
    </script>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans text-gray-900 antialiased">

    <div class="min-h-screen bg-gray-100 flex flex-col">

        <header>
            <livewire:layout.navigation />
        </header>

        <div class="flex flex-col sm:justify-center items-center bg-gray-100 mt-16">
            <img src="{{ asset('images/IND_Logo_Main_Transparent.png') }}" class="w-56" alt="Logo">
        </div>

        <main class="flex-grow flex flex-col items-center justify-center px-4 py-10">

            <div class="w-full sm:max-w-2xl bg-white shadow-md overflow-hidden rounded-xl p-6">
                {{-- $slot adalah tempat konten dari form Anda akan ditampilkan --}}
                {{ $slot }}
            </div>

        </main>

        <footer class="bg-footer text-gray-300">
            <div class="max-w-screen-2xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center mb-4">
                            <img src="{{ asset('images/logo-dark.webp') }}" alt="EHEF Indonesia Logo" class="h-10 w-auto mr-3">
                            <span class="text-white font-bold text-xl">{{ __('welcome.ehef_indonesia') }}</span>
                        </div>
                        <p class="max-w-xs">
                            {{ __('welcome.ehef_description_footer') }}
                        </p>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold tracking-wider uppercase mb-4">{{ __('welcome.navigation') }}</h3>
                        <nav class="space-y-2">
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.home') }}</a>
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.pre_event') }}</a>
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.presentations') }}</a>
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.programmes') }}</a>
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.exhibitors') }}</a>
                        </nav>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold tracking-wider uppercase mb-4">{{ __('welcome.legal') }}</h3>
                        <nav class="space-y-2">
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.privacy_policy') }}</a>
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.cookie_policy') }}</a>
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.terms_of_service') }}</a>
                            <a href="#" class="block hover:text-white transition-colors">{{ __('welcome.faq') }}</a>
                        </nav>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold tracking-wider uppercase mb-4">{{ __('welcome.contact_us') }}</h3>
                        <div class="flex space-x-4 mb-4">
                            <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-youtube"></i></a>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <i class="fas fa-envelope mr-2"></i>
                                <span>admin@ehef.id</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone mr-2"></i>
                                <span>+62 852-1162-5307</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-16 border-t border-gray-700 pt-8 text-center text-sm">
                    <p>&copy; {{ date('Y') }} {{ __('welcome.ehef_indonesia') }}. {{ __('welcome.all_rights_reserved') }}</p>
                </div>
            </div>
        </footer>
    </div>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Livewire.on('registration-successful', (event) => {
            const redirectUrl = event.redirectUrl || '/dashboard';
            Swal.fire({
                title: '{{ __("auth.registration_successful") }}',
                text: '{{ __("auth.registration_successful_message") }}',
                icon: 'success',
                confirmButtonText: 'OK',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = redirectUrl;
                }
            });
        });
    </script>
    
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WCV5WQ3L"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    
    <!--<script data-host="https://analytics.gmsconsolidate.id" data-dnt="false" src="https://analytics.gmsconsolidate.id/js/script.js" id="ZwSg9rf6GA" async defer></script>-->
</body>

</html>