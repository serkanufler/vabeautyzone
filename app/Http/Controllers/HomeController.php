<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\HeroSlide;
use App\Models\MenuLink;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\PriceCategory;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\VideoSection;

class HomeController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::where('is_active', true)->orderBy('sort_order')->get();

        // Galeride fiilen kullanılan kategori slug'larını bulup, o kategorilerin
        // o an aktif olan dildeki isimlerini filtre butonları için hazırlıyoruz.
        $usedSlugs = $portfolios->flatMap(fn ($item) => $item->categories ?? [])->unique()->values();

        $portfolioCategories = PortfolioCategory::whereIn('slug', $usedSlugs)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (PortfolioCategory $cat) => [
                'slug' => $cat->slug,
                'name' => $cat->trans('name'),
            ])
            ->filter(fn ($cat) => $cat['name'] !== '')
            ->values();

        return view('home', [
            'menuLinks' => MenuLink::where('is_active', true)->where('location', 'nav')->orderBy('sort_order')->get(),
            'heroSlides' => HeroSlide::where('is_active', true)->orderBy('sort_order')->get(),
            'about' => AboutUs::first(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'priceCategories' => PriceCategory::with(['items' => function ($q) {
                $q->orderBy('sort_order');
            }])->orderBy('sort_order')->get(),
            'brands' => Brand::where('is_active', true)->orderBy('sort_order')->get(),
            'video' => VideoSection::first(),
            'portfolios' => $portfolios,
            'portfolioCategories' => $portfolioCategories,
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
            'blogPosts' => BlogPost::where('is_active', true)->orderBy('published_at', 'desc')->take(2)->get(),
            'site' => SiteSetting::first(),
        ]);
    }
}
