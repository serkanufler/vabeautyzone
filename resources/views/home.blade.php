<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
   <head>
      <meta charset="utf-8">
      <title>{{ $site->trans('footer_text') ?: 'VA Beauty Zone' }}</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="description" content="VA Beauty Zone">
      <!--Favicon-->
      <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('images/favicon/apple-icon-57x57.png') }}">
      <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('images/favicon/apple-icon-60x60.png') }}">
      <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/favicon/apple-icon-72x72.png') }}">
      <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/favicon/apple-icon-76x76.png') }}">
      <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/favicon/apple-icon-114x114.png') }}">
      <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/favicon/apple-icon-120x120.png') }}">
      <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('images/favicon/apple-icon-144x144.png') }}">
      <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/favicon/apple-icon-152x152.png') }}">
      <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-icon-180x180.png') }}">
      <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon/android-icon-192x192.png') }}">
      <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
      <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon/favicon-96x96.png') }}">
      <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}">
      <meta name="msapplication-TileColor" content="#ffffff">
      <meta name="msapplication-TileImage" content="{{ asset('images/favicon/ms-icon-144x144.png') }}">
      <meta name="theme-color" content="#ffffff">
      <!-- CSS -->
      <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}"/>
      <link rel="stylesheet" href="{{ asset('assets/css/lity.css') }}" />
      <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"/>
      <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}"/>
      <link rel="stylesheet" href="{{ asset('assets/css/font-awesome/css/font-awesome.css') }}"/>
      <link rel="stylesheet" href="{{ asset('assets/css/datepicker.css') }}"/>
      <link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}"/>
      <style>
         /* Hero slider görsellerinde kafanın/yüzün üstten kesilmemesi için:
            kırpma ortadan değil, üstten hizalanarak yapılıyor (fazlalık alttan kırpılır) */
         .header .slide-inner {
            background-position: center top !important;
         }
         .aboutus {
            overflow: hidden;
         }
         .service {
            background: #000000 !important;
            position: relative;
            overflow: hidden;
         }
         .filter ul li a {
            width: auto !important;
            min-width: 137px;
            height: auto !important;
            min-height: 50px;
            padding: 10px 18px !important;
            white-space: normal;
            text-align: center;
            line-height: 1.3;
         }
         .testimonial-right-inner {
            height: auto !important;
            min-height: 460px;
            display: flex;
            align-items: center;
         }
         .testimonial-description h3 {
            font-size: 17px !important;
            line-height: 28px !important;
            margin: 15px 0px !important;
         }
         .service::after {
            content: "";
            position: absolute;
            width: 480px;
            height: 480px;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 0;
         }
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
      <!--fonts css-->
      <link href="https://fonts.googleapis.com/css?family=Yeseva+One" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet"/>
   </head>
   <body>
      <div class="loader">
         <div class="loader-inner">
            @if($site && $site->logo)
               <img src="{{ asset('storage/'.$site->logo) }}" alt="LOGO" class="logo-img"/>
            @else
               <img src="{{ asset('images/logo.png') }}" alt="LOGO" class="logo-img"/>
            @endif
            <img src="{{ asset('images/loader.svg') }}" alt="Loader GIF" class="loader-img"/>
         </div>
      </div>
      <!--BackgroundLines Start-->
      <div class="page-wrapper">
         <div class="page-line">
            <div class="container">
               <div class="page-line__inner row">
                  <div class="page-col col-lg-6"></div>
                  <div class="page-col col-lg-6"></div>
               </div>
            </div>
         </div>
      </div>
      <!--BackgroundLines End-->
      <!-- Navigation Start -->
      <nav class="navbar navbar-expand-md navbar-light  sticky-top" id="nav-main">
         <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">
               @if($site && $site->logo)
                  <img src="{{ asset('storage/'.$site->logo) }}" alt="LOGO" class="img-fluid"/>
               @else
                  <img src="{{ asset('images/logo.png') }}" alt="LOGO" class="img-fluid"/>
               @endif
            </a>
            <button class="navbar-toggler" data-target="#navigation" data-control="navigation" data-toggle="collapse">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navigation">
               <ul class="nav navbar-nav pull-lg-right ml-auto">
                  @forelse($menuLinks as $link)
                     <li class="nav-item">
                        <a href="{{ $link->url }}" class="nav-link page-scroll">{{ $link->trans('label') }}</a>
                     </li>
                  @empty
                     <li class="nav-item"><a href="#about" class="nav-link page-scroll">Hakkımızda</a></li>
                     <li class="nav-item"><a href="#service" class="nav-link page-scroll">Hizmetlerimiz</a></li>
                     <li class="nav-item"><a href="#expert" class="nav-link page-scroll">Markalarımız</a></li>
                     <li class="nav-item"><a href="#portfolio" class="nav-link page-scroll">Galeri</a></li>
                     <li class="nav-item"><a href="#testimonial" class="nav-link page-scroll">Yorumlar</a></li>
                     <li class="nav-item"><a href="{{ route('blog.index') }}" class="nav-link page-scroll">Blog</a></li>
                     <li class="nav-item"><a href="#contact" class="nav-link page-scroll">Randevu Al</a></li>
                  @endforelse
               </ul>
            </div>
         </div>
      </nav>
      <!--Navigation End -->
      <!-- Hero Section Start  -->
      <div class="hero-section">
         <div class="header hero-slider">
            <div class="swiper-container">
               <div class="swiper-wrapper">
                  @forelse($heroSlides as $slide)
                     <div class="swiper-slide">
                        <div class="slide-inner bg-image" style="background:url('{{ asset('storage/'.$slide->image) }}');">
                           <div class="container">
                              <div class="carousel-detail d-flex align-items-center " data-swiper-parallax="-900">
                                 <div class="carousel-detail-animate">
                                    <span class="down-up">{{ $slide->trans('title') }}</span>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  @empty
                     <div class="swiper-slide">
                        <div class="slide-inner bg-image" style="background:url('{{ asset('images/hero/hero1.jpg') }}');">
                           <div class="container">
                              <div class="carousel-detail d-flex align-items-center " data-swiper-parallax="-900">
                                 <div class="carousel-detail-animate">
                                    <span class="down-up">We brings out the beauty in you.</span>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  @endforelse
               </div>
            </div>
         </div>
         <!--Hero Bottom Start-->
         <div class="hero-bottom">
            <div class="container">
               <div class="hero-inner row">
                  <div class="hero-scroll d-flex align-items-center justify-content-center col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <span>Aşağı Kaydırın</span>
                     <a href="#about" class="page-scroll d-flex justify-content-center align-items-center scroll">
                     <img src="{{ asset('images/hero/arrow-down.png') }}" alt="Down Arrow"/>
                     </a>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 swiper-bg">
                     <div class="swiper-pagination swiper-pagination-fraction"><span class="swiper-pagination-current">1</span> / <span class="swiper-pagination-total">{{ $heroSlides->count() ?: 1 }}</span></div>
                  </div>
                  <div class="hero-bottom-nav d-flex justify-content-between align-items-center col-lg-6 col-md-6 col-sm-12 col-xs-12">
                     <div class="slider-arrow d-flex w-20 justify-content-between">
                        <div class="swiper-button-prev ">
                           <img src="{{ asset('images/hero/arrow-left.png') }}" alt="Left Arrow"/>
                        </div>
                        <div class="swiper-button-next ">
                           <img src="{{ asset('images/hero/arrow-right.png') }}" alt="Right Arrow"/>
                        </div>
                     </div>
                     <ul class="hero-social social-icon icon-sm m-0 xs-text-center text-right d-flex">
                        <li><a href="{{ $site->facebook_url ?? '#' }}" target="_blank"><img src="{{ asset('images/facebook.png') }}" alt="Facebook Logo"/></a></li>
                        
                        <li><a href="{{ $site->instagram_url ?? '#' }}" target="_blank"><img src="{{ asset('images/instagram.png') }}" alt="Instagram Logo"/></a></li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
         <!--Hero Bottom End-->
      </div>
      <!-- Hero Section End  -->
      <!--About Us Area Start -->
      <div class="aboutus" id="about">
         <div class="about-main-container">
            <div class="container">
               <div class="about-inner row">
                  <div class="about-left col-md-6" >
                     <div class="ab-left-img" >
                        <img src="{{ $about && $about->image ? asset('storage/'.$about->image) : asset('images/about/about-image.jpg') }}" alt="About Image"/>
                     </div>
                  </div>
                  <div class="about-right col-md-6" >
                     <div>
                        <div class="about-right-inner" >
                           <div class="section-title">
                              <h2 class="title" >{{ $about->trans('title') ?: 'Hakkımızda' }}</h2>
                           </div>
                           <div class="about-description">
                              <p>{{ $about->trans('description') }}</p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- About Us Area End -->
      <!--Services Area Start-->
      <div class="service" id="service">
         <div class="page-wrapper">
            <div class="page-line page-line-dark">
               <div class="container">
                  <div class="page-line__inner page-inner-dark row">
                     <div class="page-col page-col-dark col-lg-6"></div>
                     <div class="page-col page-col-dark col-lg-6"></div>
                  </div>
               </div>
            </div>
         </div>
         <div class="section-title">
            <h2 class="title text-center text-white">Hizmetlerimiz</h2>
         </div>
         <div class="slider">
            @foreach($services as $index => $service)
               <div class="slider-div d-flex justify-content-between align-items-center">
                  <div class="slider-div-details">
                     <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                     <h6>{{ $service->trans('title') }}</h6>
                     <div class="service-description">
                        <p>{{ $service->trans('description') }}</p>
                     </div>
                  </div>
                  <div class="img-box d-flex justify-content-end align-items-center">
                     @if($service->image)
                        <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->trans('title') }}" />
                     @endif
                  </div>
               </div>
            @endforeach
         </div>
         <div class="container">
            <div class="slick-arrows">
               <button class='slick-arrow-left '><img src='{{ asset("images/hero/arrow-left.png") }}' alt="Arrow Left"/></button>
               <button class='slick-arrow-right'><img src='{{ asset("images/hero/arrow-right.png") }}' alt="Arrow Right"/></button>
            </div>
         </div>
      </div>
      <!-- Services Area End -->
      <!--Price Area Start-->
      <div class="price">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-12">
                  <div class="price-box">
                     <div class="row">
                        @foreach($priceCategories as $category)
                           <div class="col-lg-3 col-md-6">
                              <div class="section-title white-color text-center extra-padding">
                                 @if($category->icon)
                                    <div class="price-style-icon">
                                       <img src="{{ asset('storage/'.$category->icon) }}" alt="{{ $category->trans('name') }}"/>
                                    </div>
                                 @endif
                                 <span class="item-category">{{ $category->trans('name') }}</span>
                              </div>
                              <div class="price-list left-list">
                                 <ul class="leaders">
                                    @foreach($category->items as $item)
                                       <li><span>{{ $item->trans('name') }}</span> <span>₺{{ number_format($item->price, 0) }}</span></li>
                                    @endforeach
                                 </ul>
                              </div>
                           </div>
                        @endforeach
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!--Price Area End-->
      <!--Markalarımız Area Start-->
      <div class="our-barbers barbers-page" id="expert">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-12 col-md-12">
                  <div class="section-title">
                     <h2 class="title text-center">Kullandığımız Markalar</h2>
                  </div>
               </div>
            </div>
            <div class="row justify-content-center align-items-center brand-wrapper">
               @foreach($brands as $brand)
                  <div class="col-lg-3 col-md-4 col-6 text-center brand-item">
                     @if($brand->website_url)
                        <a href="{{ $brand->website_url }}" target="_blank" rel="noopener">
                     @endif
                        <img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" class="brand-logo"/>
                     @if($brand->website_url)
                        </a>
                     @endif
                  </div>
               @endforeach
            </div>
         </div>
      </div>
      <!--Markalarımız Area End-->
      <style>
         .brand-wrapper {
            padding: 20px 0 40px;
         }
         .brand-item {
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
         }
         .brand-logo {
            max-height: 70px;
            max-width: 100%;
            width: auto;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: filter 0.3s ease, opacity 0.3s ease;
         }
         .brand-logo:hover {
            filter: grayscale(0%);
            opacity: 1;
         }
      </style>
      <!--Video Area Start-->
      @php
         $videoLinkUrl = null;
         if ($video && $video->video_url) {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->video_url, $ytMatch);
            $videoLinkUrl = isset($ytMatch[1])
               ? 'https://www.youtube.com/embed/' . $ytMatch[1] . '?autoplay=1'
               : $video->video_url;
         }
      @endphp
      <div class="video">
         <div class="overlay"></div>
         <div class="container">
            <div class="row justify-content-center align-items-center">
               <div class="col-md-5 col-lg-5 ">
                  <div class="video-left-detail">
                     <h1 class="title text-white">{{ $video->trans('title') ?: 'Güzelliğin sırrı burada başlıyor.' }}</h1>
                     <p class="vdo-text">{{ $video->trans('description') }}</p>
                  </div>
               </div>
               <div class="col-md-2 col-lg-2 text-center icon-effect icon-effect-1a">
                  <a class="video-icon icon d-flex justify-content-center align-items-center" href="{{ $videoLinkUrl ?? '#' }}" data-lity="">
                     <div class="d-flex align-items-center justify-content-center " >
                        <i class="fa fa-play"></i>
                     </div>
                  </a>
               </div>
               <div class="col-md-5 col-lg-5">
                  <div class="video-img">
                     <img src="{{ $video && $video->background_image ? asset('storage/'.$video->background_image) : asset('images/video/vdo.jpg') }}" alt="Video Background"/>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!--Video Area End-->
      <!--Portfolio Area Start-->
      <div id="portfolio" class="portfolio-main-container">
         <div class="container">
            <div class="row">
               <div class="col-lg-12 col-md-12 text-center">
                  <div class="section-title">
                     <h2 class="title text-center">Galeri</h2>
                  </div>
               </div>
               <div class="col-lg-12 filter">
                  <ul>
                     <li><a href="#" data-filter="*" class="active">Tümü</a></li>
                     @foreach($portfolioCategories as $cat)
                        <li><a href="#" data-filter=".{{ $cat['slug'] }}">{{ $cat['name'] }}</a></li>
                     @endforeach
                  </ul>
               </div>
               <div class="portfoliodiv">
                  @foreach($portfolios as $item)
                     <div class="col-25 {{ implode(' ', $item->categories ?? []) }} portfolio-card">
                        <a class="#" href="{{ asset('storage/'.$item->image) }}" data-lity>
                           <div class="portfolio-img">
                              <img src="{{ asset('storage/'.$item->image) }}" alt="Portfolio" title="Portfolio"/>
                              <div class="portfolio-overlay">
                                 <div class="portfolio-zoom">
                                    <img src="{{ asset('images/portfolio/zoom.png') }}" alt="Zoom"/>
                                 </div>
                              </div>
                           </div>
                        </a>
                     </div>
                  @endforeach
               </div>
            </div>
         </div>
      </div>
      <!--Testimonial  Area Start -->
      <div class="testimonial-main-container" id="testimonial">
         <div class="container">
            <div class="col-lg-12 col-md-12 text-center">
               <div class="section-title">
                  <h2 class="title text-center">Yorumlar</h2>
               </div>
            </div>
            <div class="testimonial-slider row">
               @foreach($testimonials as $testimonial)
                  <div class="testimonial-inner">
                     <div class="row">
                        <div class="testimonial-left col-md-6" >
                           <div class="test-left-img " >
                              @if($testimonial->photo)
                                 <img src="{{ asset('storage/'.$testimonial->photo) }}" alt="{{ $testimonial->name }}"/>
                              @endif
                           </div>
                        </div>
                        <div class="testimonial-right col-md-6" >
                           <div class="has-animation ">
                              <div class="testimonial-right-inner" >
                                 <div class="testimonial-description">
                                    <img src="{{ asset('images/testimonial/quote.png') }}" alt="Quote Image"/>
                                    <h3>{{ $testimonial->trans('quote') }}</h3>
                                    <h5>{{ $testimonial->name }}</h5>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               @endforeach
            </div>
         </div>
      </div>
      <!-- Testimonial Area End -->
      <!--Blog Area  Start -->
      <div class="blog-main-container" id="blog">
         <div class="container">
            <div class="col-lg-12 col-md-12">
               <div class="section-title">
                  <h2 class="title text-center">Blog</h2>
               </div>
            </div>
            <div class="blog-inner-main row">
               @foreach($blogPosts as $post)
                  <a class="blog-grid col-lg-6 col-md-6 col-sm-6 col-xs-12 d-flex justify-content-between flex-column" href="{{ route('blog.show', $post->slug) }}">
                     <div class="blog-img">
                        @if($post->image)
                           <img src="{{ asset('storage/'.$post->image) }}" alt="Blog Image" class="img-fluid"/>
                        @endif
                        <span class="blog-tag ">{{ $post->trans('tag') }}</span>
                     </div>
                     <div class="blog-inner d-flex justify-content-center flex-column">
                        <div class="blog-t-big">{{ $post->trans('title') }}</div>
                        <div class="blog-text d-flex justify-content-between align-items-center">
                           <div class="blog-text-left blog-text-l l-blue">{{ $post->published_at?->format('d M, Y') }}</div>
                           <div class="blog-text-right t-small">Yazar: {{ $post->author }}</div>
                        </div>
                     </div>
                  </a>
               @endforeach
            </div>
         </div>
      </div>
      <!-- Blog Area End -->
      <!-- Contact Area Start -->
      <div class="contact " id="contact">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-6 col-md-6 contact-right d-flex justify-content-between flex-column ">
                  <div class="contact-information  d-flex  flex-column">
                     <div class="section-title">
                        <h2 class="title text-white">Randevu Alın</h2>
                     </div>
                     <div class="contact-us-single-item d-flex">
                        <div class="contact-icon">
                           <img src="{{ asset('images/cal.png') }}" alt="Calennder"/>
                        </div>
                        <ul class="working-hour ">
                           <li class="d-flex justify-content-between">
                              <div class="work-day">Pazartesi - Cuma</div>
                              <div class="work-time">{{ $site->working_hours_weekday ?? '' }}</div>
                           </li>
                           <li class="d-flex justify-content-between">
                              <div class="work-day">Cumartesi - Pazar</div>
                              <div class="work-time">{{ $site->working_hours_weekend ?? '' }}</div>
                           </li>
                        </ul>
                     </div>
                     <div class="contact-us-single-item d-flex">
                        <div class="contact-icon">
                           <img src="{{ asset('images/map.png') }}" alt="Map"/>
                        </div>
                        <div class="work-info">{{ $site->address ?? '' }}</div>
                     </div>
                     <div class="contact-us-single-item d-flex">
                        <div class="contact-icon">
                           <img src="{{ asset('images/tel.png') }}"  alt="Telephone"/>
                        </div>
                        <div class="work-info">{{ $site->phone ?? '' }}</div>
                     </div>
                  </div>
                  <div class="contactmap">
                     <div class="mapcont" id="map">
                        {!! $site->map_embed ?? '' !!}
                     </div>
                     <div class="clearfix"></div>
                  </div>
               </div>
               <div class="col-lg-6 col-md-6 contact-left px-0">
                  <div class="form-wrapper">
                     <form action="#" method="post" class="contact-form">
                        <div>
                           <label for="name" class="floatLabel">AD SOYAD</label>
                           <input id="name" name="name" type="text" class="my-input" placeholder="Adınız Soyadınız"/>
                        </div>
                        <div>
                           <label for="phone" class="floatLabel">TELEFON</label>
                           <input id="phone" name="phone" type="text" class="my-input" placeholder="Telefon numaranızı yazın"/>
                        </div>
                        <div>
                           <label for="email" class="floatLabel">Email</label>
                           <input id="email" name="email" type="text" class="my-input" placeholder="E-posta"/>
                        </div>
                        <div>
                           <label for="sources" class="floatLabel">HİZMET</label>
                           <select id="sources" name="service">
                              <option value="hide">Hizmet Seçin</option>
                              @foreach($services as $service)
                                 <option value="{{ $service->trans('title') }}">{{ $service->trans('title') }}</option>
                              @endforeach
                           </select>
                        </div>
                        <div>
                           <label for="date" class="floatLabel">TARİH</label>
                           <div id="datepicker" class="input-group date" data-date-format="mm-dd-yyyy">
                              <input class="form-control" type="text"  id="date" name="date"/>
                              <span class="input-group-addon"><img src="{{ asset('images/date.png') }}" alt="Date"/></span>
                           </div>
                        </div>
                        <div>
                           <label for="message" class="floatLabel">MESAJ</label>
                           <textarea id="message" name="message"  class="my-input" placeholder="Mesajınızı yazın"></textarea>
                        </div>
                        <input type="submit" value="Randevu Al" id="submit" class="boxed-btn submit-btn"/>
                        <div class="error-msg"></div>
                     </form>
                  </div>
               </div>
            </div>
            <!-- Footer Start -->
            <div class="foot-info d-flex justify-content-between align-items-center">
               <div class="foot-logo">
                  <a href="{{ route('home') }}">
                     @if($site && $site->logo)
                        <img src="{{ asset('storage/'.$site->logo) }}" alt="Logo"/>
                     @else
                        <img src="{{ asset('images/logo.png') }}" alt="Logo"/>
                     @endif
                  </a>
               </div>
               <div class="foot-text">{{ $site->trans('footer_text') ?: '© Copyright '.date('Y').' VA Beauty Zone' }}</div>
               <div class="f_d">
                  <ul class=" footer-social social-icon icon-sm m-0 xs-text-center text-right d-flex">
                     <li><a href="{{ $site->facebook_url ?? '#' }}" target="_blank"><img src="{{ asset('images/facebook.png') }}" alt="Facebook Logo"/></a></li>
                     
                     <li><a href="{{ $site->instagram_url ?? '#' }}" target="_blank"><img src="{{ asset('images/instagram.png') }}" alt="Instagram Logo"/></a></li>
                  </ul>
               </div>
            </div>
            <!-- Footer End -->
         </div>
      </div>
      <!-- Contact Area End -->
      <!-- Javascript -->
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

      @if($site && $site->whatsapp_number)
         <!-- WhatsApp Sohbet Widget'ı -->
         <div id="wa-widget">
            <button id="wa-bubble" aria-label="WhatsApp ile yazın">
               <svg viewBox="0 0 32 32" width="30" height="30" fill="#fff">
                  <path d="M16.001 3C9.373 3 4 8.373 4 15c0 2.34.65 4.53 1.78 6.4L4 29l7.79-1.75A11.94 11.94 0 0 0 16 27c6.627 0 12-5.373 12-12S22.628 3 16.001 3zm0 21.6c-1.98 0-3.83-.55-5.41-1.5l-.39-.23-4.62 1.04 1.05-4.5-.25-.4A9.58 9.58 0 0 1 6.4 15c0-5.3 4.3-9.6 9.6-9.6s9.6 4.3 9.6 9.6-4.3 9.6-9.6 9.6zm5.27-7.19c-.29-.15-1.7-.84-1.96-.93-.26-.1-.45-.15-.64.15-.19.29-.74.93-.9 1.12-.17.19-.33.22-.62.07-.29-.15-1.22-.45-2.32-1.43-.86-.76-1.44-1.71-1.61-2-.17-.29-.02-.45.13-.6.13-.13.29-.33.44-.5.15-.17.19-.29.29-.48.1-.19.05-.36-.02-.5-.07-.15-.64-1.54-.88-2.11-.23-.55-.47-.48-.64-.49-.17-.01-.36-.01-.55-.01s-.5.07-.76.36c-.26.29-1 .98-1 2.39s1.02 2.77 1.17 2.96c.15.19 2 3.05 4.84 4.28.68.29 1.21.46 1.62.59.68.22 1.3.19 1.79.11.55-.08 1.7-.69 1.94-1.36.24-.67.24-1.24.17-1.36-.07-.12-.26-.19-.55-.34z"/>
               </svg>
            </button>

            <div id="wa-panel">
               <div id="wa-panel-header">
                  <div id="wa-panel-avatar">
                     @if($site->logo)
                        <img src="{{ asset('storage/'.$site->logo) }}" alt="Logo"/>
                     @else
                        <svg viewBox="0 0 32 32" width="20" height="20" fill="#25D366"><path d="M16.001 3C9.373 3 4 8.373 4 15c0 2.34.65 4.53 1.78 6.4L4 29l7.79-1.75A11.94 11.94 0 0 0 16 27c6.627 0 12-5.373 12-12S22.628 3 16.001 3z"/></svg>
                     @endif
                  </div>
                  <div>
                     <div id="wa-panel-title">{{ $site->trans('footer_text') ? Str::before($site->trans('footer_text'), '©') : 'VA Beauty Zone' }}</div>
                     <div id="wa-panel-status">Genelde birkaç dakika içinde yanıtlar</div>
                  </div>
                  <button id="wa-panel-close" aria-label="Kapat">&times;</button>
               </div>
               <div id="wa-panel-body">
                  <div class="wa-msg wa-msg-in">Merhaba 👋<br>Size nasıl yardımcı olabiliriz? Mesajınızı yazın, WhatsApp üzerinden size dönüş yapalım.</div>
               </div>
               <div id="wa-panel-footer">
                  <input type="text" id="wa-input" placeholder="Mesajınızı yazın..."/>
                  <button id="wa-send" aria-label="Gönder">
                     <svg viewBox="0 0 24 24" width="20" height="20" fill="#fff"><path d="M2 21l21-9L2 3v7l15 2-15 2z"/></svg>
                  </button>
               </div>
            </div>
         </div>

         <style>
            #wa-widget { position: fixed; bottom: 24px; right: 24px; z-index: 9999; font-family: inherit; }

            #wa-bubble {
               background-color: #25D366; width: 58px; height: 58px; border-radius: 50%;
               display: flex; align-items: center; justify-content: center; border: none;
               box-shadow: 0 4px 12px rgba(0,0,0,0.25); cursor: pointer; transition: transform 0.2s ease;
            }
            #wa-bubble:hover { transform: scale(1.08); }

            #wa-panel {
               display: none; position: absolute; bottom: 74px; right: 0;
               width: 320px; max-width: 88vw; background: #fff; border-radius: 12px;
               box-shadow: 0 8px 30px rgba(0,0,0,0.25); overflow: hidden;
            }
            #wa-panel.open { display: block; }

            #wa-panel-header {
               background: #25D366; color: #fff; padding: 14px 16px;
               display: flex; align-items: center; gap: 10px; position: relative;
            }
            #wa-panel-avatar {
               width: 36px; height: 36px; border-radius: 50%; background: #fff;
               display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;
            }
            #wa-panel-avatar img { width: 100%; height: 100%; object-fit: cover; }
            #wa-panel-title { font-weight: 600; font-size: 14px; line-height: 1.3; }
            #wa-panel-status { font-size: 11px; opacity: 0.85; }
            #wa-panel-close {
               position: absolute; top: 8px; right: 10px; background: none; border: none;
               color: #fff; font-size: 20px; cursor: pointer; line-height: 1;
            }

            #wa-panel-body {
               background: #e5ded8; padding: 16px; min-height: 140px; max-height: 260px; overflow-y: auto;
            }
            .wa-msg {
               background: #fff; padding: 10px 12px; border-radius: 8px; font-size: 13px;
               line-height: 1.5; max-width: 85%; box-shadow: 0 1px 1px rgba(0,0,0,0.1);
            }
            .wa-msg-in { border-top-left-radius: 0; margin-bottom: 8px; }
            .wa-msg-out { border-top-right-radius: 0; background: #dcf8c6; margin-left: auto; margin-bottom: 8px; }

            #wa-panel-footer {
               display: flex; align-items: center; gap: 8px; padding: 10px; background: #fff; border-top: 1px solid #eee;
            }
            #wa-input {
               flex: 1; border: 1px solid #ddd; border-radius: 20px; padding: 8px 14px;
               font-size: 13px; outline: none;
            }
            #wa-send {
               background: #25D366; border: none; width: 36px; height: 36px; border-radius: 50%;
               display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0;
            }
         </style>
      @endif

      <script>
         document.addEventListener('DOMContentLoaded', function () {
            var whatsappNumber = "{{ $site->whatsapp_number ?? '' }}";

            // --- WhatsApp sohbet widget'ı ---
            var bubble = document.getElementById('wa-bubble');
            var panel = document.getElementById('wa-panel');
            var closeBtn = document.getElementById('wa-panel-close');
            var body = document.getElementById('wa-panel-body');
            var input = document.getElementById('wa-input');
            var sendBtn = document.getElementById('wa-send');

            function sendWaMessage() {
               var text = input.value.trim();
               if (!text || !whatsappNumber) return;

               var bubbleEl = document.createElement('div');
               bubbleEl.className = 'wa-msg wa-msg-out';
               bubbleEl.textContent = text;
               body.appendChild(bubbleEl);
               body.scrollTop = body.scrollHeight;

               window.open("https://wa.me/" + whatsappNumber + "?text=" + encodeURIComponent(text), "_blank");
               input.value = '';
            }

            if (bubble && panel) {
               bubble.addEventListener('click', function () {
                  panel.classList.toggle('open');
                  if (panel.classList.contains('open')) input.focus();
               });
               closeBtn.addEventListener('click', function () {
                  panel.classList.remove('open');
               });
               sendBtn.addEventListener('click', sendWaMessage);
               input.addEventListener('keypress', function (e) {
                  if (e.key === 'Enter') sendWaMessage();
               });
            }

            // --- Rezervasyon formunu WhatsApp'a yönlendir ---
            var form = document.querySelector('.contact-form');

            if (form && whatsappNumber) {
               form.addEventListener('submit', function (e) {
                  e.preventDefault();

                  var name = document.getElementById('name')?.value || '';
                  var phone = document.getElementById('phone')?.value || '';
                  var email = document.getElementById('email')?.value || '';
                  var service = document.getElementById('sources')?.value || '';
                  var date = document.getElementById('date')?.value || '';
                  var message = document.getElementById('message')?.value || '';

                  var text = "Merhaba, randevu almak istiyorum.%0A"
                     + "Ad Soyad: " + name + "%0A"
                     + "Telefon: " + phone + "%0A"
                     + "E-posta: " + email + "%0A"
                     + (service && service !== 'hide' ? "Hizmet: " + service + "%0A" : "")
                     + (date ? "Tarih: " + date + "%0A" : "")
                     + (message ? "Mesaj: " + message : "");

                  window.open("https://wa.me/" + whatsappNumber + "?text=" + text, "_blank");
               });
            }
         });
      </script>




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
