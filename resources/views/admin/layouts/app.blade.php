<!DOCTYPE html>
<html lang="en">
<head>
    @vite('resources/css/app.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="bg-gray-100">
    <div class="flex font-comfortaa min-h-screen">
        <div class="flex flex-col bg-slate-700 min-h-screen  w-64 p-2">
            <div class="flex text-white mt-10 h-10 pb-3 w-full border-b justify-center items-center">
                <h3 class="font-semibold text-2xl ">Admin Dashboard</h3>
            </div>

            <div class="flex flex-col justify-center items-center gap-5">
                <div class="flex mt-7 items-center p-2 rounded h-10 w-57 
                            hover:-translate-1 transition ease-out duration-500 cursor-pointer
                            hover:bg-blue-500 hover:font-bold">
                    <a class="text-white text-xl font-medium" href="{{ url('/admin/dashboard') }}">Dashboard</a>
                </div>

                <div class="flex items-center p-2 rounded h-10 w-57 
                            hover:-translate-1 transition ease-out duration-500 cursor-pointer
                            hover:bg-blue-500 hover:font-bold">
                    <a class="text-white text-xl font-medium" href="{{ url('/admin/project') }}">Project</a>
                </div>

                <div class="flex items-center p-2 rounded h-10 w-57 
                            hover:-translate-1 transition ease-out duration-500 cursor-pointer
                            hover:bg-blue-500 hover:font-bold">
                    <a class="text-white text-xl font-medium" href="/">Home</a>
                </div>
            </div>

            <div class="flex justify-between mt-auto mb-3 px-3">
                <p class="text-white">Hallo, Admin</p>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="text-white hover:text-red-500 transition duration-300 hover:cursor-pointer">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    
        <div class="flex-1 min-w-0">
            @yield('content')
        </div>
    </div>
</body>
</html>