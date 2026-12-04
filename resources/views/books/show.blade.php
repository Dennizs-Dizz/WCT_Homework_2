@extends('layouts.app')
@section('title', $book->title)

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <h1 class="page-title">{{ $book->title }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('books.index') }}" class="btn btn-brand">Back to books</a>
    </div>
</div>

<div class="panel p-4" style="max-width: 760px">
    <dl class="row mb-0">
        <dt class="col-sm-3">Author</dt><dd class="col-sm-9">{{ $book->author }}</dd>
        <dt class="col-sm-3">ISBN</dt><dd class="col-sm-9 isbn">{{ $book->isbn }}</dd>
        <dt class="col-sm-3">Category</dt><dd class="col-sm-9"><span class="chip">{{ $book->category->name }}</span></dd>
        <dt class="col-sm-3">Year</dt><dd class="col-sm-9">{{ $book->year }}</dd>
        <dt class="col-sm-3">Copies</dt><dd class="col-sm-9">{{ $book->copies }}</dd>
        <dt class="col-sm-3">Shelf</dt><dd class="col-sm-9">{{ $book->shelf ?? 'Not assigned' }}</dd>
        <dt class="col-sm-3">Times borrowed</dt><dd class="col-sm-9 mb-0">{{ $book->borrowings_count }}</dd>
    </dl>
</div>
@endsection
