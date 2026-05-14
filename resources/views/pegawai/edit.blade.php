@extends('layouts.app', ['title' => 'Edit Pegawai'])

@section('content')
<form class="page-card p-3" method="post" action="{{ route('pegawai.update', $pegawai) }}">
    @include('pegawai._form')
</form>
@endsection
