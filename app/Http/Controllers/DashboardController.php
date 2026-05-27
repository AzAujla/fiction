<?php

namespace App\Http\Controllers;

use App\Models\DocType;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'totalProjects'  => Auth::user()->projects()->count(),
                'totalDocuments' => Document::whereIn('project_id', Auth::user()->projects()->pluck('id'))->count(),
                'recentActivity' => [],
            ],
            // 'docTypeCounts' => DocType::withCount([
            //     'documents' => fn($q) =>
            //     $q->whereIn('project_id', Auth::user()->projects()->pluck('id'))
            // ])->get(['name', 'slug', 'documents_count as count']),
            'docTypeCounts' => DocType::query()
                ->withCount([
                    'children as documents_count' => function ($query) {
                        $query->where('user_id', Auth::id());
                    }
                ])
                ->get(),
            'recentDocuments' => Document::with(['docType', 'project'])
                ->whereIn('project_id', Auth::user()->projects()->pluck('id'))
                ->latest()
                ->take(8)
                ->get(),
            'activeProject' => Session::get('current_project'),
        ]);
    }
}
