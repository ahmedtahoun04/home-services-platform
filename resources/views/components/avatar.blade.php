@props(['user'])
@php($photo = !empty($user->profile['upload']) ? asset('storage/'.$user->profile['upload']) : ($user->profile['avatar'] ?? null))
@if($photo)
    <img src="{{ $photo }}" alt="" {{ $attributes->class('size-8 object-cover rounded-full') }}>
@else
    <span {{ $attributes->class('size-8 bg-homely-teal text-white font-bold grid place-items-center rounded-full') }}>{{ mb_substr($user->name,0,1) }}</span>
@endif
