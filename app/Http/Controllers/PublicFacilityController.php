<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicFacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Facility::query();
        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }
        $facilities = $query->orderByDesc('is_featured')->orderBy('name')->paginate(9)->withQueryString();

        return view('public.facilities.index', compact('facilities'));
    }
}
