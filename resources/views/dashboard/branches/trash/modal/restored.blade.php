<div class="modal fade rtl" id="restoredBrancheModal" tabindex="-1" aria-labelledby="restoredBrancheModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="restoredBrancheModalLabel">
                    Restored Branche
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <h4 class="fw-bold mb-3">Are you sure you want to restore the {{ $branch->name }}</h4>
                <i class="fa fa-exclamation-triangle text-warning fa-2x mb-3" aria-hidden="true"></i>
                <form id="FormDeleteBrancheModel" data-csrf="{{ csrf_token() }}"
                    action="{{ route('branches.trashed.restored', $branch->id) }}" method="POST">
                    @csrf
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <button id="deleteBrancheModalButton" type="submit" class="btn btn-info px-4">
                            Restored
                        </button>
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
