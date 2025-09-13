<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="{{ asset('js/modals.js') }}"></script>
<style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-gray-100 font-sans">
  <div class="flex h-screen">
    
    <!-- Sidebar -->
    <aside class="w-72 bg-white shadow-md flex flex-col">
      <!-- Profile -->
      <div class="p-6 border-b">
        <div class="flex items-center space-x-3">
          <img src="{{ asset('images/boy.png') }}" class="w-16 h-16 rounded-full border" alt="Admin">
          <div>
            <h2 class="text-lg font-bold">ALLEN M HALOG</h2>
            <p class="text-sm text-gray-500">Wifey Administrator</p>
          </div>
        </div>
      </div>

      <!-- Navigation -->
  <nav class="p-4 space-y-2">
    <a href="{{ url('admin/dashboard') }}" 
       class="flex items-center space-x-2 px-3 py-2 rounded-md text-gray-600 hover:text-black hover:bg-gray-100 {{ request()->is('admin/dashboard') ? 'font-semibold text-black bg-gray-100' : '' }}">
      <i class="fa-solid fa-table-columns"></i>
      <span>Dashboard</span>
    </a>

    <a href="{{ url('admin/personal-information') }}" 
       class="flex items-center space-x-2 px-3 py-2 rounded-md text-gray-600 hover:text-black hover:bg-gray-100 {{ request()->is('admin/personal-information') ? 'font-semibold text-black bg-gray-100' : '' }}">
      <i class="fa-solid fa-circle-info"></i>
      <span>Personal Information</span>
    </a>

    <a href="{{ url('admin/clients') }}" 
       class="flex items-center space-x-2 px-3 py-2 rounded-md text-gray-600 hover:text-black hover:bg-gray-100 {{ request()->is('admin/clients') ? 'font-semibold text-black bg-gray-100' : '' }}">
      <i class="fa-solid fa-users"></i>
      <span>Clients</span>
    </a>

  <div 
    x-data="{ open: {{ request()->is('admin/qualifications*') ? 'true' : 'false' }} }" 
    class="w-full"
>
    <!-- Parent Button -->
    <button @click="open = !open" 
        class="flex items-center w-full px-4 py-2 hover:bg-gray-100 
               {{ request()->is('admin/qualifications*') ? 'text-black font-semibold' : 'text-gray-600' }}">
        <i class="fa-solid fa-file-lines mr-2"></i>
        <span class="flex-1 text-left">Qualifications</span>
        <!-- Down Arrow -->
        <svg :class="open ? 'rotate-180 transform transition-transform' : 'transition-transform'" 
             xmlns="http://www.w3.org/2000/svg" 
             class="w-4 h-4 ml-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown Items (hidden by default) -->
    <div x-show="open" x-cloak class="ml-8 space-y-1">
        <a href="{{ route('admin.qualifications.skills') }}" 
           class="block px-4 py-2 hover:bg-gray-100 {{ request()->is('admin/qualifications/skills') ? 'text-black font-semibold' : 'text-gray-600' }}">
           Skills
        </a>
        <a href="{{ route('admin.qualifications.education') }}" 
           class="block px-4 py-2 hover:bg-gray-100 {{ request()->is('admin/qualifications/education') ? 'text-black font-semibold' : 'text-gray-600' }}">
           Education
        </a>
        <a href="{{ route('admin.qualifications.experience') }}" 
           class="block px-4 py-2 hover:bg-gray-100 {{ request()->is('admin/qualifications/experience') ? 'text-black font-semibold' : 'text-gray-600' }}">
           Experience
        </a>
        <a href="{{ route('admin.qualifications.certificates') }}" 
           class="block px-4 py-2 hover:bg-gray-100 {{ request()->is('admin/qualifications/certificates') ? 'text-black font-semibold' : 'text-gray-600' }}">
           Certificates
        </a>
    </div>
</div>
    <a href="{{ url('admin/projects') }}" 
       class="flex items-center space-x-2 px-3 py-2 rounded-md text-gray-600 hover:text-black hover:bg-gray-100 {{ request()->is('admin/projects') ? 'font-semibold text-black bg-gray-100' : '' }}">
      <i class="fa-solid fa-code"></i>
      <span>Projects</span>
    </a>

    <a href="{{ url('admin/testimonials') }}" 
       class="flex items-center space-x-2 px-3 py-2 rounded-md text-gray-600 hover:text-black hover:bg-gray-100 {{ request()->is('admin/testimonials') ? 'font-semibold text-black bg-gray-100' : '' }}">
      <i class="fa-solid fa-comment-dots"></i>
      <span>Testimonials</span>
    </a>

    <a href="{{ url('admin/contact-requests') }}" 
       class="flex items-center space-x-2 px-3 py-2 rounded-md text-gray-600 hover:text-black hover:bg-gray-100 {{ request()->is('admin/contact-requests') ? 'font-semibold text-black bg-gray-100' : '' }}">
      <i class="fa-solid fa-envelope"></i>
      <span>Contact Request</span>
    </a>
    </nav>
     <!-- Logout fixed at very bottom -->
  <div class="p-4 border-t mt-auto">
    <a href="#" class="flex items-center space-x-2 px-3 py-2 text-gray-600 hover:text-black hover:bg-gray-100 rounded-md">
      <i class="fas fa-sign-out-alt"></i>
      <span>Logout</span>
    </a>
  </div>
</aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
      @yield('content')
    </main>
  </div>
</body>
</html>