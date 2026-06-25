<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS System') - SnapPay</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-[#e8eef1] flex min-h-screen text-[#3c3c43]">

    <aside id="sidebar"
        class="bg-[#203a5b] text-gray-200 w-64 transition-all duration-300 flex flex-col border-r border-[#bfddf7]/20 shrink-0">
        <div class="h-16 flex items-center justify-between px-6 border-b border-[#bfddf7]/10">
            <span class="font-bold text-white text-lg sidebar-text tracking-wide">
                Snap<span class="text-[#bfddf7]">Pay</span>
            </span>
            <button id="toggleSidebar" class="text-gray-300 hover:text-white pointer-events-auto cursor-pointer">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto text-sm">

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('dashboard') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-chart-pie text-lg text-center w-6 {{ request()->routeIs('dashboard') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Dashboard</span>
            </a>

            <div class="dropdown-container">
                <button type="button"
                    class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-colors dropdown-btn cursor-pointer {{ request()->routeIs('products.*') || request()->routeIs('categories.*') || request()->routeIs('brands.*') ? 'bg-[#bfddf7]/10 text-white font-semibold' : '' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-box text-lg text-center w-6 text-[#bfddf7]"></i>
                        <span class="sidebar-text">Products</span>
                    </div>
                    <i
                        class="fa-solid fa-chevron-down text-xs transition-transform duration-200 arrow-icon {{ request()->routeIs('products.*') || request()->routeIs('categories.*') || request()->routeIs('brands.*') ? 'rotate-180' : '' }}"></i>
                </button>
                <div class="pl-9 mt-1 space-y-1 dropdown-menu bg-black/10 rounded-lg py-1 hidden">
                    <a href="/products" class="block p-2 rounded hover:text-[#bfddf7] transition-colors">All Products</a>
                    <a href="/products/addproduct" class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Add Product</a>
                    <a href="/products/categories" class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Categories</a>
                    <a href="/products/brands" class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Brands</a>
                    <a href="/products/units" class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Units</a>
                    <a href="/products/print-barcodes" class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Print Barcodes</a>
                </div>
            </div> 

            <a href="{{ route('adjustments.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('adjustments.*') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-sliders text-lg text-center w-6 {{ request()->routeIs('adjustments.*') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Adjustments</span>
            </a>

            <a href="{{ route('quotations.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('quotations.*') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-file-invoice text-lg text-center w-6 {{ request()->routeIs('quotations.*') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Quotations</span>
            </a>

            <a href="{{ route('purchases.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('purchases.*') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-basket-shopping text-lg text-center w-6 {{ request()->routeIs('purchases.*') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Purchases</span>
            </a>

            <a href="{{ route('sales.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('sales.*') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-cart-shopping text-lg text-center w-6 {{ request()->routeIs('sales.*') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Sales / POS</span>
            </a>

            <a href="{{ route('returns.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('returns.*') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-arrow-rotate-left text-lg text-center w-6 {{ request()->routeIs('returns.*') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Returns</span>
            </a>

            <a href="{{ route('expenses.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('expenses.*') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-wallet text-lg text-center w-6 {{ request()->routeIs('expenses.*') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Expenses</span>
            </a>

            <div class="dropdown-container">
                <button type="button"
                    class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-colors dropdown-btn cursor-pointer">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-users text-lg text-center w-6 text-[#bfddf7]"></i>
                        <span class="sidebar-text">People</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200 arrow-icon"></i>
                </button>
                <div class="hidden pl-9 mt-1 space-y-1 dropdown-menu bg-black/10 rounded-lg py-1">
                    <a href="{{ route('customers.index') }}"
                        class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Customers</a>
                    <a href="{{ route('suppliers.index') }}"
                        class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Suppliers</a>
                    <a href="{{ route('users.index') }}"
                        class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Users</a>
                </div>
            </div>

            <div class="dropdown-container">
                <button type="button"
                    class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-colors dropdown-btn cursor-pointer">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-chart-line text-lg text-center w-6 text-[#bfddf7]"></i>
                        <span class="sidebar-text">Reports</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200 arrow-icon"></i>
                </button>
                <div class="hidden pl-9 mt-1 space-y-1 dropdown-menu bg-black/10 rounded-lg py-1">
                    <a href="{{ route('reports.sales') }}"
                        class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Sales Report</a>
                    <a href="{{ route('reports.profit') }}"
                        class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Profit & Loss</a>
                    <a href="{{ route('reports.stock') }}"
                        class="block p-2 rounded hover:text-[#bfddf7] transition-colors">Stock Report</a>
                </div>
            </div>

            <a href="{{ route('settings.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#bfddf7]/10 hover:text-white transition-all {{ request()->routeIs('settings.*') ? 'bg-[#bfddf7] text-[#203a5b] font-semibold shadow-md' : '' }}">
                <i
                    class="fa-solid fa-gear text-lg text-center w-6 {{ request()->routeIs('settings.*') ? 'text-[#203a5b]' : 'text-[#bfddf7]' }}"></i>
                <span class="sidebar-text">Settings</span>
            </a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10 shrink-0">
            <div>
                <h2 class="font-bold text-lg text-[#203a5b]">@yield('page_heading', 'Control Panel')</h2>
            </div>
            <div>
                <a href="{{ route('sales.index') }}"
                    class="bg-[#203a5b] hover:bg-[#203a5b]/90 text-white px-4 py-2 rounded-lg font-medium text-sm transition-all shadow-md shadow-[#203a5b]/10 border border-[#bfddf7]/20">
                    <i class="fa-solid fa-cash-register mr-1 text-[#bfddf7]"></i> Open POS Screen
                </a>
            </div>
        </header>

        <main class="p-6 flex-1 overflow-auto">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const toggleSidebar = document.getElementById('toggleSidebar');
            const sidebarTexts = document.querySelectorAll('.sidebar-text');
            const dropdownBtns = document.querySelectorAll('.dropdown-btn');

            toggleSidebar.addEventListener('click', function () {
                sidebar.classList.toggle('w-64');
                sidebar.classList.toggle('w-20');
                sidebarTexts.forEach(text => text.classList.toggle('hidden'));
            });

            dropdownBtns.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    if (sidebar.classList.contains('w-20')) {
                        sidebar.classList.remove('w-20');
                        sidebar.classList.add('w-64');
                        sidebarTexts.forEach(text => text.classList.remove('hidden'));
                    }
                    const parent = this.parentElement;
                    const menu = parent.querySelector('.dropdown-menu');
                    const arrow = this.querySelector('.arrow-icon');
                    menu.classList.toggle('hidden');
                    arrow.classList.toggle('rotate-180');
                });
            });
        });
    </script>
    @yield('scripts')
</body>

</html>