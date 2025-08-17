@extends('dashboard.layout.master')

@section('title', 'Create Product')

@section('dashboard_content')
<div class="wrapper">
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Create New Product</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Error Alert -->
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> Please fix the following errors:
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-plus"></i> Product Information
                                </h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                                @csrf
                                <div class="card-body">
                                    <!-- Product Name -->
                                    <div class="form-group">
                                        <label for="pro_name">
                                            <i class="fas fa-box"></i> Product Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               class="form-control @error('pro_name') is-invalid @enderror"
                                               id="pro_name"
                                               name="pro_name"
                                               placeholder="Enter product name"
                                               value="{{ old('pro_name') }}"
                                               required>
                                        @error('pro_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Price -->
                                    <div class="form-group">
                                        <label for="price">
                                            <i class="fas fa-dollar-sign"></i> Price <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="number"
                                                   class="form-control @error('price') is-invalid @enderror"
                                                   id="price"
                                                   name="price"
                                                   placeholder="0.00"
                                                   value="{{ old('price') }}"
                                                   step="0.01"
                                                   min="0"
                                                   required>
                                        </div>
                                        @error('price')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Brand -->
                                    <div class="form-group">
                                        <label for="brand_id">
                                            <i class="fas fa-tag"></i> Brand <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control @error('brand_id') is-invalid @enderror"
                                                id="brand_id"
                                                name="brand_id"
                                                required>
                                            <option value="">Select Brand</option>
                                            @foreach($brands as $brand)
                                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('brand_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Availability -->
                                    <div class="form-group">
                                        <label for="available">
                                            <i class="fas fa-check-circle"></i> Availability
                                        </label>
                                        <div class="form-check">
                                            <input type="checkbox"
                                                   class="form-check-input @error('available') is-invalid @enderror"
                                                   id="available"
                                                   name="available"
                                                   value="1"
                                                   {{ old('available', 1) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="available">
                                                Product is available for sale
                                            </label>
                                        </div>
                                        @error('available')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Image Upload -->
                                    <div class="form-group">
                                        <label for="img">
                                            <i class="fas fa-image"></i> Product Image
                                        </label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file"
                                                       class="custom-file-input @error('img') is-invalid @enderror"
                                                       id="img"
                                                       name="img"
                                                       accept="image/*">
                                                <label class="custom-file-label" for="img">Choose image file</label>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Allowed formats: JPEG, PNG, JPG, GIF. Max size: 2MB
                                        </small>
                                        @error('img')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                        <!-- Image Preview -->
                                        <div id="imagePreview" class="mt-3" style="display: none;">
                                            <label class="form-label">Preview:</label><br>
                                            <img id="previewImage" src="" alt="Product Image Preview"
                                                 class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                            <button type="button" class="btn btn-sm btn-danger ml-2" id="removeImage">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Create Product
                                            </button>
                                            <button type="reset" class="btn btn-secondary ml-2" id="resetForm">
                                                <i class="fas fa-undo"></i> Reset
                                            </button>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <a href="{{ route('products.index') }}" class="btn btn-default">
                                                <i class="fas fa-arrow-left"></i> Back to List
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Custom file input label update
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass("selected").html(fileName);

        // Show image preview
        if (this.files && this.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImage').attr('src', e.target.result);
                $('#imagePreview').show();
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Remove image preview
    $('#removeImage').on('click', function() {
        $('#img').val('');
        $('.custom-file-label').removeClass("selected").html('Choose image file');
        $('#imagePreview').hide();
    });

    // Reset form functionality
    $('#resetForm').on('click', function() {
        $('#imagePreview').hide();
        $('.custom-file-label').removeClass("selected").html('Choose image file');
        $('#available').prop('checked', true); // Default to available
    });

    // Form validation
    $('#productForm').on('submit', function(e) {
        let isValid = true;
        let pro_name = $('#pro_name').val().trim();
        let price = $('#price').val().trim();
        let brand_id = $('#brand_id').val();

        // Reset all validation states
        $('.form-control, .form-check-input').removeClass('is-invalid');

        if (!pro_name) {
            isValid = false;
            $('#pro_name').addClass('is-invalid');
        }

        if (!price || parseFloat(price) < 0) {
            isValid = false;
            $('#price').addClass('is-invalid');
        }

        if (!brand_id) {
            isValid = false;
            $('#brand_id').addClass('is-invalid');
        }

        if (!isValid) {
            e.preventDefault();
            toastr.error('Please fill in all required fields correctly.');
        }
    });

    // Real-time validation
    $('#pro_name').on('input', function() {
        if ($(this).val().trim()) {
            $(this).removeClass('is-invalid');
        }
    });

    $('#price').on('input', function() {
        let value = parseFloat($(this).val());
        if ($(this).val().trim() && value >= 0) {
            $(this).removeClass('is-invalid');
        }
    });

    $('#brand_id').on('change', function() {
        if ($(this).val()) {
            $(this).removeClass('is-invalid');
        }
    });

    // Format price on blur
    $('#price').on('blur', function() {
        let value = parseFloat($(this).val());
        if (!isNaN(value) && value >= 0) {
            $(this).val(value.toFixed(2));
        }
    });

    // Auto-hide error alerts after 10 seconds
    setTimeout(function() {
        $('.alert-danger').fadeOut('slow');
    }, 10000);
});
</script>
@endpush

@push('styles')
<style>
.card-primary:not(.card-outline) .card-header {
    background-color: #007bff;
    border-color: #007bff;
}

.form-group label {
    font-weight: 600;
    color: #495057;
}

.text-danger {
    color: #dc3545 !important;
}

.custom-file-label::after {
    content: "Browse";
}

#imagePreview {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
    background-color: #f8f9fa;
}

#imagePreview img {
    border: 2px solid #dee2e6;
    border-radius: 8px;
}

.btn i {
    margin-right: 5px;
}

.card-footer {
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
}

.input-group-text {
    background-color: #e9ecef;
    border-color: #ced4da;
}

.form-check {
    padding-left: 1.25rem;
}

.form-check-input {
    margin-top: 0.3rem;
}

.form-check-label {
    color: #495057;
    font-weight: 500;
}

/* Validation styling */
.is-invalid {
    border-color: #dc3545;
}

.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

/* Success state for valid inputs */
.form-control:valid:not(:placeholder-shown) {
    border-color: #28a745;
}

.form-control:valid:not(:placeholder-shown):focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}
</style>
@endpush
@endsection
