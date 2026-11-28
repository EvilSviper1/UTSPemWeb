<article class="card member-card h-100 shadow-sm">
    @if ($member->photo)
        <img class="card-img-top member-photo" src="{{ $member->photo }}" alt="Foto {{ $member->name }}">
    @else
        <div class="member-photo d-flex align-items-center justify-content-center bg-body-tertiary text-body-secondary"
            role="img" aria-label="Foto belum ditambahkan">
            Foto belum ditambahkan
        </div>
    @endif

    <div class="card-body">
        <h2 class="card-title fs-6 fw-bold text-lowercase mb-1">{{ $member->name }}</h2>
        <p class="card-text small text-body-secondary">
            <span class="text-body">{{ $member->nim }}</span>
            {{ $member->description }}
        </p>
    </div>

    <div class="card-footer mx-3 px-0 py-2 d-flex gap-2 bg-white">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('members.edit', $member) }}">Edit</a>
        <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Hapus biodata ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
        </form>
    </div>
</article>
