<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

     protected $guarded = ['id', 'created_at', 'updated_at'];

    public function photo()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status', 'active')->where('type', 'photo');
    }

    public function icon()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status', 'active')->where('type', 'icon');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class,'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->with('children');
    }

    public function getRootParent()
    {
        $category = $this;

        while($category->parent_id){
            $category = $category->parent;
        }

        return $category;
    }


    public static function getTree()
{
    $categories = self::whereNull('parent_id')
        ->with('children')
        ->orderBy('sort')
        ->get();

    return self::makeCategoryTree($categories);
}







public function getBreadcrumbAttribute()
{
    $items = [];

    $category = $this;

    while ($category) {

        $items[] = [
            'title' => $category->title,
            // 'url' => route('front.category.show',$category->slug)
        ];

        $category = $category->parent;
    }

    return array_reverse($items);
}

public function hasProductsInTree()
{
    if ($this->products()->exists()) {
        return true;
    }

    foreach ($this->children as $child) {
        if ($child->hasProductsInTree()) {
            return true;
        }
    }

    return false;
}
private static function makeCategoryTree($categories, $level = 0, &$result = [])
{
    foreach ($categories as $category) {

        $result[$category->id] = str_repeat('— ', $level) . $category->title;

        if ($category->children->count()) {
            self::makeCategoryTree(
                $category->children,
                $level + 1,
                $result
            );
        }
    }

    return $result;
}

        public function getFullTitleAttribute()
    {
        $titles = [$this->title];

        $category = $this->parent;

        while ($category) {
            $titles[] = $category->title;
            $category = $category->parent;
        }

        return implode(' > ', array_reverse($titles));
    }


    public function getParentCategoriesAttribute()
{
    $categories = [];

    $category = $this;

    while ($category) {
        $categories[] = $category->title;
        $category = $category->parent;
    }

    return array_reverse($categories);
}

    //  public function products()
    // {
    //     return $this->hasMany(Product::class,'category_id');
    // }

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_categories',
            'category_id',
            'product_id'
        );
    }

   public function getCategoryPathAttribute()
    {
        $path = [];

        $category = $this;

        while ($category) {
            $path[] = $category->title;
            $category = $category->parent;
        }

        return array_reverse($path);
    }


    public function langs()
    {
        return $this->morphMany('App\Models\Lang', 'langs');
    }
    public function lang_active()
    {
        return $this->morphOne('App\Models\Lang', 'langs')
        ->where('lang',app()->getLocale())
        ->where('col_name','status')
        ->where('text','active');
    }
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($item) {

            if($item->photo)
            {
                if(is_file($item->photo->path))
                {
                    File::delete($item->photo->path);
                    delete_directory($item->photo->path);
                }
                $item->photo->delete();
            }


            if(count($item->langs))
            {
                foreach ($item->langs as $lang)
                {
                    $lang->delete();
                }
            }

        });
    }


    public function statusmenu()
    {
        return match ($this->show_in_menu) {
            'yes' => 'بله',
            'no' => 'نه',
            default => 'نامشخص',
        };
    }

     public function statuspage()
    {
        return match ($this->show_in_page) {
            'yes' => 'بله',
            'no' => 'نه',
            default => 'نامشخص',
        };
    }

    public function getAllChildrenIds()
    {
        $ids = [$this->id];

        foreach ($this->children as $child) {
            $ids = array_merge($ids, $child->getAllChildrenIds());
        }

        return $ids;
    }


    public function getParentIds()
    {
        $ids = [$this->id];

        $category = $this->parent;

        while ($category) {
            $ids[] = $category->id;
            $category = $category->parent;
        }

        return $ids;
    }

    public function getRelatedCategoryIds()
{
    $ids = [];

    // خود دسته و والدها
    $category = $this;

    while ($category) {
        $ids[] = $category->id;
        $category = $category->parent;
    }


    // فرزندان دسته اصلی
    $root = $this;

    while ($root->parent) {
        $root = $root->parent;
    }

    $ids = array_merge($ids, $root->getAllChildrenIds());

    return array_unique($ids);
}

    // public function homepageProducts($limit = 8)
    // {
    //     return Product::active()
    //         ->whereIn('category_id', $this->getAllChildrenIds())
    //         ->latest()
    //         ->take($limit)
    //         ->get();
    // }

    // public function homepageProducts($limit = 8)
    // {
    //     return Product::active()
    //         ->whereIn('category_id', $this->getAllChildrenIds())
    //         ->with([
    //             'photo',
    //             'firstVariant'
    //         ])
    //         ->latest()
    //         ->take($limit)
    //         ->get();
    // }

   public function homepageProducts($limit = 8)
{
    $categoryIds = $this->getAllChildrenIds();

    return Product::active()
        ->whereHas('categories', function ($query) use ($categoryIds) {
            $query->whereIn('categories.id', $categoryIds);
        })
        ->with([
            'photo',
            'firstVariant',
            'categories'
        ])
        ->latest()
        ->take($limit)
        ->get();
}

     public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }

}
