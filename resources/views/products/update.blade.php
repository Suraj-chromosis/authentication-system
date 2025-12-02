@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    .cropper-container {
        width: 100% !important;
        height: 100% !important;
    }
    #editCropperImage {
        max-height: 70vh;
        width: 100%;
    }
    input.border-red-500, select.border-red-500 {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.2);
}
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold mb-4">Update Product</h1>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="editForm">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-2">Product Name</label>
                <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}"
                       class="w-full px-4 py-2 border rounded" required>
                 <p class="text-red-500 text-sm mt-1 error-message" data-error-for="product_name"></p>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Price (₹)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                       class="w-full px-4 py-2 border rounded" required>
                 <p class="text-red-500 text-sm mt-1 error-message" data-error-for="price"></p>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                       class="w-full px-4 py-2 border rounded font-mono" required>
                <p class="text-red-500 text-sm mt-1 error-message" data-error-for="sku"></p>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded">
                    <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <p class="text-red-500 text-sm mt-1 error-message" data-error-for="status"></p>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Add New Images</label>
                <input type="file" name="image[]" multiple accept="image/*" id="editImageInput" class="hidden">
                <button type="button" onclick="document.getElementById('editImageInput').click()"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-700 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Choose Images
                </button>
                <div id="newEditImages" class="mt-4 flex flex-wrap gap-4"></div>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Current Images</label>
                <div id="existingImages" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @if($product->images->count())
                        @foreach($product->images as $img)
                            <div class="relative group aspect-square">
                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                     class="w-full h-full object-cover rounded-xl shadow-sm group-hover:shadow-md transition-shadow duration-150">
                                <button type="button"
                                        data-delete-image
                                        data-product-id="{{ $product->id }}"
                                        data-image-id="{{ $img->id }}"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-2 shadow-lg hover:bg-red-600 transform hover:scale-110 transition-all duration-150 opacity-0 group-hover:opacity-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    @else
                        <div class="col-span-full flex flex-col items-center justify-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm">No images uploaded yet</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('products.index') }}"
                   class="px-6 py-2 bg-gray-200 rounded hover:bg-gray-300">Cancel</a>
                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Update Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Cropper Modal -->
<div id="editCropperModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-xl max-w-4xl w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold">Crop Image</h2>
            <button type="button" onclick="closeEditCropper()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="w-full h-96 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
            <img id="editCropperImage" class="max-w-full max-h-full" alt="Crop preview" style="display: block;">
        </div>
        <div class="flex justify-end space-x-3 mt-6">
            <button type="button" onclick="closeEditCropper()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                Cancel
            </button>
            <button type="button" onclick="cropAndSaveEdit()"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                Crop & Save
            </button>
        </div>
    </div>
</div>

<!-- File Size Modal -->
<div id="editFileSizeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-xl shadow-lg p-6 w-80">
    <h3 class="text-lg font-semibold mb-2">File Too Large</h3>
    <p id="editFileSizeMessage" class="text-sm text-gray-600 mb-4"></p>
    <button id="editFileSizeModalClose" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">OK</button>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const editForm = document.getElementById('editForm');
    const fields = ['product_name', 'price', 'sku', 'status'];

    // Validation rules
    function validateField(name, value) {
        switch (name) {
            case 'product_name':
                return value.trim() === '' ? 'Product name is required.' : '';
            case 'price':
                return value === '' || parseFloat(value) <= 0 ? 'Enter a valid positive price.' : '';
            case 'sku':
                return value.trim() === '' ? 'SKU cannot be empty.' : '';
            case 'status':
                return value === '' ? 'Select a product status.' : '';
            default:
                return '';
        }
    }

    // Show or clear error
    function showError(name, message) {
        const errorEl = document.querySelector(`[data-error-for="${name}"]`);
        const inputEl = editForm.querySelector(`[name="${name}"]`);
        if (message) {
            errorEl.textContent = message;
            inputEl.classList.add('border-red-500');
        } else {
            errorEl.textContent = '';
            inputEl.classList.remove('border-red-500');
        }
    }

    // Blur validation
    fields.forEach(name => {
        const inputEl = editForm.querySelector(`[name="${name}"]`);
        if (inputEl) {
            inputEl.addEventListener('blur', e => {
                const msg = validateField(name, e.target.value);
                showError(name, msg);
            });
        }
    });

    // Submit validation
    editForm.addEventListener('submit', e => {
            let hasError = false;
            
            fields.forEach(name => {
                const inputEl = editForm.querySelector(`[name="${name}"]`);
                const msg = validateField(name, inputEl.value);
                showError(name, msg);
                if (msg) hasError = true;
            });

            if (hasError) {
                e.preventDefault(); // stop form submission
                alert('Please correct the errors before submitting.');
            }
        });
    });

    // Global variables
    const editInput = document.getElementById('editImageInput');
    const newEditImagesDiv = document.getElementById('newEditImages');
    const editCropperModal = document.getElementById('editCropperModal');
    const editCropperImage = document.getElementById('editCropperImage');
    const editForm = document.getElementById('editForm');

    let editSelectedFiles = [];
    let editPendingFiles = [];
    let editCropper = null;

    // File size modal function
    function showEditFileSizeModal(message) {
        const modal = document.getElementById('editFileSizeModal');
        const msgEl = document.getElementById('editFileSizeMessage');
        modal.classList.remove('hidden');
        msgEl.textContent = message;

        const closeBtn = document.getElementById('editFileSizeModalClose');
        closeBtn.onclick = () => {
            modal.classList.add('hidden');
        };
    }

    // Process Next File
    function processNextEditFile() {
        if (editPendingFiles.length === 0) return;

        const file = editPendingFiles.shift();
        const reader = new FileReader();

        reader.onload = function(e) {
            editCropperImage.src = e.target.result;
            editCropperModal.classList.remove("hidden");

            // Destroy previous cropper instance
            if (editCropper) {
                editCropper.destroy();
                editCropper = null;
            }

            // Wait for image to load before initializing cropper
            editCropperImage.onload = function() {
                editCropper = new Cropper(editCropperImage, {
                    aspectRatio: NaN, // free crop
                    viewMode: 1,
                    autoCropArea: 1,
                    responsive: true,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                });
            };
        };

        reader.onerror = function(error) {
            console.error('Error reading file:', error);
            alert('Error reading the selected file. Please try again.');
            processNextEditFile(); // Try next file if there's an error
        };

        reader.readAsDataURL(file);
    }

    // Crop and Save Image (Global function)
    function cropAndSaveEdit() {
        const canvas = editCropper.getCroppedCanvas({
            maxWidth: 1000,
            maxHeight: 1000,
            imageSmoothingQuality: 'high'
        });

        canvas.toBlob((blob) => {
            const croppedFile = new File([blob], `cropped-${Date.now()}.jpg`, {
                type: 'image/jpeg',
                lastModified: Date.now()
            });

            editSelectedFiles.push(croppedFile);
            updateEditInputFiles();
            renderEditFileList();
            closeEditCropper();
        }, 'image/jpeg', 0.7);
    }

    // Close Cropper (Global function)
    function closeEditCropper() {
        editCropperModal.classList.add("hidden");
        if (editCropper) editCropper.destroy();
        editCropper = null;
        processNextEditFile();
    }

    // Update Input Files
    function updateEditInputFiles() {
        const dataTransfer = new DataTransfer();
        editSelectedFiles.forEach(file => dataTransfer.items.add(file));
        editInput.files = dataTransfer.files;
    }

    // Render Selected Images
    function renderEditFileList() {
        newEditImagesDiv.innerHTML = "";

        if (editSelectedFiles.length === 0) return;

        editSelectedFiles.forEach((file, index) => {
            const wrapper = document.createElement('div');
            wrapper.classList.add('relative', 'inline-block', 'mr-2', 'mb-2');

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.classList.add('w-20', 'h-20', 'object-cover', 'rounded-lg', 'border');

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.innerHTML = '×';
            removeBtn.classList.add('absolute', '-top-2', '-right-2', 'bg-red-500', 'text-white', 'rounded-full', 'w-6', 'h-6', 'flex', 'items-center', 'justify-center', 'text-sm', 'hover:bg-red-600');
            removeBtn.onclick = () => {
                editSelectedFiles.splice(index, 1);
                updateEditInputFiles();
                renderEditFileList();
            };

            wrapper.appendChild(img);
            wrapper.appendChild(removeBtn);
            newEditImagesDiv.appendChild(wrapper);
        });
    }

    // DOM Content Loaded
    document.addEventListener('DOMContentLoaded', function () {
        const MAX_FILE_SIZE_MB = 5;

        // Handle Image Selection
        editInput.addEventListener('change', function(e) {
            console.log('Files selected:', e.target.files.length); // Debug log

            const files = Array.from(e.target.files);

            // Clear the input to allow selecting the same files again if needed
            e.target.value = '';

            files.forEach((file, index) => {
                console.log(`Processing file ${index + 1}:`, file.name, file.type, file.size); // Debug log

                const fileSizeMB = file.size / 1024 / 1024;

                if (fileSizeMB > MAX_FILE_SIZE_MB) {
                    showEditFileSizeModal(`File "${file.name}" is too large (${fileSizeMB.toFixed(2)} MB). Maximum allowed size is ${MAX_FILE_SIZE_MB} MB.`);
                } else {
                    // Check if it's actually an image
                    if (file.type.startsWith('image/')) {
                        editPendingFiles.push(file);
                        console.log('File added to pending queue:', file.name); // Debug log
                    } else {
                        alert(`File "${file.name}" is not a valid image file.`);
                    }
                }
            });

            console.log('Total pending files:', editPendingFiles.length); // Debug log

            if (!editCropper && editPendingFiles.length > 0) {
                console.log('Starting to process files'); // Debug log
                processNextEditFile();
            }
        });

    // Handle delete image buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('[data-delete-image]')) {
            const button = e.target.closest('[data-delete-image]');
            const productId = button.getAttribute('data-product-id');
            const imageId = button.getAttribute('data-image-id');

            if (confirm('Are you sure you want to delete this image?')) {
                fetch(`/products/${productId}/images/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        button.closest('.relative').remove();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting image');
                });
            }
        }
    });

    // Close modal when clicking outside
    editCropperModal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditCropper();
        }
    });
});
</script>

@endsection
