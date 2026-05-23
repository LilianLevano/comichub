<?php

namespace App\Http\Controllers;

use App\Mail\FaqAsked;
use App\Models\Category;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::with(['category', 'user'])
            ->orderBy('question')   // we sorteren eerst op basis van de vraag (dus alfabetisch)
            ->get()
            ->groupBy('category.name');     // dan groeperen we per categorie
        // => resultaat: per categorie zijn de vragen op alfabetische orde gesorteerd
        // geeft een array met bv. ["Marvel" => [1,2,3], "DC" => [6,8,9],...]

        return view('faqs.index', compact('faqs'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $faq = Faq::findOrFail($id);
        return view('faqs.show', compact('faq'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('faqs.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question'    => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $faq = Faq::create([
            'question'    => $request->question,
            'category_id' => $request->category_id,
            'user_id'        => auth()->id(),
        ]);


        Mail::to(config('mail.admin_address'))->send(new FaqAsked($faq));           // mail to ingestelde email geplaatst in de .env, en maakt gebruik van FaqAsked om de structuur van de mail te bepalen

        return redirect()->route('faqs.index')->with('success','Question asked successfully!');
    }




}
