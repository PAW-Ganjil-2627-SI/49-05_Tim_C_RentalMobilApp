@extends('layouts.app')

@section('title', 'Edit Data Bengkel')

@section('content')
    @include('bengkel._form', [
        'action' => route('bengkel.update', $bengkel->id),
        'bengkel' => $bengkel,
    ])
@endsection
