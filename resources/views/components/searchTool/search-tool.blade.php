@props([
    'SearchByBranch'=>false,
    'SearchByName'=>false,
    'SearchByPhone'=>false,
    'SearchByGender'=>false,
    'SearchByCode'=>false,
    'SearchByRange'=>false,
    'gender'=>[],
    'branches'=>[],
    'widthBranch'=>"col-md-6",
    'widthName'=>"col-md-6",
    'widthPhone'=>"col-md-6",
    'widthGender'=>"col-md-6",
    'widthCode'=>"col-md-6",
    'widthRange'=>"col-md-6",
])
<div class="row gy-2">


{{-- Name --}}
@if($SearchByName == true)
<div class="{{$widthName}}">
    <x-form.input
        id="SearchByName"
        name="SearchByName"
        placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_NAME') }}"
        value="{{ request('SearchByName') }}"
        prefix="<i class='fas fa-user'></i>"
        button="true"
        reset="true" />
</div>
@endif

{{-- Phone --}}
@if($SearchByPhone == true)
<div class="{{$widthPhone}}">
    <x-form.input
        id="SearchByPhone"
        name="SearchByPhone"
        placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_PHONE') }}"
        value="{{ request('SearchByPhone') }}"
        prefix="<i class='fas fa-phone'></i>"
        button="true"
        reset="true" />
</div>
@endif

{{-- Code --}}
@if($SearchByCode == true)
<div class="{{$widthCode}}">
    <x-form.input
        id="SearchByCode"
        name="SearchByCode"
        placeholder=" {{ __('serchTool/serchTool.SEARCH_BY_CODE') }}"
        value="{{ request('SearchByCode') }}"
        prefix="<i class='fas fa-barcode'></i>"
        button="true"
        reset="true" />
</div>
@endif

{{-- Gender --}}
@if($SearchByGender == true)
<div class="{{$widthGender}}">
<x-form.select
    id="SearchByGender"
    name="SearchByGender"
    default="true"
    :options="$gender"
    placeholder="{{ __('serchTool/serchTool.SELECT_GENDER') }}"
    prefix="<i class='fas fa-user'></i>"
    button="true"
    reset="true" />
</div>
@endif

{{-- Branch --}}
@if($SearchByBranch == true)
<div class="{{$widthBranch}}">
    <x-form.select
        id="SearchByBranch"
        name="SearchByBranch"
        :options="$branches"
        placeholder="{{ __('serchTool/serchTool.SELECT_BRANCH') }}"
        prefix="<i class='fas fa-building'></i>"
        button="true"
        reset="true" />
</div>
@endif
</div>