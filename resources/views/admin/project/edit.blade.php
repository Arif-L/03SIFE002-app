
@extends('admin.layouts.app')

@section('title', 'Edit Project')

@section('content')

<div class="min-h-screen w-full px-5 py-10 font-comfortaa flex justify-center">

    <div class="w-full max-w-2xl">

        <div class="flex justify-between items-center mb-5">
            <a href="{{ route('admin.project.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                Kembali
            </a>
        
            <h4 class="text-2xl font-bold">Edit Project</h4>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

            <form action="{{ route('admin.project.update', $project->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')
 
                <div class="mb-5">
                    <label class="block font-semibold mb-2">Project</label>

                    <input
                        type="text"
                        name="Project"
                        value="{{ old('Project', $project->Project) }}"
                        class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan nama project"
                    >

                    @error('Project')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-5">
                    <label class="block font-semibold mb-2">Product</label>

                    <input
                        type="text"
                        name="Product"
                        value="{{ old('Product', $project->Product) }}"
                        class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan nama product"
                    >

                    @error('Product')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-5">
                    <label class="block font-semibold mb-2">Logo</label>

                    @if($project->Logo)
                        <div class="mb-3">
                            <img
                                src="{{ asset($project->Logo) }}"
                                alt="Logo Project"
                                class="w-32 h-24 object-contain border rounded-lg p-2"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        name="Logo"
                        accept="image/*"
                        class="w-full border rounded-lg p-3 hover:cursor-pointer"
                    >

                    <small class="text-gray-500">
                        Kosongkan jika tidak ingin mengganti logo.
                    </small>

                    @error('Logo')
                        <small class="block text-red-500">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-5">
                    <label class="block font-semibold mb-2">Customer</label>

                    <input
                        type="text"
                        name="Customer"
                        value="{{ old('Customer', $project->Customer) }}"
                        class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan nama customer"
                    >

                    @error('Customer')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-5">
                    <label class="block font-semibold mb-2">Lokasi</label>

                    <input
                        type="text"
                        name="Lokasi"
                        value="{{ old('Lokasi', $project->Lokasi) }}"
                        class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan lokasi project"
                    >

                    @error('Lokasi')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-6">
                    <label class="block font-semibold mb-2">Tahun</label>

                    <input
                        type="number"
                        name="Tahun"
                        value="{{ old('Tahun', $project->Tahun) }}"
                        class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan tahun"
                    >

                    @error('Tahun')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="flex justify-end gap-3">

                    <a href="{{ route('admin.project.index') }}"
                       class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                        Update Project
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
