@extends('layouts.app')
@section('title','Home')

@section('content')
    <div class="font-inter container mx-auto px-25 py-8">
        <p class="font-inter text-2xl text-red-500 font-semibold mt-5">
            SOLUSI KELISTRIKAN ANDA
        </p>
        <p class="text-3xl text-blue-500 font-bold">
            Dengan Kami, 
            Listrik Anda <span class="text-red-500">Aman</span> 
            dan <span class="text-red-500">Andal</span>
        </p>

        <p class="text-[20px] my-5 text-gray-600"   > 
            PT. Duta Listrik Graha Prima menyediakan solusi kelistrikan anda dengan 
            panel berkualitas untuk semua Sektor Industri dengan Spesialiasasi , 
            Mall & Apartment, Gedung Perkantoran, Rumah Sakit, Data Center, 
            Mining hingga Infrastruktur (Bandara, Pelabuhan, MRT dan LRT) 
            dengan menggunakan merk “Duta Listrik Graha Prima”.
        </p>

        <p class="text-[20px] my-5 text-gray-600">
            PT. Duta Listrik Graha Prima memproduksi beberapa jenis panel diantaranya meliputi: Metal Clad Switchgear (MV), 
            Metal Enclosed Switchgear (MV), IEC Type Tested LV Switchboard, MCC Panel, 
            Control Panel Genset, ATS Panel, Inverter Panel dan Distribution Panel. 
            Pemeriksaan hasil produksi PT. DLGP dilengkapi dengan alat uji yang kami miliki termasuk : Inject Current, Load Bank Test, Polarity Test, Megger Test dan Hipot Test.
        </p>

        <div class="flex rounded-2xl w-50 h-15 bg-red-600 items-center justify-center mt-10
                    hover:-translate-1 transition ease-out duration-500 cursor-pointer
                    shadow-2xl shadow-red-400
                    hover:shadow-xl hover:shadow-red-500">
            <a href="{{ url('/project') }}" class="font-semibold text-white text-xl">PROJECT</a>
        </div>

        <div class="flex flex-col items-center justify-center mt-10">
            <p class="font-sans text-[20px] text-gray-500 mt-2">DISTRIBUTOR RESMI DARI</p>
                <div class="flex gap-4 my-10 items-center justify-center">
                    <a href="https://www.fujielectric.com/"><img src="{{ asset('fuji.png') }}" alt="" class="w-75 h-25 
                    hover:-translate-1 transition ease-out duration-500 cursor-pointer"></a>
                    <a href="https://www.ls-electric.com/"><img src="{{ asset('ls.png') }}" alt="" class="w-75 h-25 
                    hover:-translate-1 transition ease-out duration-500 cursor-pointer"></a>
                    <a href="https://www.mcgsurge.com/"><img src="{{ asset('mcg.png') }}" alt="" class="w-80 h-25 
                    hover:-translate-1 transition ease-out duration-500 cursor-pointer"></a>
                    <a href="https://www.securemeters.com/"><img src="{{ asset('secure.png') }}" alt="" class="w-75 h-25 
                    hover:-translate-1 transition ease-out duration-500 cursor-pointer">
                </div>
        </div>
    </div>
@endsection