<?php

namespace App\Http\Controllers;

use App\Models\Praktikum;
use Illuminate\Http\Request;

class paw037controller extends Controller
{
    // --- FUNGSI LAMA ANDA (JANGAN DIUBAH) ---
    public function index()
    {
      $data = \App\Models\Praktikum::where('praktikum', '!=', 'Tiket Bromo')
               ->orderBy('created_at', 'desc')
               ->paginate(5);
    
   return view('dashboard', compact('data'));
    }

    public function home() { return view('home'); }
    public function ticket() { return view('ticket'); }
    
    public function apiIndex() {
        $data = Praktikum::orderBy('created_at', 'desc')->get();
        return response()->json($data);
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'nbi' => 'required',
            'kelas' => 'required',
            'praktikum' => 'required',
            'sesi' => 'required',
        ]);
        $praktikum = Praktikum::create($request->all());
        return response()->json($praktikum);
    }

    public function update(Request $request, $id) {
        $praktikum = Praktikum::find($id);
        if ($praktikum) {
            $praktikum->update($request->all());
            return response()->json($praktikum);
        }
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    public function destroy($id) {
        $praktikum = Praktikum::find($id);
        if ($praktikum) {
            $praktikum->delete();
            return response()->json(['message' => 'Berhasil dihapus']);
        }
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    // --- FUNGSI BARU KHUSUS TIKET BROMO (WAJIB ADA) ---
    
    // 1. Form Pemesanan
    public function formPemesanan($jenis)
    {
        $harga = ($jenis == 'VIP') ? 80000 : 50000;
        return view('pemesanan', compact('jenis', 'harga'));
    }

    // 2. Simpan Tiket (INI YANG HILANG DI CONTROLLER ANDA)
   public function simpanTiket(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'hp' => 'required',
        'alamat' => 'required',
        'lokasi' => 'required',
        'bank' => 'required',
    ]);

    $data = new Praktikum();
    
    // Data Tiket
    $data->nama = $request->nama;
    $data->hp = $request->hp;
    $data->alamat = $request->alamat;
    $data->lokasi = $request->lokasi;
    $data->bank = $request->bank;
    $data->jenis_tiket = $request->jenis_tiket;
    $data->harga = $request->harga;
    $data->status = 'Belum Bayar';
    
    // Data Dummy (PERBAIKAN DISINI)
    $data->nbi = '-';    // <--- Ganti nbinbi menjadi nbi
    $data->kelas = '-';
    $data->praktikum = 'Tiket Bromo';
    $data->sesi = '-';

    $data->save(); // <--- Pastikan ini save(), bukan simpanTiket()

    return redirect()->route('tiket.bayar', $data->id);
}

    // 3. Halaman Bayar
    public function halamanBayar($id)
    {
        $data = Praktikum::find($id);
       $rekening = '4650783919 a/n Dewangga Refastino';
        return view('pembayaran', compact('data', 'rekening'));
    }

    // 4. Proses Upload Bukti
   public function prosesBayar(Request $request, $id)
    {
        $data = Praktikum::find($id);
        $data->status = 'Lunas';
        $data->save();
        return redirect()->route('tiket.riwayat')->with('success', 'Terima kasih! Pembayaran terkonfirmasi.');
    }
    // 5. Riwayat
    public function riwayat()
    {
        $riwayat = Praktikum::where('praktikum', 'Tiket Bromo')->orderBy('created_at', 'desc')->get();
        return view('riwayat_pembayaran', compact('riwayat'));
    }
}