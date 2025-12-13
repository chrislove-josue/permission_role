<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Models\MessageLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMessageMail;

class MessageWebController extends Controller
{
    
    public function index() {
    $categories = Category::all();
    $quartiers = Contact::distinct()->pluck('quartier')->filter()->toArray();
    return view('messages.send', compact('categories','quartiers'));
}


    public function send(Request $request)
    {
        $request->validate([
            'type' => 'required|in:whatsapp,email',
            'message' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'quartier' => 'nullable|string'
        ]);

        $contactsQuery = Contact::query();

        if($request->category_id) $contactsQuery->where('category_id', $request->category_id);
        if($request->quartier) $contactsQuery->where('quartier', $request->quartier);

        $contacts = $contactsQuery->get();

        if($contacts->isEmpty()) {
            return redirect()->back()->with('error','Aucun contact trouvé pour ce filtre.');
        }

        foreach($contacts as $c){
            try {
                if($request->type === 'email' && $c->email){
                    Mail::to($c->email)->send(new SendMessageMail($request->message));
                    MessageLog::create([
                        'contact_email' => $c->email,
                        'message' => $request->message,
                        'status' => 'sent',
                        'response' => ['info'=>'Email envoyé'],
                        'type' => 'email'
                    ]);
                }
                elseif($request->type === 'whatsapp' && $c->phone){
                    $serviceUrl = config('services.whatsapp.url');
                    $serviceKey = config('services.whatsapp.key');

                    $resp = Http::post($serviceUrl.'/send', [
                        'api_key'=>$serviceKey,
                        'to'=>$c->phone,
                        'message'=>$request->message
                    ]);

                    $body = $resp->json();
                    $status = isset($body['success']) && $body['success'] ? 'sent' : 'error';

                    MessageLog::create([
                        'contact_phone'=>$c->phone,
                        'message'=>$request->message,
                        'status'=>$status,
                        'response'=>$body,
                        'type'=>'whatsapp'
                    ]);
                }
            } catch(\Exception $e){
                MessageLog::create([
                    'contact_email'=>$c->email ?? null,
                    'contact_phone'=>$c->phone ?? null,
                    'message'=>$request->message,
                    'status'=>'error',
                    'response'=>['error'=>$e->getMessage()],
                    'type'=>$request->type
                ]);
            }
        }

        return redirect()->back()->with('success','Messages traités.');
    }

    public function history()
    {
        $logs = MessageLog::with('contact')->orderBy('created_at','desc')->paginate(50);
        return view('messages.history', compact('logs'));
    }
}
