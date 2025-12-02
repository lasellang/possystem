<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Exports\ActivityExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|unique:products,code',
            'category_id' => 'required|exists:categories,id',
            'buy_price' => 'required|numeric',
            'sell_price' => 'required|numeric',
            'stock' => 'required|integer',
            'unit' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->except('image');

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product = Product::create($data);

        // Catat Stok Awal di History
        if ($request->stock > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $request->stock,
                'current_stock' => $request->stock,
                'reference' => 'INITIAL',
                'note' => 'Stok awal pembuatan produk'
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'buy_price' => 'required|numeric',
            'sell_price' => 'required|numeric',
            'unit' => 'required|string',
            'min_stock_alert' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->except(['image', 'code', 'stock']); // Stok & Code tidak diedit disini

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->back()->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // Soft delete sesuai Model
        return redirect()->back()->with('success', 'Produk berhasil dihapus (Arsip)!');
    }
    public function export(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $filename = 'Laporan_Aktivitas_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.xlsx';
        
        return Excel::download(new ActivityExport($startDate, $endDate), $filename);
    }


    // --- FITUR BARU: SCAN STRUK AI ---
    
    public function scanReceipt(Request $request)
    {
        $request->validate([
            'receipt_image' => 'required|image|max:4096',
        ]);

        try {
            $imagePath = $request->file('receipt_image')->getRealPath();
            $imageData = base64_encode(file_get_contents($imagePath));
            $mimeType = $request->file('receipt_image')->getMimeType();

            // UPDATE PROMPT: Tambahkan instruksi untuk 'category'
            $prompt = "
                Analisis gambar struk belanja ini. Ekstrak daftar barang.
                Kembalikan HANYA format JSON murni array of objects:
                [
                    {
                        \"name\": \"Nama Produk\",
                        \"category\": \"Kategori Umum (misal: Makanan, Minuman, Sembako, Alat Tulis, Kebersihan)\",
                        \"buy_price\": 15000,
                        \"stock\": 5,
                        \"unit\": \"pcs\"
                    }
                ]
                Aturan:
                1. Jika nama kategori tidak ada di struk, TEBAKLAH berdasarkan jenis barangnya.
                2. Gunakan Huruf Kapital di Awal Kata untuk kategori (Title Case).
                3. Pastikan JSON valid.
            ";

            $apiKey = env('GEMINI_API_KEY');
            
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $imageData
                                ]
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->failed()) throw new \Exception('Gagal scan gambar.');

            $result = $response->json();
            $textResponse = $result['candidates'][0]['content']['parts'][0]['text'] ?? '[]';
            $cleanJson = str_replace(['```json', '```'], '', $textResponse);
            $items = json_decode($cleanJson, true);

            if (json_last_error() !== JSON_ERROR_NONE) throw new \Exception('AI gagal memformat data struk.');

            return response()->json(['status' => 'success', 'items' => $items]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function importBatch(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.name' => 'required|string',
            'products.*.category' => 'required|string', // Validasi baru
            'products.*.buy_price' => 'required|numeric',
            'products.*.stock' => 'required|numeric',
        ]);

        $count = 0;
        
        foreach ($request->products as $item) {
            // 1. LOGIKA KATEGORI OTOMATIS
            // Cari kategori berdasarkan nama (case insensitive), atau buat baru
            $categoryName = ucwords(strtolower($item['category']));
            $categorySlug = \Illuminate\Support\Str::slug($categoryName);

            $category = \App\Models\Category::firstOrCreate(
                ['slug' => $categorySlug],
                [
                    'name' => $categoryName, 
                    'description' => 'Dibuat otomatis oleh AI Scan'
                ]
            );

            // 2. LOGIKA PRODUK
            $existing = \App\Models\Product::where('name', 'LIKE', "%{$item['name']}%")->first();

            if ($existing) {
                // Produk ada: Update Stok, Harga Beli, dan Kategori (jika perlu update kategori juga)
                $existing->increment('stock', $item['stock']);
                $existing->update([
                    'buy_price' => $item['buy_price'],
                    'category_id' => $category->id // Update kategori ke yang baru dideteksi
                ]);
                
                \App\Models\StockMovement::create([
                    'product_id' => $existing->id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $item['stock'],
                    'current_stock' => $existing->stock,
                    'reference' => 'SCAN-AI',
                    'note' => 'Restock via AI'
                ]);
            } else {
                // Produk baru: Buat baru dengan Kategori ID yang didapat diatas
                $newProduct = \App\Models\Product::create([
                    'category_id' => $category->id, // Pakai ID Kategori (Existing/Baru)
                    'code' => 'AI-' . time() . rand(100,999),
                    'name' => $item['name'],
                    'buy_price' => $item['buy_price'],
                    'sell_price' => $item['buy_price'] * 1.3,
                    'stock' => $item['stock'],
                    'unit' => $item['unit'] ?? 'pcs',
                    'min_stock_alert' => 5
                ]);

                \App\Models\StockMovement::create([
                    'product_id' => $newProduct->id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $item['stock'],
                    'current_stock' => $item['stock'],
                    'reference' => 'SCAN-AI-NEW',
                    'note' => 'Produk baru via AI'
                ]);
            }
            $count++;
        }

        return response()->json(['status' => 'success', 'message' => "$count produk berhasil diproses ke Stok!"]);
    }}