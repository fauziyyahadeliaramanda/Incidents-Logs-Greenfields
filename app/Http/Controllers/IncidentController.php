<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;

class IncidentController extends Controller
{
    public function index()
    {
        $incidents = Incident::latest()->get();

        return view('dashboard', compact('incidents'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        Incident::create([
            'title' => $request->title,
            'description' => $request->description,
            'severity' => $request->severity,
            'status' => $request->status,
        ]);

        return redirect('/');
    }

    public function delete($id)
    {
        $incident = Incident::find($id);

        $incident->delete();

        return redirect('/');
    }

    public function edit($id)
    {
        $incident = Incident::find($id);

        return view('edit', compact('incident'));
    }

    public function update(Request $request, $id)
    {
        $incident = Incident::find($id);

        $incident->update([
            'title' => $request->title,
            'description' => $request->description,
            'severity' => $request->severity,
            'status' => $request->status,
        ]);

        return redirect('/');
    }
}