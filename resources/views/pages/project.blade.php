@extends('layouts.app')
@section('title','Project')

@section('content')
    <div class="font-inter container mx-auto px-25 py-8">
        <div>
            <p class="text-xl"> Beberapa Project Dari 2023 - 2026</p>
            <p> <span class="font-bold text-base text-blue-500"> <a href="{{ url('/about') }}">PT. Duta Listrik Graha Prima </a></span>selaku distributor panel listrik 
                telah melayani banyak perusahaan dalam membangun, dan mengooperasikan panel listrik, 
                demi terwujudnya kelancaran aktivitas dalam perusahaan dan instansi tersebut. 
                Berikut beberapa referensi project yang telah kami lakukan selaku distributor 
                panel listrik di indonesia.</p>
            <div>
                <div class="flex items-center justify-center">
                    @foreach ($data as $kuda )
                        <div class="bg-white border rounded-lg m-5 p-5 h-auto w-80
                        shadow-lg shadow-black
                        hover:-translate-0.5 transition ease-out duration-500
                        hover:shadow-xl hover:shadow-black
                        ">
                            <div>
                                <h2 class="border-b border-gray-300 my-2">{{ $kuda->Project }}</h2>
                            </div>
                            <div class="flex justify-center items-center mb-auto h-50">
                                <img src="{{ $kuda->Logo }}" alt="" class="w-auto h-auto mb-2 p-2 max-w-full max-h-full object-contain">
                            </div>
                            <div class="py-2 flex flex-col justify-end">
                                <p>{{ $kuda->Customer }}</p>
                                <div class="flex rounded bg-emerald-500 h-7 w-16 mt-3
                                justify-center items-center text-white shadow-lg shadow-emerald-500
                                hover:font-semibold transition ease-out duration-500   ">
                                    <a href="/detail/{{ $kuda->id }}" class="font-sans text-lg"
                                    >more</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
 
            <div class="mt-5">
                    {{ $data->links() }}
            </div>
        </div>
    </div>
@endsection