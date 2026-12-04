<div class="row g-3">
    <div class="col-md-6">
        <label for="isbn" class="form-label">ISBN <span class="req">*</span></label>
        <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}"
               class="form-control @error('isbn') is-invalid @enderror" placeholder="978-0-13-468599-1">
        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="category_id" class="form-label">Category <span class="req">*</span></label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="title" class="form-label">Title <span class="req">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="author" class="form-label">Author <span class="req">*</span></label>
        <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}"
               class="form-control @error('author') is-invalid @enderror">
        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-6 col-md-3">
        <label for="year" class="form-label">Year <span class="req">*</span></label>
        <input type="number" id="year" name="year" value="{{ old('year', $book->year) }}"
               class="form-control @error('year') is-invalid @enderror">
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-6 col-md-3">
        <label for="copies" class="form-label">Copies <span class="req">*</span></label>
        <input type="number" id="copies" name="copies" min="0" value="{{ old('copies', $book->copies) }}"
               class="form-control @error('copies') is-invalid @enderror">
        @error('copies') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="shelf" class="form-label">Shelf</label>
        <input type="text" id="shelf" name="shelf" value="{{ old('shelf', $book->shelf) }}"
               class="form-control @error('shelf') is-invalid @enderror" placeholder="A-01">
        @error('shelf') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-brand"><i class="bi bi-check2 me-1"></i>Save book</button>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
