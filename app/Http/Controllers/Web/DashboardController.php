<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Category;
use App\Models\MessageLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // === Messages envoyés par jour (30 derniers jours) ===
        $sentLabels = [];
        $sentValues = [];
        $sentSuccessValues = [];
        $sentErrorValues = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->format('Y-m-d');
            $sentLabels[] = Carbon::parse($date)->format('d M');

            $sentSuccessValues[] = MessageLog::whereDate('created_at', $date)
                ->where('status','sent')->count();
            $sentErrorValues[] = MessageLog::whereDate('created_at', $date)
                ->where('status','error')->count();
            
            $sentValues[] = MessageLog::whereDate('created_at', $date)->count(); // total
        }

        // === Nouveaux contacts ===
        $contactLabels = [];
        $contactValues = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->format('Y-m-d');
            $contactLabels[] = Carbon::parse($date)->format('d M');
            $contactValues[] = Contact::whereDate('created_at', $date)->count();
        }

        // === Catégories ===
        $categories = Category::withCount('contacts')->get();
        $categoryLabels = $categories->pluck('name');
        $categoryValues = $categories->pluck('contacts_count');

        // === Quartiers ===
        $quartiers = Contact::select('quartier')
            ->selectRaw('count(*) as total')
            ->groupBy('quartier')
            ->orderBy('total', 'desc')
            ->get();
        $quartierLabels = $quartiers->pluck('quartier');
        $quartierValues = $quartiers->pluck('total');

        // === Totaux ===
        $contacts = Contact::count();
        $categoriesCount = Category::count();
        $sentMessages = MessageLog::count();
        $sentSuccess = MessageLog::where('status','sent')->count();
        $sentError = MessageLog::where('status','error')->count();

        return view('dashboard', compact(
            'contacts','categoriesCount','sentMessages','sentSuccess','sentError',
            'sentLabels','sentValues','sentSuccessValues','sentErrorValues',
            'contactLabels','contactValues',
            'categoryLabels','categoryValues',
            'quartierLabels','quartierValues'
        ));
    }
}
