<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Illuminate\View\View;

class FestivalController extends Controller
{
    public function index(): View
    {
        $acts = $this->acts();
        $headliners = $acts->where('headliner', true)->values();
        $support = $acts->where('headliner', false)->values();

        return view('festival.index', [
            'festival' => config('festival'),
            'headliners' => $headliners,
            'support' => $support,
            'reelActs' => $headliners->concat($support)->map(fn (array $act) => [
                ...$act,
                'image' => asset('images/' . $act['image']),
                'url' => route('act', $act['slug']),
            ])->values(),
            'acts' => $acts,
            'days' => $acts->pluck('day')->unique()->count(),
        ]);
    }

    public function act(string $slug): View
    {
        $acts = $this->acts();
        $index = $acts->search(fn (array $act) => $act['slug'] === $slug);

        abort_if($index === false, 404);

        return view('festival.act', [
            'festival' => config('festival'),
            'act' => $acts[$index],
            'next' => $acts[($index + 1) % $acts->count()],
        ]);
    }

    private function acts(): Collection
    {
        return collect(config('festival.acts'));
    }
}
