@extends('layouts.admin')

@section('content')

<div class="container mt-4">
    <h3>Balas Pengaduan</h3>

    <div class="card p-3 mb-3">
        <p><strong>Nama:</strong> {{ $data->nama }}</p>
        <p><strong>Judul:</strong> {{ $data->judul }}</p>
        <p><strong>Isi:</strong> {{ $data->isi }}</p>
    </div>

    <form action="/admin/balas/{{ $data->id }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Balasan</label>
            <textarea name="balasan" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Kirim Balasan
        </button>

        <a href="/admin/data" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

@endsection