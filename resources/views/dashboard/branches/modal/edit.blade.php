<!-- Modal for Creating a Branch -->
<div class="modal fade" id="editBranchModal" tabindex="-1" aria-labelledby="editBranchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title" id="editBranchModalLabel">{{ __('branhes/branhes.Edit New Branch') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('branches.update', $branch->id) }}" method="POST" class="rtl">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <x-form.label id="name" label="{{ __('branhes/branhes.BRANCH_NAME') }}" />
                        <x-Form.input
                            id="name"
                            name="name"
                            placeholder="{{ __('branhes/branhes.BRANCH_NAME') }}"
                            type="text"
                            required
                            class="form-control"
                            value="{{ old('name', $branch->name) }}"
                            prefix='<i class="fa-solid fa-hotel"></i>'
                        />
                        <span id="error-name" class="invalid-feedback"></span>
                    </div>
                </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('branhes/branhes.CANCEL') }}
                        </button>
                        <button type="submit" class="btn btn-primary">
                            {{ __('branhes/branhes.update') }}
                        </button>
                    </div>
                </form>
        </div>
    </div>
</div>
