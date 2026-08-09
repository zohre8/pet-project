<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\ContactForm;
use App\Models\Faq;
use App\Models\Landing;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\ProductQuestion;
use App\Models\ProductVariant;
use App\Models\ServiceProduct;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class HomeController extends Controller
{

    public function index()
    {
        $sliders = Slider::active()->orderBy('sort')->get();
        $contact_home = Contact::first();
        $blogs = Blog::active()->orderByDesc('id')->latest()->take(3)->get();
        $brands = Brand::active()->where('is_featured','yes')->orderByDesc('id')->latest()->take(10)->get();
        $banner1 = Banner::active()->where('type','index_1')->orderByDesc('id')->get();
        $banner2 = Banner::active()->where('type','index_2')->orderByDesc('id')->get();
        $discounts = ProductVariant::active()->hasDiscount()
        ->with(['product.photo','attribute','attributeItem'])
        ->latest()
        ->take(6)
        ->get();
        $categories = Category::active()->whereNull('parent_id')->where('show_in_page', 'yes')->with('children')->orderBy('sort')->take(6)->get()->filter(function ($category) {
            return $category->hasProductsInTree();
        });
        $special_offers = ProductVariant::active()->where('vip_price', '>', 0)
        ->whereHas('product', function ($q) {
            $q->active()
            ->where('special_offers', 'active');
        })
        ->with(['product.photo','attribute','attributeItem'])
        ->latest()
        ->take(6)
        ->get();
        $about=About::where('type','footer')->first();

        return view('front.index', compact('sliders', 'contact_home', 'blogs','brands','banner1','banner2','discounts','categories','special_offers','about'), ['title' => 'هاپو لند']);
    }

    //blog

    public function blog(Request $request)
    {
        $category_blogs = BlogCategory::active()
                                        ->orderByDesc('id')
                                        ->get();

        $blogs = Blog::active()
                        ->when($request->category, function ($query) use ($request) {
                            $query->where('category_id', $request->category);
                        })
                        ->orderByDesc('id')
                        ->paginate(12);


        if ($request->ajax()) {
            return view('front.blog.partials.items', compact('blogs'))->render();
        }

        return view('front.blog.index', compact('blogs','category_blogs'), ['title' => 'هاپو لند']);
    }

     public function blog_show($slug)
    {
         $blogs= Blog::active()->orderByDesc('id')->latest()->take(4)->get();
         $category_blogs = BlogCategory::active()
                                        ->orderByDesc('id')
                                        ->get();

         $item = Blog::active()->where('slug',$slug)->firstOrFail();
         $item->increment('seen');
         $comments=BlogComment::active()->where('blog_id',$item->id)
         ->whereNull('parent_id')
         ->with(['user', 'replies.user'])
         ->latest()->get();
         $special_offer = ProductVariant::active()->where('vip_price', '>', 0)
        ->whereHas('product', function ($q) {
            $q->active()
            ->where('special_offers', 'active');
        })
        ->with(['product.photo','attribute','attributeItem'])
        ->latest()
        ->take(1)
        ->first();
        return view('front.blog.show', compact('blogs','category_blogs','item','special_offer','comments'), ['title' => 'هاپو لند']);
    }

    public function blog_search(Request $request)
    {
        $blogs = Blog::active()
        ->where('title', 'LIKE', '%' . $request->q . '%')
        ->limit(3)
        ->get();

        return response()->json($blogs);
    }

    public function send_comment(Request $request , $id)
    {

        Log::info('Start send_comment');

        $request->validate([
                'comment' => ['required', 'string'],
                'user_id' => ['required'],
                'email' => ['nullable', 'email'],
            ]);

            if(empty($request->parent_id))
            {
                $existing=BlogComment::where( 'user_id',Auth::id())->where('blog_id', $id)->whereNull('parent_id') ->first();
                if ($existing) {
                    return back()->with('error',  'شما قبلاً در مورد این مقاله نظر داده‌اید.');

                }
            }

        BlogComment::create([
            'user_id' => Auth::id(),
            'blog_id' => $id,
            'parent_id' => $request->parent_id,
            'comment' => $request->comment,
            'email' => $request->email,
        ]);

         return back()->with('success', 'نظر شما با موفقیت ثبت شد.');
    }



    //contact
    public function contact()
    {
        $contact= Contact::first();
        return view('front.contact', compact('contact'), ['title' => 'هاپو2 لند']);
    }

    public function countent_send(Request $request)
    {
        try {

            $request->validate([
                'comment' => ['required', 'string'],
                'fullname' => ['nullable'],
                'email' => ['required', 'email'],
            ], [
                'comment.required' => 'لطفاً پیام خود را وارد کنید.',
                'email.required' => 'لطفاً ایمیل خود را وارد کنید.',
                'email.email' => 'ایمیل وارد شده معتبر نیست.',
            ]);

            ContactForm::create([
                'name' => $request->fullname,
                'email' => $request->email,
                'message' => $request->comment,
            ]);

            return redirect()->back()->with('success_contact', 'پیام شما با موفقیت ثبت شد.');

        } catch (\Exception $e) {

            return redirect()->back()->with('error_contact', 'ثبت پیام با خطا مواجه شد، لطفاً دوباره تلاش کنید.');
        }

    }

    //about
    public function about()
    {
        $about= About::where('type','about')->first();
        $faqs=Faq::active()->latest()->get();
        $services=ServiceProduct::active()->where('type','none')->latest()->get();
        return view('front.about', compact('faqs','about','services'), ['title' => 'هاپو لند']);
    }

    //faq
    public function faq()
    {
        $faqs = Faq::active()->latest()->get();
        return view('front.faq', compact('faqs'), ['title' => 'هاپو لند']);
    }

    //product
    public function product_show($slug)
    {
        $product = Product::active()
            ->with([
                'photo',
                'gallery',
                'category.children',
                'variants',
                'attributes.attribute',
                'attributes.attributeItem',
                'textServices.service',
                'typeServices.service',
            ])
            ->where('slug', $slug)
            ->firstOrFail();
        $product->increment('seen');
        $categoryIds = $product->category->getRelatedCategoryIds();

        $similarProducts = Product::active()
            ->whereIn('category_id', $categoryIds)
            ->where('id','!=',$product->id)
            ->with([
                'photo',
                'gallery',
                'category.children',
                'brand',
                'firstVariant',
            ])
            ->latest()
            ->take(8)
            ->get();

        $comments=ProductComment::active()->where('product_id', $product->id)->latest()->get();
        $questions = ProductQuestion::active()
                    ->where('product_id', $product->id)
                    ->whereNull('parent_id')
                    ->with(['user', 'answer.user'])
                    ->latest()
                    ->get();

        $stars = $product->ratingStars();
        $compare = session('compare', []);
        $isFavorite = false;

        if (auth()->check()) {

            $isFavorite = Wishlist::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();

        }

        return view(
            'front.product.show',
            compact('product', 'similarProducts','comments','stars','questions','compare', 'isFavorite'),
            ['title' => 'هاپو لند']
        );
    }

    public function comment_product(Request $request,$id)
    {
        $request->validate([
            'comment' => 'required|string',
            'title' => 'required|string',
            'email' => 'required|email',
            'name' => 'required|string',
            'recommend' => 'nullable',
            'rate' => 'nullable',
        ]);

        $exists = ProductComment::where('product_id', $id)
        ->where('user_id', auth()->id())
        ->exists();

        if ($exists) {
            return back()->with('err_message', read_lang_word('already-reviewed'));
        }

        try {

            $comment = ProductComment::create([
                'product_id' => $id,
                'user_id'     => auth()->id(),
                'name'        => $request->name,
                'email'       => $request->email,
                'title'       => $request->title,
                'comment'     => $request->comment,
                'recommend'   => $request->recommend,
                'rating'      => $request->rate,
                'status'      => 'pending',
            ]);

            return back()->with('flash_message', read_lang_word('msg-success-form'));

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', read_lang_word('msg-err-form'));
        }
    }

    public function sort_comments(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $comments = ProductComment::active()
            ->where('product_id', $product->id);

        switch ($request->sort) {

            case 'old':
                $comments->oldest();
                break;

            case 'useful':
                $comments->where('recommend', 'yes')->latest();
                break;

            default:
                $comments->latest();
                break;
        }

        $comments = $comments->get();

        return view('front.product.partials.comments', compact('comments'))->render();
    }

      public function question_product(Request $request,$id)
    {
         $request->validate([
            'message' => 'required|string',
        ]);
        try {

            $question = ProductQuestion::create([
                'product_id'  => $id,
                'user_id'     => auth()->id(),
                'parent_id '  => null,
                'message'    => $request->message,
                'status'      => 'pending',
            ]);

            return back()->with('flash_message', 'پرسش شما با موفقیت ثبت شد');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', read_lang_word('msg-err-form'));
        }
    }

//مقایسه محصول

    public function index_compare()
    {
        $this->clearExpiredCompare();
        $title = read_lang_word('compare-products');
        $ids = session('compare', []);
        $products = Product::with([
            'photo',
            'category.children',
            'variants',
            'attributes.attribute',
            'attributes.attributeItem',
            'services.service',
            'services.serviceProductItem',
        ])
        ->whereIn('id', $ids)
        ->get();
        $allAttributes = collect();
        foreach ($products as $product) {

            foreach ($product->attributes as $attribute) {

                if ($attribute->attribute) {
                    $allAttributes->push($attribute->attribute);
                }

            }

        }
        $allAttributes = $allAttributes->unique('id')->values();
        $allServices = collect();
        foreach ($products as $product) {

            foreach ($product->services as $service) {

                if ($service->service) {
                    $allServices->push($service->service);
                }

            }

        }
        $allServices = $allServices->unique('id')->values();
        return view('front.product.compare',compact('products','title','allAttributes','allServices'));
    }

   public function add_compare(Request $request)
    {
        $productId = $request->product_id;

        $compare = session()->get('compare', []);

        if (! in_array($productId, $compare)) {

            if (count($compare) >= 4) {
                return response()->json([
                    'status' => false,
                    'message' => 'حداکثر ۴ محصول قابل مقایسه است.'
                ]);
            }

            $compare[] = $productId;

            session()->put('compare', $compare);
        }

        return response()->json([
            'status' => true,
            'message' => 'محصول به لیست مقایسه اضافه شد.',
            'count' => count(session('compare'))
        ]);
    }

    public function remove_compare($id)
    {
        $this->clearExpiredCompare();

        $compare = session('compare', []);

        $compare = array_values(array_filter($compare, function ($item) use ($id) {
            return $item != $id;
        }));

        session(['compare' => $compare]);

        return back();
    }

    public function search_compare(Request $request)
    {
        $q = trim($request->q);

        if (mb_strlen($q) < 3) {
            return response()->json([]);
        }

        $compare = session('compare', []);

        $products = Product::active()
            ->with(['photo', 'category'])
            ->whereNotIn('id', $compare)
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%");
            })
            ->take(20)
            ->get()
            ->map(function ($item) {

                return [
                    'id'       => $item->id,
                    'title'    => $item->title,
                    'category' => optional($item->category)->title,
                    'photo'    => $item->photo
                        ? url($item->photo->path)
                        : url('assets/front/cat_default.webp'),
                ];

            });

        return response()->json($products);
    }


    private function clearExpiredCompare()
    {
        if (
            session()->has('compare_expire') &&
            now()->timestamp > session('compare_expire')
        ) {
            session()->forget(['compare', 'compare_expire']);
        }
    }

    //shop & search
    public function shop(Request $request)
    {
        $category = $request->input('category');
        $brand = $request->input('brand');
        $q = trim($request->input('q'));

        $query = ProductVariant::with([
        'product.photo',
        'product.brand',
        'product.category',
        'attributeItem',
        'attribute'
        ])
        ->where('status','active');

        if($q){
            $query->whereHas('product', function($q2) use ($q){
                $q2->where('title','like',"%{$q}%")
                ->orWhereHas('brand',function($brand) use ($q){
                    $brand->where('title','like',"%{$q}%");
                })
                ->orWhereHas('category',function($cat) use($q){
                    $cat->where('title','like',"%{$q}%");
                });
            });
        }

        $selectedCategories = [];
        if($request->filled('category')){
            $category = Category::whereSlug($request->category)->first();
            if($category){
                $selectedCategories = [$category->getRootParent()->id];
                $ids = $category->getAllChildrenIds();

                $query->whereHas('product.categories', function ($q) use ($ids) {
                    $q->whereIn('categories.id', $ids);
                });
            }
        }

        $selectedBrands = [];
        if ($request->filled('brand')) {
            $brand = Brand::whereSlug($request->brand)->first();
            if ($brand) {
                $selectedBrands = [$brand->id];
                $query->whereHas('product', function ($q) use ($brand) {
                    $q->where('brand_id', $brand->id);
                });
            }
        }

        $variantIds = (clone $query)->pluck('id');
        $products = $query->paginate(16)->withQueryString();
        $brands = Brand::active()
            ->where('is_featured', 'yes')
            ->latest()
            ->get();

        $categories = Category::active()
            ->whereNull('parent_id')
            ->orderBy('sort')
            ->get();

        $variants = ProductVariant::whereIn('id', $variantIds)
        ->where('status','active')
        ->get();

        if($variants->count()){
            $minPrice = $variants->min(function ($item) {
                return $item->vip_price > 0
                    ? $item->vip_price
                    : $item->price;
            });

            $maxPrice = $variants->max(function ($item) {
                return $item->vip_price > 0
                    ? $item->vip_price
                    : $item->price;
            });
        }else{
            $minPrice = null;
            $maxPrice = null;
        }

        $shop_setting= Setting::first();
        $searchTitle = 'همه محصولات';

        if ($q) {
            $searchTitle = $q;
        }
        if (!empty($selectedCategories)) {
            $currentCategory = Category::whereSlug($request->category)->first();
            if ($currentCategory) {
                $searchTitle = $currentCategory->title;
            }
        }
        if (!empty($selectedBrands)) {
            $currentBrand = Brand::whereSlug($request->brand)->first();
            if ($currentBrand) {
                $searchTitle = $currentBrand->title;
            }
        }

       $favorites = auth()->check()
            ? Wishlist::where('user_id', auth()->id())
                ->pluck('product_variant_id')
                ->toArray()
            : [];

        $products = $query->paginate(16)->withQueryString();

        $products->getCollection()->transform(function ($variant) use ($favorites) {
            return $variant->setFavoritesCache($favorites);
        });

        return view('front.product.shop', compact(
            'products',
            'brands',
            'categories',
            'minPrice',
            'maxPrice',
            'shop_setting',
            'q',
            'selectedCategories',
            'selectedBrands',
            'searchTitle',
            'favorites'
        ), ['title' => 'هاپو لند']);

    }



    public function suggest(Request $request)
        {
            $q = $request->get('q');


            if(strlen($q) < 2){
                return response()->json([]);
            }


            $products = Product::where('title','like',"%$q%")
                ->limit(5)
                ->get(['id','title','slug']);


            $brands = Brand::where('title','like',"%$q%")
                ->limit(5)
                ->get(['id','title','slug']);


            $categories = Category::where('title','like',"%$q%")
                ->limit(5)
                ->get(['id','title','slug']);


            return response()->json([
                'products'=>$products,
                'brands'=>$brands,
                'categories'=>$categories
            ]);
    }

    public function filter(Request $request)
{
    $q = trim($request->q);
    $minPrice = $request->filled('min_price') ? (int) $request->min_price : null;
    $maxPrice = $request->filled('max_price') ? (int) $request->max_price : null;
    $brands = $request->brands ?? [];
    $categories = $request->categories ?? [];
    $discount = (int) $request->discount;
    $stock = (int) $request->stock;
    $sort = $request->sort;

    $baseQuery = ProductVariant::with([
        'product.photo',
        'product.brand',
       'product.categories',
        'attributeItem',
        'attribute'
    ])->where('status', 'active');

    if ($q) {
        $baseQuery->whereHas('product', function ($query) use ($q) {
            $query->where('title', 'like', "%{$q}%")
                ->orWhereHas('brand', function ($brand) use ($q) {
                    $brand->where('title', 'like', "%{$q}%");
                })
                ->orWhereHas('categories', function ($cat) use ($q) {
                     $cat->where('title', 'like', "%{$q}%");
                });
        });
    }

    if (!empty($brands)) {
        $baseQuery->whereHas('product', function ($q) use ($brands) {
            $q->whereIn('brand_id', $brands);
        });
    }

    // if (!empty($categories)) {
    //     $categoryIds = [];

    //     foreach ($categories as $categoryId) {
    //         $category = Category::find($categoryId);
    //         if ($category) {
    //             $categoryIds = array_merge($categoryIds, $category->getAllChildrenIds());
    //         }
    //     }

    //     if (!empty($categoryIds)) {
    //         $baseQuery->whereHas('product', function ($q) use ($categoryIds) {
    //             $q->whereIn('category_id', $categoryIds);
    //         });
    //     }
    // }

    if (!empty($categories)) {

    $categoryIds = [];

    foreach ($categories as $categoryId) {
        $category = Category::find($categoryId);

        if ($category) {
            $categoryIds = array_merge(
                $categoryIds,
                $category->getAllChildrenIds()
            );
        }
    }

    $categoryIds = array_unique($categoryIds);

    if (!empty($categoryIds)) {
        $baseQuery->whereHas('product.categories', function ($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds);
        });
    }
}

    if ($discount || $stock) {
        $baseQuery->where(function ($q) use ($discount, $stock) {
            if ($discount) {
                $q->where('vip_price', '>', 0)
                    ->whereHas('product', function ($p) {
                        $p->where('discount_status', 'active');
                    });
            }
            if ($stock) {
                $q->orWhere('stock', '>', 0);
            }
        });
    }

    $priceQuery = clone $baseQuery;
    $priceQueryForResults = clone $baseQuery;

    if ($minPrice !== null && $maxPrice !== null) {
        $priceQueryForResults->filterPrice($minPrice, $maxPrice);
    }

    switch ($sort) {
        case 'price_desc':
            $priceQueryForResults->orderByFinalPrice('desc');
            break;
        case 'price_asc':
            $priceQueryForResults->orderByFinalPrice('asc');
            break;
        case 'sales':
            $priceQueryForResults->orderBySales();
            break;
        case 'popular':
            $priceQueryForResults->orderByPopular();
            break;
        case 'discount':
            $priceQueryForResults->orderByDiscount();
            break;
    }

    $products = $priceQueryForResults->paginate(16)->appends($request->except('page'));
    $html = view('front.product.partials.products', compact('products'))->render();
    $pagination = $products->links('vendor.pagination.front')->render();

    $priceProducts = $priceQuery->get();

    if ($priceProducts->count()) {
        $minPriceResponse = $priceProducts->min(function ($item) {
            return $item->vip_price > 0 ? $item->vip_price : $item->price;
        });

        $maxPriceResponse = $priceProducts->max(function ($item) {
            return $item->vip_price > 0 ? $item->vip_price : $item->price;
        });
    } else {
        $minPriceResponse = null;
        $maxPriceResponse = null;
    }



    return response()->json([
        'html' => $html,
        'pagination' => $pagination,
        'count' => $products->total(),
        'minPrice' => $minPriceResponse,
        'maxPrice' => $maxPriceResponse,
    ]);
    }

    //wishlist

     public function wishlist(Request $request)
    {

        if (!auth()->check()) {
            return response()->json([
                'status' => 'unauthorized',
                'message' => 'ابتدا وارد حساب کاربری شوید'
            ], 401);
        }

        $query = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $request->product_id);


        if ($request->variant_id) {
            $wishlist = $query
                ->where('product_variant_id', $request->variant_id)
                ->first();

        } else {
            $wishlist = $query->first();
        }


        if ($wishlist) {

            if ($request->variant_id) {
                $wishlist->delete();

            } else {
                Wishlist::where('user_id', auth()->id())
                    ->where('product_id', $request->product_id)
                    ->delete();
            }


            return response()->json([
                'status'=>'removed',
                'message'=>'از علاقه‌مندی‌ها حذف شد'
            ]);

        }


        Wishlist::create([
            'user_id'=>auth()->id(),
            'product_id'=>$request->product_id,
            'product_variant_id'=>$request->variant_id
        ]);


        return response()->json([
            'status'=>'added',
            'message'=>'به علاقه‌مندی‌ها اضافه شد'
        ]);
    }


    //link

    public function link($link)
    {
        $link = trim($link);

        $landing = Landing::active()
            ->where(function ($query) use ($link) {
                $query->where('link', $link)
                    ->orWhere('link', '/'.$link);
            })
            ->where('footer', 'customer_service')
            ->firstOrFail();


        return view('front.landing', [
            'landing' => $landing,

            'title' => 'هاپو لند'
        ]);
    }
    //newsletter_subscribers

    public function newsletter(Request $request)
    {
        $request->validate([
            'email_news' => ['required', 'email'],
            [
                'email_news.required' => 'لطفاً ایمیل خود را وارد کنید.',
                'email_news.email' => 'لطفاً یک ایمیل معتبر وارد کنید.',
            ]
        ]);

        $exists = NewsletterSubscriber::where('email', $request->email_news)->exists();
        if ($exists) {
            return redirect()->back()->with('error_newsletter', 'شما قبلاً عضو خبرنامه شده‌اید.');
        }
        NewsletterSubscriber::create([
            'email' => $request->email_news,
        ]);

        return redirect()->back()->with('success_newsletter', 'عضویت شما در خبرنامه با موفقیت انجام شد.');
    }

    //login
    public function login()
    {
        return view('front.login', ['title' => 'هاپو لند']);
    }

     public function register()
    {
        return view('front.register', ['title' => 'هاپو لند']);
    }


}
