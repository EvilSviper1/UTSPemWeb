@extends('layouts.app')

@section('content')
    <section class="member-grid" id="features" aria-label="Daftar anggota">
        <a class="add-card" href="{{ route('members.create') }}" aria-label="Tambah biodata">
            <span class="plus">+</span>
        </a>

        @foreach ($members as $member)
            @include('components.member-card', ['member' => $member])
        @endforeach
    </section>
@endsection
