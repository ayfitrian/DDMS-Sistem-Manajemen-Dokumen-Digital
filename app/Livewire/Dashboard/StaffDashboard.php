<?php

namespace App\Livewire\Dashboard;

use App\Enums\DocumentStatus;
use App\Models\Document;
use Livewire\Component;

class StaffDashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        $ownCounts = Document::query()
            ->where('owner_id', $user->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalOwn = (int) $ownCounts->sum();
        $draftCount = (int) ($ownCounts[DocumentStatus::Draft->value] ?? 0);
        $reviewCount = (int) ($ownCounts[DocumentStatus::Review->value] ?? 0);
        $approvedCount = (int) ($ownCounts[DocumentStatus::Approved->value] ?? 0);
        $archivedCount = (int) ($ownCounts[DocumentStatus::Archived->value] ?? 0);

        $sharedAccessibleCount = Document::query()
            ->where('owner_id', '!=', $user->id)
            ->where('is_shared', true)
            ->count();

        $recentOwnDocuments = Document::query()
            ->where('owner_id', $user->id)
            ->with(['category'])
            ->latest('updated_at')
            ->limit(6)
            ->get();

        return view('livewire.dashboard.staff-dashboard', [
            'totalOwn' => $totalOwn,
            'draftCount' => $draftCount,
            'reviewCount' => $reviewCount,
            'approvedCount' => $approvedCount,
            'archivedCount' => $archivedCount,
            'sharedAccessibleCount' => $sharedAccessibleCount,
            'recentOwnDocuments' => $recentOwnDocuments,
        ])->layout('layouts.app', [
            'title' => 'Dashboard Staff',
            'breadcrumbs' => [
                ['label' => 'Dashboard'],
            ],
        ]);
    }
}
