<?php

namespace App\Livewire\Event;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Event;
use Illuminate\Support\Str;

class CreateEvent extends Component
{
    use WithFileUploads;

    public int $step = 1;

    public $title = '';
    public $description = '';
    public $location = '';
    public $status = 'draft';
    public $date = '';
    public $time = '';
    public $price = 0;
    public $banner;

    public $teamId;

    protected $rules = [
        'title' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'status' => 'required|in:draft,active,completed',
        'date' => 'required|date',
        'price' => 'nullable|numeric|min:0',
    ];

    public function mount($current_team)
    {
        $this->teamId = $current_team;
    }

    // 🔥 Real-time validation
    public function updated($property)
    {
        $this->validateOnly($property);
        $this->autoSaveDraft();
    }

    // 💾 Auto-save draft
    public function autoSaveDraft()
    {
        session()->put('event_draft_' . $this->teamId, $this->all());
    }

    // ➡️ Next step FIXED
    public function next()
    {
        $this->validateStep();
        $this->step++;
    }

    public function back()
    {
        $this->step--;
    }

    public function validateStep()
    {
        if ($this->step === 1) {
            $this->validate([
                'title' => 'required',
                'description' => 'nullable',
            ]);
        }

        if ($this->step === 2) {
            $this->validate([
                'location' => 'required',
                'status' => 'required',
            ]);
        }
    }

    // 🚀 Create Event
    public function save()
    {
        $this->validate([
            'title' => 'required',
            'location' => 'required',
            'status' => 'required',
            'date' => 'required',
        ]);

        $bannerPath = null;

        if ($this->banner) {
            $bannerPath = $this->banner->store('event-banners', 'public');
        }

        Event::create([
            'team_id' => $this->teamId,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'status' => $this->status,
            'event_date' => $this->date,
            'event_time' => $this->time,
            'price' => $this->price ?? 0,
            'banner' => $bannerPath,
            'slug' => Str::slug($this->title) . '-' . Str::random(6),
        ]);

        session()->flash('success', 'Event created successfully! 🎉');

        return redirect()->route('events.index', [
            'current_team' => $this->teamId
        ]);
    }

    public function render()
    {
        return view('livewire.event.create-event');
    }
}