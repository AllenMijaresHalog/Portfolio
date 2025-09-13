@extends('layouts.admin')

@section('content')
<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Experience</h1>

  <!-- Experience List -->
  <div class="bg-white border rounded-xl overflow-hidden">
    <!-- Header -->
    <div class="flex justify-between items-center bg-gray-100 px-4 py-3 border-b">
      <h2 class="font-semibold">Work Experience</h2>
      <button onclick="document.getElementById('addExperienceModal').classList.remove('hidden')" 
              class="bg-black text-white px-4 py-2 rounded-md hover:bg-blue-600">
        <i class="fa-solid fa-plus mr-1"></i> Add Experience
      </button>
    </div>

    <!-- Table -->
    <table class="w-full text-left">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="px-4 py-2">Job Name</th>
          <th class="px-4 py-2">Start Date - End Date</th>
          <th class="px-4 py-2">Description</th>
          <th class="px-4 py-2">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-b">
          <td class="px-4 py-3">Full Stack Developer</td>
          <td class="px-4 py-3">2023 - Present</td>
          <td class="px-4 py-3">Developing web applications with Laravel, Vue.js, and MySQL.</td>
          <td class="px-4 py-3 flex space-x-3">
            <button class="text-blue-500 hover:text-blue-700" 
                    onclick="openEditExperienceModal('Full Stack Developer','2023','Present','Developing web applications with Laravel, Vue.js, and MySQL.')">
              <i class="fa-solid fa-pen"></i>
            </button>
            <button class="text-red-500 hover:text-red-700">
              <i class="fa-solid fa-trash"></i>
            </button>
          </td>
        </tr>
        <tr>
          <td class="px-4 py-3">Intern - Software Developer</td>
          <td class="px-4 py-3">2022</td>
          <td class="px-4 py-3">Assisted in backend API development and database optimization.</td>
          <td class="px-4 py-3 flex space-x-3">
            <button class="text-blue-500 hover:text-blue-700" 
                    onclick="openEditExperienceModal('Intern - Software Developer','2022','','Assisted in backend API development and database optimization.')">
              <i class="fa-solid fa-pen"></i>
            </button>
            <button class="text-red-500 hover:text-red-700">
              <i class="fa-solid fa-trash"></i>
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Experience Modal -->
<div id="addExperienceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white rounded-lg p-6 w-1/3 shadow-lg">
    <h2 class="text-lg font-bold mb-4">Add Experience</h2>
    <form>
      <div class="mb-3">
        <label class="block text-sm font-medium">Job Name</label>
        <input type="text" class="w-full border rounded px-3 py-2" placeholder="Enter job name">
      </div>
      <div class="mb-3 flex space-x-2">
        <div class="w-1/2">
          <label class="block text-sm font-medium">Start Date</label>
          <input type="text" class="w-full border rounded px-3 py-2" placeholder="e.g., 2023">
        </div>
        <div class="w-1/2">
          <label class="block text-sm font-medium">End Date</label>
          <input type="text" class="w-full border rounded px-3 py-2" placeholder="e.g., Present">
        </div>
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium">Description</label>
        <textarea class="w-full border rounded px-3 py-2" rows="3" placeholder="Enter description"></textarea>
      </div>
      <div class="flex justify-end space-x-2">
        <button type="button" onclick="document.getElementById('addExperienceModal').classList.add('hidden')" 
                class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-black text-white rounded hover:bg-blue-600">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Experience Modal -->
<div id="editExperienceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white rounded-lg p-6 w-1/3 shadow-lg">
    <h2 class="text-lg font-bold mb-4">Edit Experience</h2>
    <form>
      <div class="mb-3">
        <label class="block text-sm font-medium">Job Name</label>
        <input type="text" id="editJobName" class="w-full border rounded px-3 py-2">
      </div>
      <div class="mb-3 flex space-x-2">
        <div class="w-1/2">
          <label class="block text-sm font-medium">Start Date</label>
          <input type="text" id="editStartDate" class="w-full border rounded px-3 py-2">
        </div>
        <div class="w-1/2">
          <label class="block text-sm font-medium">End Date</label>
          <input type="text" id="editEndDate" class="w-full border rounded px-3 py-2">
        </div>
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium">Description</label>
        <textarea id="editDescription" class="w-full border rounded px-3 py-2" rows="3"></textarea>
      </div>
      <div class="flex justify-end space-x-2">
        <button type="button" onclick="document.getElementById('editExperienceModal').classList.add('hidden')" 
                class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-black text-white rounded hover:bg-blue-600">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
  // Open edit modal with values
  function openEditExperienceModal(job, startDate, endDate, description) {
    document.getElementById('editJobName').value = job;
    document.getElementById('editStartDate').value = startDate;
    document.getElementById('editEndDate').value = endDate;
    document.getElementById('editDescription').value = description;
    document.getElementById('editExperienceModal').classList.remove('hidden');
  }
</script>
@endsection