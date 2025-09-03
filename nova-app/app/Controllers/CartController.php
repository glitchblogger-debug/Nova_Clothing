<?php

namespace App\Controllers;

use Core\Controller;

class CartController extends Controller
{
    public function index(): void
    {
        $this->view('cart', [
            'title' => 'Your Cart - NOVA',
        ]);
    }

    public function wishlist(): void
    {
        $this->view('wishlist', [
            'title' => 'Wishlist - NOVA',
        ]);
    }
}
