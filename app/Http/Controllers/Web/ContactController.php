<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::with('category')->paginate(20);
        $categories = Category::all();
        return view('contacts.index', compact('contacts', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('contacts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'quartier' => 'nullable|string',
        ]);

        Contact::create($request->only('name', 'email', 'phone', 'category_id', 'quartier'));

        return redirect()->route('contacts.index')->with('success', 'Contact ajouté avec succès');
    }

    public function edit(Contact $contact)
    {
        $categories = Category::all();
        return view('contacts.edit', compact('contact', 'categories'));
    }

    public function update(Request $request, Contact $contact)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:contacts,email,' . $contact->id,
            'phone' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'quartier' => 'nullable|string',
        ]);

        $contact->update($request->only('name', 'email', 'phone', 'category_id', 'quartier'));

        return redirect()->route('contacts.index')->with('success', 'Contact mis à jour');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact supprimé');
    }

    // CSV import
    public function importForm()
    {
        return view('contacts.import');
    }

    public function import(Request $request)
    {
        $request->validate(['csv'=>'required|file|mimes:csv,txt']);
        $path = $request->file('csv')->getRealPath();
        $lines = array_map('str_getcsv', file($path));

        foreach($lines as $row){
            $name = $row[0] ?? null;
            $email = $row[1] ?? null;
            $phone = $row[2] ?? null;
            $quartier = $row[3] ?? null;
            $catName = $row[4] ?? null;

            if(!$email) continue;

            $catId = null;
            if($catName){
                $cat = Category::firstOrCreate(['name'=>$catName]);
                $catId = $cat->id;
            }

            Contact::updateOrCreate(
                ['email'=>$email],
                ['name'=>$name,'phone'=>$phone,'quartier'=>$quartier,'category_id'=>$catId]
            );
        }

        return redirect()->route('contacts.index')->with('success','Import terminé');
    }
}
