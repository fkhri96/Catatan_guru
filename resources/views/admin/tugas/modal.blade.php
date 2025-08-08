
<div class="modal fade" id="modalDelete{{ $tugas->id }}" tabindex="-1" aria-labelledby="modalDeleteLabel{{ $tugas->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('tugas.destroy', $tugas->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalDeleteLabel{{ $tugas->id }}">Hapus Tugas</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    Yakin ingin menghapus tugas:
                    <strong>"{{ $tugas->tugas }}"</strong> dari <strong>{{ $tugas->user->nama }}</strong>?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
