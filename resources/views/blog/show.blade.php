<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
   <head>
      <meta charset="utf-8">
      <title>{{ $post->trans('title') }} - {{ $site->trans('footer_text') ?: 'VA Beauty Zone' }}</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}"/>
      <link rel="stylesheet" href="{{ asset('assets/css/lity.css') }}" />
      <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"/>
      <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/font-awesome/css/font-awesome.css') }}"/>
      <link href="https://fonts.googleapis.com/css?family=Yeseva+One" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet"/>
      <style>
         .navbar-brand {
            max-width: 170px !important;
         }
         .navbar-brand img {
            max-height: 78px;
            width: auto;
         }
         @media (max-width: 767px) {
            .navbar-brand {
               max-width: 120px !important;
            }
            .navbar-brand img {
               max-height: 55px;
            }
         }
      </style>
   </head>
   <body>
      <div class="loader">
         <div class="loader-inner">
            <img src="{{ $site && $site->logo ? asset('storage/'.$site->logo) : asset('images/logo.png') }}" alt="LOGO" class="logo-img"/>
            <img src="{{ asset('images/loader.svg') }}" alt="Loader GIF" class="loader-img"/>
         </div>
      </div>
      <!-- Navigation Start -->
      <nav class="navbar navbar-expand-md navbar-light  sticky-top" id="nav-main">
         <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">
               <img src="{{ $site && $site->logo ? asset('storage/'.$site->logo) : asset('images/logo.png') }}" alt="LOGO" class="img-fluid"/>
            </a>
            <button class="navbar-toggler" data-target="#navigation" data-control="navigation" data-toggle="collapse">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navigation">
               <ul class="nav navbar-nav pull-lg-right ml-auto">
                  @forelse($menuLinks as $link)
                     <li class="nav-item">
                        <a href="{{ str_starts_with($link->url, '#') ? route('home').$link->url : $link->url }}" class="nav-link">{{ $link->trans('label') }}</a>
                     </li>
                  @empty
                     <li class="nav-item"><a href="{{ route('home') }}#about" class="nav-link">Hakkımızda</a></li>
                     <li class="nav-item"><a href="{{ route('home') }}#service" class="nav-link">Hizmetlerimiz</a></li>
                     <li class="nav-item"><a href="{{ route('home') }}#expert" class="nav-link">Markalarımız</a></li>
                     <li class="nav-item"><a href="{{ route('home') }}#portfolio" class="nav-link">Galeri</a></li>
                     <li class="nav-item"><a href="{{ route('home') }}#testimonial" class="nav-link">Yorumlar</a></li>
                     <li class="nav-item"><a href="{{ route('home') }}#contact" class="nav-link">Randevu Al</a></li>
                  @endforelse
                  <li class="nav-item"><a href="{{ route('blog.index') }}" class="nav-link active">Blog</a></li>
               </ul>
            </div>
         </div>
      </nav>
      <!--Navigation End -->
      <div class="main-banner-area">
         <div class="half-bg d-flex  align-items-center" id="blog-bg">
            <div class="container">
               <div class="col-lg-9 col-md-9">
                  <div class="section-title ">
                     <h2 class="title line-height-70 text-left text-white">{{ $post->trans('title') }}</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!--Blog Detail Start-->
      <div id="Blog-page" class="blog-inner-page">
         <div class="container">
            <div class="row">
               <div class="blog-grid-card col-lg-12 col-md-12 col-sm-12 col-xs-12 d-flex justify-content-between flex-column">
                  @if($post->image)
                     <div class="blog-img">
                        <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->trans('title') }}" class="img-fluid"/>
                     </div>
                  @endif
                  <div class="blog-inner d-flex align-items-center justify-content-between flex-wrap">
                     <div class="blog-profile d-flex align-items-center ">
                        <div class="blog-profile-text">
                           <h5 class="blog-text-left ">{{ $post->author }} — {{ $post->published_at?->format('d M, Y') }}</h5>
                        </div>
                     </div>
                     <div class="blog-text-right d-flex align-items-center ">
                        @if($post->tag)
                           <a href="#" class="blog-inner-tag ">{{ $post->trans('tag') }}</a>
                        @endif
                     </div>
                  </div>
               </div>
            </div>
            <div class="blog-post-wrapper">
               <div class="blog-post__content">
                  {!! $post->trans('content') !!}
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 text-center" style="margin-top:30px;">
                  <a href="{{ route('blog.index') }}" class="load-btn">&larr; Tüm Yazılar</a>
               </div>
            </div>
         </div>
      </div>
      <div class="container">
         <div class="foot-info d-flex justify-content-between align-items-center">
            <div class="foot-logo">
               <a href="{{ route('home') }}">
                  <img src="{{ $site && $site->logo ? asset('storage/'.$site->logo) : asset('images/logo.png') }}" alt="Logo"/>
               </a>
            </div>
            <div class="foot-text">{{ $site->trans('footer_text') ?: '© Copyright '.date('Y').' VA Beauty Zone' }}</div>
            <div class="f_d">
               <ul class=" hero-social social-icon icon-sm m-0 xs-text-center text-right d-flex">
                  <li><a href="{{ $site->facebook_url ?? '#' }}" target="_blank"><img src="{{ asset('images/facebook.png') }}" alt="Facebook Logo"/></a></li>
                  
                  <li><a href="{{ $site->instagram_url ?? '#' }}" target="_blank"><img src="{{ asset('images/instagram.png') }}" alt="Instagram Logo"/></a></li>
               </ul>
            </div>
         </div>
      </div>
      <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
      <script src="{{ asset('assets/js/Popper.js') }}"></script>
      <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
      <script src="{{ asset('assets/js/lity.js') }}"></script>
      <script src="{{ asset('assets/js/slick.min.js') }}"></script>
      <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
      <script src="{{ asset('assets/js/jquery.easing.min.js') }}"></script>
      <script src="{{ asset('assets/js/main.js') }}"></script>
      <script src="{{ asset('assets/js/bootstrap-datepicker.js') }}"></script>
      <script src="{{ asset('assets/js/swiper.min.js') }}"></script>




      <!-- Dil Seçici Widget'ı (gerçek çok dilli içerikle çalışır) -->
      <style>
         #lang-switcher {
            position: fixed;
            top: 18px;
            right: 24px;
            z-index: 10000;
            font-family: inherit;
         }
         #lang-switcher-trigger {
            background: rgba(255,255,255,0.95);
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 24px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #222;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
            transition: box-shadow 0.2s ease;
         }
         #lang-switcher-trigger:hover {
            box-shadow: 0 4px 14px rgba(0,0,0,0.18);
         }
         #lang-switcher-trigger svg {
            width: 10px;
            height: 10px;
            transition: transform 0.2s ease;
         }
         #lang-switcher.open #lang-switcher-trigger svg {
            transform: rotate(180deg);
         }
         #lang-switcher-list {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.18);
            overflow: hidden;
            min-width: 130px;
         }
         #lang-switcher.open #lang-switcher-list {
            display: block;
         }
         #lang-switcher-list a {
            display: flex;
            align-items: center;
            width: 100%;
            border: none;
            background: transparent;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #444;
            cursor: pointer;
            text-align: left;
            text-decoration: none;
            transition: background 0.15s ease;
         }
         #lang-switcher-list a:hover {
            background: #f5f5f5;
         }
         #lang-switcher-list a.active {
            color: #25D366;
         }

         @media (max-width: 767px) {
            #lang-switcher { top: 12px; right: 12px; }
            #lang-switcher-trigger { padding: 6px 12px; font-size: 11px; }
         }
      </style>
      @php
         $langNames = ['tr' => 'TR', 'en' => 'EN', 'ru' => 'RU', 'de' => 'DE'];
         $currentLocale = app()->getLocale();
      @endphp
      <div id="lang-switcher">
         <div id="lang-switcher-trigger">
            <span id="lang-switcher-current">{{ $langNames[$currentLocale] ?? 'RU' }}</span>
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 9l6 6 6-6" stroke="#222" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
         </div>
         <div id="lang-switcher-list">
            <a href="{{ route('set-locale', 'tr') }}" class="{{ $currentLocale === 'tr' ? 'active' : '' }}">Türkçe</a>
            <a href="{{ route('set-locale', 'en') }}" class="{{ $currentLocale === 'en' ? 'active' : '' }}">English</a>
            <a href="{{ route('set-locale', 'ru') }}" class="{{ $currentLocale === 'ru' ? 'active' : '' }}">Русский</a>
            <a href="{{ route('set-locale', 'de') }}" class="{{ $currentLocale === 'de' ? 'active' : '' }}">Deutsch</a>
         </div>
      </div>
      <script>
         document.addEventListener('DOMContentLoaded', function () {
            var switcher = document.getElementById('lang-switcher');
            var trigger = document.getElementById('lang-switcher-trigger');

            trigger.addEventListener('click', function (e) {
               e.stopPropagation();
               switcher.classList.toggle('open');
            });

            document.addEventListener('click', function () {
               switcher.classList.remove('open');
            });
         });
      </script>

   </body>
</html>
