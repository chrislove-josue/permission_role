<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Models\MessageLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MessageWebController extends Controller
{
    /**
     * Affiche le formulaire d'envoi de messages
     */
    public function index()
    { 
        $categories = Category::all();
        return view('messages.send', compact('categories'));
    }

    /**
     * Envoie des messages aux contacts d'une catégorie
     */
    public function send(Request $r)
    {
        // Validation des champs
        $r->validate([
            'message' => 'required|string',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        // Récupération des contacts selon la catégorie
        $contactsQuery = Contact::query();
        if ($r->category_id) {
            $contactsQuery->where('category_id', $r->category_id);
        }
        $contacts = $contactsQuery->get();

        if ($contacts->isEmpty()) {
            return redirect('/messages')->with('error', 'Aucun contact trouvé pour cette catégorie.');
        }

        $serviceUrl = config('services.whatsapp.url');
        $serviceKey = config('services.whatsapp.key');

        // Parcours des contacts
        foreach($contacts as $c){
    if(!$c || empty($c->phone)) continue; // on ignore si pas de numéro

    try {
        $resp = Http::post($serviceUrl.'/send', [
            'api_key' => $serviceKey,
            'to' => $c->phone,
            'message' => $r->message
        ]);

        $body = $resp->json();
        $status = isset($body['success']) && $body['success'] ? 'sent' : 'error';

        // Log uniquement avec le numéro de téléphone
        MessageLog::create([
            'contact_phone' => $c->phone,
            'message' => $r->message,
            'status' => $status,
            'response' => $body
        ]);

    } catch(\Exception $e) {
        MessageLog::create([
            'contact_phone' => $c->phone,
            'message' => $r->message,
            'status' => 'error',
            'response' => ['error' => $e->getMessage()]
        ]);
    }
}


        return redirect('/messages')->with('success', 'Messages traités');
    }

    /**
     * Affiche l'historique des messages envoyés
     */
    public function history()
    {
        $logs = MessageLog::with('contact')->orderBy('created_at', 'desc')->paginate(50);
        return view('messages.history', compact('logs'));
    }
}
