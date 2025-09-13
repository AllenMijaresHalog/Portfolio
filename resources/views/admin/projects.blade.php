@extends('layouts.admin')

@section('content')

<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Projects</h1>

  <!-- Projects Table -->
  <div class="border rounded-lg overflow-hidden">
    <!-- Header Bar -->
    <div class="bg-gray-200 px-4 py-2 flex justify-between items-center">
      <h2 class="font-semibold">List of Projects</h2>
      <div class="flex items-center gap-2">
        <div class="relative">
          <input type="text" placeholder="Search" class="pl-8 pr-3 py-1 text-sm border rounded">
          <i class="fa-solid fa-magnifying-glass absolute left-2 top-2 text-gray-500 text-sm"></i>
        </div>
        <button class="bg-gray-300 px-3 py-1 rounded hover:bg-gray-400">
          <i class="fa-solid fa-sliders"></i>
        </button>
        <button onclick="openProjectModal()" class="bg-black text-white px-4 py-1 rounded shadow text-sm hover:bg-gray-800">
          + Add
        </button>
        <button class="bg-gray-300 px-3 py-1 rounded hover:bg-red-500 hover:text-white">
          <i class="fa-solid fa-trash"></i>
        </button>
      </div>
    </div>

    <!-- Table -->
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-gray-100">
          <th class="px-4 py-2 border w-10"></th>
          <th class="px-4 py-2 border">Project Name</th>
          <th class="px-4 py-2 border">Tools & Technologies</th>
          <th class="px-4 py-2 border">Type</th>
        </tr>
      </thead>
      <tbody>
        <!-- Project Row -->
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-2 border text-center">
            <input type="checkbox">
          </td>
          <td class="px-4 py-2 border flex items-center gap-2">
            <i class="fa-solid fa-pen text-gray-500 cursor-pointer hover:text-black"
               onclick="openEditProjectModal(
                 'Roman Catholic Cemetery System',
                 'Laravel, PHP, HTML',
                 'https://demo-link.com',
                 'https://github.com/example'
               )"></i>
            Roman Catholic Cemetery System
          </td>
          <td class="px-4 py-2 border">
            <span class="bg-black text-white text-xs px-2 py-1 rounded-full">Laravel</span>
            <span class="bg-black text-white text-xs px-2 py-1 rounded-full">PHP</span>
            <span class="bg-black text-white text-xs px-2 py-1 rounded-full">HTML</span>
          </td>
          <td class="px-4 py-2 border text-center">
            <button onclick="toggleProjectDetails(this)" class="focus:outline-none">
              <svg class="w-5 h-5 inline transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
          </td>
        </tr>

        <!-- Expanded Details Row -->
        <tr class="hidden project-details">
          <td colspan="4" class="px-4 py-4 border bg-gray-50">
            <div class="flex gap-4">
              <!-- Thumbnail -->
              <div class="w-52 h-32 bg-gray-300 flex items-center justify-center text-gray-500">
                Image Here
              </div>

              <!-- Description + Links -->
              <div class="flex-1 text-sm text-gray-700">
                <p class="mb-4">
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat.
                </p>

                <p class="mb-2">
                  <strong>Video URL :</strong>
                  <a href="#" class="text-blue-600 underline">Roman Catholic Cemetery System Demo Video</a>
                </p>

                <p>
                  <strong>Code URL :</strong>
                  <a href="#" class="text-blue-600 underline">Roman Catholic Cemetery System Code Repo</a>
                </p>
              </div>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Project Modal -->
<div id="projectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
  <div class="bg-white p-6 rounded-lg shadow-lg w-1/2">
    <h2 class="text-xl font-semibold mb-4">Add New Project</h2>
    <form>
      <div class="mb-4">
        <label class="block text-sm font-medium">Project Name</label>
        <input type="text" class="w-full border rounded px-3 py-2 mt-1" placeholder="Enter project name">
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium">Tools & Technologies</label>
        <input type="text" class="w-full border rounded px-3 py-2 mt-1" placeholder="e.g. Laravel, Vue.js, MySQL">
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium">Project Image</label>
        <input type="file" class="w-full border rounded px-3 py-2 mt-1">
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium">Demo Link</label>
        <input type="url" class="w-full border rounded px-3 py-2 mt-1" placeholder="https://demo-link.com">
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium">Code Link</label>
        <input type="url" class="w-full border rounded px-3 py-2 mt-1" placeholder="https://github.com/example">
      </div>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeProjectModal()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</button>
        <button type="submit" class="bg-black text-white px-4 py-2 rounded hover:bg-gray-800">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Project Modal -->
<div id="editProjectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
  <div class="bg-white p-6 rounded-lg shadow-lg w-1/2">
    <h2 class="text-xl font-semibold mb-4">Edit Project</h2>
    <form>
      <div class="mb-4">
        <label class="block text-sm font-medium">Project Name</label>
        <input type="text" id="editProjectName" class="w-full border rounded px-3 py-2 mt-1">
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium">Tools & Technologies</label>
        <input type="text" id="editProjectTools" class="w-full border rounded px-3 py-2 mt-1">
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium">Demo Link</label>
        <input type="url" id="editProjectDemo" class="w-full border rounded px-3 py-2 mt-1">
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium">Code Link</label>
        <input type="url" id="editProjectCode" class="w-full border rounded px-3 py-2 mt-1">
      </div>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeEditProjectModal()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</button>
        <button type="submit" class="bg-black text-white px-4 py-2 rounded hover:bg-gray-800">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
  function toggleProjectDetails(button) {
    const row = button.closest("tr");
    const detailsRow = row.nextElementSibling;
    const icon = button.querySelector("svg");

    detailsRow.classList.toggle("hidden");
    icon.classList.toggle("rotate-180");
  }

  function openProjectModal() {
    document.getElementById("projectModal").classList.remove("hidden");
  }

  function closeProjectModal() {
    document.getElementById("projectModal").classList.add("hidden");
  }

  function openEditProjectModal(name, tools, demo, code) {
    document.getElementById("editProjectName").value = name;
    document.getElementById("editProjectTools").value = tools;
    document.getElementById("editProjectDemo").value = demo;
    document.getElementById("editProjectCode").value = code;
    document.getElementById("editProjectModal").classList.remove("hidden");
  }

  function closeEditProjectModal() {
    document.getElementById("editProjectModal").classList.add("hidden");
  }
</script>
@endsection