<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\Template;
use App\Services\ResumeDefaultData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $templates = Template::active()->get();
        $sampleResume = Resume::where('slug', 'raka-pratama')->first();

        return view('pages.home', [
            'templates' => $templates,
            'sampleContent' => ResumeDefaultData::sampleContent(),
            'sampleResume' => $sampleResume,
        ]);
    }

    public function templates(Request $request): View
    {
        $category = $request->query('category');
        $templates = Template::active()
            ->when($category && $category !== 'Semua', fn ($q) => $q->where('category', $category))
            ->get();

        $categories = ['Semua', 'ATS-Friendly', 'Minimalis', 'Modern'];

        return view('pages.templates', [
            'templates' => $templates,
            'categories' => $categories,
            'activeCategory' => $category ?: 'Semua',
        ]);
    }
}
