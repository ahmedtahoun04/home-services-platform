@extends('layouts.admin')

@section('title', 'Manage Bookings - homely')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Booking Management</h1>
        <p class="text-sm text-slate-500">Review customer requests and move bookings through their status workflow.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-tealPrimary hover:underline">← Dashboard</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-4 mb-5 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
    <label class="text-sm font-medium text-slate-600" for="status-filter">Filter by status</label>
    <select id="status-filter" class="border border-slate-300 rounded-lg px-3 py-2 text-sm sm:w-56">
        <option value="">All bookings</option>
        <option value="Pending">Pending</option>
        <option value="Approved">Approved</option>
        <option value="Completed">Completed</option>
        <option value="Cancelled">Cancelled</option>
    </select>
</div>

<div id="booking-error" class="hidden mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm" role="alert"></div>
<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-4 py-3">Booking</th>
                    <th class="text-left px-4 py-3">Customer</th>
                    <th class="text-left px-4 py-3">Service</th>
                    <th class="text-left px-4 py-3">Appointment</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody id="booking-rows" class="divide-y divide-slate-100">
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Loading bookings…</td></tr>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
        <span id="booking-count">Loading…</span>
        <div class="flex gap-2">
            <button id="prev-page" class="px-3 py-1.5 border rounded-lg disabled:opacity-40" disabled>Previous</button>
            <button id="next-page" class="px-3 py-1.5 border rounded-lg disabled:opacity-40" disabled>Next</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const endpoint = @json(route('admin.bookings.index'));
    const statusEndpoint = @json(url('/admin/bookings'));
    const rows = document.getElementById('booking-rows');
    const filter = document.getElementById('status-filter');
    const errorBox = document.getElementById('booking-error');
    const count = document.getElementById('booking-count');
    const prev = document.getElementById('prev-page');
    const next = document.getElementById('next-page');
    let page = 1;
    let lastPage = 1;

    const escapeHtml = window.adminEsc;
    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
    }
    function statusBadge(status) {
        const styles = {
            Pending: 'bg-amber-100 text-amber-800',
            Approved: 'bg-sky-100 text-sky-800',
            Completed: 'bg-emerald-100 text-emerald-800',
            Cancelled: 'bg-rose-100 text-rose-800'
        };
        return '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold ' + (styles[status] || 'bg-slate-100 text-slate-700') + '">' + escapeHtml(status) + '</span>';
    }
    function actionButton(booking) {
        const nextStatus = booking.status === 'Pending' ? 'Approved' : (booking.status === 'Approved' ? 'Completed' : null);
        if (!nextStatus) return '<span class="text-xs text-slate-400">No action</span>';
        return '<button type="button" data-booking-id="' + booking.id + '" data-next-status="' + nextStatus + '" class="status-action rounded-lg bg-tealPrimary px-3 py-2 text-xs font-bold text-white hover:bg-tealHover">Mark ' + nextStatus + '</button>';
    }
    async function loadBookings() {
        errorBox.classList.add('hidden');
        rows.innerHTML = '<tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Loading bookings…</td></tr>';
        const url = new URL(endpoint, window.location.origin);
        url.searchParams.set('page', page);
        if (filter.value) url.searchParams.set('status', filter.value);
        try {
            const response = await window.adminApi(url.toString());
            if (!response.ok) throw new Error((response.data && response.data.message) || 'Could not load bookings.');
            const bookings = response.data.data || [];
            const meta = response.data.meta || {};
            lastPage = meta.last_page || 1;
            count.textContent = (meta.total || bookings.length) + ' booking(s) · Page ' + page + ' of ' + lastPage;
            prev.disabled = page <= 1;
            next.disabled = page >= lastPage;
            if (!bookings.length) {
                rows.innerHTML = '<tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">No bookings found for this filter.</td></tr>';
                return;
            }
            rows.innerHTML = bookings.map(function (booking) {
                const customer = booking.user || {};
                const service = booking.service || {};
                return '<tr class="align-top">' +
                    '<td class="px-4 py-4 font-semibold text-slate-800">#' + booking.id + '</td>' +
                    '<td class="px-4 py-4"><div class="font-semibold text-slate-800">' + escapeHtml(customer.name || 'Unknown') + '</div><div class="text-xs text-slate-500">' + escapeHtml(customer.email || '') + '</div></td>' +
                    '<td class="px-4 py-4"><div class="font-semibold text-slate-800">' + escapeHtml(service.name || 'Service unavailable') + '</div><div class="text-xs text-slate-500">' + escapeHtml(service.category || '') + '</div></td>' +
                    '<td class="px-4 py-4 whitespace-nowrap"><div>' + escapeHtml(booking.booking_date || '') + '</div><div class="text-xs text-slate-500">' + escapeHtml(booking.booking_time || '') + '</div><div class="text-xs text-slate-500 max-w-xs whitespace-normal">' + escapeHtml(booking.address || '') + '</div></td>' +
                    '<td class="px-4 py-4">' + statusBadge(booking.status) + '</td>' +
                    '<td class="px-4 py-4">' + actionButton(booking) + '</td>' +
                    '</tr>';
            }).join('');
        } catch (error) {
            rows.innerHTML = '<tr><td colspan="6" class="px-4 py-10 text-center text-red-600">Unable to load bookings.</td></tr>';
            showError(error.message);
            count.textContent = 'Could not load results';
        }
    }
    rows.addEventListener('click', async function (event) {
        const button = event.target.closest('.status-action');
        if (!button) return;
        button.disabled = true;
        const result = await window.adminApi(statusEndpoint + '/' + button.dataset.bookingId + '/status', {
            method: 'PATCH',
            body: { status: button.dataset.nextStatus }
        });
        if (!result.ok) {
            showError((result.data && result.data.message) || 'Could not update booking status.');
            button.disabled = false;
            return;
        }
        window.adminToast('Booking status updated.', 'success');
        loadBookings();
    });
    filter.addEventListener('change', function () { page = 1; loadBookings(); });
    prev.addEventListener('click', function () { if (page > 1) { page--; loadBookings(); } });
    next.addEventListener('click', function () { if (page < lastPage) { page++; loadBookings(); } });
    const initialStatus = new URLSearchParams(window.location.search).get('status');
    if (initialStatus) filter.value = initialStatus;
    loadBookings();
});
</script>
@endpush
