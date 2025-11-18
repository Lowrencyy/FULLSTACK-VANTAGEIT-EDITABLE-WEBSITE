<?php

namespace App\Http\Controllers;

use App\Models\Objective;
use Illuminate\Http\Request;

class ObjectiveController extends Controller
{
    // index 
    public function index()
    {
        $objectives = $this->filteredObjectives(request()->only('search'));

        return view('main.index', [
            'heading'    => 'Latest Objectives',
            'objectives' => $objectives,
        ]);
    }

    // search 
        
      public function search(Request $request)
    {
        $term = $request->input('search');

        $objectives = Objective::latest()
            ->when($term, function($query) use ($term) {
                return $query->where('title', 'like', "%{$term}%")
                             ->orWhere('description', 'like', "%{$term}%");
            })
            ->get();

        return view('main.objectives-all', [
            'heading'    => 'Latest Objectives',
            'objectives' => $objectives,
            'searchTerm' => $term,
        ]);
    }

    // show 

    public function show(Objective $objective)
    {
        return view('main.objective', [
            'objective' => $objective,
        ]);
    }

    private function filteredObjectives(array $filters = [])
    {
        return Objective::latest()
                        ->when($filters['search'] ?? null, function($query) use ($filters) {
                            $term = $filters['search'];
                            return $query->where('title', 'like', "%{$term}%")
                                         ->orWhere('description', 'like', "%{$term}%");
                        })
                        ->get();
    }

    public function create() {
        return view('main.create');
    }
}
