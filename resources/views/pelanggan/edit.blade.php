@extends('layouts.admin')

@section('title', 'Edit Pelanggan')
@section('header-title', 'Edit Data Pelanggan')

@section('content')
<style>
    /* Anda bisa menggunakan style yang sama persis dengan halaman create */
    .form-wrapper { max-width: 600px; margin: auto; }
    .form-group { margin-bottom: 25px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-secondary); font-size: 1rem; }
    .form-control { width: 100%; padding: 14px; background-color: var(--bg-main); border: 1px solid var(--border-color); border-radius: 5px; color: var(--text-primary); font-size: 1rem; box-sizing: border-box; transition: border-color 0.3s ease; }
    .form-control:focus { outline: none; border-color: var(--accent-primary); }
    .radio-group { display: flex; gap: 20px; align-items: center; }
    .radio-group input[type="radio"] { margin-right: 8px; }
    .radio-group label { margin-bottom: 0; font-weight: normal; color: var(--text-primary); }
    .button-group { margin-top: 30px; display: flex; justify-content: flex-end; gap: 10px; }
</style>

<div class="content-box">
    <div class="content-box-header">
        <h3><i class="fas fa-user-edit"></i> Edit Pelanggan: {{ $pelanggan->namapelanggan }}</h3>
    </div>

    <div class="form-wrapper">
        {{-- PERBAIKAN: Action mengarah ke route 'pelanggan.update' dengan ID pelanggan --}}
        <form action="{{ route('pelanggan.update', $pelanggan->idpelanggan) }}" method="POST">
            @csrf
            @method('PUT') {{-- PENTING untuk proses update --}}
            
            <div class="form-group">
                <label for="namapelanggan">Nama Pelanggan</label>
                {{-- PERBAIKAN: 'value' diisi dengan data yang ada --}}
                <input type="text" id="namapelanggan" name="namapelanggan" class="form-control" 
                       value="{{ old('namapelanggan', $pelanggan->namapelanggan) }}" required>
            </div>
            
            <div class="form-group">
                <label for="notelp">Nomor Telepon</label>
                <input type="tel" id="notelp" name="notelp" class="form-control" 
                       value="{{ old('notelp', $pelanggan->notelp) }}">
            </div>
            
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" class="form-control" rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            </div>
            
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    {{-- PERBAIKAN: 'checked' akan ditambahkan jika nilainya sesuai --}}
                    <label for="pria">
                        <input type="radio" id="pria" name="jeniskelamin" value="1" @if(old('jeniskelamin', $pelanggan->jeniskelamin) == 1) checked @endif> Pria
                    </label>
                    <label for="wanita">
                        <input type="radio" id="wanita" name="jeniskelamin" value="0" @if(old('jeniskelamin', $pelanggan->jeniskelamin) == 0) checked @endif> Wanita
                    </label>
                </div>
            </div>
            
            <div class="button-group">
                <a href="{{ route('pelanggan.index') }}" class="btn-back">Batal</a>
                <button type="submit" class="btn-action"><i class="fas fa-save"></i> Update Pelanggan</button>
            </div>
        </form>
    </div>
</div>
@endsection