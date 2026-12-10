@extends('admin.layouts.app')

@section('title', 'Detail Project')

@section('content')
    <div class="flex flex-col font-comfortaa mt-10 px-7">
        <div class="flex justify-between items-center">
            <p class="text-3xl font-bold">Data Project</p>
            <div class="flex gap-5">
            <a href="{{ route('admin.project.create') }}"
                class="bg-green-500 hover:bg-green-700 hover:-translate-y-1 text-white px-4 py-2 rounded-lg font-bold transition ease-out duration-500">
                    Tambah Project
            </a>

            <a href="{{ route('admin.project.pdf') }}"
                target="_blank"
                class="bg-red-600 hover:bg-red-700 hover:-translate-y-1 text-white font-bold px-4 py-2 rounded-lg transition ease-out duration-500">
                    Export PDF
            </a>
            </div>
        </div>

        <div class="overflow-x-auto border rounded mt-5 p-10">
             <table class="w-full table-fixed border-collapse item text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Logo</th>
                        <th>Customer</th>
                        <th>Project</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($projects as $project)
                    <tr>
                        <td class="align-middle">{{ $loop->iteration + ($projects->currentPage()-1)*$projects->perPage() }}</td>
                        <td class="">
                            @if($project->Logo)
                            <div class="my-2 flex justify-center items-center">
                                <img class="w-auto h-auto max-w-full max-h-full object-contain" src="{{ asset($project->Logo) }}" width="80" style="object-fit:cover;height:60px;">
                            </div>    
                            @else
                                -
                            @endif
                        </td>
                        <td class="align-middle">{{ $project->Customer }}</td>
                        <td class="align-middle">{{ $project->Project }}</td>
                        <td class="align-middle">{{ $project->Tahun }}</td>
                        <td class="gap-2">
                            <div class=" text-white flex justify-between">
                                <a href="{{ route('admin.project.show', $project->id) }}" class="inline-block bg-blue-500 hover:bg-blue-700  px-1 rounded hover:-translate-y-0.5 transition ease-out duration-500 font-bold">Detail</a>
                                <a href="{{ route('admin.project.edit', $project->id) }}" class="inline-block bg-yellow-500 hover:bg-yellow-700 px-1 rounded hover:-translate-y-0.5 transition ease-out duration-500 font-bold">Edit</a>
                                <form action="{{ route('admin.project.destroy', $project->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus project ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="hover:cursor-pointer bg-red-500 hover:bg-red-700 hover:-translate-y-1 text-white px-1 rounded transition duration-500 font-bold">
                                        Hapus
                                    </button>

                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-5">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
@endsection