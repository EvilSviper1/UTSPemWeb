@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="status">
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
