@extends('layouts.admin')

@section('title', 'Kelola Pelanggan')
@section('header-title', 'Manajemen Pelanggan')

@section('content')
<style>
    /* 
       Semua style yang dibutuhkan (.content-box, .content-table, .btn-action, dll.) 
       seharusnya sudah ada di file CSS Anda atau di view lain. 
       Namun, untuk memastikan semuanya ada, kita bisa definisikan ulang di sini.
       Anda bisa memindahkan style ini ke file CSS terpusat nanti.
    */
    .content-box {
        background-color: var(--bg-sidebar);
        padding: 25px;
        border-radius: 8px;
    }
    .content-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    .content-box-header h3 {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
    }
    .content-table {
        width: 100%;
        border-collapse: collapse;
    }
    .content-table th, .content-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
    }
    .content-table th {
        background-color: var(--bg-main);
        font-family: 'Montserrat', sans-serif;
    }
    .content-table tbody tr:hover {
        background-color: var(--bg-content);
    }
    .action-buttons a, .action-buttons button {
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 5px;
        margin-right: 5px;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s ease;
    }
    .btn-edit { background-color: #3498db; }
    .btn-edit:hover { background-color: #2980b9; }
    .btn-delete { background-color: #e74c3c; }
    .btn-delete:hover { background-color: #c0392b; }
    .empty-state { text-align: center; padding: 40px; color: var(--text-secondary); }
</style>

<div class="content-box">
    <div class="content-box-header">
        <h3>Daftar Pelanggan Terdaftar</h3>
        <a href="{{ route('pelanggan.create') }}" class="btn-action"><i class="fas fa-user-plus"></i> Tambah Pelanggan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="background-color: #27ae60; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <table class="content-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th width="150px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelanggans as $pelanggan)
            <tr>
                <td>#{{ $pelanggan->idpelanggan }}</td>
                <td>{{ $pelanggan->namapelanggan }}</td>
                <td>{{ $pelanggan->notelp ?? '-' }}</td>
                <td>{{ Str::limit($pelanggan->alamat, 30, '...') ?? '-' }}</td> {{-- Batasi panjang alamat agar tidak merusak tabel --}}
                <td class="action-buttons">
                    <a href="{{ route('pelanggan.edit', $pelanggan->idpelanggan) }}" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <form action="{{ route('pelanggan.destroy', $pelanggan->idpelanggan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="empty-state">Belum ada data pelanggan. Silakan tambahkan pelanggan baru.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection