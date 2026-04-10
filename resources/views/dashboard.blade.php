@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-custom-pink-dark">Welcome, {{ Auth::user()->name }}!</h1>
        <p class="text-gray-500 mt-1">Here's your financial summary.</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card">
            <h3 class="text-gray-500 font-semibold">Income (Today)</h3>
            <p class="text-3xl font-bold text-green-500 mt-2">Rp 0</p>
        </div>
        <div class="card">
            <h3 class="text-gray-500 font-semibold">Expense (Today)</h3>
            <p class="text-3xl font-bold text-red-500 mt-2">Rp 0</p>
        </div>
        <div class="card">
            <h3 class="text-gray-500 font-semibold">Income (This Month)</h3>
            <p class="text-3xl font-bold text-green-500 mt-2">Rp 0</p>
        </div>
        <div class="card">
            <h3 class="text-gray-500 font-semibold">Expense (This Month)</h3>
            <p class="text-3xl font-bold text-red-500 mt-2">Rp 0</p>
        </div>
    </div>

    <!-- Charts and Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Expense Chart -->
        <div class="lg:col-span-2 card">
            <h3 class="text-xl font-bold text-custom-pink-dark mb-4">7-Day Expense Trend</h3>
            <canvas id="expenseChart"></canvas>
        </div>

        <!-- Recent Transactions -->
        <div class="card">
            <h3 class="text-xl font-bold text-custom-pink-dark mb-4">Recent Activity</h3>
            <div class="space-y-4">
                <p class="text-center text-gray-500 py-8">No transactions yet.</p>
                <!-- Transaction items will be looped here -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('expenseChart').getContext('2d');
    const expenseChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'], // Placeholder labels
            datasets: [{
                label: 'Expenses',
                data: [0, 0, 0, 0, 0, 0, 0], // Placeholder data
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value;
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endpush