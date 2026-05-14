@extends('layouts.app', ['title' => 'Buat Surat Tugas'])

@section('content')
<form class="page-card p-3" method="post" action="{{ route('surat-tugas.store') }}">
    @include('surat-tugas._form')
</form>
@endsection
