@extends('layouts.app')
@section('title','About')

@section('content')
         
        <div class="flex justify-center mt-10">
            <div class="flex justify-center items-center mr-5 rounded bg-blue-500 h-8 w-18
            text-white shadow-lg shadow-blue-300 text-xl
            hover:font-semibold hover:-translate-0.5 transition ease-out duration-300
            hover:shadow-xl absolute left-5">
                <a href="{{ url('/project') }}" class="font-sans">back</a>
            </div>
            <div class="bg-white border rounded-lg mb-5 p-4 h-auto w-135
                            shadow-lg shadow-black
                            ">
                <div class="flex items-center justify-center">
                    <img src="{{ asset($data->Logo) }}" alt="salah">
                </div>

                <div class="flex mt-2 border-b justify-between">
                    <span>PROJECT:</span>
                    <span>{{ $data->Project }}</span>
                </div>

                <div class="flex mt-5 border-b justify-between">
                    <span>CUSTOMER:</span>
                    <span>{{ $data->Customer }}</span>
                </div>

                <div class="flex mt-5 border-b justify-between">
                    <span>Lokasi:</span>
                    <span>{{ $data->Lokasi }}</span>
                </div>

                <div class="flex mt-5 border-b justify-between">
                    <span>Tahun:</span>
                    <span>{{ $data->Tahun }}</span>
                </div>

                <div class="flex my-5 border-b justify-between">
                    <span>Product:</span>
                    <span>{{ $data->Product }}</span>
                </div>
            </div>
        </div>
@endsection