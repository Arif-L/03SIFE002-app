<div class="flex justify-between items-center px-15 border-b border-gray-200">
    <a href="{{ url('/') }}">
        <img src="{{ asset("OIP.jpeg") }}" alt=""
        class="w-20 h-20">
    </a>
    <nav class="flex gap-10 font-sans">
        <a href="/" 
            class="text-xl font-medium
            hover:text-black hover:-translate-y-1 transition ease-out duration-500 cursor-pointer">
            Home</a>
        <a href="{{ url('/project') }}" 
            class="rounded text-xl font-medium
            hover:text-black hover:-translate-y-1 transition ease-out duration-500 cursor-pointer">
            Project</a>
        <a href="{{ url('/about') }}" 
            class="rounded text-xl font-medium
            hover:text-black hover:-translate-y-1 transition ease-out duration-500 cursor-pointer">
            About</a>
        <a href="{{ url('/contact') }}" 
            class="rounded text-xl font-medium
            hover:text-black hover:-translate-y-1 transition ease-out duration-500 cursor-pointer">
            Contact Us</a>
        <a href="{{ url('/admin/project') }}" 
            class="rounded text-xl font-medium
            hover:text-black hover:-translate-y-1 transition ease-out duration-500 cursor-pointer">
            Admin</a>
    </nav>
</div>