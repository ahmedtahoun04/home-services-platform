@extends('layouts.admin')
@section('title', 'Provider Applications')
@section('panel')

<div class="grid md:grid-cols-2 gap-5">
  @forelse($applications as $application)
    @php($listing = $application->listing)
    <article class="panel space-y-3">
        <x-status :status="ucfirst($application->status)" />
        <p>{{ $application->user->name }} · {{ $application->user->email }} · {{ $application->phone }}</p>
        @if($listing)
        <h2 class="font-bold text-lg">{{ $listing['name'] }} · ${{ $listing['price'] }}</h2>
        <p class="muted">{{ $listing['category'] }} · {{ $listing['experience'] }} years · {{ $listing['response_minutes'] }} min</p>
        <p>{{ implode(', ', $listing['languages']) }} · {{ implode(', ', $listing['areas']) }}</p>
        <p>{{ $listing['description'] }}</p>
        @else
            <h2 class="font-bold text-lg">{{ $application->service_category }} · {{ $application->district }}</h2>
            <p>{{ $application->experience_years }} years of experience</p>
            <p>{{ $application->bio }}</p>
        @endif
        @if($application->status === 'pending')
            <form method="POST" class="flex gap-3" action="{{ route('admin.applications.decide',$application->id) }}">
                @csrf
                @method('PATCH')
                <button class="primary" name="status" value="Approved">{{ $listing ? 'Approve and publish' : 'Approve' }}</button>
                <button class="btn text-rose-600" name="status" value="Rejected">Reject</button>
            </form>
        @elseif($application->status === 'approved')
            <form action="{{ route('admin.providers.services', $application) }}" method="POST" class="space-y-2">
                @csrf
                @method('PUT')
                <h3 class="font-bold">Assign shared services</h3>
                @forelse($available->get($application->service_category, []) as $service)
                    <label class="block text-sm">
                        <input type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked($application->services->contains($service))>
                        {{ $service->name }}
                    </label>
                @empty
                    <p class="muted">No shared services in this category.</p>
                @endforelse
                <button class="btn">Save assignments</button>
            </form>
        @endif
    </article>
  @empty
    <p class="muted">No provider applications yet.</p>
  @endforelse
</div>
{{ $applications->links() }}
@endsection
