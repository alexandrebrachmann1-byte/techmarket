<?php

declare(strict_types=1);

namespace App\Web\Controllers;

use Core\Controller;
use Core\Request;
use App\Models\Listing;

final class ListingController extends Controller
{
        
    public function index(Request $request): void
    {
        $listings = Listing::all();
        $this->view('listings/index.twig', ['listings' => $listings]);
    }
}