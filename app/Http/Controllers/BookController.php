<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
class BookController extends Controller
{
    public function index(Request $request)
    {
        $books=Book::query()
            ->filterPrice(
                $request->min_price,
                $request->max_price
            )
            ->latest()
            ->paginate(10);
        return view('books.index',compact('books'));
    }
    public function create()
    {
        return view('books.create');
    }
    public function store(
        StoreBookRequest $request
    )
    {
        $image=$request
        ->file('cover_image')
        ->store(
            'uploads/books',
            'public'
        );
        Book::create([
            'user_id'=>auth()->id(),
            'title'=>$request->title,
            'author'=>$request->author,
            'price'=>$request->price,
            'publication_date'=>
            $request->publication_date,
            'cover_image'=>$image
        ]);
        return redirect()
            ->route('books.index')
            ->with(
                'success',
                'Book Created'
            );
    }
    public function edit(Book $book)
    {
        return view('books.edit',compact('book'));
    }
    public function update(UpdateBookRequest $request,Book $book)
    {
        if($request->hasFile('cover_image')){
            Storage::disk('public')->delete($book->cover_image);
            $image=$request->file('cover_image')->store('uploads/books','public');
            $book->cover_image=$image;
        }
        $book->update($request->except('cover_image'));
        return back()->with('success','Updated');
    }
    public function destroy(Book $book)
    {
        Storage::disk('public')->delete($book->cover_image);
        $book->delete();
        return back()->with('success','Deleted');
    }
}
