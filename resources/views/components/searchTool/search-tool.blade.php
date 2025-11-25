@props([
    'SearchByBranch' => false,
    'SearchByName' => false,
    'SearchByPhone' => false,
    'SearchByGender' => false,
    'SearchByCode' => false,
    'SearchByRange' => false,
    'SearchByDateFrom' => false,
    'SearchByDateTo' => false,
    'SearchByAmountDue' => false,
    'SearchByPaidSalary' => false,
    'gender' => [],
    'branches' => [],
    'widthBranch' => 'col-md-6',
    'widthName' => 'col-md-6',
    'widthPhone' => 'col-md-6',
    'widthGender' => 'col-md-6',
    'widthCode' => 'col-md-6',
    'widthRange' => 'col-md-6',
    'widthDateFrom' => 'col-md-6',
    'widthDateTo' => 'col-md-6',
    'widthAmountDue' => 'col-md-6',
    'widthPaidSalary' => 'col-md-6',
])
<div class="row gy-2">


    {{-- Name --}}
    @if ($SearchByName == true)
        <div class="{{ $widthName }}">
            <x-form.input id="SearchByName" name="SearchByName"
                placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_NAME') }}" value="{{ request('SearchByName') }}"
                prefix="<i class='fas fa-user'></i>" button="true" reset="true" />
        </div>
    @endif

    {{-- Phone --}}
    @if ($SearchByPhone == true)
        <div class="{{ $widthPhone }}">
            <x-form.input id="SearchByPhone" name="SearchByPhone"
                placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_PHONE') }}" value="{{ request('SearchByPhone') }}"
                prefix="<i class='fas fa-phone'></i>" button="true" reset="true" />
        </div>
    @endif

    {{-- Code --}}
    @if ($SearchByCode == true)
        <div class="{{ $widthCode }}">
            <x-form.input id="SearchByCode" name="SearchByCode"
                placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_CODE') }}" value="{{ request('SearchByCode') }}"
                prefix="<i class='fas fa-barcode'></i>" button="true" reset="true" />
        </div>
    @endif

    {{-- Gender --}}
    @if ($SearchByGender == true)
        <div class="{{ $widthGender }}">
            <x-form.select id="SearchByGender" name="SearchByGender" default="true" :options="$gender"
                placeholder="{{ __('serchTool/serchTool.SELECT_GENDER') }}" prefix="<i class='fas fa-user'></i>"
                button="true" reset="true" />
        </div>
    @endif

    {{-- Branch --}}
    @if ($SearchByBranch == true)
        <div class="{{ $widthBranch }}">
            <x-form.select id="SearchByBranch" name="SearchByBranch" :options="$branches"
                placeholder="{{ __('serchTool/serchTool.SELECT_BRANCH') }}" prefix="<i class='fas fa-building'></i>"
                button="true" reset="true" />
        </div>
    @endif

    {{-- Data From --}}
    @if ($SearchByDateFrom == true)
        <div class="{{ $widthDateFrom }}">
            <x-form.input type="date" id="SearchByDateFrom" name="SearchByDateFrom"
                placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_DATE_FROM') }}"
                value="{{ request('SearchByDateFrom') }}" prefix="<i class='fas fa-calendar'></i>" button="true"
                reset="true" />
        </div>
    @endif

    {{-- Data To --}}
    @if ($SearchByDateTo == true)
        <div class="{{ $widthDateTo }}">
            <x-form.input type="date" id="SearchByDateTo" name="SearchByDateTo"
                placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_DATE_TO') }}"
                value="{{ request('SearchByDateTo') }}" prefix="<i class='fas fa-calendar'></i>" button="true"
                reset="true" />
        </div>
    @endif


    {{-- Ammount Due --}}
    @if ($SearchByAmountDue == true)
        <div class="{{ $widthAmountDue }}">
            <x-form.input id="SearchByAmountDue" name="SearchByAmountDue"
                placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_AMOUNT_DUE') }}"
                value="{{ request('SearchByAmountDue') }}" prefix="<i class='fas fa-money-check'></i>" button="true"
                reset="true" />
        </div>
    @endif

    {{-- Paid Salary --}}

    @if ($SearchByPaidSalary == true)
        <div class="{{ $widthPaidSalary }}">
            <x-form.input id="SearchByPaidSalary" name="SearchByPaidSalary"
                placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_PAID_SALARY') }}"
                value="{{ request('SearchByPaidSalary') }}" prefix="<i class='fas fa-money-check'></i>" button="true"
                reset="true" />
        </div>
    @endif

</div>
