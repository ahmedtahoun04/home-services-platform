@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('panel')
<div id="admin-panel-dashboard" class="space-y-6">
  <!-- 4 KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-card">
      <div class="text-xs font-semibold text-slate-500">Total Bookings</div>
      <div id="kpi-total-bookings" class="text-2xl font-extrabold mt-1">{{ $total }}</div>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-card">
      <div class="text-xs font-semibold text-slate-500">Completed Value</div>
      <div id="kpi-total-revenue" class="text-2xl font-extrabold text-homely-teal mt-1">${{ number_format($revenue,2) }}</div>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-card">
      <div class="text-xs font-semibold text-slate-500">Active Services</div>
      <div id="kpi-active-providers" class="text-2xl font-extrabold mt-1">{{ $active }}</div>
    </div>
    <div data-url="{{ route('admin.applications') }}"  class="cursor-pointer bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 hover:border-homely-teal p-5 shadow-card transition">
      <div class="text-xs font-semibold text-slate-500">Pending Provider Apps</div>
      <div id="kpi-pending-apps" class="text-2xl font-extrabold text-homely-coral mt-1">{{ $pending }}</div>
    </div>
  </div>

  <!-- Revenue Chart + Notifications -->
  <div id="admin-middle-row" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-card">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h3 class="text-base font-bold">Completed bookings</h3>
          <p class="text-xs text-slate-500">Value of completed services in USD</p>
        </div>
      </div>
        <div class="flex items-end h-44 gap-2">
          @foreach($months as $month=>$amount)
              <div class="flex flex-1 flex-col items-center justify-end h-full gap-2 min-w-0">
                  <small class="text-[10px]">${{ number_format($amount) }}</small>
                  <div class="rounded-t-md w-full max-w-12 bg-homely-teal" style="height:{{ max(2,round($amount / max(1,$months->max()) * 110)) }}px"></div>
                  <small>{{ date('M',strtotime($month.'-01')) }}</small>
              </div>
          @endforeach
        </div>
      </div>
      <div class="panel lg:col-span-4 space-y-3">
          <h3 class="font-bold">Latest requests</h3>
          @forelse($recent as $item)
              <a class="block text-xs hover:text-homely-teal" href="{{ route('bookings.record',$item) }}">BK-{{ $item->id }} · {{ $item->snapshot['service'] ?? $item->service->name }}</a>
          @empty
              <p class="muted">No requests yet.</p>
          @endforelse
      </div>
    </div>
    <section class="panel space-y-4">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="font-bold mr-auto">Booking Management</h2>
            <a class="btn" href="{{ route('admin.pages.bookings', ['status'=>'Pending']) }}">Pending bookings</a>
            <a class="btn" href="{{ route('admin.pages.services') }}">Manage services</a>
        </div>
        <form class="flex flex-wrap gap-2">
            <input type="search" class="field sm:max-w-xs" name="search" value="{{ $search }}" placeholder="Search ID or customer">
            <select name="status" aria-label="Status" class="field sm:max-w-48">
                <option value="">All statuses</option>
                @foreach(['Pending','Approved','Completed','Cancelled'] as $option)
                    <option @selected($status === $option)>{{ $option }}</option>
                @endforeach
            </select>
            <button class="primary">Filter</button>
        </form>
        <div class="overflow-auto">
            <table class="text-left w-full text-xs whitespace-nowrap">
                <thead><tr>
                    @foreach(['ID','Customer','Service','Date & time','District','Status','Actions'] as $heading)
                        <th class="p-3 bg-slate-100 dark:bg-slate-800">{{ $heading }}</th>
                    @endforeach
                </tr></thead>
                <tbody>
                @forelse($bookings as $booking)
                    <tr class="border-b border-slate-200 dark:border-slate-800">
                        <td class="p-3">BK-{{ $booking->id }}</td>
                        <td class="p-3">{{ $booking->snapshot['name'] ?? $booking->user->name }}</td>
                        <td class="p-3">{{ $booking->snapshot['service'] ?? $booking->service->name }}</td>
                        <td class="p-3">{{ $booking->booking_date->toDateString() }} · {{ $booking->booking_time }}</td>
                        <td class="p-3">{{ $booking->snapshot['district'] ?? '—' }}</td>
                        <td class="p-3"><x-status :status="$booking->status" /></td>
                        <td class="p-3 flex gap-2">
                            <a class="btn" href="{{ route('bookings.record',$booking) }}">Record</a>
                            @if(in_array($booking->status,['Pending','Approved']))
                                <form method="POST" action="{{ route('admin.bookings.status',$booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button name="status" value="{{ $booking->status === 'Pending' ? 'Approved' : 'Completed' }}" class="primary">{{ $booking->status === 'Pending' ? 'Approve' : 'Complete' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4">No matching bookings.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $bookings->links() }}
    </section>
</div>
@endsection
