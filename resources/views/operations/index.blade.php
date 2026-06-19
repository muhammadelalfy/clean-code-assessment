@extends('layouts.app')
@section('title', 'الرصيد - منصة باشونورز')
@section('page-title', 'العمليات المالية')

@section('content')
<x-container maxWidth="1200px">
    <div class="inner-container" style="max-width: 700px; margin: 0 auto;">
        
        <x-balance-card label="إجمالي الرصيد" />

        <div class="operations-parent-card">
            <div id="operations-list">
                <x-loading-spinner size="default" text="جاري تحميل العمليات..." />
            </div>

            <div id="pagination-container" class="pagination-container"></div>
        </div>
    </div>
</x-container>
@endsection

@include('operations.partials.modal')
