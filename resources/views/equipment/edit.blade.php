@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Edit equipment</h1>

    <form method="POST" action="{{ route('equipment.update', $equipment) }}">
        @csrf
        @method('PUT')
        @include('equipment._form')
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('equipment.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection