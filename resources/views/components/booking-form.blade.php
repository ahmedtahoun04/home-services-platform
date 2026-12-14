<form action="{{ route('bookings.store') }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
    @csrf
    <input type="hidden" name="service_id" value="{{ $service->id }}">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Book Service Appointment</h2>
        <p class="text-sm text-slate-500 mt-1">{{ $service->name }}</p>
    </div>
    @guest
        <div class="rounded-lg bg-amber-50 border border-amber-200 p-3 text-sm text-amber-800">Please <a href="{{ route('login') }}" class="font-semibold underline">log in</a> to confirm your booking.</div>
    @endguest
    @if ($errors->any())
        <div class="rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
            <p class="font-semibold mb-1">Please check the booking details:</p>
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div>
        <label for="booking_date" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Select Date</label>
        <input id="booking_date" type="date" name="booking_date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" required class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-tealPrimary text-slate-800">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Select Preferred Time</label>
        <div class="grid grid-cols-3 gap-2">
            @foreach (['09:00 AM', '01:00 PM', '04:00 PM'] as $time)
                <label class="cursor-pointer">
                    <input type="radio" name="booking_time" value="{{ $time }}" class="peer sr-only" {{ old('booking_time', '09:00 AM') === $time ? 'checked' : '' }} required>
                    <span class="block p-2 text-center text-xs font-medium border border-slate-200 rounded-lg peer-checked:bg-tealPrimary peer-checked:text-white peer-checked:border-tealPrimary transition">{{ $time }}</span>
                </label>
            @endforeach
        </div>
    </div>
    <div>
        <label for="address" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Service Address</label>
        <textarea id="address" name="address" rows="2" placeholder="Enter your full home address..." required class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-tealPrimary text-slate-800">{{ old('address') }}</textarea>
    </div>
    <div>
        <label for="notes" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Special Instructions (Optional)</label>
        <input id="notes" type="text" name="notes" value="{{ old('notes') }}" maxlength="1000" placeholder="Any details the professional should know..." class="w-full p-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-tealPrimary text-slate-800">
    </div>
    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
        <div><span class="text-xs text-slate-400 block">Total Price</span><span class="text-xl font-extrabold text-slate-900">${{ number_format((float) $service->price, 2) }}</span></div>
        <button type="submit" class="bg-tealPrimary hover:bg-tealHover text-white px-5 py-3 rounded-xl text-sm font-bold transition">Confirm Booking</button>
    </div>
</form>
