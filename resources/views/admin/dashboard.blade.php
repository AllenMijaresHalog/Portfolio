@extends('layouts.admin')

@section('content')
  <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

  <!-- Top Stats -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="border rounded-lg p-6 bg-white flex items-center justify-between shadow-sm">
      <div>
        <p class="text-gray-500">Today | {{ now()->format('M d, Y') }}</p>
        <h2 class="text-4xl font-bold">10</h2>
        <p class="text-gray-600">Pending Testimonials</p>
      </div>
      <div class="text-5xl text-blue-600">
        <i class="fa-solid fa-comment-dots"></i>
      </div>
    </div>

    <div class="border rounded-lg p-6 bg-white flex items-center justify-between shadow-sm">
      <div>
        <p class="text-gray-500">Today | {{ now()->format('M d, Y') }}</p>
        <h2 class="text-4xl font-bold">20</h2>
        <p class="text-gray-600">Unread Messages</p>
      </div>
      <div class="text-5xl text-green-600">
        <i class="fa-solid fa-envelope"></i>
      </div>
    </div>
  </div>

  <!-- Chart + Deadlines -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="col-span-2 border rounded-lg bg-white p-6 shadow-sm">
      <h2 class="text-lg font-semibold mb-4">Clients Received in the Last 30 Days</h2>
      <canvas id="clientsChart"></canvas>
    </div>

    <div class="border rounded-lg bg-white p-6 shadow-sm">
      <h2 class="text-lg font-semibold mb-4">This Week’s Deadlines</h2>
      <ul class="list-disc pl-4 text-gray-700 space-y-2">
        <li>Motorboat System - Aug 28, 2025</li>
      </ul>
    </div>
  </div>

  <!-- ChartJS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('clientsChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Aug 1', 'Aug 5', 'Aug 10', 'Aug 15', 'Aug 20', 'Aug 25'],
        datasets: [{
          label: 'Clients',
          data: [5, 10, 8, 15, 20, 18],
          borderColor: '#2563eb',
          backgroundColor: 'rgba(37, 99, 235, 0.2)',
          fill: true,
          tension: 0.3
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        }
      }
    });
  </script>
@endsection