<?php

namespace App\Http\Controllers;

use App\Support\Products;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'featured' => Products::featured(),
        ]);
    }

    public function service()
    {
        return view('pages.service', [
            'products' => array_slice(Products::bestSellers(), 0, 4),
        ]);
    }

    public function faq()        { return view('pages.faq'); }
    public function about()      { return view('pages.about'); }
    public function sizeGuide()  { return view('pages.size-guide'); }
    public function stores()     { return view('pages.stores'); }

    public function account()
    {
        return view('pages.account', [
            'cartItems'    => collect(session('cart', []))->count(),
            'wishlistItems'=> count(session('wishlist', [])),
        ]);
    }

    public function orders()
    {
        return view('pages.orders');
    }

    public function orderConfirmed()
    {
        $order = session('order');
        return view('pages.order-confirmed', compact('order'));
    }

    // ── Content / brand ──────────────────────────────────────────────────────

    public function journal()
    {
        return view('pages.journal');
    }

    public function lookbook()
    {
        return view('pages.lookbook');
    }

    public function sustainability()
    {
        return view('pages.sustainability');
    }

    public function press()
    {
        return view('pages.press');
    }

    public function careGuide()
    {
        return view('pages.care-guide');
    }

    // ── Marketing / offers ───────────────────────────────────────────────────

    public function giftCards()
    {
        return view('pages.gift-cards');
    }

    public function rewards()
    {
        return view('pages.rewards');
    }

    public function corporateGifting()
    {
        return view('pages.corporate-gifting');
    }

    public function studentDiscount()
    {
        return view('pages.student-discount');
    }

    // ── Help / policy ────────────────────────────────────────────────────────

    public function shipping()
    {
        return view('pages.shipping');
    }

    public function paymentMethods()
    {
        return view('pages.payment-methods');
    }
}
