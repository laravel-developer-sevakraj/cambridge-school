
@extends('admin.adminlayout')

@section('body')

<div class="container-fluid py-4">

   

    <!-- Dashboard Cards -->
    <div class="row g-4">

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Students</h6>
                    <h2 class="fw-bold">850</h2>
                    <i class="bi bi-people fs-2 text-primary"></i>
                </div>
            </div>
        </div>


        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Teachers</h6>
                    <h2 class="fw-bold">45</h2>
                    <i class="bi bi-person-badge fs-2 text-success"></i>
                </div>
            </div>
        </div>


        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Classes</h6>
                    <h2 class="fw-bold">25</h2>
                    <i class="bi bi-book fs-2 text-warning"></i>
                </div>
            </div>
        </div>


        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Contact Enquiries</h6>
                    <h2 class="fw-bold">120</h2>
                    <i class="bi bi-envelope fs-2 text-danger"></i>
                </div>
            </div>
        </div>

    </div>


    <!-- Recent Enquiries -->
    <div class="card shadow-sm border-0 mt-5">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Recent Enquiries</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>Sr.No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>Rahul Kumar</td>
                            <td>rahul@gmail.com</td>
                            <td>9876543210</td>
                            <td>Admission Enquiry</td>
                            <td>
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Amit Singh</td>
                            <td>amit@gmail.com</td>
                            <td>9876543211</td>
                            <td>School Admission</td>
                            <td>
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

