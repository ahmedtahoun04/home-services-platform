@auth
    <form class="space-y-3 rounded-xl bg-slate-50 dark:bg-slate-800 p-4" action="{{ route('reviews.store',$service) }}" method="POST">
        @csrf
        <label class="flex justify-between text-sm font-bold">Your rating
            <select name="rating" class="text-amber-600 dark:text-amber-400">
                @foreach(range(5,1) as $rating)
                    <option value="{{ $rating }}">{{ str_repeat('★',$rating) }}</option>
                @endforeach
            </select>
        </label>
        <textarea aria-label="Review" name="body" required maxlength="2000" class="field" placeholder="Share your experience"></textarea>
        <button class="primary">Post Review</button>
        <p class="muted">Posting again updates your review.</p>
    </form>
@else
    <a class="btn" href="{{ route('login') }}">Sign in to leave a review</a>
@endauth
@forelse($reviews as $review)
    <article class="space-y-3 text-sm border-t border-slate-200 dark:border-slate-700 pt-4">
        <strong>{{ $review->name }}</strong>
        <span class="text-amber-500">{{ str_repeat('★',$review->rating) }}</span>
        <p>{{ $review->body }}</p>
        @auth
            <form method="POST" action="{{ route('reviews.like',$review->id) }}">
                @csrf
                <button class="btn">{{ $likes->get($review->id,collect())->contains('user_id',auth()->id()) ? 'Unlike' : 'Like' }} ({{ $likes->get($review->id,collect())->count() }})</button>
            </form>
        @endauth
        @foreach($replies->get($review->id,[]) as $reply)
            <p class="ml-4 border-l-2 border-teal-500 pl-3"><strong>{{ $reply->name }}</strong> {{ $reply->body }}</p>
        @endforeach
        @auth
            <form method="POST" class="flex gap-2" action="{{ route('reviews.reply',$review->id) }}">
                @csrf
                <input aria-label="Reply" class="field" name="body" required maxlength="1000" placeholder="Write a reply">
                <button class="primary">Reply</button>
            </form>
        @endauth
    </article>
@empty
    <p class="muted">No reviews yet.</p>
@endforelse
{{ $reviews->links() }}
