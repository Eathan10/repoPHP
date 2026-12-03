<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Activity;
use App\Models\Category;
use App\Models\User;

class ActivityController extends Controller
{

    public function index(Request $request)
    {
        $activities = Activity::with(['category','organizer'])->get();

        return view('activities.index', [
            'activities' => $activities
        ]);
    }

    
    public function show(Activity $activity): View
    {

        $activity->load(['category', 'organizer', 'attendees']);  
        return view('activities.show', compact('activity'));
            
    }

    public function create(): View
    {
        return view('activities.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $organizer = User::where('email', 'demo@activate.test')->firstOrFail();
        $organizer->organizedActivities()->create($request->all()); 

        return 'Actividad creada';
    }

   
    
}
