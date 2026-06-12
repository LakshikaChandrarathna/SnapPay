@extends('layout.master')


@section('page_heading', 'Dashboard Overview')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white p-6 rounded-xl border border-gray-200/60 shadow-sm">
            <p class="text-[#3c3c43]/60 text-xs font-semibold uppercase tracking-wider">Today's Sales</p>
            <h3 class="text-2xl font-bold text-[#203a5b] mt-1">Rs. 45,250.00</h3>
        </div>
        
        <div class="bg-white p-6 rounded-xl border border-gray-200/60 shadow-sm">
            <p class="text-[#3c3c43]/60 text-xs font-semibold uppercase tracking-wider">Purchases</p>
            <h3 class="text-2xl font-bold text-[#203a5b] mt-1">Rs. 12,800.00</h3>
        </div>
        
        <div class="bg-white p-6 rounded-xl border border-gray-200/60 shadow-sm">
            <p class="text-[#3c3c43]/60 text-xs font-semibold uppercase tracking-wider">Expenses</p>
            <h3 class="text-2xl font-bold text-[#203a5b] mt-1">Rs. 3,400.00</h3>
        </div>
        
        <div class="bg-white p-6 rounded-xl border border-[#bfddf7] shadow-sm bg-gradient-to-b from-white to-[#bfddf7]/5">
            <p class="text-[#203a5b]/80 text-xs font-bold uppercase tracking-wider">Net Profit</p>
            <h3 class="text-2xl font-bold text-[#203a5b] mt-1">Rs. 29,050.00</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-gray-200/60 shadow-sm min-h-[350px] flex items-center justify-center">
        <div class="text-center">
            <i class="fa-solid fa-chart-simple text-4xl text-[#bfddf7] mb-3"></i>
            <p class="text-[#3c3c43]/70 text-sm font-medium">Sales graphs and performance statistics will cleanly show here.</p>
        </div>
    </div>
@endsection