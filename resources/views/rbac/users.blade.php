@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4">Manajemen User & Role</h2>

    @foreach($users as $user)
        <div class="mb-4 p-4 border rounded shadow">
            <h3 class="text-lg font-semibold">{{ $user->name }} <span class="text-sm text-gray-500">({{ $user->email }})</span></h3>
            <form method="POST" action="{{ route('rbac.users.update', $user) }}">
                @csrf
                <div class="flex flex-wrap gap-3 mt-2">
                    @foreach($roles as $role)
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                            <span>{{ ucfirst($role->name) }}</span>
                        </label>
                    @endforeach
                </div>
                <button class="mt-3 bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-700">Update Roles</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
