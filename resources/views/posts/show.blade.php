<!DOCTYPE html>
<html lang="et" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 min-h-screen text-base-content flex flex-col">

    <div class="navbar bg-base-100 shadow-sm px-4 md:px-8 flex-none">
        <div class="flex-1">
            <a href="/" class="btn btn-ghost text-xl font-bold">📚 MinuBlogi</a>
        </div>
        <div class="flex-none">
            <a href="/" class="btn btn-ghost btn-sm">← Tagasi avalehele</a>
        </div>
    </div>

    <div class="flex-1 w-full max-w-3xl mx-auto p-4 md:p-6 mt-6">
        <main class="bg-base-100 rounded-box shadow-sm p-6 md:p-8 w-full border border-base-300">
            
            @if($post->image)
                <figure class="mb-6 -mx-6 -mt-6 md:-mx-8 md:-mt-8">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="rounded-t-box w-full max-h-96 object-cover shadow-sm" />
                </figure>
            @endif

            <div class="text-xs md:text-sm opacity-50 mb-3">
                Postitatud: {{ $post->created_at->format('d.m.Y H:i') }}
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold mb-6 text-primary break-words">
                {{ $post->title }}
            </h1>

            <div class="text-base md:text-lg leading-relaxed whitespace-pre-line mb-8 text-neutral break-words">
                {{ $post->body }}
            </div>

            <div class="divider mt-8"></div>
            <div class="flex justify-between items-center gap-4">
                <a href="/" class="btn btn-outline btn-sm">← Tagasi</a>
                
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Kas oled kindel, et soovid selle postituse kustutada?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-error btn-outline btn-sm">Kustuta postitus</button>
                </form>
            </div>

        </main>
    </div>

</body>
</html>