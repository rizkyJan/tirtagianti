<x-layout>
        <x-slot:title>{{ $title }}</x-slot>

    <h1 class="text-3xl font-bold">{{ $title }}</h1>

    <div class="mt-8 space-y-6">
    @foreach ($posts as $post)
        <article class="p-6 border rounded-lg shadow-sm bg-white">
            <h2 class="text-2xl font-semibold text-gray-900">{{ $post->title }}</h2>
            <span class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</span> | By
            
            <a href="/users/{{ $post->user->username }}" class="text-sm text-gray-500 hover:underline"> {{ $post->user->name }}</a> In
            <a href="/categories/{{ $post->category->slug }}" class="text-sm text-gray-500 hover:underline">{{ $post->category->name }}</a>

            <p class="mt-2 text-gray-600">{{ $post->body }}</p>
            <a href="/blogs/{{ $post->slug }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 font-medium">Read more &rarr;</a>
        </article>
    @endforeach
    </div>
</x-layout>