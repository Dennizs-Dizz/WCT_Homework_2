@extends('layouts.app')
@section('title', 'Members')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <h1 class="page-title">Members <span class="count-pill">{{ $total }}</span></h1>
</div>

<form method="GET" action="{{ route('members.index') }}" class="panel p-3 mb-3">
    <div class="row g-2">
        <div class="col-12 col-md">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name, member code or email">
            </div>
        </div>
        <div class="col-12 col-md-auto d-flex gap-2">
            <button class="btn btn-brand">Search</button>
            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined</th>
                    <th>Active loans</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($members as $member)
                <tr>
                    <td class="code">{{ $member->code }}</td>
                    <td class="book-title">{{ $member->name }}</td>
                    <td>{{ $member->email ?? '–' }}</td>
                    <td>{{ $member->phone ?? '–' }}</td>
                    <td>{{ $member->joined_at->format('d M Y') }}</td>
                    <td>
                        @if ($member->active_loans_count > 0)
                            <span class="stock stock-low">{{ $member->active_loans_count }} on loan</span>
                        @else
                            <span class="text-secondary">None</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">
                    <div class="empty">
                        <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                        No members match your search. Check the spelling or reset the search.
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($members->total() > 0)
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-3 border-top">
        <div class="text-secondary small">
            Showing <strong>{{ $members->firstItem() }}</strong> to <strong>{{ $members->lastItem() }}</strong>
            of <strong>{{ $members->total() }}</strong> results
        </div>
        {{ $members->links() }}
    </div>
    @endif
</div>
@endsection
