@extends('layouts.admin')

@section('content')
<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Certificates</h1>

  <!-- Certificates List -->
  <div class="bg-white border rounded-xl overflow-hidden">
    <!-- Header -->
    <div class="flex justify-between items-center bg-gray-100 px-4 py-3 border-b">
      <h2 class="font-semibold">Certifications</h2>
      <button onclick="document.getElementById('addCertificateModal').classList.remove('hidden')" 
              class="bg-black text-white px-4 py-2 rounded-md hover:bg-blue-600">
        <i class="fa-solid fa-plus mr-1"></i> Add Certificate
      </button>
    </div>

    <!-- Table -->
    <table class="w-full text-left">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="px-4 py-2">Certificate Name</th>
          <th class="px-4 py-2">Date Received</th>
          <th class="px-4 py-2">Description</th>
          <th class="px-4 py-2">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-b">
          <td class="px-4 py-3">Laravel Advanced Certification</td>
          <td class="px-4 py-3">June 2023</td>
          <td class="px-4 py-3">Completed Laravel advanced training and certification exam.</td>
          <td class="px-4 py-3 flex space-x-3">
            <button class="text-blue-500 hover:text-blue-700"
                    onclick="openEditCertificateModal('Laravel Advanced Certification','2023-06-01','Completed Laravel advanced training and certification exam.')">
              <i class="fa-solid fa-pen"></i>
            </button>
            <button class="text-red-500 hover:text-red-700">
              <i class="fa-solid fa-trash"></i>
            </button>
          </td>
        </tr>
        <tr>
          <td class="px-4 py-3">AWS Cloud Practitioner</td>
          <td class="px-4 py-3">March 2022</td>
          <td class="px-4 py-3">AWS Certified Cloud Practitioner exam successfully completed.</td>
          <td class="px-4 py-3 flex space-x-3">
            <button class="text-blue-500 hover:text-blue-700"
                    onclick="openEditCertificateModal('AWS Cloud Practitioner','2022-03-01','AWS Certified Cloud Practitioner exam successfully completed.')">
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

<!-- Add Certificate Modal -->
<div id="addCertificateModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
  <div class="bg-white rounded-lg p-6 w-1/3 shadow-lg">
    <h2 class="text-lg font-bold mb-4">Add Certificate</h2>
    <form>
      <div class="mb-3">
        <label class="block text-sm font-medium">Certificate Name</label>
        <input type="text" class="w-full border rounded px-3 py-2" placeholder="Enter certificate name">
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium">Date Received</label>
        <input type="date" class="w-full border rounded px-3 py-2">
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium">Description</label>
        <textarea class="w-full border rounded px-3 py-2" rows="3" placeholder="Enter description"></textarea>
      </div>
      <div class="flex justify-end space-x-2">
        <button type="button" onclick="document.getElementById('addCertificateModal').classList.add('hidden')" 
                class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-black text-white rounded hover:bg-blue-600">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Certificate Modal -->
<div id="editCertificateModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
  <div class="bg-white rounded-lg p-6 w-1/3 shadow-lg">
    <h2 class="text-lg font-bold mb-4">Edit Certificate</h2>
    <form>
      <div class="mb-3">
        <label class="block text-sm font-medium">Certificate Name</label>
        <input type="text" id="editCertificateName" class="w-full border rounded px-3 py-2">
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium">Date Received</label>
        <input type="date" id="editCertificateDate" class="w-full border rounded px-3 py-2">
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium">Description</label>
        <textarea id="editCertificateDescription" class="w-full border rounded px-3 py-2" rows="3"></textarea>
      </div>
      <div class="flex justify-end space-x-2">
        <button type="button" onclick="document.getElementById('editCertificateModal').classList.add('hidden')" 
                class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-black text-white rounded hover:bg-blue-600">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Script -->
<script>
  function openEditCertificateModal(name, date, description) {
    document.getElementById('editCertificateName').value = name;
    document.getElementById('editCertificateDate').value = date;
    document.getElementById('editCertificateDescription').value = description;
    document.getElementById('editCertificateModal').classList.remove('hidden');
  }
</script>
@endsection