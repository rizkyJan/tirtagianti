<x-layout>
    <x-slot:title>Kelola Postingan Blog</x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Dashboard Admin</h1>
        <a href="/blogs/create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Tambah Postingan Baru
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 border-b text-left">Judul</th>
                    <th class="py-2 px-4 border-b text-left">Kategori</th>
                    <th class="py-2 px-4 border-b text-left">Penulis</th>
                    <th class="py-2 px-4 border-b text-left">Dibuat</th>
                    <th class="py-2 px-4 border-b text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $post->title }}</td>
                        <td class="py-2 px-4 border-b">{{ $post->category->name }}</td>
                        <td class="py-2 px-4 border-b">{{ $post->user->name }}</td>
                        <td class="py-2 px-4 border-b">{{ $post->created_at->diffForHumans() }}</td>
                        <td class="py-2 px-4 border-b flex space-x-2">
                            <a href="/blogs/{{ $post->slug }}/edit" class="bg-yellow-500 text-white py-1 px-3 rounded-md text-xs">Edit</a>
                            <form action="/blogs/{{ $post->slug }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white py-1 px-3 rounded-md text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>