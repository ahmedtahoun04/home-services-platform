@props(['status'])
<span @class(['rounded-full py-1 px-2 text-xs font-bold', match ($status) {
    'Approved' => 'bg-blue-100 text-blue-800',
    'Completed' => 'bg-emerald-100 text-emerald-800',
    'Cancelled', 'Rejected' => 'bg-rose-100 text-rose-800',
    default => 'bg-amber-100 text-amber-800',
}])>{{ $status }}</span>
