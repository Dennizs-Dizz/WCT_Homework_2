@extends('layouts.app')
@section('title', 'Edit book')

@section('content')
<h1 class="page-title mb-4">Edit book</h1>

<form method="POST" action="{{ route('books.update', $book) }}" class="panel p-4" style="max-width: 760px" novalidate>
    @csrf
    @method('PUT')
    @include('books._form')
</form>
@endsection
