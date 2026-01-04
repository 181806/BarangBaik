<?php

namespace App\Http\Controllers;

use App\Models\BarangBaik;
use App\Models\Produk;
use App\Models\Bencana;
use App\Models\Donasi;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class BarangBaikController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // regiesterasi dan login
    public function register()
    {
        return view('tugasBesar.register');
    }

    public function registerProcess(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:user,email',
            'kontak' => 'required|string',
            'alamat' => 'required|string',
            'password' => 'required|min:3',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password), // Hash password untuk keamanan
            'role' => 'user',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil, silakan login');

    }
    public function produk()
    {
        $produk = Produk::get();
        return view('tugasBesar.produk', compact('produk'));

    }

    public function login()
    {
        return view('tugasBesar.login');
    }

    public function loginProcess(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Role-based redirect
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard')->with('success', 'Selamat datang Admin!');
            } else {
                return redirect('/user/dashboard')->with('success', 'Selamat datang ' . $user->nama);
            }
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function produk_admin()
    {
        $produk_admin = Produk::get();
        return view('admin.produk_admin', compact('produk_admin'));
    }
    public function tambah()
    {
        $produk_admin = Produk::get();
        return view('admin.tambah', );
    }

    public function bencana()
    {
        $bencana = Bencana::get(); //mengambil semua data yg ada di tabel bencana
        return view('tugasBesar.bencana', compact('bencana'));
    }

    public function contact()
    {
        return view('tugasBesar.contact');
    }

    public function pilihBencana()
    {
        $bencana = Bencana::get();
        return view('tugasBesar.pilihBencana', compact('bencana'));
    }

    // fdonasi
    public function donasiBarang(Request $request, $id_bencana)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori_barang' => 'required',
            'kondisi_barang' => 'required',
            'deskripsi' => 'nullable',
        ]);

        // Simpan data ke session
        session([
            'donasi_barang' => [
                'id_bencana' => $id_bencana,
                'nama_barang' => $request->nama_barang,
                'kategori_barang' => $request->kategori_barang,
                'kondisi_barang' => $request->kondisi_barang,
                'deskripsi' => $request->deskripsi,
            ]
        ]);

        return redirect()->route('donasi.donatur');
    }


    public function donasiStore(Request $request)
    {
        $donasiBarang = session('donasi_barang');

        if (!$donasiBarang) {
            return redirect('/')->with('error', 'Tidak ada data donasi.');
        }

        if (Auth::check()) {
            $user = Auth::user();
            $namaDonatur = $user->nama;
            $kontak = $user->email;
            $idUser = $user->id_user; // Fix: gunakan id_user sesuai primary key
        } else {
            $request->validate([
                'nama_donatur' => 'required|string|max:100',
                'kontak' => 'required|string|max:50',
            ]);
            $namaDonatur = $request->nama_donatur;
            $kontak = $request->kontak;
            $idUser = null;
        }

        Donasi::create([
            'id_user' => $idUser,
            'id_bencana' => $donasiBarang['id_bencana'],
            'nama_barang' => $donasiBarang['nama_barang'],
            'kategori_barang' => $donasiBarang['kategori_barang'],
            'kondisi_barang' => $donasiBarang['kondisi_barang'],
            'deskripsi' => $donasiBarang['deskripsi'] ?? null,
            'nama_donatur' => $namaDonatur,
            'kontak' => $kontak,
            'status' => 'pending',
        ]);

        session()->forget('donasi_barang'); // hapus session setelah submit

        return redirect()->route('donasi.history')->with('success', 'Donasi berhasil dikirim!');
    }


    public function donasiDonatur()
    {
        if (!session()->has('donasi_barang')) {
            return redirect('/');
        }

        return view('tugasBesar.formDonasi');
    }
    //     public function donasiStore(Request $request)
// {
//     $donasiBarang = session('donasi_barang');

    //     if (!$donasiBarang) {
//         return redirect('/')->with('error', 'Tidak ada data donasi.');
//     }

    //     if (Auth::check()) {
//         $user = Auth::user();
//         $namaDonatur = $user->nama;
//         $kontak = $user->email;
//         $idUser = $user->id;
//     } else {
//         $request->validate([
//             'nama_donatur' => 'required|string|max:100',
//             'kontak' => 'required|string|max:50',
//         ]);
//         $namaDonatur = $request->nama_donatur;
//         $kontak = $request->kontak;
//         $idUser = null;
//     }

    //     $donasi = Donasi::create([
//         'id_user' => $idUser,
//         'id_bencana' => $donasiBarang['id_bencana'],
//         'nama_barang' => $donasiBarang['nama_barang'],
//         'kategori_barang' => $donasiBarang['kategori_barang'],
//         'kondisi_barang' => $donasiBarang['kondisi_barang'],
//         'deskripsi' => $donasiBarang['deskripsi'] ?? null,
//         'nama_donatur' => $namaDonatur,
//         'kontak' => $kontak,
//         'status' => 'pending',
//     ]);

    //     session()->forget('donasi_barang');

    //     return redirect()->route('donasi.history')->with('success', 'Donasi berhasil dikirim!');
// }

    //     public function statusDonasi($id)
// {
//     $donasi = Donasi::where('id', $id)
//         ->where(function ($q) {
//             $q->where('id_user', Auth::id())
//               ->orWhere('kontak', request()->user()?->email);
//         })
//         ->firstOrFail();

    //     return redirect()->route('donasi.history')->with('success', 'Terima Kasih, Donasi Kamu Terkirim!');

    // }
    public function historyDonasi()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk melihat history donasi.');
        }
        // ambil data donasi berdasarkan id_user
        $donasi = Donasi::where('id_user', Auth::user()->id_user)->get();

        return view('tugasBesar.historyDonasi', compact('donasi'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string',
            'deskripsi_produk' => 'required|string',
            'gambar_produk' => 'nullable|string',
        ]);

        Produk::create($request->only('nama_produk', 'deskripsi_produk', 'gambar_produk'));

        return redirect('/admin/produk_admin')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function landing_page()
    {
        return view('landing_page');
    }
    public function index()
    {
        return view('tugasBesar.about');
    }
    public function user()
    {
        return view('tugasBesar.user');
    }
    public function donasiForm($id_bencana)
    {
        $bencana = Bencana::findOrFail($id_bencana);
        return view('tugasBesar.donasi', compact('bencana'));
    }

    // Admin Dashboard
    public function adminDashboard()
    {
        // Only admin can access
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak. Anda harus login sebagai admin.');
        }

        $totalDonasi = Donasi::count();
        $donasiPending = Donasi::where('status', 'pending')->count();
        $totalBencana = Bencana::count();
        $recentDonasi = Donasi::orderBy('id_donasi', 'desc')->take(5)->get(); // Fixed: use id_donasi instead of created_at

        return view('admin.dashboard', compact('totalDonasi', 'donasiPending', 'totalBencana', 'recentDonasi'));
    }

    // User Dashboard
    public function userDashboard()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        $bencana = Bencana::orderBy('id_bencana', 'desc')->take(6)->get();

        // Enhanced stats
        $totalDonasi = Donasi::where('id_user', $user->id_user)->count();
        $pendingDonasi = Donasi::where('id_user', $user->id_user)->where('status', 'pending')->count();
        $diterimaDonasi = Donasi::where('id_user', $user->id_user)->where('status', 'diterima')->count();
        $recentDonasi = Donasi::where('id_user', $user->id_user)
            ->orderBy('id_donasi', 'desc')
            ->take(5)
            ->get();

        return view('tugasBesar.userDashboard', compact('bencana', 'totalDonasi', 'pendingDonasi', 'diterimaDonasi', 'recentDonasi'));
    }

    // ===== USER PROFILE MANAGEMENT =====

    public function userProfile()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function userProfileUpdate(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email,' . Auth::user()->id_user . ',id_user',
            'kontak' => 'required|string|max:50',
            'alamat' => 'required|string'
        ]);

        $user = Auth::user();
        $user->update($request->only(['nama', 'email', 'kontak', 'alamat']));

        return redirect()->back()->with('success', 'Profile berhasil diupdate');
    }

    public function userPasswordUpdate(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:3|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password lama salah']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diubah');
    }

    public function userDonasiDetail($id)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $donasi = Donasi::with('bencana')
            ->where('id_user', Auth::user()->id_user)
            ->where('id_donasi', $id)
            ->firstOrFail();

        return view('user.donasi_detail', compact('donasi'));
    }

    // ===== ADMIN PROFILE MANAGEMENT =====

    public function adminProfile()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function adminProfileUpdate(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email,' . Auth::user()->id_user . ',id_user',
            'kontak' => 'required|string|max:50',
            'alamat' => 'required|string'
        ]);

        $user = Auth::user();
        $user->update($request->only(['nama', 'email', 'kontak', 'alamat']));

        return redirect()->back()->with('success', 'Profile berhasil diupdate');
    }

    public function adminPasswordUpdate(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:3|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password lama salah']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diubah');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Berhasil logout');
    }

    // ===== ADMIN DONATION MANAGEMENT =====

    public function adminDonasi(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $status = $request->get('status', 'all');
        $query = Donasi::with('bencana');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $donasi = $query->orderBy('id_donasi', 'desc')->paginate(20);

        return view('admin.donasi', compact('donasi', 'status'));
    }

    public function adminDonasiDetail($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $donasi = Donasi::with('bencana')->findOrFail($id);
        return view('admin.donasi_detail', compact('donasi'));
    }

    public function adminDonasiApprove($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $donasi = Donasi::findOrFail($id);
        $donasi->status = 'diterima';
        $donasi->save();

        return redirect()->back()->with('success', 'Donasi telah disetujui');
    }

    public function adminDonasiReject($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $donasi = Donasi::findOrFail($id);
        $donasi->status = 'ditolak';
        $donasi->save();

        return redirect()->back()->with('success', 'Donasi telah ditolak');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    // ===== ADMIN BENCANA MANAGEMENT =====

    public function adminBencana()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $bencana = Bencana::orderBy('id_bencana', 'desc')->get();
        return view('admin.bencana', compact('bencana'));
    }

    public function adminBencanaCreate()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        return view('admin.bencana_create');
    }

    public function adminBencanaStore(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'bencana' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar_bencana' => 'nullable|string|max:100'
        ]);

        Bencana::create($request->all());

        return redirect()->route('admin.bencana')->with('success', 'Bencana berhasil ditambahkan');
    }

    public function adminBencanaEdit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $bencana = Bencana::findOrFail($id);
        return view('admin.bencana_edit', compact('bencana'));
    }

    public function adminBencanaUpdate(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'bencana' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar_bencana' => 'nullable|string|max:100'
        ]);

        $bencana = Bencana::findOrFail($id);
        $bencana->update($request->all());

        return redirect()->route('admin.bencana')->with('success', 'Bencana berhasil diupdate');
    }

    public function adminBencanaDelete($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $bencana = Bencana::findOrFail($id);
        $bencana->delete();

        return redirect()->route('admin.bencana')->with('success', 'Bencana berhasil dihapus');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $produk = Produk::findOrFail($id);
        return view('admin.produk_edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi_produk' => 'nullable|string',
            'Jumlah_produk' => 'required|integer',
            'gambar_produk' => 'nullable|string|max:255'
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->only(['nama_produk', 'deskripsi_produk', 'Jumlah_produk', 'gambar_produk']));

        return redirect('/admin/produk_admin')->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect('/admin/produk_admin')->with('success', 'Produk berhasil dihapus');
    }
}
