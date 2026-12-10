
@extends('admin.layouts.app')

@section('title', 'Detail Project')

@section('content')

<div class="min-h-screen px-5 py-10 font-comfortaa flex flex-col justify-center items-center">

    <div class="w-full max-w-2xl">
 
        <div class="flex justify-between items-center mb-5">
            <h4 class="text-2xl font-bold">Detail Project</h4>

            <a href="{{ route('admin.project.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                Kembali
            </a>
        </div>
 
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
 
            <div class="flex flex-col items-center mb-6">

                @if($project->Logo)
                    <img
                        src="{{ asset($project->Logo) }}"
                        alt="Logo Project"
                        class="w-36 h-36 object-contain border rounded-xl p-3"
                    >
                @else
                    <div class="w-36 h-36 bg-gray-100 rounded-xl flex items-center justify-center">
                        <span class="text-gray-400">Tidak ada logo</span>
                    </div>
                @endif

                <h2 class="text-xl font-bold mt-3">
                    {{ $project->Project }}
                </h2>

            </div>

            <hr class="mb-5">
 
            <div class="space-y-4">

                <div class="grid grid-cols-3 gap-1 mb-3">
                    <p class="font-semibold text-gray-600">Project</p>
                    <p class="col-span-2">{{ $project->Project ?? '-' }}</p>
                </div>

                <div class="grid grid-cols-3 gap-1 mb-3">
                    <p class="font-semibold text-gray-600">Product</p>
                    <p class="col-span-2">{{ $project->Product ?? '-' }}</p>
                </div>

                <div class="grid grid-cols-3 gap-1 mb-3">
                    <p class="font-semibold text-gray-600">Customer</p>
                    <p class="col-span-2">{{ $project->Customer ?? '-' }}</p>
                </div>

                <div class="grid grid-cols-3 gap-1 mb-3">
                    <p class="font-semibold text-gray-600">Lokasi</p>
                    <p class="col-span-2">{{ $project->Lokasi ?? '-' }}</p>
                </div>

                <div class="grid grid-cols-3 gap-1 mb-3">
                    <p class="font-semibold text-gray-600">Tahun</p>
                    <p class="col-span-2">{{ $project->Tahun ?? '-' }}</p>
                </div>

            </div>

            <hr class="my-6">
 
            <div class="flex mt-3 justify-between">
                <a href="{{ route('admin.project.print', $project->id) }}"
                target="_blank"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">
                    Print PDF
                </a>
                <a href="{{ route('admin.project.edit', $project->id) }}"
                   class="bg-yellow-500 text-white px-5 py-2 rounded-lg hover:bg-yellow-600 transition">
                    Edit Project
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
