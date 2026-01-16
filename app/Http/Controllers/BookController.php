<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {  
$books=Book::all();
return view('Admin.booktable',compact('books'));
    }
public function create()
{
    return view('Admin.create_book');
}
public function store(Request $request)
{
    //dd($request->all());

    Book::create([
        'title'       => $request->name,
        'author'      => $request->author,
        'price'       => $request->price,
        'stock'       => $request->quantity,
        'description' => $request->description,
        'category_id' => $request->category_id,
       ]);

return redirect()->route('books.index')->with('success', 'Book added!');    
}

public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        
        return redirect()->route('books.index')->with('success', 'تم حذف الكتاب بنجاح!');
    }

public function edit()
{
 return view('Admin.BookEdit');   
}
}
