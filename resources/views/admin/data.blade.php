@extends('layouts.admin')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">Data Pengaduan</h2>

    {{-- SEARCH & FILTER --}}
    <form method="GET" action="{{ url('admin/data') }}" class="row mb-3">

        <div class="col-md-4">
            <input type="text" 
                   name="search" 
                   class="form-control"
                   placeholder="Cari nama atau judul..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="">-- Semua Status --</option>
                <option value="sudah" {{ request('status')=='sudah'?'selected':'' }}>
                    Sudah Dibalas
                </option>
                <option value="belum" {{ request('status')=='belum'?'selected':'' }}>
                    Belum Dibalas
                </option>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                🔍 Filter
            </button>
        </div>

    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Judul</th>
                <th>Bidang</th>
                <th>Isi</th>
                <th>Foto</th>
                <th>Status</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengaduan as $index => $item)
            <tr>
                <td class="text-center">
                    {{ $pengaduan->firstItem() + $index }}
                </td>

                <td>{{ $item->nama }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->bidang->nama ?? '-' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($item->isi, 50) }}</td>

                <td class="text-center">
                    @if($item->foto)
                        <img src="{{ asset('storage/'.$item->foto) }}" width="70" class="img-thumbnail">
                    @else
                        -
                    @endif
                </td>

                <td>
                    <strong>{{ ucfirst($item->status ?? 'pending') }}</strong>
                    <br><br>

                    <a href="{{ url('admin/status/'.$item->id.'/diproses') }}" 
                       class="btn btn-sm btn-primary">
                        Diproses
                    </a>

                    <a href="{{ url('admin/status/'.$item->id.'/selesai') }}" 
                       class="btn btn-sm btn-success">
                        Selesai
                    </a>
                </td>

                <td class="text-center">
                    <a href="/admin/balas/{{ $item->id }}" 
                       class="btn btn-sm btn-primary">
                        Balas
                    </a>

                    <form action="/admin/hapus/{{ $item->id }}" 
                          method="POST" 
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada pengaduan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $pengaduan->withQueryString()->links() }}
    </div>

</div>

@endsection