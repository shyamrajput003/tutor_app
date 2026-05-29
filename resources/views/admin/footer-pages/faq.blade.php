@extends('admin.layouts.app')

@section('title', 'Edit FAQ')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">FAQ Page — Intro</h4>
                            <a href="{{ route('admin.footer-pages.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('admin.footer-pages.update', 'faq') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Page Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Intro Text (shown above FAQ list)</label>
                                <textarea name="content" id="editor" rows="8" class="form-control">{{ old('content', $page->content) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $page->meta_title) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <input type="text" name="meta_description" class="form-control" value="{{ old('meta_description', $page->meta_description) }}">
                                </div>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                       {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Published</label>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-save me-1"></i> Save Intro
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">FAQ Questions</h5>

                        <form action="{{ route('admin.footer-pages.faq-items.store') }}" method="POST" class="border rounded p-3 mb-4 bg-light">
                            @csrf
                            <h6 class="mb-3">Add New Question</h6>
                            <div class="mb-2">
                                <label class="form-label">Question *</label>
                                <input type="text" name="question" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Answer</label>
                                <textarea name="answer" class="form-control faq-answer-editor" rows="4"></textarea>
                            </div>
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" name="sort_order" class="form-control" min="0" value="{{ ($faqItems->max('sort_order') ?? 0) + 1 }}">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="new_active" checked>
                                        <label class="form-check-label" for="new_active">Active</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-plus me-1"></i> Add FAQ
                                    </button>
                                </div>
                            </div>
                        </form>

                        @forelse($faqItems as $item)
                            <div class="border rounded p-3 mb-3">
                                <form action="{{ route('admin.footer-pages.faq-items.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-2">
                                        <label class="form-label">Question *</label>
                                        <input type="text" name="question" class="form-control" value="{{ old('question', $item->question) }}" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Answer</label>
                                        <textarea name="answer" class="form-control" rows="4">{{ old('answer', $item->answer) }}</textarea>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <div>
                                            <label class="form-label small mb-0">Order</label>
                                            <input type="number" name="sort_order" class="form-control form-control-sm" style="width:90px" value="{{ $item->sort_order }}" min="0">
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                    </div>
                                </form>
                                <form action="{{ route('admin.footer-pages.faq-items.destroy', $item) }}" method="POST" class="mt-2"
                                      onsubmit="return confirm('Delete this FAQ item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-muted">No FAQ items yet. Add your first question above.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

@include('admin.footer-pages.partials.ckeditor')
@endsection
