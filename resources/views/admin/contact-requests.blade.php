@extends('layouts.admin')

@section('content')

<!-- Contact Requests Section -->
  <div id="contact-requests" class="p-6 mt-12">
    <h1 class="text-2xl font-bold mb-6">Client Messages</h1>
    
    <div class="border rounded-md bg-white shadow">
      <!-- Tabs & Search -->
      <div class="flex items-center justify-between bg-gray-200 px-4 py-2">
        <div class="flex space-x-6 font-semibold">
          <button class="tab-btn text-black">All</button>
          <button class="tab-btn text-gray-600 hover:text-black">Unread</button>
          <button class="tab-btn text-gray-600 hover:text-black">Read</button>
          <button class="tab-btn text-gray-600 hover:text-black">Important</button>
        </div>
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

      <!-- Messages List -->
      <div class="border-t">
        <div class="flex items-start justify-between px-4 py-3 border-b">
          <div class="flex items-start space-x-3">
            <input type="checkbox" class="mt-1">
            <div>
              <p class="font-semibold">Sheryn Mae Aguado - <span class="font-normal italic">Service Inquiry</span></p>
              <p class="text-sm text-gray-700">
                Lorem ipsum dolor sit amet, consectetur elit. Morbi varius ex nec tellus accumsan, quis ...
              </p>
            </div>
          </div>
          <button class="text-gray-600 hover:text-black">
            <i class="fas fa-ellipsis-v"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

@endsection