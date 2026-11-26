@extends('admin.layouts.app')
@section('title', 'Dashboard') @section('page_heading', 'Dashboard')
@section('content')
    <div class="welcome-panel mb-4">
        <p class="eyebrow mb-2">Website control center</p>
        <h1 class="h3">Everything important, in one place.</h1>
        <p class="text-muted">Keep branding, search metadata and public contact details consistent.</p><a
            class="btn btn-primary" data-confirm-edit href="{{ route('admin.settings.edit') }}">Manage website settings</a>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 stat-card">
                <div class="card-body"><span class="status-dot {{ $settingsConfigured ? 'is-ready' : '' }}"></span>
                    <h2 class="h5 mt-3">Website settings</h2>
                    <p class="text-muted mb-0">
                        {{ $settingsConfigured ? 'Configured and ready.' : 'Needs initial configuration.' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 stat-card">
                <div class="card-body"><span class="stat-icon">SEO</span>
                    <h2 class="h5 mt-3">Search defaults</h2>
                    <p class="text-muted mb-0">Titles, descriptions and indexing control.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 stat-card">
                <div class="card-body"><span class="stat-icon">ID</span>
                    <h2 class="h5 mt-3">Brand assets</h2>
                    <p class="text-muted mb-0">Logos, favicon and social preview.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
