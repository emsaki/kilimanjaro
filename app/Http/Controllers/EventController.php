<?php
namespace App\Http\Controllers;
use App\Models\Company;
use App\Models\Event;
use App\Models\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller {

    public function index() {
        $events = Event::with(['company', 'bookings'])->latest('starts_at')->get();
        $companies = $this->availableCompanies();

        return view('events.index', compact('events', 'companies'));
    }

    public function store(Request $r) {
        $data = $r->validate([
            'company_id' => ['nullable', 'exists:companies,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'venue' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        if (Auth::user()?->company_id) {
            $data['company_id'] = Auth::user()->company_id;
        }

        if (empty($data['company_id'])) {
            return back()->withErrors(['company_id' => 'Please select a facility company for this listing.'])->withInput();
        }

        $data['created_by'] = Auth::id();
        $data['status'] = 'pending_approval';
        $data['price'] = $data['price'] ?? 0;
        $data['is_public'] = $r->boolean('is_public', true);

        $event = Event::create($data);

        Workflow::create([
            'resource_type' => 'event',
            'resource_id' => $event->id,
            'status' => 'pending',
            'current_step' => 1
        ]);

        return back()->with('success','Facility listing submitted for approval');
    }

    public function approve($id) {
        $event = Event::findOrFail($id);
        $wf = Workflow::where('resource_type','event')->where('resource_id',$event->id)->first();
        if ($wf) {
            $wf->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        }

        $event->update(['status' => 'approved']);

        return back()->with('success', 'Facility listing approved');
    }

    public function reject($id) {
        $event = Event::findOrFail($id);
        $wf = Workflow::where('resource_type','event')->where('resource_id',$event->id)->first();
        if ($wf) {
            $wf->update(['status' => 'rejected']);
        }

        $event->update(['status' => 'rejected']);

        return back()->with('success', 'Facility listing rejected');
    }

    private function availableCompanies()
    {
        if (Auth::user()?->company_id) {
            return Company::whereKey(Auth::user()->company_id)->get();
        }

        return Company::where('is_active', true)->orderBy('name')->get();
    }
}
