<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->withCount(['borrowings as active_loans_count' => fn ($q) => $q->whereNull('returned_at')])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . mb_strtolower($request->q) . '%';
                $query->where(fn ($w) => $w
                    ->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(code) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$term]));
            })
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', [
            'members' => $members,
            'total'   => Member::count(),
        ]);
    }
}
