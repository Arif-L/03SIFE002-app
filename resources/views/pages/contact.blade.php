@extends('layouts.app')
@section('title','Contact')

@section('content')
    <div class="container mx-auto px-25 py-8">
        <div class="flex justify-center text-blue-500 
                    font-sans font-bold text-2xl ">
            <p>HUBUNGI KAMI</p>
        </div>

        <div class="flex flex-col justify-center items-center text-gray-500 
                    font-sans font-bold text-base mt-3">
            <p>Untuk penawaran produk dan pertanyaan, silakan hubungi tim penjualan kami.</p>

            <br>

            <div class="rounded-2xl bg-gray-100 w-150 h-23 px-5 py-5 flex flex-col justify-center">
                <p class="text-black text-xl border-b border-gray-300">Alamat</p>
                <p class="text-black text-base mt-2">JL. Hayam Wuruk, No. 4 F-H, Jakarta Pusat, DKI Jakarta, 10120, Indonesia</p>
            </div>

            <div class="rounded-2xl bg-gray-100 w-150 h-23 px-5 py-5 mt-5 flex flex-col justify-center">
                <p class="text-black text-xl border-b border-gray-300">Telepon</p>
                <p class="text-black text-base mt-2">(021) 384-0834</p>
            </div>

            <div class="rounded-2xl bg-gray-100 w-150 h-23 px-5 py-5 mt-5 flex flex-col justify-center">
                <p class="text-black text-xl border-b border-gray-300">Email</p>
                <p class="text-black text-base mt-2">sales@ptduta.com</p>
            </div>

            <div class="rounded-2xl bg-gray-100 w-150 h-23 px-5 py-5 mt-5 flex flex-col justify-center">
                <p class="text-black text-xl border-b border-gray-300">Jam Operasional</p>
                <p class="text-black text-base mt-2">Senin – Jumat, 08.00 – 17.00 WIB</p>
            </div>
        </div>

    </div>
@endsection