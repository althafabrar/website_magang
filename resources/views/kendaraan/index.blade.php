@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Kendaraan</h2>

    <a href="{{ route('kendaraan.create') }}" class="btn btn-primary mb-3">+ Tambah Kendaraan</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Polisi</th>
                <th>Merk</th>
                <th>Tipe</th>
                <th>Tahun</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kendaraan as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $k->nomor_polisi }}</td>
                    <td>{{ $k->merk }}</td>
                    <td>{{ $k->tipe }}</td>
                    <td>{{ $k->tahun }}</td>
                    <td>
                        @if($k->status == 'tersedia')
                            <span class="badge bg-success">Tersedia</span>
                        @elseif($k->status == 'dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @else
                            <span class="badge bg-secondary">Maintenance</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('kendaraan.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('kendaraan.destroy', $k->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada data kendaraan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
