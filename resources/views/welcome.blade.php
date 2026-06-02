<!DOCTYPE html>
<html lang="et" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minu Minimaalne Blogi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 min-h-screen text-base-content">

    <div class="navbar bg-base-100 shadow-sm px-4 md:px-8">
        <div class="flex-1">
            <a href="/" class="btn btn-ghost text-xl font-bold">📚 MinuBlogi</a>
        </div>
        <div class="flex-none gap-4">
            @if (Route::has('login'))
                <div class="flex gap-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-ghost btn-sm">Töölaud</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Logi sisse</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline btn-sm">Registreeru</a>
                        @endif
                    @endauth
                </div>
            @endif
            
            <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm">+ Uus postitus</a>
        </div>
    </div>

    <main class="max-w-4xl mx-auto p-6 mt-6">
        
        @if(session('success'))
            <div class="alert alert-success shadow-md mb-6">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="hero bg-base-100 rounded-box p-6 mb-8 shadow-sm">
            <div class="hero-content text-center">
                <div class="max-w-md">
                    <h1 class="text-3xl font-bold">Tere tulemast minu blogisse!</h1>
                    <p class="py-4 text-sm opacity-70">Kirjutan siin veebiarendusest, Laravelist ja daisyUI disainist.</p>
                </div>
            </div>
        </div>

        <h2 class="text-2xl font-bold mb-4">Viimased postitused</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            @forelse($posts as $post)
                <div class="card bg-base-100 shadow-sm border border-base-300">
                    @if($post->image)
                        <figure class="px-4 pt-4">
                            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="rounded-xl h-48 w-full object-cover" />
                        </figure>
                    @endif
                    <div class="card-body">
                        <h2 class="card-title">{{ $post->title }}</h2>
                        <p>{{ Str::limit($post->body, 120) }}</p>
                        <div class="card-actions justify-end">
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary btn-sm">Loe edasi</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info col-span-2">
                    <span>Hetkel postitusi pole. Lisa oma esimene postitus ülevalt nupust!</span>
                </div>
            @endforelse

        </div>
    </main>

    <footer class="footer footer-center p-4 bg-base-300 text-base-content mt-12">
        <aside>
            <p>© 2026 - Kõik õigused kaitstud</p>
        </aside>
    </footer>

</body>
</html>