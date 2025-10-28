<x-layout>
    <x-slot:title>Admin Dashboard</x-slot>

    <div class="p-8">
        <h1 class="text-3xl font-bold mb-4">Selamat Datang di Dashboard Admin</h1>
        <p class="text-gray-600">Anda berhasil login sebagai administrator.</p>
        
        <div class="mt-8">
            <h2 class="text-2xl font-semibold mb-2">Pintasan</h2>
            <ul class="list-disc list-inside space-y-1">
                <li><a href="{{ route('admin.blogs.index') }}" class="text-blue-500 hover:underline">Kelola Postingan Blog</a></li>
                </ul>
        </div>
    </div>
</x-layout>