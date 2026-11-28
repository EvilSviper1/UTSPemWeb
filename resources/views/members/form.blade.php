@extends('layouts.app')

@section('content')
    <section class="form-card">
        <h1>{{ $member ? 'Edit biodata' : 'Tambah biodata' }}</h1>

        @if ($errors->any())
            <div class="validation-errors">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $member ? route('members.update', $member) : route('members.store') }}">
            @csrf
            @if ($member)
                @method('PUT')
            @endif

            <label>
                Nama
                <input type="text" name="name" value="{{ old('name', $member->name ?? '') }}" required>
            </label>

            <label>
                NIM
                <input type="text" name="nim" value="{{ old('nim', $member->nim ?? '') }}" required>
            </label>

            <label>
                Deskripsi
                <textarea name="description" rows="4" required>{{ old('description', $member->description ?? '') }}</textarea>
            </label>

            <label>
                URL foto
                <input type="url" name="photo" value="{{ old('photo', $member->photo ?? '') }}" placeholder="https://example.com/foto.jpg">
            </label>

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('members.index') }}">Batal</a>
                <button class="button button-save" type="submit">Simpan</button>
            </div>
        </form>
    </section>
@endsection
