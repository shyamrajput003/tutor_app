@extends('admin.layouts.app')

@section('title', 'Footer Pages')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-1">Footer Pages</h4>
                        <p class="text-muted mb-4">Manage Privacy Policy, Terms, Refund Policy, and FAQ shown in the website footer.</p>

                        <div class="row g-3">
                            @foreach(\App\Models\CmsPage::SLUGS as $slug => $label)
                                @php $page = $pages[$slug] ?? null; @endphp
                                <div class="col-md-6 col-lg-3">
                                    <div class="border rounded p-3 h-100">
                                        <h5 class="mb-2">{{ $label }}</h5>
                                        <p class="small text-muted mb-2">
                                            Status:
                                            @if($page?->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </p>
                                        <p class="small text-muted mb-3">
                                            Updated: {{ $page?->updated_at?->format('d M Y') ?? '—' }}
                                        </p>
                                        <a href="{{ route('admin.footer-pages.edit', $slug) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
