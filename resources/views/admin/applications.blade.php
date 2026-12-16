@extends('layouts.admin')
@section('title', 'Provider Applications')
@section('panel')

<div class="grid md:grid-cols-2 gap-5">
  @forelse($applications as $application)
    @php($listing = json_decode($application->listing, true))
    <article class="panel space-y-3">
        <x-status :status="$application->status" />
        <h2 class="font-bold text-lg">{{ $listing['name'] }} · ${{ $listing['price'] }}</h2>
        <p>{{ $listing['provider'] }} · {{ $application->email }}</p>
        <p class="muted">{{ $listing['category'] }} · {{ $listing['experience'] }} years · {{ $listing['response_minutes'] }} min</p>
        <p>{{ implode(', ', $listing['languages']) }} · {{ implode(', ', $listing['areas']) }}</p>
        <p>{{ $listing['description'] }}</p>
        @if($application->status === 'Pending')
            <form method="POST" class="flex gap-3" action="{{ route('admin.applications.decide',$application->id) }}">
                @csrf
                @method('PATCH')
                <button class="primary" name="status" value="Approved">Approve and publish</button>
                <button class="btn text-rose-600" name="status" value="Rejected">Reject</button>
            </form>
        @endif
    </article>
  @empty
    <p class="muted">No provider applications yet.</p>
  @endforelse
</div>
{{ $applications->links() }}
@endsection
