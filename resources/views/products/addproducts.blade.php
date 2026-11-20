@extends('layout.master')

@section('page_heading', 'Products')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto px-4 py-2">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#203a5b]">Add New Product</h1>
            <p class="text-sm text-gray-500 mt-1">Create a new product item in your inventory.</p>
        </div>
    </div>

    <form action="#" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-base font-semibold text-[#203a5b] border-b border-gray-100 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-info-circle text-sm"></i> General Information
                    </h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Anchor Milk Powder 400g" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] transition-colors">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Code / SKU *</label>
                            <input type="text" name="sku" required placeholder="e.g. MILK-AN-400" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Barcode Symbology *</label>
                            <select name="barcode_symbology" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50 transition-colors">
                                <option value="code128">Code 128</option>
                                <option value="ean13">EAN-13</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                            <select name="category_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50 transition-colors">
                                <option value="">Select Category</option>
                                </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                            <select name="brand_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50 transition-colors">
                                <option value="">Select Brand</option>
                                </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unit *</label>
                            <select name="unit_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50 transition-colors">
                                <option value="">Select Unit</option>
                                </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-base font-semibold text-[#203a5b] border-b border-gray-100 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-coins text-sm"></i> Pricing & Stock
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Cost *</label>
                            <input type="number" step="0.01" name="cost" required placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Price *</label>
                            <input type="number" step="0.01" name="price" required placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alert Quantity</label>
                            <input type="number" name="alert_quantity" placeholder="10" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] transition-colors">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-base font-semibold text-[#203a5b] border-b border-gray-100 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-image text-sm"></i> Product Image
                    </h3>
                    
                    <input type="file" id="productImageInput" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                    
                    <div onclick="document.getElementById('productImageInput').click()" class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-[#203a5b]/50 hover:bg-gray-50/50 transition-all cursor-pointer group">
                        <div id="uploadPlaceholder" class="space-y-2">
                            <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 group-hover:text-[#203a5b] transition-colors"></i>
                            <p class="text-sm font-medium text-gray-700">Click to upload image</p>
                            <p class="text-xs text-gray-400">PNG, JPG up to 2MB</p>
                        </div>
                        <div id="imagePreviewContainer" class="hidden">
                            <img id="imagePreview" src="#" alt="Preview" class="max-h-40 mx-auto object-contain rounded-lg shadow-sm">
                            <p class="text-xs text-red-500 mt-2 hover:underline">Click again to change</p>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="#" class="flex-1 px-4 py-2.5 border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors text-center">
                        Cancel
                    </a>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium shadow-md shadow-[#203a5b]/10 transition-colors">
                        Save Product
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('imagePreviewContainer').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection