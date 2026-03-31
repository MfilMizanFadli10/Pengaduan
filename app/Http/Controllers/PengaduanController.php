<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Bidang;
use App\Models\Setting;

class PengaduanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    // Dashboard
    public function dashboard()
    {
        $total = Pengaduan::count();
        $sudah = Pengaduan::whereNotNull('balasan')->count();
        $belum = Pengaduan::whereNull('balasan')->count();
        $hariIni = Pengaduan::whereDate('created_at', today())->count();
        $pengaduanTerbaru = Pengaduan::latest()->take(5)->get();

        return view('admin.dashboard', compact('total','sudah','belum','hariIni','pengaduanTerbaru'));
    }

    // Data Pengaduan
    public function data(Request $request)
    {
        $query = Pengaduan::query();

        if($request->search){
            $query->where('nama','like','%'.$request->search.'%')
                  ->orWhere('judul','like','%'.$request->search.'%');
        }

        if($request->status == 'sudah'){
            $query->whereNotNull('balasan');
        } elseif($request->status == 'belum'){
            $query->whereNull('balasan');
        }

        $pengaduan = $query->latest()->paginate(10);
        return view('admin.data', compact('pengaduan'));
    }

    // Laporan
    public function laporan()
    {
        $laporan = Pengaduan::all();
        return view('admin.laporan', compact('laporan'));
    }

    // Arsip
    public function arsip()
    {
    $pengaduan = Pengaduan::whereNotNull('balasan')->latest()->paginate(10);

    return view('admin.arsip', compact('pengaduan'));
    }

    // Pengaturan
    public function pengaturan()
    {
        $setting = Setting::first();
        return view('admin.pengaturan', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first() ?? new Setting();
        $setting->nama_kampus = $request->nama_kampus;
        $setting->email_admin = $request->email_admin;
        $setting->tahun_akademik = $request->tahun_akademik;
        $setting->no_telepon = $request->no_telepon;
        $setting->alamat = $request->alamat;

        if($request->hasFile('logo')){
            $logo = $request->file('logo')->store('logo','public');
            $setting->logo = $logo;
        }

        $setting->save();
        return back()->with('success','Pengaturan berhasil disimpan!');
    }

    // Balas Pengaduan
    public function formBalas($id)
    {
        $data = Pengaduan::findOrFail($id);
        return view('admin.balas', compact('data'));
    }

    public function kirimBalasan(Request $request, $id)
    {
        $request->validate(['balasan'=>'required']);
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->balasan = $request->balasan;
        $pengaduan->save();

        return redirect('/admin/data')->with('success','Balasan berhasil dikirim!');
    }

    // Hapus Pengaduan
    public function hapus($id)
    {
        $data = Pengaduan::findOrFail($id);
        $data->delete();
        return redirect('/admin/data');
    }

    // Ubah Status
    public function ubahStatus($id, $status)
    {
        $data = Pengaduan::findOrFail($id);
        $data->status = $status;
        $data->save();
        return redirect('/admin/data');
    }

    /*
    |--------------------------------------------------------------------------
    | USER
    |--------------------------------------------------------------------------
    */

public function dashboardUser()
{
    $pengaduans = Pengaduan::all();

    $total = $pengaduans->count();
    $proses = $pengaduans->where('status', 'proses')->count();
    $selesai = $pengaduans->where('status', 'selesai')->count();

    return view('user.dashboard', compact('total','proses','selesai'));
}


    public function create()
{
    $bidangs = \App\Models\Bidang::all();
    $pengaduans = \App\Models\Pengaduan::with('bidang')->get();

    return view('user.pengaduan', compact('bidangs', 'pengaduans'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'judul'=>'required',
            'isi'=>'required',
            'bidang_id'=>'required',
            'foto'=>'sometimes|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = $request->hasFile('foto') ? $request->file('foto')->store('foto_pengaduan','public') : null;

        Pengaduan::create([
            'nama'=>$request->nama,
            'judul'=>$request->judul,
            'isi'=>$request->isi,
            'bidang_id'=>$request->bidang_id,
            'foto'=>$foto,
            'status'=>'pending'
        ]);

        return redirect('/pengaduan')->with('success','Pengaduan berhasil dikirim!');
    }

    public function cekPengaduan()
    {
        $data = Pengaduan::latest()->paginate(10);
        return view('user.cek_pengaduan', compact('data'));
    }
}