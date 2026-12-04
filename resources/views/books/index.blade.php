@extends('layouts.app')
@section('title', 'Books')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <h1 class="page-title">Books <span class="count-pill">{{ $total }}</span></h1>
    <a href="{{ route('books.create') }}" class="btn btn-marigold"><i class="bi bi-plus-lg me-1"></i>Add book</a>
</div>

{{-- Search + category filter --}}
<form method="GET" action="{{ route('books.index') }}" class="panel p-3 mb-3">
    <div class="row g-2">
        <div class="col-12 col-md">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by title or author">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <select name="category" class="form-select" aria-label="Category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-auto d-flex gap-2">
            <button class="btn btn-brand"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Title / Author</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Stock</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($books as $book)
                <tr>
                    <td class="isbn">{{ $book->isbn }}</td>
                    <td>
                        <div class="book-title">{{ $book->title }}</div>
                        <div class="book-author">{{ $book->author }}</div>
                    </td>
                    <td><span class="chip">{{ $book->category->name }}</span></td>
                    <td>{{ $book->year }}</td>
                    <td>
                        @if ($book->copies === 0)
                            <span class="stock stock-out">No copies</span>
                        @elseif ($book->copies <= 2)
                            <span class="stock stock-low">{{ $book->copies }} {{ Str::plural('copy', $book->copies) }} left</span>
                        @else
                            <span class="stock stock-ok">{{ $book->copies }} copies</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('books.show', $book) }}" class="icon-btn" title="View"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('books.edit', $book) }}" class="icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="icon-btn danger" title="Delete"
                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                data-title="{{ $book->title }}"
                                data-action="{{ route('books.destroy', $book) }}">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">
                    <div class="empty">
                        <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                        No books match your search. Try another title, or reset the filter.
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($books->total() > 0)
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-3 border-top">
        <div class="text-secondary small">
            Showing <strong>{{ $books->firstItem() }}</strong> to <strong>{{ $books->lastItem() }}</strong>
            of <strong>{{ $books->total() }}</strong> results
        </div>
        {{ $books->links() }}
    </div>
    @endif
</div>

{{-- Delete confirmation pop-up (one modal, reused by every row) --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content" id="deleteForm">
            @csrf
            @method('DELETE')
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 d-flex align-items-center gap-2" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger"></i> Delete this book?
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                You are about to delete <strong id="deleteTitle"></strong>.
                Its borrowing records will be deleted too. This cannot be undone.
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Keep book</button>
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash3 me-1"></i>Delete book</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', (event) => {
        const button = event.relatedTarget;
        deleteModal.querySelector('#deleteTitle').textContent = '"' + button.dataset.title + '"';
        deleteModal.querySelector('#deleteForm').action = button.dataset.action;
    });
</script>
@endpush
