@extends('dashboard.layout.master')

@section('title', 'Products')

@section('dashboard_content')
    <div class="wrapper">
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Products Management</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Products</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Success Alert -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Products DataTable</h3>
                                    <div class="card-tools">
                                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add New Product
                                        </a>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <!-- Buttons will be placed here by DataTables -->
                                    <div class="row mb-3">
                                        <div class="col-sm-12">
                                            <div id="productsTable_wrapper_buttons"></div>
                                        </div>
                                    </div>
                                    <table id="productsTable" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <i class="fas fa-sort"></i> ID
                                                </th>
                                                <th>
                                                    <i class="fas fa-sort"></i> Image
                                                </th>
                                                <th>
                                                    <i class="fas fa-sort"></i> Product Name
                                                </th>
                                                <th>
                                                    <i class="fas fa-sort"></i> Brand
                                                </th>
                                                <th>
                                                    <i class="fas fa-sort"></i> Price
                                                </th>
                                                <th>
                                                    <i class="fas fa-sort"></i> Availability
                                                </th>
                                                <th>
                                                    <i class="fas fa-sort"></i> Created Date
                                                </th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($products as $product)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>

                                                    <td>
                                                        @if ($product->img)
                                                            <img src="{{ asset('storage/' . $product->img) }}"
                                                                alt="{{ $product->pro_name }}"
                                                                class="img-thumbnail product-image-thumbnail"
                                                                style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;">
                                                        @else
                                                            <span class="badge badge-secondary">No Image</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $product->pro_name }}</td>
                                                    <td>
                                                        @if($product->brand)
                                                            <span class="badge badge-info">{{ $product->brand->name }}</span>
                                                        @else
                                                            <span class="badge badge-secondary">No Brand</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>${{ number_format($product->price, 2) }}</strong>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if ($product->available)
                                                                <span class="badge badge-success mr-2">Available</span>
                                                            @else
                                                                <span class="badge badge-danger mr-2">Unavailable</span>
                                                            @endif
                                                            <form action="{{ route('products.toggle', $product->id) }}" method="POST" class="toggle-form">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="btn btn-sm {{ $product->available ? 'btn-warning' : 'btn-success' }}"
                                                                        title="{{ $product->available ? 'Make Unavailable' : 'Make Available' }}">
                                                                    <i class="fas fa-{{ $product->available ? 'eye-slash' : 'eye' }}"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                    <td>{{ $product->created_at->format('Y-m-d') }}</td>
                                                    <td>
                                                        <a href="{{ route('products.show', $product->id) }}"
                                                            class="btn btn-sm btn-info" title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('products.edit', $product->id) }}"
                                                            class="btn btn-sm btn-primary" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('products.destroy', $product->id) }}"
                                                            method="POST" style="display: inline-block;"
                                                            onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>ID</th>
                                                <th>Image</th>
                                                <th>Product Name</th>
                                                <th>Brand</th>
                                                <th>Price</th>
                                                <th>Availability</th>
                                                <th>Created Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>

    <!-- Dynamic Image Modal will be created by JavaScript -->

    @push('scripts')
        <!-- DataTables & Plugins -->
        <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('plugins/jszip/jszip.min.js') }}"></script>
        <script src="{{ asset('plugins/pdfmake/pdfmake.min.js') }}"></script>
        <script src="{{ asset('plugins/pdfmake/vfs_fonts.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

        <script>
            $(document).ready(function() {
                var table = $("#productsTable").DataTable({
                    "responsive": true,
                    "lengthChange": true,
                    "autoWidth": false,
                    "paging": true,
                    "lengthMenu": [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    "pageLength": 10,
                    "ordering": true,
                    "info": true,
                    "searching": true,
                    "order": [
                        [0, "asc"]
                    ], // Default sort by ID ascending
                    "columnDefs": [{
                            "orderable": true,
                            "targets": [0, 2, 3, 4, 5, 6] // Allow sorting on ID, Product Name, Brand, Price, Availability, Created Date
                        },
                        {
                            "orderable": false,
                            "targets": [1, 7] // Disable sorting on Image and Actions column
                        }
                    ],
                    "buttons": [{
                            extend: 'copy',
                            text: '<i class="fas fa-copy"></i> Copy',
                            className: 'btn btn-secondary btn-sm',
                            exportOptions: {
                                columns: [0, 2, 3, 4, 5, 6] // Exclude Image and Actions column from export
                            }
                        },
                        {
                            extend: 'csv',
                            text: '<i class="fas fa-file-csv"></i> CSV',
                            className: 'btn btn-success btn-sm',
                            filename: 'products_data',
                            exportOptions: {
                                columns: [0, 2, 3, 4, 5, 6]
                            }
                        },
                        {
                            extend: 'excel',
                            text: '<i class="fas fa-file-excel"></i> Excel',
                            className: 'btn btn-success btn-sm',
                            filename: 'products_data',
                            title: 'Products List',
                            exportOptions: {
                                columns: [0, 2, 3, 4, 5, 6]
                            }
                        },
                        {
                            extend: 'pdf',
                            text: '<i class="fas fa-file-pdf"></i> PDF',
                            className: 'btn btn-danger btn-sm',
                            filename: 'products_data',
                            title: 'Products List',
                            orientation: 'landscape',
                            pageSize: 'A4',
                            exportOptions: {
                                columns: [0, 2, 3, 4, 5, 6]
                            },
                            customize: function(doc) {
                                doc.content[1].table.widths = ['8%', '20%', '15%', '15%', '15%', '15%'];
                                doc.styles.tableHeader.fontSize = 10;
                                doc.styles.tableBodyEven.fontSize = 9;
                                doc.styles.tableBodyOdd.fontSize = 9;
                            }
                        },
                        {
                            extend: 'print',
                            text: '<i class="fas fa-print"></i> Print',
                            className: 'btn btn-info btn-sm',
                            title: 'Products List',
                            exportOptions: {
                                columns: [0, 2, 3, 4, 5, 6]
                            },
                            customize: function(win) {
                                $(win.document.body)
                                    .css('font-size', '12pt')
                                    .prepend(
                                        '<div style="text-align:center;"><h2>Products Management Report</h2></div>'
                                    );
                                $(win.document.body).find('table')
                                    .addClass('compact')
                                    .css('font-size', '10pt');
                            }
                        },
                        {
                            extend: 'colvis',
                            text: '<i class="fas fa-columns"></i> Column visibility',
                            className: 'btn btn-warning btn-sm'
                        }
                    ],
                    "language": {
                        "search": "Search:",
                        "lengthMenu": "Show _MENU_ entries per page",
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                        "infoEmpty": "Showing 0 to 0 of 0 entries",
                        "infoFiltered": "(filtered from _MAX_ total entries)",
                        "paginate": {
                            "first": "First",
                            "last": "Last",
                            "next": "Next",
                            "previous": "Previous"
                        },
                        "emptyTable": "No data available in table",
                        "zeroRecords": "No matching records found",
                        "loadingRecords": "Loading...",
                        "processing": "Processing..."
                    },
                    "dom": "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +
                        "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    "initComplete": function() {
                        // Move buttons to the designated container
                        var buttonsHtml = $('.dt-buttons').html();
                        if (buttonsHtml) {
                            $('#productsTable_wrapper_buttons').html('<div class="dt-buttons btn-group">' +
                                buttonsHtml + '</div>');
                            $('.dt-buttons').first().hide();
                        }

                        // Add custom styling to buttons after initialization
                        setTimeout(function() {
                            $('#productsTable_wrapper_buttons .dt-button').addClass('mr-2 mb-2');
                        }, 100);
                    }
                });

                // Auto-hide success alert after 5 seconds
                setTimeout(function() {
                    $('.alert-success').fadeOut('slow');
                }, 5000);

                // Simple Dynamic Image Modal
                $(document).on('click', '.product-image-thumbnail', function() {
                    var src = $(this).attr('src');
                    var title = $(this).attr('alt') || 'Product Image';

                    console.log('Image clicked:', src);

                    // Remove any existing modal
                    $('#dynamicImageModal').remove();

                    // Create new modal
                    var modalHtml = `
                        <div class="modal fade" id="dynamicImageModal" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; border: none;">
                                        <h5 class="modal-title" style="font-weight: 600;">
                                            <i class="fas fa-image"></i> ${title}
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" style="opacity: 0.8;">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body text-center" style="background: #f8f9fa; padding: 30px;">
                                        <div class="loading-spinner text-center mb-3">
                                            <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                                            <p class="mt-2 text-muted">Loading image...</p>
                                        </div>
                                        <div class="image-container" style="display: none;">
                                            <img class="img-fluid modal-main-image"
                                                 style="max-height: 500px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                        </div>
                                        <div class="error-container" style="display: none;">
                                            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                                            <p>Image could not be loaded</p>
                                            <button type="button" class="btn btn-primary btn-sm" onclick="window.open('${src}', '_blank')">
                                                <i class="fas fa-external-link-alt"></i> Open in New Tab
                                            </button>
                                        </div>
                                    </div>
                                    <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #e9ecef; justify-content: center;">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            <i class="fas fa-times"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    // Add modal to page
                    $('body').append(modalHtml);

                    // Load image
                    var img = new Image();
                    img.onload = function() {
                        console.log('Image loaded successfully');
                        $('#dynamicImageModal .modal-main-image').attr('src', src).attr('alt', title);
                        $('#dynamicImageModal .loading-spinner').hide();
                        $('#dynamicImageModal .image-container').fadeIn(500);
                    };

                    img.onerror = function() {
                        console.error('Failed to load image:', src);
                        $('#dynamicImageModal .loading-spinner').hide();
                        $('#dynamicImageModal .error-container').fadeIn(500);
                    };

                    // Show modal
                    $('#dynamicImageModal').modal('show');

                    // Start loading image
                    img.src = src;

                    // Remove modal when closed
                    $('#dynamicImageModal').on('hidden.bs.modal', function() {
                        $(this).remove();
                    });
                });

                // Add hover effect to thumbnails
                $('.product-image-thumbnail').hover(
                    function() {
                        $(this).css('transform', 'scale(1.1)');
                    },
                    function() {
                        $(this).css('transform', 'scale(1)');
                    }
                );

                // Handle toggle availability forms with AJAX for better UX
                $('.toggle-form').on('submit', function(e) {
                    e.preventDefault();
                    var form = $(this);
                    var button = form.find('button');
                    var originalHtml = button.html();

                    button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                    $.ajax({
                        url: form.attr('action'),
                        method: form.attr('method'),
                        data: form.serialize(),
                        success: function(response) {
                            // Reload the page to reflect changes
                            location.reload();
                        },
                        error: function() {
                            button.prop('disabled', false).html(originalHtml);
                            toastr.error('Failed to update product availability');
                        }
                    });
                });
            });
        </script>
    @endpush

    @push('styles')
        <!-- DataTables -->
        <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
        <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

        <style>
            /* Custom DataTable Styling */
            .dataTables_wrapper .dt-buttons {
                float: none;
                margin-bottom: 15px;
                text-align: left;
            }

            #productsTable_wrapper_buttons {
                margin-bottom: 15px;
                border-bottom: 1px solid #dee2e6;
                padding-bottom: 10px;
            }

            #productsTable_wrapper_buttons .dt-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .dt-button {
                margin-right: 0 !important;
                margin-bottom: 0 !important;
                border-radius: 4px;
                font-size: 14px;
                font-weight: 500;
                padding: 6px 12px;
                border: 1px solid transparent;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 5px;
            }

            /* Fix the number display in length menu */
            .dataTables_length select {
                border: 1px solid #ddd;
                border-radius: 3px;
                padding: 3px 5px;
                width: auto;
                min-width: 60px;
            }

            /* Sorting arrows styling */
            table.dataTable thead th {
                position: relative;
                padding-right: 30px;
            }

            table.dataTable thead .sorting:before,
            table.dataTable thead .sorting:after,
            table.dataTable thead .sorting_asc:before,
            table.dataTable thead .sorting_asc:after,
            table.dataTable thead .sorting_desc:before,
            table.dataTable thead .sorting_desc:after {
                position: absolute;
                right: 8px;
                display: block;
                font-family: 'Font Awesome 5 Free';
                font-weight: 900;
                line-height: 1;
                font-size: 12px;
            }

            table.dataTable thead .sorting:before {
                content: "\f0dc";
                color: #ddd;
                top: 50%;
                transform: translateY(-50%);
            }

            table.dataTable thead .sorting:after {
                content: "";
            }

            table.dataTable thead .sorting_asc:before {
                content: "\f0de";
                color: #333;
                top: 50%;
                transform: translateY(-50%);
            }

            table.dataTable thead .sorting_asc:after {
                content: "";
            }

            table.dataTable thead .sorting_desc:before {
                content: "\f0dd";
                color: #333;
                top: 50%;
                transform: translateY(-50%);
            }

            table.dataTable thead .sorting_desc:after {
                content: "";
            }

            table.dataTable thead .sorting:after,
            table.dataTable thead .sorting_asc:after,
            table.dataTable thead .sorting_desc:after,
            table.dataTable thead .sorting_asc_disabled:after,
            table.dataTable thead .sorting_desc_disabled:after {
                display: none;
            }

            /* Enhanced Pagination Styling */
            .dataTables_wrapper .dataTables_paginate {
                float: right;
                text-align: right;
                padding-top: 0.25em;
                margin-top: 15px;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button {
                box-sizing: border-box;
                display: inline-block;
                min-width: 2.5em;
                padding: 8px 12px;
                margin-left: 4px;
                text-align: center;
                text-decoration: none;
                cursor: pointer;
                color: #333 !important;
                border: 1px solid #ddd;
                border-radius: 6px;
                background: #fff;
                font-weight: 500;
                font-size: 14px;
                transition: all 0.3s ease;
                position: relative;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                color: #495057 !important;
                border-color: #007bff;
                background-color: #f8f9fa;
                transform: translateY(-1px);
                box-shadow: 0 2px 8px rgba(0, 123, 255, 0.15);
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                color: white !important;
                border: 1px solid #007bff;
                background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
                box-shadow: 0 3px 10px rgba(0, 123, 255, 0.3);
                font-weight: 600;
            }

            /* Action buttons styling */
            .btn-sm {
                margin-right: 2px;
                margin-bottom: 2px;
            }

            /* Image styling */
            .img-thumbnail {
                border: 1px solid #dee2e6;
                border-radius: 0.375rem;
            }

            /* Product Image Thumbnail Styling */
            .product-image-thumbnail {
                transition: all 0.3s ease;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .product-image-thumbnail:hover {
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
                border-color: #007bff;
            }

            /* Toggle button styling */
            .toggle-form {
                display: inline-block;
            }

            /* Price styling */
            td strong {
                color: #28a745;
                font-size: 1.1em;
            }

            /* Brand badge styling */
            .badge-info {
                background-color: #17a2b8;
                color: white;
            }

            /* Availability badges */
            .badge-success {
                background-color: #28a745;
            }

            .badge-danger {
                background-color: #dc3545;
            }

            .badge-secondary {
                background-color: #6c757d;
            }
        </style>
    @endpush
@endsection
