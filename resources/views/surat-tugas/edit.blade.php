@extends('layouts.app', ['title' => 'Edit Surat Tugas'])

@section('content')
<form class="page-card p-3" method="post" action="{{ route('surat-tugas.update', $suratTugas) }}">
    @include('surat-tugas._form')
</form>
@endsection
