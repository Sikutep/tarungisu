<?php

namespace App\Livewire\Admin;

use App\Models\Market;
use App\Services\MarketService;
use Livewire\Component;

class Dashboard extends Component
{
    public $showCreateForm = false;
    public $activeTab = 'overview';
    
    // Form properties
    public $title = '';
    public $description = '';
    public $category = '';
    public $image_url = '';
    public $end_time = '';

    public function mount()
    {
        abort_if(!auth()->check() || !auth()->user()->is_admin, 403);
    }

    public function createMarket()
    {
        abort_if(!auth()->check() || !auth()->user()->is_admin, 403);

        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'image_url' => 'nullable|url|max:255',
            'end_time' => 'required|date|after:now',
        ]);

        Market::create([
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'image_url' => $this->image_url,
            'end_time' => \Carbon\Carbon::parse($this->end_time)->toDateTimeString(),
            'status' => 'active',
            'pool_yes' => 0,
            'pool_no' => 0,
            'current_price_yes' => 50,
            'current_price_no' => 50,
        ]);

        $this->reset(['title', 'description', 'category', 'image_url', 'end_time', 'showCreateForm']);
        $this->dispatch('notify', message: 'Market created successfully!', type: 'success');
    }

    public function resolveMarket($marketId, $outcome)
    {
        abort_if(!auth()->check() || !auth()->user()->is_admin, 403);

        $market = Market::findOrFail($marketId);
        $outcome = strtolower($outcome);
        
        if ($market->status === 'active') {
            app(MarketService::class)->resolve($market, $outcome);
        }
    }

    public function render()
    {
        $stats = [];
        $chartData = [];

        if ($this->activeTab === 'overview') {
            $stats['total_users'] = \App\Models\User::count();
            $stats['active_markets'] = Market::where('status', 'active')->count();
            $stats['total_deposits'] = \App\Models\Transaction::where('type', 'deposit')->sum('amount');

            // Daily deposits for the last 7 days
            $dailyDeposits = \App\Models\Transaction::where('type', 'deposit')
                ->where('created_at', '>=', now()->subDays(7))
                ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get();

            foreach ($dailyDeposits as $dd) {
                $chartData[] = [
                    'time' => $dd->date,
                    'value' => (float) $dd->total
                ];
            }
        }

        return view('livewire.admin.dashboard', [
            'markets' => Market::latest()->get(),
            'stats' => $stats,
            'chartData' => json_encode($chartData),
        ]);
    }
}
