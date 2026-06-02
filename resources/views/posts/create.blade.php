<!DOCTYPE html>
<html lang="et" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uus postitus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 min-h-screen text-base-content">

    <div class="navbar bg-base-100 shadow-sm px-4 md:px-8">
        <div class="flex-1">
            <a href="/" class="btn btn-ghost text-xl font-bold">📚 MinuBlogi</a>
        </div>
    </div>

    <main class="max-w-xl mx-auto p-6 mt-10 bg-base-100 rounded-box shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-neutral">Loo uus blogipostitus</h1>

        <form action="{{ route('posts.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf 

            <div class="flex flex-col w-full gap-1">
                <label class="text-sm font-semibold opacity-80">Postituse pealkiri</label>
                <input type="text" name="title" placeholder="Kirjuta siia pealkiri..." class="input input-bordered w-full" required />
            </div>

            <div class="flex flex-col w-full gap-1">
                <label class="text-sm font-semibold opacity-80">Pildi URL (vabatahtlik)</label>
                <input type="url" name="image" placeholder="https://picsum.photos/id/1/600/400" class="input input-bordered w-full" />
            </div>

            <div class="flex flex-col w-full gap-1">
                <label class="text-sm font-semibold opacity-80">Postituse sisu</label>
                <textarea name="body" class="textarea textarea-bordered h-40 w-full" placeholder="Kirjuta oma postituse sisu siia..." required></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="/" class="btn btn-ghost">Tühista</a>
                <button type="submit" class="btn btn-primary px-6">Salvesta postitus</button>
            </div>
        </form>
    </main>

</body>
</html>