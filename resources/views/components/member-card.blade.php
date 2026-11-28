<article class="member-card" id="team">
    <div class="member-photo">
        @if ($member->photo)
            <img src="{{ $member->photo }}" alt="Foto {{ $member->name }}">
        @else
            <div class="photo-placeholder" aria-label="Foto belum ditambahkan">
                <span>Foto</span>
            </div>
        @endif
    </div>

    <div class="member-info">
        <h2>{{ $member->name }}</h2>
        <p><strong>{{ $member->nim }}</strong> {{ $member->description }}</p>
    </div>

    <div class="card-actions">
        <a class="button button-edit" href="{{ route('members.edit', $member) }}">Edit</a>
        <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Hapus biodata ini?')">
            @csrf
            @method('DELETE')
            <button class="button button-delete" type="submit">Hapus</button>
        </form>
    </div>
</article>
