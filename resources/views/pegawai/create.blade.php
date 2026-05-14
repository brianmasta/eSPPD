@extends('layouts.app', ['title' => 'Tambah Pegawai'])

@section('content')
<form class="page-card p-3" method="post" action="{{ route('pegawai.store') }}">
    @include('pegawai._form')
</form>
@endsection
