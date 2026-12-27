<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\JenisTransaksi;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    /**
     * Tampilkan Data Bank (Mockup 6)
     */
    public function bankIndex()
    {
        $banks = Bank::latest()->paginate(10);
        return view('master.bank.index', compact('banks'));
    }

    public function bankStore(Request $request)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:100',
            'no_rekening' => 'required|string|max:50',
            'atas_nama' => 'required|string|max:150',
        ]);

        Bank::create($request->all());

        return redirect()->route('master.bank')->with('success', 'Data Bank berhasil ditambahkan.');
    }

    public function bankUpdate(Request $request, $id)
    {
        $bank = Bank::findOrFail($id);
        $request->validate([
            'nama_bank' => 'required|string|max:100',
            'no_rekening' => 'required|string|max:50',
            'atas_nama' => 'required|string|max:150',
        ]);

        $bank->update($request->all());

        return redirect()->route('master.bank')->with('success', 'Data Bank berhasil diperbarui.');
    }

    public function bankDestroy($id)
    {
        $bank = Bank::findOrFail($id);
        $bank->delete();

        return redirect()->route('master.bank')->with('success', 'Data Bank berhasil dihapus.');
    }

    /**
     * Tampilkan Kode Jenis Transaksi (Mockup 7)
     */
    public function jenisTransaksiIndex()
    {
        $jenisTransaksis = JenisTransaksi::latest()->paginate(10);
        return view('master.jenis_transaksi.index', compact('jenisTransaksis'));
    }

    public function jenisTransaksiStore(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|unique:jenis_transaksis,kode',
            'nama_jenis' => 'required|string|max:150',
            'nominal_default' => 'required|numeric|min:0',
        ]);

        JenisTransaksi::create($request->all());

        return redirect()->route('master.jenis-transaksi')->with('success', 'Kode Jenis Transaksi berhasil ditambahkan.');
    }

    public function jenisTransaksiUpdate(Request $request, $id)
    {
        $jt = JenisTransaksi::findOrFail($id);
        $request->validate([
            'kode' => 'required|string|unique:jenis_transaksis,kode,' . $jt->id,
            'nama_jenis' => 'required|string|max:150',
            'nominal_default' => 'required|numeric|min:0',
        ]);

        $jt->update($request->all());

        return redirect()->route('master.jenis-transaksi')->with('success', 'Kode Jenis Transaksi berhasil diperbarui.');
    }

    public function jenisTransaksiDestroy($id)
    {
        $jt = JenisTransaksi::findOrFail($id);
        $jt->delete();

        return redirect()->route('master.jenis-transaksi')->with('success', 'Kode Jenis Transaksi berhasil dihapus.');
    }
}
