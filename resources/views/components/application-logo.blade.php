@props(['size' => 'large']) 

@if($size === 'small')
    <img src="{{ asset('logo_pdam.png') }}" alt="Logo" class="h-10 w-auto">
@else
    <img src="{{ asset('logo_pdam.png') }}" alt="Logo" class="h-24 w-auto">
@endif