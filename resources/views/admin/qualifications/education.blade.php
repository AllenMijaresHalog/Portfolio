@extends('layouts.admin')

@section('content')
<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Education</h1>

  <!-- Education History -->
  <div class="bg-white border rounded-xl overflow-hidden">
    <!-- Header -->
    <div class="flex justify-between items-center bg-gray-100 px-4 py-3 border-b">
      <h2 class="font-semibold">Education History</h2>
      <button onclick="document.getElementById('addEducationModal').classList.remove('hidden')" 
              class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
        + Add
      </button>
    </div>

    <!-- Table -->
    <table class="w-full text-left">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="px-4 py-2">School Name</th>
          <th class="px-4 py-2">Start Year - End Year</th>
          <th class="px-4 py-2">Description</th>
          <th class="px-4 py-2">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-b">
          <td class="px-4 py-3">XYZ University</td>
          <td class="px-4 py-3">2018 - 2022</td>
          <td class="px-4 py-3">Bachelor of Science in Information Technology</td>
          <td class="px-4 py-3 flex space-x-3">
            <button class="text-gray-600 hover:text-black" 
                    onclick="openEditEducationModal('XYZ University','2018','2022','Bachelor of Science in Information Technology')">
              <i class="fa-solid fa-pen"></i>
            </button>
            <button class="text-gray-600 hover:text-red-600">
              <i class="fa-solid fa-trash"></i>
            </button>
          </td>
        </tr>
        <tr>
          <td class="px-4 py-3">ABC High School</td>
          <td class="px-4 py-3">2014 - 2018</td>
          <td class="px-4 py-3">High School Diploma</td>
          <td class="px-4 py-3 flex space-x-3">
            <button class="text-gray-600 hover:text-black" 
                    onclick="openEditEducationModal('ABC High School','2014','2018','High School Diploma')">
              <i class="fa-solid fa-pen"></i>
            </button>
            <button class="text-gray-600 hover:text-red-600">
              <i class="fa-solid fa-trash"></i>
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Education Modal -->
<div id="addEducationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-lg rounded-xl shadow-lg p-6 relative">
    <h2 class="text-xl font-bold mb-4">Add Education</h2>

    <form>
      <!-- School Name -->
      <label class="block text-gray-600 mb-1">School Name:</label>
      <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter school name">

      <!-- Year Start & End -->
      <div class="grid grid-cols-2 gap-4 mt-4">
        <div>
          <label class="block text-gray-600 mb-1">Start Year:</label>
          <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="2018">
        </div>
        <div>
          <label class="block text-gray-600 mb-1">End Year:</label>
          <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="2022">
        </div>
      </div>

      <!-- Description -->
      <label class="block text-gray-600 mt-4 mb-1">Description:</label>
      <textarea rows="3" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Write about your degree, achievements, or program"></textarea>

      <!-- Buttons -->
      <div class="flex justify-end mt-6 space-x-3">
        <button type="button" onclick="document.getElementById('addEducationModal').classList.add('hidden')" 
                class="px-4 py-2 border rounded-lg hover:bg-gray-100">Cancel</button>
        <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Education Modal -->
<div id="editEducationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-lg rounded-xl shadow-lg p-6 relative">
    <h2 class="text-xl font-bold mb-4">Edit Education</h2>

    <form>
      <!-- School Name -->
      <label class="block text-gray-600 mb-1">School Name:</label>
      <input type="text" id="editSchoolName" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">

      <!-- Year Start & End -->
      <div class="grid grid-cols-2 gap-4 mt-4">
        <div>
          <label class="block text-gray-600 mb-1">Start Year:</label>
          <input type="text" id="editStartYear" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
        </div>
        <div>
          <label class="block text-gray-600 mb-1">End Year:</label>
          <input type="text" id="editEndYear" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
        </div>
      </div>

      <!-- Description -->
      <label class="block text-gray-600 mt-4 mb-1">Description:</label>
      <textarea rows="3" id="editDescription" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300"></textarea>

      <!-- Buttons -->
      <div class="flex justify-end mt-6 space-x-3">
        <button type="button" onclick="document.getElementById('editEducationModal').classList.add('hidden')" 
                class="px-4 py-2 border rounded-lg hover:bg-gray-100">Cancel</button>
        <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
  // Open edit modal with data
  function openEditEducationModal(school, startYear, endYear, description) {
    document.getElementById('editSchoolName').value = school;
    document.getElementById('editStartYear').value = startYear;
    document.getElementById('editEndYear').value = endYear;
    document.getElementById('editDescription').value = description;
    document.getElementById('editEducationModal').classList.remove('hidden');
  }
</script>
@endsection