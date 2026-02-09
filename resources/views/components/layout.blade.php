<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio | Creative Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">

    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="text-xl font-bold tracking-tight text-indigo-600">Dev.Porto</div>
                <div class="hidden md:flex space-x-8 font-medium text-slate-600">
                    <a href="#home" class="hover:text-indigo-600 transition">Home</a>
                    <a href="#projects" class="hover:text-indigo-600 transition">Projects</a>
                    <a href="#about" class="hover:text-indigo-600 transition">About</a>
                    <a href="#contact" class="px-4 py-2 rounded-full bg-indigo-600 text-white hover:bg-indigo-700 transition">Hire Me</a>
                </div>
            </div>
        </div>
    </nav>
    <main>
        {{ $slot }}
    </main>

    <footer id="contact" class="py-20 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Let's work together</h2>
            <p class="text-slate-400 mb-10 max-w-md mx-auto">Have a project in mind? I'm currently looking for new opportunities and freelance work.</p>
            <a href="mailto:hello@example.com" class="text-2xl font-semibold border-b-2 border-indigo-500 pb-2 hover:text-indigo-400 transition">
                hello@yourdomain.com
            </a>
            <div class="mt-20 pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-6 text-slate-500 text-sm">
                <p>© {{ date('Y') }} Portfolio. Built with Laravel & Tailwind CSS.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition">Twitter</a>
                    <a href="#" class="hover:text-white transition">GitHub</a>
                    <a href="#" class="hover:text-white transition">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>