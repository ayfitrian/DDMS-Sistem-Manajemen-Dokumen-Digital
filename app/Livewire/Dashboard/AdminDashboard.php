<?php

namespace App\Livewire\Dashboard;

use App\Enums\DocumentStatus;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\User;
use Livewire\Component;

class AdminDashboard extends Component
{
    public function render()
    {
        $statusCounts = Document::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalDocuments = (int) $statusCounts->sum();
        $draftCount = (int) ($statusCounts[DocumentStatus::Draft->value] ?? 0);
        $reviewCount = (int) ($statusCounts[DocumentStatus::Review->value] ?? 0);
        $approvedCount = (int) ($statusCounts[DocumentStatus::Approved->value] ?? 0);
        $archivedCount = (int) ($statusCounts[DocumentStatus::Archived->value] ?? 0);
        $activeUsersCount = User::query()->active()->count();
        $activeCategoriesCount = DocumentCategory::query()->active()->count();

        $recentDocuments = Document::query()
            ->with(['category', 'owner'])
            ->latest('updated_at')
            ->limit(6)
            ->get();

        $recentActivities = ActivityLog::query()
            ->with(['user', 'document'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        return view('livewire.dashboard.admin-dashboard', [
            'totalDocuments' => $totalDocuments,
            'draftCount' => $draftCount,
            'reviewCount' => $reviewCount,
            'approvedCount' => $approvedCount,
            'archivedCount' => $archivedCount,
            'activeUsersCount' => $activeUsersCount,
            'activeCategoriesCount' => $activeCategoriesCount,
            'recentDocuments' => $recentDocuments,
            'recentActivities' => $recentActivities,
        ])->layout('layouts.app', [
            'title' => 'Dashboard Admin',
            'breadcrumbs' => [
                ['label' => 'Dashboard Admin'],
            ],
        ]);
    }
}
