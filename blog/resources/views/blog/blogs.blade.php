<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    <h2>Welcome to {{ $title }}</h2>
    <div class="mt-8 space-y-6">
        <article class="p-6 border rounded-lg shadow-sm bg-white">
            <h2 class="text-2xl font-semibold text-gray-900">{{ $post->title }}</h2>
            <p class="mt-2 text-gray-600">{{ $post->body }}</p>
            <a href="/blogs" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 font-medium">&larr; Back to all blogs</a>
        </article>
    </div>
</x-layout>