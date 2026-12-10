<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(6);
        return view('admin.project.index', compact('projects'));
    }

    public function dashboard()
{
    $totalProject = Project::count();

    $totalCustomer = Project::whereNotNull('Customer')
        ->where('Customer', '!=', '')
        ->distinct()
        ->count('Customer');

    $totalProduct = Project::whereNotNull('Product')
        ->where('Product', '!=', '')
        ->distinct()
        ->count('Product');

    return view('admin.project.dashboard', compact(
        'totalProject',
        'totalCustomer',
        'totalProduct'
    ));
}

    public function create()
    {
        return view('admin.project.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Project'  => 'required|string|max:255',
            'Product'  => 'required|string|max:255',
            'Logo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'Customer' => 'nullable|string|max:255',
            'Lokasi'   => 'nullable|string|max:255',
            'Tahun'    => 'nullable|integer',
        ]);

        $data = $request->except('Logo');

        if ($request->hasFile('Logo')) {
            $image = $request->file('Logo');
            $imageName = time() . '_' . $image->getClientOriginalName();

            $image->move(public_path(), $imageName);

            $data['Logo'] = $imageName;
        }

        Project::create($data);

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Project berhasil ditambahkan!');
    }

    
public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'Project'  => 'required|string|max:255',
            'Product'  => 'required|string|max:255',
            'Logo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'Customer' => 'nullable|string|max:255',
            'Lokasi'   => 'nullable|string|max:255',
            'Tahun'    => 'nullable|integer',
        ]);

        $data = $request->except('Logo');

        if ($request->hasFile('Logo')) {
    
            if ($project->Logo &&
                File::exists(public_path($project->Logo))) {

                File::delete(public_path($project->Logo));
            }
    
            $image = $request->file('Logo');

            $imageName = time() . '_' . $image->getClientOriginalName();

            $image->move(public_path(), $imageName);

            $data['Logo'] = $imageName;
        }

        $project->update($data);

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Project berhasil diperbarui!');
    }


    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        return view('admin.project.edit', compact('project'));
    }

    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.project.show', compact('project'));
    }

    public function destroy(string $id)
     {
        $project = Project::findOrFail($id);
    
        if ($project->Logo && File::exists(public_path($project->Logo))) {
               File::delete(public_path($project->Logo));
           }
    
           $project->delete();

           return redirect()
               ->route('admin.project.index')
               ->with('success', 'Project berhasil dihapus!');
        }

    public function exportPdf()
        {
            $projects = Project::latest()->get();

            $pdf = Pdf::loadView('admin.project.pdf', compact('projects'));

            return $pdf->stream('data-project.pdf');
        }

    public function printPdf(string $id)
        {
            $project = Project::findOrFail($id);

            $pdf = Pdf::loadView(
                'admin.project.pdf-single',
                compact('project')
            );

            $pdf->setPaper('a4', 'portrait');

            return $pdf->stream('project-' . $project->id . '.pdf');
        }

}
