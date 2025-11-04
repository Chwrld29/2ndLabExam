<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Issuance;
use App\Models\Book;
use App\Models\Member;

class IssuanceController extends Controller
{
    public function index()
    {
        $issuances = Issuance::with(['book', 'member'])->get();
        return view('issuances.index', compact('issuances'));
    }

    public function create()
    {
        $books = Book::all();
        $members = Member::all();
        return view('issuances.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'status' => 'required',
            'issued_at' => 'required|date',
        ]);

        Issuance::create($request->all());
        return redirect()->route('issuances.index')->with('success', 'Book issued successfully!');
    }

    public function edit(Issuance $issuance)
    {
        $books = Book::all();
        $members = Member::all();
        return view('issuances.edit', compact('issuance', 'books', 'members'));
    }

    public function update(Request $request, Issuance $issuance)
    {
        $request->validate([
            'status' => 'required',
            'returned_at' => 'nullable|date',
        ]);

        $issuance->update($request->all());
        return redirect()->route('issuances.index')->with('success', 'Issuance updated successfully!');
    }

    public function destroy(Issuance $issuance)
    {
        $issuance->delete();
        return redirect()->route('issuances.index')->with('success', 'Issuance deleted successfully!');
    }
}
