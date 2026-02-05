<style>
    .fs-1 {
        font-size: 30px !important;
    }
</style>

<div class="row row-cols-1 row-cols-md-4 g-4">
    <!-- Total Users -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #e3fdfd, #c0f5f5); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <!-- Icon on the left -->
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-users fs-1 text-info"></i>
                </div>

                <!-- Title & Number centered in the middle/right area -->
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Users</p>
                    <h5 class="mb-0 text-dark">{{ $users }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Product Category -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #fdf4ff, #f5e0ff); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-squares-four fs-1 text-purple"></i>
                </div>
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Product Category</p>
                    <h5 class="mb-0 text-dark">{{ $product_category }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Requisition -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #e8f5ff, #d0ecff); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-file-text fs-1 text-primary"></i>
                </div>
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Requisition</p>
                    <h5 class="mb-0 text-dark">{{ $requisition_count }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Requisition Pending -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #fffbe6, #fff3cc); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-clock fs-1 text-warning"></i>
                </div>
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Requisition Pending</p>
                    <h5 class="mb-0 text-dark">{{ $requisition_pending }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Requisition Approved -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #e6fffa, #ccfff5); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-check-circle fs-1 text-success"></i>
                </div>
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Requisition Approved</p>
                    <h5 class="mb-0 text-dark">{{ $requisition_approved }} </h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Requisition Issued -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #e3f2fd, #bbdefb); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-truck fs-1 text-primary"></i>
                </div>
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Requisition Issued</p>
                    <h5 class="mb-0 text-dark">{{ $requisition_issued }} <h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Suppliers -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #f3e8ff, #e0c7ff); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-buildings fs-1 text-purple"></i>
                </div>
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Suppliers</p>
                    <h5 class="mb-0 text-dark">{{ $suppliers }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Departments -->
    <div class="col">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #fff8e1, #ffecb3); border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center mt-3 mb-4">
                <div class="p-1 ms-2 mt-1">
                    <i class="ph ph-briefcase fs-1 text-orange"></i>
                </div>
                <div class="text-center flex-grow-1 p-2">
                    <p class="text-muted small mb-1 fw-medium">Total Departments</p>
                    <h5 class="mb-0 text-dark">{{ $departments }}</h5>

                </div>
            </div>
        </div>
    </div>
</div>
