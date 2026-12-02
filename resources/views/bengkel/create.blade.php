@extends('layouts.app')

@section('title', 'Tambah Bengkel Baru')

@section('content')
    @include('bengkel._form', [
        'action' => route('bengkel.store'),
    ])
@endsection
