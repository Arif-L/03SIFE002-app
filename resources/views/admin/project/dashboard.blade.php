
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="mt-10 px-7 font-comfortaa">

    <div class="mb-8">
        <h1 class="text-3xl font-bold">
            Dashboard Admin
        </h1>

        <p class="text-gray-500 mt-2">
            Selamat datang di halaman Dashboard Admin.
        </p>
    </div>
 
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
 
        <div class="bg-blue-500 text-white rounded-xl shadow-md p-6">
            <p class="text-lg font-semibold">
                Total Project
            </p>

            <h2 class="text-4xl font-bold mt-4">
                {{ $totalProject }}
            </h2>

            <p class="text-sm mt-2">
                Total data project
            </p>
        </div>
 
        <div class="bg-green-500 text-white rounded-xl shadow-md p-6">
            <p class="text-lg font-semibold">
                Total Customer
            </p>

            <h2 class="text-4xl font-bold mt-4">
                {{ $totalCustomer }}
            </h2>

            <p class="text-sm mt-2">
                Customer
            </p>
        </div>
 
        <div class="bg-yellow-500 text-white rounded-xl shadow-md p-6">
            <p class="text-lg font-semibold">
                Total Product
            </p>

            <h2 class="text-4xl font-bold mt-4">
                {{ $totalProduct }}
            </h2>

            <p class="text-sm mt-2">
                Product
            </p>
        </div>

    </div>
 
    <div class="mt-8">
        <a href="{{ route('admin.project.index') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg transition">
            Lihat Data Project
        </a>
    </div>

</div>

@endsection
