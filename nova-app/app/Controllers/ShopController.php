<?php

namespace App\Controllers;

use Core\Controller;

class ShopController extends Controller
{
    public function index(): void
    {
        $this->view('shop', [
            'title' => 'Shop - NOVA',
        ]);
    }
}
