<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Log;
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $books=Book::query()
            ->filterPrice(
                $request->min_price,
                $request->max_price
            )->latest()->paginate(10);
        $totalPrice=Book::sum('price');
        return view('dashboard',compact('books','totalPrice'));
    }
}
