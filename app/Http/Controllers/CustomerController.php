<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /** 
     * Display a listing of the resource. 
     */
    public function index()
    {
        $customer = Customer::orderBy('updated_at', 'desc')->get();
        return view('backend.v_customer.index', [
            'judul' => 'Data Customer',
            'index' => $customer
        ]);
    }

    /** 
     * Show the form for creating a new resource. 
     */
    public function create()
    {
        return view('backend.v_customer.create', [
            'judul' => 'Tambah Customer',
        ]);
    }

    /** 
     * Store a newly created resource in storage. 
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'nama' => 'required|max:255',
        'email' => 'required|max:255|email|unique:customers',
        'hp' => 'required|min:10|max:13',
        'password' => 'required|min:4|confirmed',
        'foto' => 'image|mimes:jpeg,jpg,png,gif|file|max:10240',
    ], [
        'foto.image' => 'Format gambar harus jpeg, jpg, png, atau gif.',
        'foto.max' => 'Ukuran maksimal gambar 10 MB.',
    ]);

    // Set status default
    $validatedData['status'] = 1;

    // Upload foto (jika ada)
    if ($request->file('foto')) {
        $file = $request->file('foto');
        $extension = $file->getClientOriginalExtension();
        $fileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
        $directory = 'storage/img-customer/';
        ImageHelper::uploadAndResize($file, $directory, $fileName, 385, 400);
        $validatedData['foto'] = $fileName;
    }

    // Validasi kombinasi password
    $password = $request->input('password');
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'; // huruf kecil, besar, angka, simbol

    if (preg_match($pattern, $password)) {
        $validatedData['password'] = Hash::make($validatedData['password']);
        Customer::create($validatedData);
        return redirect()->route('backend.customer.index')->with('success', 'Customer berhasil ditambahkan!');
    } else {
        return redirect()->back()->withErrors([
            'password' => 'Password harus terdiri dari huruf besar, huruf kecil, angka, dan simbol.'
        ]);
    }
}


    /** 
     * Show the form for editing the specified resource. 
     */
    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('backend.v_customer.edit', [
            'judul' => 'Ubah Customer',
            'edit' => $customer
        ]);
    }

    /** 
     * Update the specified resource in storage. 
     */
    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $rules = [
            'nama' => 'required|max:255',
            'hp' => 'required|min:10|max:13',
            'status' => 'required',
            'foto' => 'image|mimes:jpeg,jpg,png,gif|file|max:10240',
        ];

        if ($request->email != $customer->email) {
            $rules['email'] = 'required|max:255|email|unique:customers';
        }

        $validatedData = $request->validate($rules, [
            'foto.image' => 'Format gambar harus jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran maksimal gambar 10 MB.',
        ]);

        // Ganti foto lama kalau ada upload baru
        if ($request->file('foto')) {
            if ($customer->foto) {
                $oldImagePath = public_path('storage/img-customer/') . $customer->foto;
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory = 'storage/img-customer/';
            ImageHelper::uploadAndResize($file, $directory, $fileName, 385, 400);
            $validatedData['foto'] = $fileName;
        }

        $customer->update($validatedData);

        return redirect()->route('backend.customer.index')->with('success', 'Data customer berhasil diperbarui!');
    }


    /** 
     * Remove the specified resource from storage. 
     */
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        if ($customer->foto) {
            $oldImagePath = public_path('storage/img-customer/') . $customer->foto;
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $customer->delete();
        return redirect()->route('backend.customer.index')->with('success', 'Data berhasil dihapus!');
    }

    /** 
     * Tambahan (kalau nanti mau laporan Customer juga) 
     */
    public function formCustomer()
    {
        return view('backend.v_customer.form', [
            'judul' => 'Laporan Data Customer',
        ]);
    }

    public function cetakCustomer(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_awal.required' => 'Tanggal awal harus diisi.',
            'tanggal_akhir.required' => 'Tanggal akhir harus diisi.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh lebih kecil dari tanggal awal.',
        ]);

        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $query = Customer::whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])->orderBy('id', 'desc');
        $customer = $query->get();

        return view('backend.v_customer.cetak', [
            'judul' => 'Laporan Customer',
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'cetak' => $customer,
        ]);
    }
}
