@extends('layouts.admin')
@section('title', 'Manage Services')
@section('panel')

<div class="flex flex-wrap gap-3 justify-between items-center">
    <h2 class="text-xl font-bold">Services by Category</h2>
    <button class="primary" data-open="category-editor">+ Add New Category</button>
</div>
@forelse($categories as $category)
    <section class="panel">
        <header class="flex flex-wrap gap-3 justify-between items-center">
            <h3 class="font-bold text-lg">{{ $category }}</h3>
            <button class="primary" data-category-name="{{ $category }}" data-open="service-editor">+ Add {{ $category }} Service</button>
        </header>
        @forelse($groups->get($category,[]) as $item)
            <article class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <img src="{{ $item->cover() }}" alt="" class="rounded-xl object-cover size-12" onerror="this.hidden=true">
                    <div>
                        <h4 class="font-bold">{{ $item->name }}</h4>
                        <p class="muted">{{ $item->providerName() }} · ${{ $item->price }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button class="btn active" data-action="{{ route('admin.services.update',$item) }}" data-active="{{ $item->is_active ? '0' : '1' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</button>
                    <button class="btn" data-open="service-editor" data-item="{{ json_encode($item) }}" data-action="{{ route('admin.services.update',$item) }}">Edit</button>
                    <button class="btn text-rose-600" data-delete data-action="{{ route('admin.services.destroy',$item) }}">Delete</button>
                </div>
            </article>
        @empty
            <p class="mt-3 muted">No services in this category yet.</p>
        @endforelse
    </section>
@empty
    <p class="muted">Create a category to start adding services.</p>
@endforelse
@include('admin.editors')

@endsection
