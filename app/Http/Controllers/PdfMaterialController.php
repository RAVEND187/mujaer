<?php

namespace App\Http\Controllers;

use App\Models\CourseOffering;
use App\Models\PdfMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pdfMaterials = PdfMaterial::with('courseOffering')->paginate(10);
        return view('pdf_materials.index', compact('pdfMaterials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courseOfferings = CourseOffering::all();
        return view('pdf_materials.create', compact('courseOfferings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'offering_id' => 'required|exists:course_offerings,id',
            'title' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:pdf|max:10240', // 10MB max
        ]);

        $filePath = $request->file('file')->store('pdf_materials', 'public');

        PdfMaterial::create([
            'offering_id' => $request->offering_id,
            'title' => $request->title,
            'file_url' => $filePath,
            'uploaded_by' => Str::uuid(), // Placeholder, bisa diganti dengan user ID jika ada auth
        ]);

        return redirect()->route('pdf_materials.index')->with('success', 'PDF Material uploaded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pdfMaterial = PdfMaterial::with('courseOffering')->findOrFail($id);
        return view('pdf_materials.show', compact('pdfMaterial'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pdfMaterial = PdfMaterial::findOrFail($id);
        $courseOfferings = CourseOffering::all();
        return view('pdf_materials.edit', compact('pdfMaterial', 'courseOfferings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'offering_id' => 'required|exists:course_offerings,id',
            'title' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $pdfMaterial = PdfMaterial::findOrFail($id);

        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($pdfMaterial->file_url);
            $filePath = $request->file('file')->store('pdf_materials', 'public');
            $pdfMaterial->file_url = $filePath;
        }

        $pdfMaterial->update($request->only(['offering_id', 'title']));

        return redirect()->route('pdf_materials.index')->with('success', 'PDF Material updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pdfMaterial = PdfMaterial::findOrFail($id);
        Storage::disk('public')->delete($pdfMaterial->file_url);
        $pdfMaterial->delete();

        return redirect()->route('pdf_materials.index')->with('success', 'PDF Material deleted successfully.');
    }
}
