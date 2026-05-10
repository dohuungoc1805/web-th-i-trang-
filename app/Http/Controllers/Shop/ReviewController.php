<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Mail\ReviewPendingAdminMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);
        $order = Order::query()->whereKey($data['order_id'])->where('user_id', auth()->id())->firstOrFail();
        if ($order->status !== \App\Enums\OrderStatus::Completed->value) {
            return back()->with('error', 'You can only review after the order is completed.');
        }
        if (! $order->items()->where('product_id', $product->id)->exists()) {
            return back()->with('error', 'This product is not in that order.');
        }
        if (Review::query()->where('user_id', auth()->id())->where('product_id', $product->id)->exists()) {
            return back()->with('error', 'You have already reviewed this product.');
        }
        $review = Review::query()->create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'order_id' => $order->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_approved' => false,
        ]);
        $adminUrl = URL::route('admin.reviews-moderation.index');
        $review->load('product');
        foreach (config('shop.admin_notify_emails', []) as $email) {
            if ($email) {
                Mail::to($email)->queue(new ReviewPendingAdminMail($review, $adminUrl));
            }
        }

        return back()->with('status', 'Thanks! Your review will appear after approval.');
    }
}
