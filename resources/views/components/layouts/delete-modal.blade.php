<div class="modal fade" id="customDeleteModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0" style="border-radius:1rem; box-shadow:0 20px 60px rgba(15,23,42,0.15);">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10"
                         style="width:44px; height:44px; flex-shrink:0;">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                    </div>
                    <h6 class="modal-title fw-bold mb-0" id="deleteModalTitle">Konfirmasi Hapus</h6>
                </div>
            </div>
            <div class="modal-body px-4 py-3">
                <p id="deleteModalMessage" class="text-muted mb-0 ms-1" style="padding-left:56px;"></p>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-danger rounded-pill px-4">
                    <i class="bi bi-trash me-1"></i> Ya, Hapus Data
                </button>
            </div>
        </div>
    </div>
</div>
