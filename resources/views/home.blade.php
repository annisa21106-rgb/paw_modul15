@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4 mb-5">
        <div class="border rounded-3 p-3 bg-white">
            <h5>Jumlah Karyawan per Posisi</h5>
            <canvas id="employeeChart"></canvas>
        </div>

        <div class="border rounded-3 p-3 bg-white mt-4">
            <h5>Jumlah Karyawan per Kelompok Umur</h5>
            <canvas id="ageGroupChart"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        new Chart(document.getElementById('employeeChart'), {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($counts),
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                }],
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                    },
                },
            },
        });

        new Chart(document.getElementById('ageGroupChart'), {
            type: 'doughnut',
            data: {
                labels: @json($ageGroups['labels']),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($ageGroups['data']),
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.75)',
                        'rgba(255, 206, 86, 0.75)',
                        'rgba(75, 192, 192, 0.75)',
                    ],
                    borderWidth: 1,
                }],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                },
            },
        });
    </script>
@endpush
