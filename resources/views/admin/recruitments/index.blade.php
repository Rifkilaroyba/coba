@extends('layouts.admin')

@section('title', 'Admin - Recruitments')

@section('content')
    <div class="container mt-4">

        <div class="row mb-0">
            <div class="col-lg-9 col-xl-6">
                <h4 class="mb-3">{{ $pageTitle }}</h4>
            </div>
            <div class="col-lg-3 col-xl-6">
                <a href="{{ route('admin.recruitments.export') }}" class="btn btn-outline-success float-end">
                    <i class="fa-solid fa-file-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>

        <hr>

        <div class="table-responsive border p-3 rounded-3 bg-white">
            <table class="table table-bordered table-hover table-striped mb-0" id="adminRecruitmentTable">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Job Position</th>
                        <th>Email</th>
                        <th>Resume</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            // Hapus datatable sebelumnya jika ada
            if ($.fn.DataTable.isDataTable('#adminRecruitmentTable')) {
                $('#adminRecruitmentTable').DataTable().clear().destroy();
            }

            // Generate DataTable
            $('#adminRecruitmentTable').DataTable({
                processing: true,
                serverSide: true,
                destroy: true,
                ajax: "{{ url('/admin/getRecruitments') }}",

                columns: [{
                        data: 'id',
                        name: 'id'
                    },

                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'name',
                        name: 'name'
                    },

                    {
                        data: 'job.title',
                        name: 'job.title'
                    },

                    {
                        data: 'email',
                        name: 'email'
                    },

                    {
                        data: 'file',
                        name: 'file',
                        orderable: false,
                        searchable: false
                    },


                    {
                        data: 'status',
                        name: 'status'
                    },

                    {
                        data: 'created_at',
                        name: 'created_at'
                    },

                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

        });
    </script>
@endpush
