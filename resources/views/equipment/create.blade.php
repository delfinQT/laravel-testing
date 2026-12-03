@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Add equipment</h1>

    <form method="POST" action="{{ route('equipment.store') }}">
        @csrf
        @include('equipment._form')
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('equipment.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection