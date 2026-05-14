@extends('layouts.app', ['title' => 'Edit SPPD'])

@section('content')
<form class="page-card p-3" method="post" action="{{ route('sppd.update', $sppd) }}">
    @include('sppd._form')
</form>
@endsection
