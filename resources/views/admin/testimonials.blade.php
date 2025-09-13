@extends('layouts.admin')

@section('content')

  <!-- Testimonials Section -->
  <div id="testimonials" class="p-6">
    <h1 class="text-2xl font-bold mb-6">Testimonials</h1>

    <!-- Table (as container itself, consistent with Skills/Education) -->
    <table class="w-full border rounded-md shadow bg-white">
      <!-- Tabs & Search Row -->
      <thead>
        <tr class="bg-gray-200">
          <th colspan="5" class="p-3">
            <div class="flex items-center justify-between">
              <!-- Tabs -->
              <div class="flex space-x-6 font-semibold">
                <button class="tab-btn text-black">All</button>
                <button class="tab-btn text-gray-600 hover:text-black">Pending</button>
                <button class="tab-btn text-gray-600 hover:text-black">Approved</button>
                <button class="tab-btn text-gray-600 hover:text-black">Declined</button>
              </div>

              <!-- Search & Actions -->
              <div class="flex items-center space-x-3">
                <div class="relative">
                  <input type="text" placeholder="Search" class="pl-8 pr-3 py-1 border rounded-md text-sm">
                  <i class="fas fa-search absolute left-2 top-2 text-gray-500"></i>
                </div>
                <button class="text-gray-600 hover:text-red-500">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
            </div>
          </th>
        </tr>

        <!-- Column Headers -->
        <tr class="bg-gray-100 border-t">
          <th class="p-2 w-10 text-center"></th>
          <th class="p-2 text-left">Name</th>
          <th class="p-2 text-left">Rate</th>
          <th class="p-2 text-left">Message</th>
          <th class="p-2 text-left">Status</th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody>
        <tr class="border-t">
          <td class="p-2 text-center">
            <input type="checkbox">
          </td>
          <td class="p-2">Sheryn Mae</td>
          <td class="p-2 font-bold">4 <i class="fas fa-star text-black"></i></td>
          <td class="p-2 text-sm text-gray-700">
            Lorem ipsum dolor sit amet, consectetur elit. Morbi varius ex nec tellus accumsan, quis ...
          </td>
          <td class="p-2">
            <select class="border rounded-md px-2 py-1 text-sm">
              <option value="pending" selected>Pending</option>
              <option value="approved">Approved</option>
              <option value="declined">Declined</option>
            </select>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection