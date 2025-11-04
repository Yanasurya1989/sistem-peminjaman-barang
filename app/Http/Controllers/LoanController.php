<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\Category;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $isAdmin = $request->query('key') === env('ADMIN_KEY');
        $loans = Loan::with('item')->latest()->get(); // tambahkan with('item')

        return view('loans.index', compact('loans', 'isAdmin'));
    }


    public function create()
    {
        $categories = Category::all();
        return view('loans.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $item = Item::findOrFail($request->item_id);

        if (!$item->is_available) {
            return back()->withInput()->with('error', 'Barang ini sedang dipinjam dan belum dikembalikan.');
        }

        Loan::create([
            'nama_peminjam' => $request->nama_peminjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'kode_barang' => $item->kode_barang,
            'nama_barang' => $item->nama_barang,
        ]);

        $item->update(['is_available' => 0]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function getItemsByCategory($id)
    {
        $items = Item::where('category_id', $id)
            ->where('is_available', true)
            ->get(['id', 'nama_barang']);

        return response()->json($items);
    }

    public function returnItem($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->tanggal_kembali = now(); // otomatis isi tanggal hari ini
        $loan->save();

        // Jika kamu punya relasi item, ubah status ketersediaan
        if ($loan->item) {
            $loan->item->is_available = true;
            $loan->item->save();
        }

        return redirect()->route('loans.index')->with('success', 'Barang berhasil dikembalikan!');
    }
}
