@extends('dashboard.layouts.app')
@section('title', __('title/title.BRANCHES'))

@section('content')
    {{-- Styles --}}
@section('styles')
    <link rel="stylesheet" href="{{ asset(path: 'css/branches/StyleBranches.css') }}">
    <link rel="stylesheet" href="{{ asset(path: 'css/Model/style.css') }}">
@endsection

<div class="container-fluid rtl">
    <div class="d-flex flex-wrap gap-4 justify-content-start">
        <div style="flex: 1 1 220px; max-width: 240px;" class="">
            <div id="btnAddBranch"
                class="card create-branch-card  d-flex flex-column justify-content-center align-items-center h-100"
                style="cursor: pointer;">
                <div class="card-body text-center p-4">
                    <i class="fas fa-plus-circle fa-2x mb-2 text-secondary"></i>
                    <p class="text-sm mb-0">{{ __('branhes/branhes.CREATE_BRANCH') }}</p>
                </div>
            </div>
        </div>

        @if ($branches->count() > 0)
            @foreach ($branches as $branche)
                <div data-id="{{ $branche->id }}" class="card-branche" style="flex: 1 1 220px; max-width: 240px;">
                    <div class="card h-100 shadow-sm">
                        <a href="{{ route('subscriber.index', $branche->id) }}" style="text-decoration: none;">
                            <!-- أضف رابط هنا -->
                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <h5 class="card-title mb-2">
                                    <span class="text-dark">
                                        {{ $branche->name }}
                                    </span>
                                </h5>
                                <div class="d-flex justify-content-between align-items-center mt-3 gap-4">
                                    <span
                                        class="card-subtitle">{{ __('branhes/branhes.BRANCH_NUMBER_SUBSCRIBERS') }}</span>
                                    <span class="badge bg-primary">{{ $branche->SubNumber }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        @else
            <div style="flex: 1 1 100%;">
                <div class="card bg-light border-dark border-2 rounded-3 shadow-sm">
                    <div class="card-body p-3 d-flex justify-content-center align-items-center">
                        <p class="text-dark">{{ __('branhes/branhes.NO_BRANCHES_FOUNDED') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<div id="modal-container"></div>

<div id="menu" style="
    position:absolute;
    display:none;
    padding:4px;"
    class="bg-white border rounded-3 shadow-lg">
    <div class="d-flex flex-column gap-2">

        <button class="edit-form-Employee" type="button" modal="true" data-id=""
            style="outline: none; background: transparent; border: none;">
            <i class="fas fa-edit text-primary"></i>
        </button>

        <button class="delete-form-Branche" type="button" modal="true" data-id=""
            style="outline: none; background: transparent; border: none;">
            <i class="fas fa-trash-alt text-danger"></i>
        </button>
    </div>
</div>




{{-- Scripts --}}
@section('scripts')
    <script>
        const cards = document.getElementsByClassName('card-branche');
        const menu = document.getElementById('menu');

        // تحويل HTMLCollection إلى Array
        Array.from(cards).forEach(card => {

            // كليك يمين على الكارد
            card.addEventListener('contextmenu', function(e) {
                e.preventDefault();

                menu.style.left = e.pageX + 'px';
                menu.style.top = e.pageY + 'px';
                menu.style.display = 'block';

                // لو محتاج بيانات الكارد
                console.log(this.dataset.id);
                menu.children[0].children[0].dataset.id = this.dataset.id;
                menu.children[0].children[1].dataset.id = this.dataset.id;
            });

        });

        // إخفاء القائمة عند أي كليك
        document.addEventListener('click', function() {
            menu.style.display = 'none';
        });


        function loadBrancheModalCreate() {
            console.log("Sending request...");
            $("#modal-container").html("");
            $("#spinner-overlay").removeClass("d-none");

            $.get(`/dashboard/modal/branches/create`, function(html) {
                    $("#modal-container").html(html);
                    const modal = new bootstrap.Modal(
                        document.getElementById("createBranchModal")
                    );
                    modal.show();
                })
                .fail(function(xhr, status, error) {
                    console.error("Error loading modal:", error);
                    console.error("XHR:", xhr);
                    console.error("Status:", status);
                })
                .always(function() {
                    console.log("Request completed.");
                    $("#spinner-overlay").addClass("d-none");
                });
        }



        function loadBrancheModalDelete(id) {
            console.log("Sending request...");
            $("#modal-container").html("");
            $("#spinner-overlay").removeClass("d-none");

            $.get(`/dashboard/modal/branches/delete/${id}`, function(html) {
                    $("#modal-container").html(html);
                    const modal = new bootstrap.Modal(
                        document.getElementById("deleteBrancheModal")
                    );
                    modal.show();
                })
                .fail(function(xhr, status, error) {
                    console.error("Error loading modal:", error);
                    console.error("XHR:", xhr);
                    console.error("Status:", status);
                })
                .always(function() {
                    console.log("Request completed.");
                    $("#spinner-overlay").addClass("d-none");
                });
        }

        $(document).on("click", "#btnAddBranch", function() {
            loadBrancheModalCreate();
        });

        $(document).on("click", ".delete-form-Branche", function() {
            const id = this.dataset.id;
            console.log("ID =>", id)
            loadBrancheModalDelete(id);
        });
    </script>
@endsection
@endsection
