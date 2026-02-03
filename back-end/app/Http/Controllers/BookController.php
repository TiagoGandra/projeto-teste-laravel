<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('user')->latest()->take(50)->get();
        return response()->json($books, 200);
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        try{
            $book = new Book();
            $book->fill($data);
            $book->save();
            return response()->json($book, 201);
        } catch (\Exception $ex) {
            return response()->json([
                'error'=>'Book not create',
                'message'=>  $ex->getMessage()
            ], 400);
        }
    }

    public function update(UpdateBookRequest $request, string $id)
    {
        $data = $request->validated();
        try{
            $book = Book::findOrFail($id);
            $book->update($data);
            return response()->json($book, 200);
        }catch (\Exception $ex) {
            return response()->json([
               'error' => 'Book not updated',
               'message' => $ex->getMessage()
            ]);
        }
    }
}
