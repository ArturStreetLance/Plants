<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class PlantController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('plants/Index');
    }

    public function types(): Response
    {
        return Inertia::render('plants/Types');
    }

    public function products(): Response
    {
        return Inertia::render('plants/Products');
    }
}
