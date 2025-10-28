<x-layout>
    <x-slot:title>Selamat Datang di halaman dashboard</x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Dashboard Saya</h1>
        
        <a href="{{ route('blogs.create') }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Tambah Post
        </a>
    </div>

    <div class="mt-8 space-y-6">
        @foreach ($posts as $post)
            <article class="p-6 border rounded-lg shadow-sm bg-white relative">
                
                <div class="absolute top-4 right-4 flex space-x-2">
                    <a href="{{ route('blogs.edit', $post->slug) }}"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded-md text-xs">
                        Edit
                    </a>
                    
                    <form action="{{ route('blogs.destroy', $post->slug) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus postingan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded-md text-xs">
                            Delete
                        </button>
                    </form>
                </div>
                
                <h2 class="text-2xl font-semibold text-gray-900">{{ $post->title }}</h2>
                <span class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</span> | By

                <a href="/users/{{ $post->user->username }}" class="text-sm text-gray-500 hover:underline">
                    {{ $post->user->name }}</a> In
                <a href="/categories/{{ $post->category->slug }}"
                    class="text-sm text-gray-500 hover:underline">{{ $post->category->name }}</a>

                <p class="mt-2 text-gray-600">{{ $post->body }}</p>
                <a href="/blogs/{{ $post->slug }}"
                    class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 font-medium">Read more &rarr;</a>
            </article>
        @endforeach
    </div>
</x-layout>