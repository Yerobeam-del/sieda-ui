<form method="POST" action="{{ route('rbac.permissions.store') }}" class="mb-6">
    @csrf
    <div class="flex gap-2">
        <input type="text" name="name" placeholder="Permission baru" class="border rounded p-2 w-full">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Tambah</button>
    </div>
</form>
