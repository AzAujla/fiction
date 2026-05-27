<?php

namespace App\Http\Controllers;

use App\Models\DocType;
use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(DocType $docType)
    {
        $items = $docType->documents()->latest()->paginate(10);
        return Inertia::render('Document/Index', compact('docType', 'items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(DocType $docType) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, DocType $docType) {}

    /**
     * Display the specified resource.
     */
    public function show(DocType $docType, Document $document) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DocType $docType, Document $document) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DocType $docType, Document $document) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DocType $docType, Document $document) {}
}
