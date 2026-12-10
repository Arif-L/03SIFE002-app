
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">
 
    <div class="min-h-screen flex justify-center items-center px-5 py-10">
 
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden">
 
            <div class="bg-yellow-400 text-gray-900 text-center py-5 px-4">
                <h4 class="text-2xl font-bold">
                    Admin Login
                </h4>
            </div>
 
            <div class="p-6">
 
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-5">

                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif
                
                <form method="POST" action="#" >

                    @csrf
 
                    <div class="mb-5">
                        <label for="email"
                            class="block text-gray-700 font-semibold mb-2">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required
                            autofocus
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        >
                    </div>
 
                    <div class="mb-6">
                        <label for="password"
                            class="block text-gray-700 font-semibold mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        >
                    </div>
 
                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-300">
                        Login
                    </button>

                </form>
 
                <div class="text-center mt-6 pt-4 border-t border-gray-200 text-gray-500">

                    <small>
                        Demo Login: admin@example.com / password
                    </small>

                </div>

            </div>
        </div>

    </div>

</body>
</html>
