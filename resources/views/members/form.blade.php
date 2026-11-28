@extends('layouts.app')

@section('content')
    <section class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h4 mb-0">{{ $member ? 'Edit biodata' : 'Tambah biodata' }}</h1>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <strong>Periksa kembali data berikut:</strong>
                            <ul class="mb-0 mt-2">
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

                        <div class="mb-3">
                            <label class="form-label" for="name">Nama</label>
                            <input class="form-control" id="name" type="text" name="name"
                                value="{{ old('name', $member->name ?? '') }}" maxlength="100" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="nim">NIM</label>
                            <input class="form-control" id="nim" type="text" name="nim" inputmode="numeric"
                                pattern="[0-9]{1,20}" maxlength="20"
                                value="{{ old('nim', $member->nim ?? '') }}" required>
                            <div class="form-text">Masukkan NIM berupa angka (maksimal 20 digit).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="description">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="4"
                                maxlength="255" required>{{ old('description', $member->description ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="photo">URL foto <span class="text-body-secondary">(opsional)</span></label>
                            <input class="form-control" id="photo" type="url" name="photo"
                                value="{{ old('photo', $member->photo ?? '') }}" maxlength="2048"
                                placeholder="https://example.com/foto.jpg">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="{{ route('members.index') }}">Batal</a>
                            <button class="btn btn-primary" type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
