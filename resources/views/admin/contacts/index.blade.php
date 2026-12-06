
@extends('admin.adminlayout')

@section('body')

<div class="container-fluid py-4">

    <h3 class="fw-bold mb-4">Contact Enquiries</h3>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Sr.No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($contacts as $key => $contact)

                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>{{ $contact->name }}</td>

                            <td>{{ $contact->email }}</td>

                            <td>{{ $contact->phone }}</td>

                            <td>{{ $contact->message ?? 'No Message' }}</td>

                            <td>
                                {{ $contact->created_at->format('d-m-Y') }}
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No Contact Data Found!
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
