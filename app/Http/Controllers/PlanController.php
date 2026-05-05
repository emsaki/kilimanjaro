<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::latest()->get();

        return view('plans.index', compact('plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:plans,name'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', 'string', 'max:50'],
            'max_events' => ['nullable', 'integer', 'min:1'],
            'max_bookings' => ['nullable', 'integer', 'min:1'],
            'features' => ['nullable', 'string'],
        ]);

        $data['features'] = $this->featuresToArray($data['features'] ?? null);
        $data['is_active'] = true;

        Plan::create($data);

        return back()->with('success', 'Plan created');
    }

    private function featuresToArray(?string $features): ?array
    {
        if (!$features) {
            return null;
        }

        return array_values(array_filter(array_map('trim', explode(',', $features))));
    }
}
