@extends('layouts.admin')
@section('title', 'Tambah Meja')
@section('header-title', 'Tambah Meja Baru')

@section('content')
<div class="content-box" style="max-width: 600px; margin: auto;">
    <div class="content-box-header">
        <h3><i class="fas fa-plus-circle"></i> Formulir Meja Baru</h3>
    </div>
    <form action="{{ route('meja.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nomor_meja">Nomor Meja</label>
            <input type="text" id="nomor_meja" name="nomor_meja" class="form-control" placeholder="Contoh: Meja 1 atau V01" required>
        </div>
        <div class="form-group">
            <label for="status">Status Awal</label>
            <select id="status" name="status" class="form-control">
                <option value="tersedia">Tersedia</option>
                <option value="dipesan">Dipesan</option>
                <option value="perbaikan">Dalam Perbaikan</option>
            </select>
        </div>
        <div class="button-group" style="margin-top: 30px; display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('meja.index') }}" class="btn-back">Batal</a>
            <button type="submit" class="btn-action">Simpan Meja</button>
        </div>
    </form>
</div>
@endsection