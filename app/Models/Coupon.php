<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'expires_at' => 'datetime',
        'show_in_site' => 'boolean',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'coupon_categories');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVisibleInSite($query)
    {
        return $query->where('show_in_site', true);
    }

    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function usedCountByUser($userId)
    {
        return $this->usages()->where('user_id', $userId)->count();
    }

    public function appliesToAllProducts()
    {
        return $this->categories()->count() === 0;
    }

    public function allowedCategoryIdsWithDescendants(): array
    {
        $selectedIds = $this->categories->pluck('id')->all();
        $all = collect($selectedIds);

        foreach ($selectedIds as $id) {
            $all = $all->merge($this->descendantCategoryIds($id));
        }

        return $all->unique()->values()->all();
    }

    protected function descendantCategoryIds($categoryId): array
    {
        $childrenIds = Category::where('parent_id', $categoryId)->pluck('id')->all();
        $all = $childrenIds;

        foreach ($childrenIds as $childId) {
            $all = array_merge($all, $this->descendantCategoryIds($childId));
        }

        return $all;
    }

    public function eligibleSubtotal($cartItems): int
    {
        if ($this->appliesToAllProducts()) {
            return $cartItems->sum(fn($item) => $item->lineTotal());
        }

        $allowedIds = $this->allowedCategoryIdsWithDescendants();

        return $cartItems
            ->filter(fn($item) => in_array($item->product->category_id, $allowedIds))
            ->sum(fn($item) => $item->lineTotal());
    }

    public function calculateDiscount(int $eligibleSubtotal): int
    {
        if ($eligibleSubtotal <= 0) {
            return 0;
        }

        if ($this->type === 'percent') {

            $discount = (int)round($eligibleSubtotal * $this->value / 100);

            if ($this->max_discount_amount) {
                $discount = min($discount, $this->max_discount_amount);
            }

            return $discount;
        }

        return min($this->value, $eligibleSubtotal);
    }
}
