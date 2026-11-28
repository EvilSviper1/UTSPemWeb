@if (session('success'))
    <div class="alert" role="status">
        <span>{{ session('success') }}</span>
        <button type="button" aria-label="Tutup" onclick="this.parentElement.remove()">&times;</button>
    </div>
@endif
