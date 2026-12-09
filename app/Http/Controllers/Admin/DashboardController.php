<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Message;
use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'articles' => Article::count(),
                'projects' => Project::count(),
                'services' => Service::count(),
                'messages' => Message::count(),
            ],
            'companyProfileExists' => CompanyProfile::exists(),
            'latestArticles' => Article::latest()->take(5)->get(),
        ]);
    }
}
