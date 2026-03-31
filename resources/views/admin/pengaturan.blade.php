@extends('layouts.admin')

@section('content')


<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">⚙ Pengaturan Sistem</h5>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/admin/pengaturan" enctype="multipart/form-data">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Kampus</label>
                    <input type="text" name="nama_kampus" 
                           class="form-control"
                           value="{{ $setting->nama_kampus ?? '' }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Akademik</label>
                    <input type="text" name="tahun_akademik" 
                           class="form-control"
                           value="{{ $setting->tahun_akademik ?? '' }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Admin</label>
                    <input type="email" name="email_admin" 
                           class="form-control"
                           value="{{ $setting->email_admin ?? '' }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="no_telepon" 
                           class="form-control"
                           value="{{ $setting->no_telepon ?? '' }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Alamat Kampus</label>
                    <textarea name="alamat" 
                              class="form-control" rows="3">{{ $setting->alamat ?? '' }}</textarea>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Upload Logo Kampus</label>
                    <input type="file" name="logo" class="form-control">

                    @if(!empty($setting->logo))
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $setting->logo) }}" 
                                 width="120" 
                                 class="img-thumbnail">
                        </div>
                    @endif
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                💾 Simpan Pengaturan
            </button>

        </form>

    </div>
</div>

@endsection