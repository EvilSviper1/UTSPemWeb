@extends('layouts.app')

@section('content')
    <section class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3" id="features" aria-label="Daftar anggota">
        <div class="col">
            <a class="card add-member-card h-100 d-flex align-items-center justify-content-center border-0 shadow-sm text-decoration-none"
                href="{{ route('members.create') }}" aria-label="Tambah biodata">
                <span class="add-member-plus align-self-center flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-75 text-white">
                    +
                </span>
            </a>
        </div>

        @forelse ($members as $member)
            <div class="col">
                @include('components.member-card', ['member' => $member])
            </div>
        @empty
            <div class="col">
                <div class="card add-member-card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-center text-center">
                        <p class="text-body-secondary mb-0">
                            Belum ada biodata anggota. Pilih <strong>Tambah biodata</strong> untuk mulai mengisi.
                        </p>
                    </div>
                </div>
            </div>
        @endforelse
    </section>
@endsection
