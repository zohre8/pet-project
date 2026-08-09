<?php

namespace App\Providers;

use App\Models\About;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\ContactForm;
use App\Models\Landing;
use App\Models\Meta;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Setting;
use App\Models\SiteWord;
use App\Services\Cart\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\ShippingMethod;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */

    public function boot(Request $request)
    {
        $this->url = urldecode($request->fullUrl());

        Schema::defaultStringLength(191);

           view()->composer('*', function ($view) {

                $sett = Setting::first();

                $view->with(
                    'logo',
                    $sett && $sett->logo && is_file($sett->logo->path)
                        ? url($sett->logo->path)
                        : url('assets/front/img/logo.png')
                );

                $view->with(
                    'titleSeo',
                    $sett ? read_lang($sett, 'title') : 'هاپو لند'
                );

                $view->with(
                    'contact_info',
                    Contact::first()
                );
                $view->with('titel',$sett->title);


            });


        view()->composer('admin.layouts.app', function ($view) {
            $setting = Setting::first();
            $view
                ->with('contact_form', ContactForm::where('seen', 'no')->count())
                ->with('newsletter', NewsletterSubscriber::where('seen', 'no')->count())
                ->with('setting', $setting);
        });

        view()->composer('components.header', function ($view) {

            $sett = Setting::first();
            $seo = $this->getSeoData();

           $menuCategories = Category::whereNull('parent_id')
                    ->where('show_in_menu', 'yes')
                    ->where('status', 'active')
                    ->with([
                        'children' => function ($q) {
                            $q->where('status', 'active')
                            ->where('show_in_menu', 'yes')
                            ->with([
                                'children' => function ($q) {
                                    $q->where('status', 'active')
                                        ->where('show_in_menu', 'yes')
                                        ->with('children');
                                },
                                'photo'
                            ]);
                        },
                        'photo'
                    ])
                    ->orderBy('sort')
                    ->get();

            $menuBrands = Brand::active()
                                ->where('is_featured','yes')
                                ->orderBy('sort')
                                ->get()
                                ->groupBy('type');

            $menuBrandImage = $menuBrands->flatten()->first()?->photo?->thumbnail;
            $headerMessages = array_filter(
                preg_split('/\r\n|\r|\n/', $sett->header_messages ?? '')
            );
            $view
                ->with($seo)
                ->with('headerMessages', $headerMessages)
                ->with('logo', $sett->logo && is_file($sett->logo->path) ? url($sett->logo->path) : url('assets/front/img/logo.png'))
                ->with('contact_info', Contact::first())
                ->with('menuCategories',$menuCategories)
                ->with('menuBrandImage',$menuBrandImage)
                ->with('titel',$sett->title)
                ->with('menuBrands',$menuBrands);
        });
        view()->composer('components.footer', function ($view) {

            $seo = $this->getSeoData();
            $sett = Setting::first();
            $customer_services=Landing::active()->where('footer','customer_service')->orderBy('id')->get();
            $quick_links=Category::active()->where('show_in_footer','yes')->orderBy('id')->get();

            $contact=Contact::first();
            $whatsapp = null;

            if($contact && $contact->whatsapp){
                $number = ltrim($contact->whatsapp, '0');

                if(!str_starts_with($number, '98')){
                    $number = '98'.$number;
                }

                $whatsapp = 'https://wa.me/'.$number;
            }

            $view
                ->with($seo)
                ->with('logo', $sett->logo && is_file($sett->logo->path) ? url($sett->logo->path) : url('assets/front/img/logo.png'))
                ->with('titel',$sett->title)
                ->with('customer_services', $customer_services)
                ->with('quick_links', $quick_links)
                ->with('whatsapp', $whatsapp)
                ->with('about', About::where('type', 'footer')->first())
                ->with('contact_footer', Contact::first());
        });



        view()->composer('front.layouts.front', function ($view) {

            $seo = $this->getSeoData();
            $sett = Setting::first();

            $contact = Contact::first();

            $whatsapp = null;

            if ($contact && $contact->whatsapp) {
                $number = ltrim($contact->whatsapp, '0');

                if (!str_starts_with($number, '98')) {
                    $number = '98'.$number;
                }

                $whatsapp = 'https://wa.me/'.$number;
            }

              $productUrl = url()->current();

            $view
                ->with($seo)
                ->with('whatsapp', $whatsapp)
                ->with('productUrl', $productUrl)

                ->with('logo', $sett->logo && is_file($sett->logo->path) ? url($sett->logo->path) : url('assets/front/img/logo.png'))
                ->with('urlPage', $this->url)
                ->with('fav_icon', $sett->icon && is_file($sett->icon->path) ? url($sett->icon->path) : url('assets/front/img/favicon.png'))
                ->with('logo', $sett->logo && is_file($sett->logo->path) ? url($sett->logo->path) : url('assets/front/img/logo.png'))
                ->with('contact_info', Contact::first())
                ->with('titel',$sett->title)
                ->with('about_footer', About::where('type', 'footer')->first());
        });

        View::composer('admin.layouts.includes.sidebar', function ($view) {
            $view->with('sidebarShippingMethods', ShippingMethod::active()->orderBy('sort')->get());
        });

        View::composer('front.layouts.includes_front.partials.cart-drawer-items', function ($view) {
            $cartService = app(CartService::class);
            $items = $cartService->items();
            $total = $cartService->total();
            $view->with('items', $items,)
            ->with('total', $total);
        });

        View::composer(
            ['components.header', 'front.layouts.includes_front.cart'],
            function ($view) {
                $view->with('cartCount', app(CartService::class)->count());
            }
        );

        View::composer('admin.layouts.includes.sidebar', function ($view) {

            if (!Auth::check()) {
                return;
            }

            $query = Order::query();

            if (!Auth::user()->hasAnyRole(['developer', 'admin'])) {
                $query->where('user_id', Auth::id());
            }

            $view->with('sidebarReservedOrdersCount', (clone $query)->where('status', 'pending_payment')->count());
            $view->with('sidebarFailedOrdersCount', (clone $query)->whereIn('status', ['canceled', 'expired'])->count());
        });

    }


     private function getSeoData()
    {
        $sett = Setting::first();

        $lang = '/' . app()->getLocale();
        $meta_url = str_replace($lang, '', $this->url);

        $seo = Meta::where('link', $meta_url)->first();

        if (is_null($seo)) {
            $seo = Meta::where('link', $meta_url . '/')->first();

            if (is_null($seo)) {
                $seo = Meta::where('link', explode('?', $meta_url)[0])->first();

                if (is_null($seo)) {
                    $seo = Meta::where('link', explode('?', $meta_url)[0] . '/')->first();
                }
            }
        }


        $seo_set = false;
        $schemaSeo = null;

        $canonical = $this->url;

        $robots = "follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large";


        if ($seo && status_check($seo)) {

            $seo_set = true;

            $titleSeo = read_lang($seo, 'title_page');
            $descriptionSeo = read_lang($seo, 'description');

            $schemaSeo = $seo->schema;
            $canonical = $seo->canonical;
            $robots = $seo->robots;

        } else {

            $titleSeo = read_lang($sett, 'title');
            $descriptionSeo = read_lang($sett, 'description');

        }


        return [
            'seo_set' => $seo_set,
            'titleSeo' => $titleSeo,
            'descriptionSeo' => $descriptionSeo,
            'schemaSeo' => $schemaSeo,
            'canonical' => $canonical,
            'robots' => $robots,
            'titleSeo2' => read_lang($sett, 'title'),
            'descriptionSeo2' => read_lang($sett, 'description'),
        ];
    }


}
