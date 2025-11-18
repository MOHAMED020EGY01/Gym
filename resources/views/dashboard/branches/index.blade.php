@extends('dashboard.layouts.app')
@section('title', __('title/title.BRANCHES'))

@section('content')
{{-- Styles --}}
@section('styles')
    <link rel="stylesheet" href="{{ asset(path: 'css/branches/StyleBranches.css') }}">
    <link rel="stylesheet" href="{{ asset(path: 'css/Model/style.css') }}">
@endsection

<div class="container-fluid rtl">
    <div class="d-flex flex-wrap gap-4 justify-content-start">
        <div style="flex: 1 1 220px; max-width: 240px;">
            <div class="card create-branch-card h-100 d-flex justify-content-center align-items-center"
                data-bs-toggle="modal" data-bs-target="#createBranchModal" style="cursor: pointer;">
                <div class="card-body text-center p-4">
                    <i class="fas fa-plus-circle fa-2x mb-2 text-secondary"></i>
                    <p class="text-sm mb-0">{{ __('branhes/branhes.CREATE_BRANCH') }}</p>
                </div>
            </div>
        </div>

        @if($branches->count() > 0 )
        @foreach ($branches as $branche)
        <div style="flex: 1 1 220px; max-width: 240px;">
            <div class="card h-100 shadow-sm">
                <a href="{{ route('subscriber.index', $branche->id) }}" style="text-decoration: none;"> <!-- أضف رابط هنا -->
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <h5 class="card-title mb-2">
                            <span class="text-dark">
                                {{ $branche->name }}
                            </span>
                        </h5>
                        <div class="d-flex justify-content-between align-items-center mt-3 gap-4">
                            <span class="card-subtitle">{{ __('branhes/branhes.BRANCH_NUMBER_SUBSCRIBERS') }}</span>
                            <span class="badge bg-primary">{{ $branche->SubNumber }}</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        @endforeach
        @else
        <div style="flex: 1 1 100%;">
            <div class="card bg-light border-dark border-2 rounded-3 shadow-sm">
                <div class="card-body p-3 d-flex justify-content-center align-items-center">
                    <p class="text-dark">{{ __('branhes/branhes.NO_BRANCHES_FOUNDED') }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@include("dashboard.branches.ModelCreateBranche")
@endsection