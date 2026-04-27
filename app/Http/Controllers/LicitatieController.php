<?php

namespace App\Http\Controllers;

use App\Models\Licitatie;
use App\Http\Requests\StoreLicitatieRequest;
use App\Http\Requests\UpdateLicitatieRequest;
use Illuminate\Http\Request;

class LicitatieController extends Controller
{
    public function index(Request $request)
    {
        $query = Licitatie::query();

        if ($request->filled('search')) {
            $query->where('client', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('datetime_gasire', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('datetime_gasire', '<=', $request->date_to);
        }

        $sortField = $request->input('sort_by', 'id');
        $sortDirection = $request->input('sort_desc', 'true') === 'true' ? 'desc' : 'asc';
        
        $allowedSorts = ['id', 'valoare_maxima', 'valoare_estimata', 'datetime_gasire', 'datetime_trimitere', 'client'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        }

        return response()->json($query->paginate(10));
    }

    public function store(StoreLicitatieRequest $request)
    {
        $licitatie = Licitatie::create($request->validated());
        return response()->json($licitatie, 201);
    }

    public function show(Licitatie $licitatie)
    {
        return response()->json($licitatie);
    }

    public function update(UpdateLicitatieRequest $request, Licitatie $licitatie)
    {
        $licitatie->update($request->validated());
        return response()->json($licitatie);
    }

    public function destroy(Licitatie $licitatie)
    {
        $licitatie->delete();
        return response()->json(null, 204);
    }

    public function dashboardStats()
    {
        $total = Licitatie::count();
        
        $stats = [
            'total' => $total,
            'gasite' => Licitatie::where('status', 'gasita')->count(),
            'in_scriere' => Licitatie::where('status', 'in_scriere')->count(),
            'trimise' => Licitatie::where('status', 'trimisa')->count(),
            'in_asteptare' => Licitatie::where('status', 'in_asteptare')->count(),
            'acceptate' => Licitatie::where('status', 'acceptata')->count(),
            'refuzate' => Licitatie::where('status', 'refuzata')->count(),
            'valoare_totala_estimata' => Licitatie::sum('valoare_estimata'),
            'valoare_totala_acceptata' => Licitatie::sum('valoare_acceptata'),
            'rata_acceptare' => $total > 0 ? round((Licitatie::where('status', 'acceptata')->count() / $total) * 100, 2) : 0,
        ];

        return response()->json($stats);
    }
}
