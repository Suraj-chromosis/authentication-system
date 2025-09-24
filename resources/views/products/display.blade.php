@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Products</h1>
                    <p class="text-gray-600">Manage your product inventory</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-indigo-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add Product
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div id="success-message" class="mb-6 p-4 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-400 shadow-sm animate-fade-in">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-green-800 font-medium">{{ session('success') }}</span>
                <button onclick="document.getElementById('success-message').remove()" class="ml-auto text-green-600 hover:text-green-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <script>
            setTimeout(() => {
                const el = document.getElementById('success-message');
                if (el) {
                    el.classList.add('animate-fade-out');
                    setTimeout(() => el.remove(), 300);
                }
            }, 5000);
        </script>
        @endif

        <!-- Products Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">SKU</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Images</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($products as $product)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 text-gray-600 rounded-full text-sm font-medium">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 text-sm">{{ $product->product_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-lg font-bold text-green-600">₹{{ number_format($product->price, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-3 py-1 text-xs font-mono bg-gray-100 text-gray-700 rounded-full">
                                    {{ $product->sku }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full {{ $product->status === 'active' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
                                    <span class="w-2 h-2 rounded-full mr-2 {{ $product->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($product->images->count())
                                    <div class="flex space-x-2 hover:space-x-3 transition-all duration-300">
                                        @foreach($product->images->take(3) as $index => $img)
                                            <div class="relative group">
                                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                                    class="w-10 h-10 object-cover rounded-lg border-2 border-white shadow-sm group-hover:scale-110 transition-transform duration-200">
                                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all duration-200"></div>
                                            </div>
                                        @endforeach
                                        @if($product->images->count() > 3)
                                            <div class="flex items-center justify-center w-10 h-10 bg-gray-100 border-2 border-white rounded-lg text-xs font-semibold text-gray-600 shadow-sm">
                                                +{{ $product->images->count() - 3 }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="flex items-center justify-center w-10 h-10 bg-gray-100 rounded-lg">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <!-- Update button -->
                                    <button
                                        type="button"
                                        onclick='openEditModal(
                                            {{ $product->id }},
                                            @json($product->product_name),
                                            @json($product->price),
                                            @json($product->sku),
                                            @json($product->status),
                                            @json($product->images)
                                        )'
                                        class="inline-flex items-center px-3 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 focus:outline-none focus:ring-4 focus:ring-amber-300 transform hover:scale-105 transition-all duration-150">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>

                                    <!-- Delete -->
                                    <form action="{{ route('products.destroy' , $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 focus:outline-none focus:ring-4 focus:ring-red-300 transform hover:scale-105 transition-all duration-150">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Products Found</h3>
                                    <p class="text-gray-500 mb-4">Get started by creating your first product.</p>
                                    <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-150">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        Add Product
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Edit Product Modal -->
<div id="editModal" class="fixed inset-0 hidden bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95" id="modalContent">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-8 py-6 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">Update Product</h2>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <form id="editForm" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Product Name -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Product Name</label>
                    <input type="text" id="edit_name" name="product_name"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-150"
                        placeholder="Enter product name"
                        required>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Price (₹)</label>
                    <input type="number" id="edit_price" name="price" step="0.01"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-150"
                        placeholder="0.00"
                        required>
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">SKU</label>
                    <input type="text" id="edit_sku" name="sku"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-150 font-mono"
                        placeholder="Enter SKU"
                        required>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select id="edit_status" name="status"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-150"
                        required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <!-- Image Upload -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Add New Images</label>
                    <div class="relative">
                        <input type="file" id="editImageInput" name="image[]" multiple
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-indigo-400 transition-colors duration-150">
                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p class="text-sm text-gray-600">Click to upload images</p>
                            <p class="text-xs text-gray-400 mt-1">PNG, JPG, GIF up 5Mb</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Existing Images -->
            <div class="mt-6">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Current Images</label>
                <div id="existingImages" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-4"></div>
                <div id="newEditImages" class="grid grid-cols-4 gap-2 mt-2"></div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <button type="button" onclick="closeEditModal()"
                    class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 focus:outline-none focus:ring-4 focus:ring-gray-300 transition-all duration-150">
                    Cancel
                </button>
                <button type="submit"
                    class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:shadow-lg transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-300 transition-all duration-200">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editCropperModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-xl max-w-lg w-full">
        <h2 class="text-lg font-semibold mb-4">Crop Image</h2>
        <div class="w-full h-64">
            <img id="editCropperImage" class="max-w-full" alt="Crop preview">
        </div>
        <div class="flex justify-end space-x-3 mt-4">
            <button type="button" onclick="closeEditCropper()" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
            <button type="button" onclick="cropAndSaveEdit()" class="px-4 py-2 bg-indigo-600 text-white rounded">Crop</button>
        </div>
    </div>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeOut {
    from { opacity: 1; transform: translateY(0); }
    to { opacity: 0; transform: translateY(-20px); }
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}

.animate-fade-out {
    animation: fadeOut 0.3s ease-out;
}

#modalContent {
    animation: fadeIn 0.3s ease-out;
}

.hidden #modalContent {
    animation: fadeOut 0.3s ease-out;
}
</style>
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
@endpush
<script>
/* ===================== Edit Modal & Existing Images ===================== */
function openEditModal(id, name, price, sku, status, images = []) {
    // Fill form with current product data
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_sku').value = sku;
    document.getElementById('edit_status').value = status;

    // Set correct action URL for PUT
    let form = document.getElementById('editForm');
    form.action = `/products/${id}`;

    // Show existing images
    renderExistingImages(images, id);

    // Show modal
    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    setTimeout(() => document.getElementById('edit_name').focus(), 100);
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

/* ===================== Existing Images Renderer ===================== */
function renderExistingImages(images, productId) {
    const container = document.getElementById('existingImages');
    container.innerHTML = "";

    if (images.length > 0) {
        images.forEach(img => {
            const div = document.createElement('div');
            div.classList.add("relative", "group", "aspect-square");

            const image = document.createElement('img');
            image.src = `/storage/${img.image_path}`;
            image.classList.add("w-full", "h-full", "object-cover", "rounded-xl", "shadow-sm", "group-hover:shadow-md", "transition-shadow", "duration-150");

            const btn = document.createElement('button');
            btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                             </svg>`;
            btn.type = "button";
            btn.classList.add("absolute", "-top-2", "-right-2", "bg-red-500", "text-white", "rounded-full", "p-2", "shadow-lg", "hover:bg-red-600", "transform", "hover:scale-110", "transition-all", "duration-150", "opacity-0", "group-hover:opacity-100");
            btn.onclick = function () {
                if (confirm("Are you sure you want to delete this image?")) {
                    fetch(`/products/${productId}/images/${img.id}`, {
                        method: "DELETE",
                        headers: { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content }
                    }).then(() => div.remove());
                }
            };

            div.appendChild(image);
            div.appendChild(btn);
            container.appendChild(div);
        });
    } else {
        container.innerHTML = `<div class="col-span-full flex flex-col items-center justify-center py-8 text-gray-500">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-sm">No images uploaded yet</p>
                                </div>`;
    }
}

/* ===================== Modal Controls ===================== */
// Close on outside click
document.getElementById('editModal').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeEditModal();
});
// Close on Escape key
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !document.getElementById('editModal').classList.contains('hidden')) {
        closeEditModal();
    }
});

/* ===================== Cropper.js Integration ===================== */
const editInput = document.getElementById('editImageInput');
const existingImagesDiv = document.getElementById('existingImages');

let editSelectedFiles = [];
let editPendingFiles = [];
let editCropper = null;

function processNextEditFile() {
    if (editPendingFiles.length === 0) return;

    const file = editPendingFiles.shift();
    const reader = new FileReader();

    reader.onload = e => {
        const modal = document.getElementById("editCropperModal");
        const image = document.getElementById("editCropperImage");

        image.src = e.target.result;
        modal.classList.remove("hidden");

        if (editCropper) editCropper.destroy();

        editCropper = new Cropper(image, {
            aspectRatio: NaN,
            viewMode: 1,
            autoCropArea: 1,
        });
    };

    reader.readAsDataURL(file);
}

function cropAndSaveEdit() {
    const canvas = editCropper.getCroppedCanvas({ maxWidth: 1000, maxHeight: 1000, imageSmoothingQuality: 'high' });

    canvas.toBlob(blob => {
        const croppedFile = new File([blob], `cropped-${Date.now()}.jpg`, { type: "image/jpeg" });
        editSelectedFiles.push(croppedFile);
        updateEditInputFiles();
        renderEditFileList();
        closeEditCropper();
    }, 'image/jpeg', 0.5);
}

function closeEditCropper() {
    const modal = document.getElementById("editCropperModal");
    modal.classList.add("hidden");

    if (editCropper) editCropper.destroy();
    editCropper = null;

    processNextEditFile();
}

function updateEditInputFiles() {
    const dataTransfer = new DataTransfer();
    editSelectedFiles.forEach(file => dataTransfer.items.add(file));
    editInput.files = dataTransfer.files;
}

const newEditImagesDiv = document.getElementById('newEditImages');

function renderEditFileList() {
    newEditImagesDiv.innerHTML = "";
    if (editSelectedFiles.length === 0) return;

    editSelectedFiles.forEach((file, index) => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.classList.add('w-20', 'h-20', 'object-cover', 'rounded-lg', 'border');
        img.title = file.name;

        const removeBtn = document.createElement('button');
        removeBtn.textContent = "×";
        removeBtn.classList.add('absolute', 'top-0', 'right-0', 'bg-red-500', 'text-white', 'rounded-full', 'w-5', 'h-5');
        removeBtn.onclick = () => {
            editSelectedFiles.splice(index, 1);
            updateEditInputFiles();
            renderEditFileList();
        };

        const wrapper = document.createElement('div');
        wrapper.classList.add('relative', 'inline-block', 'mr-2');
        wrapper.appendChild(img);
        wrapper.appendChild(removeBtn);

        newEditImagesDiv.appendChild(wrapper);
    });
}


// Handle file selection
editInput.addEventListener('change', e => {
    const files = Array.from(e.target.files);
    const MAX_FILE_SIZE_MB = 5;

    files.forEach(file => {
        if (file.size / 1024 / 1024 > MAX_FILE_SIZE_MB) {
            alert(`File "${file.name}" exceeds 5MB`);
        } else {
            editPendingFiles.push(file);
        }
    });

    if (!editCropper) processNextEditFile();
});
</script>


@endsection
