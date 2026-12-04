@extends('layouts.app')
@section('title', 'Add book')

@section('content')
<h1 class="page-title mb-4">Add book</h1>

<form method="POST" action="{{ route('books.store') }}" class="panel p-4" style="max-width: 760px" novalidate>
    @csrf
    @include('books._form')
</form>
@endsection
