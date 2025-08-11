@props([
    'subscribersAll' => null,
    'subscribersInPage'=> null,
    'branches'=>null,
    'employees'=>null
])

<div class="card mb-4 ">
    <div class="card-header pb-0">
        <div class="row align-items-center mb-2">
            <div class="col-12 mt-2 col-md-8 d-flex gap-3 flex-wrap">
                @if($subscribersInPage !== null)
                <button data-bs-toggle="modal" data-bs-target="#createSubscriberModal" type="button" class="btn btn-primary d-flex align-items-center">
                    <i class="fas fa-user-plus me-2"></i> {{ __('serchTool/serchTool.ADD_SUBSCRIBER') }}
                </button>
                @endif

                @if($employees !== null)
                <a href="{{ route('employee.create') }}" class="btn btn-primary d-flex align-items-center">
                    <i class="fas fa-user-plus me-2"></i> {{ __('serchTool/serchTool.ADD_EMPLOYEE') }}
                </a>
                @endif



                <button type="button" class="btn btn-info d-flex align-items-center" onclick="printTable()">
                    <i class="fas fa-print me-2"></i> {{ __('serchTool/serchTool.PRINT') }}
                </button>
            </div>


            <div class="col-12 col-md-4 mt-2 gap-3 d-flex justify-content-end" id="right-filter">
                <button class="btn btn-secondary d-flex align-items-center" type="button" onclick="toggleSearch()">
                    <i class="fas fa-filter me-2"></i> {{ __('serchTool/serchTool.FILTER') }}
                </button>

                @if($subscribersAll !== null)
                <span title="{{ __('serchTool/serchTool.TOTAL_MEMBER_IN_GYM') }}" class="btn btn-primary text-white d-flex align-items-center py-2 px-3">
                    <i class="fas fa-users me-2"></i> {{ $subscribersAll }}
                </span>
                @endif

                @if($subscribersInPage !== null)
                <span title="{{ __('serchTool/serchTool.TOTAL_IN_PAGE') }}" class="btn btn-primary text-white d-flex align-items-center py-2 px-3">
                    <i class="fas fa-users-cog me-2"></i> {{ $subscribersInPage }}
                </span>
                @endif
            </div>
        </div>
    </div>
    <!-- ============ Search Tool =============== -->
    <div id="search-form" class="search-tool-hide rtl">
        <form action="{{ URL::current() }}" method="GET" class="row gy-3">
            {{-- حقل الاسم --}}
            @if($subscribersInPage !== null)
            <div class="col-md-6 col-lg-4 col-12">
                <div class="d-flex align-items-stretch gap-2">
                    <input type="text" name="name" class="form-control" value="{{ request('name') }}" placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_NAME') }}">
                    <button type="submit" name="search_by" value="name" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            {{-- حقل الهاتف --}}
            <div class="col-md-6 col-lg-8 col-12">
                <div class="d-flex align-items-stretch gap-2">
                    <input type="text" name="phone" class="form-control" value="{{ request('phone') }}" placeholder="{{ __('serchTool/serchTool.SEARCH_BY_PHONE') }}">
                    <button type="submit" name="search_by" value="phone" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            {{-- حقل الكود --}}
            <div class="col-md-6 col-lg-6 col-12">
                <div class="d-flex align-items-stretch gap-2">
                    <input type="text" name="code" class="form-control" value="{{ request('code') }}" placeholder="{{ __('serchTool/serchTool.SEARCH_BY_CODE') }}">
                    <button type="submit" name="search_by" value="code" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            {{-- النوع --}}
            <div class="col-md-6 col-lg-4 col-12">
                <div class="d-flex align-items-stretch gap-2">
                    <select name="Gender" class="form-control">
                        <option value="" disabled {{ request('Gender') ? '' : 'selected' }}>{{ __('serchTool/serchTool.ALL') }}</option>
                        <option value="male" {{ request('Gender') == 'male' ? 'selected' : '' }}>{{ __('serchTool/serchTool.MALE') }}</option>
                        <option value="female" {{ request('Gender') == 'female' ? 'selected' : '' }}>{{ __('serchTool/serchTool.FEMALE') }}</option>
                    </select>
                    <button type="submit" name="search_by" value="gender" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            @endif
            @if($employees !== null)
            <div class="col-md-6 col-lg-4 col-12">
                <div class="d-flex align-items-stretch gap-2">
                    <input type="text" name="name" class="form-control" value="{{ request('name') }}" placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_NAME') }}">
                    <button type="submit" name="search_by" value="name" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            @endif
            {{-- فرع --}}
            @if($branches !== null)
            <div class="col-md-6 col-lg-6 col-12">
                <div class="d-flex align-items-stretch gap-2">
                    <select name="branche" class="form-control">
                        <option value="" selected disabled>{{ __('serchTool/serchTool.SELECT_BRANCH') }}</option>
                        @foreach ($branches as $branche)
                        <option value="{{ $branche->id }}" {{ request('branche') == $branche->id ? 'selected' : '' }}>{{ $branche->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" name="search_by" value="branche" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            @endif

            <div class="col-12 col-lg-2 text-end">
                <button type="reset" onclick="location.href='{{ URL::current() }}'" class="btn btn-outline-secondary">
                    <i class="fas fa-redo-alt"></i>
                </button>
            </div>
        </form>
    </div>
</div>