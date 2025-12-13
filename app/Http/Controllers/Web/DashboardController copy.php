<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use App\Models\MessageLog;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // --- Statistiques globales ---
        $contacts = Contact::count();
        $categories = Category::count();
        $sentMessages = MessageLog::where('status', 'sent')->count();

        // --- CHART A : Messages envoyés (5 derniers jours) ---
        $sentLabels = [];
        $sentValues = [];
        for ($i = 4; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $sentLabels[] = $date->format('d/m');
            $sentValues[] = MessageLog::whereDate('created_at', $date)
                                        ->where('status', 'sent')
                                        ->count();
        }

        // --- CHART B : Contacts créés (5 derniers jours) ---
        $contactLabels = [];
        $contactValues = [];
        for ($i = 4; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $contactLabels[] = $date->format('d/m');
            $contactValues[] = Contact::whereDate('created_at', $date)->count();
        }

        // --- CHART C : Top catégories (nombre de contacts) ---
        $categoryLabels = [];
        $categoryValues = [];
        $cats = Category::withCount('contacts')
                        ->orderBy('contacts_count', 'desc')
                        ->take(10)
                        ->get();
        foreach ($cats as $cat) {
            $categoryLabels[] = $cat->name;
            $categoryValues[] = $cat->contacts_count;
        }

        return view('dashboard', compact(
            'contacts',
            'categories',
            'sentMessages',
            'sentLabels',
            'sentValues',
            'contactLabels',
            'contactValues',
            'categoryLabels',
            'categoryValues'
        ));
    }

    
}
