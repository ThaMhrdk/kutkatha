@php
    $role = auth()->user()?->role;
@endphp
@if($role === 'user')
    @include('user.partials.sidebar')
@elseif($role === 'psikolog')
    @include('psikolog.partials.sidebar')
@elseif($role === 'admin')
    @include('admin.partials.sidebar')
@elseif($role === 'pemerintah')
    @include('pemerintah.partials.sidebar')
@endif
