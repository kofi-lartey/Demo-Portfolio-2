<x-layout>
    <x-slot:title>
        Welcome to my Portfolio
    </x-slot:title>
    <section id="home" class="pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-sm font-semibold mb-6">Available for new opportunities</span>
                <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight mb-6">
                    Building digital <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-600">experiences</span> that matter.
                </h1>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto mb-10">
                    Full-stack developer specializing in Laravel, Tailwind CSS, and Vue.js. I turn complex problems into elegant, functional web applications.
                </p>
                <div class="flex justify-center gap-4">
                    <a href="#projects" class="px-8 py-4 bg-slate-900 text-white rounded-2xl font-semibold hover:bg-slate-800 transition shadow-lg shadow-slate-200">View My Work</a>
                    <a href="#" class="px-8 py-4 bg-white border border-slate-200 text-slate-700 rounded-2xl font-semibold hover:bg-slate-50 transition">Read Blog</a>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold mb-4">Selected Projects</h2>
                    <p class="text-slate-500">A glimpse into the applications I've built recently.</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-3xl bg-slate-100 mb-6 aspect-video flex items-center justify-center border border-slate-100 shadow-sm transition-all group-hover:shadow-xl">
                         <span class="text-slate-400 font-medium">Project Image Here</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">E-commerce Engine</h3>
                    <p class="text-slate-600 mb-4">A high-performance headless commerce API built with Laravel and Redis.</p>
                    <div class="flex gap-2">
                        <span class="px-3 py-1 bg-slate-100 rounded-md text-xs font-medium text-slate-600">Laravel</span>
                        <span class="px-3 py-1 bg-slate-100 rounded-md text-xs font-medium text-slate-600">Stripe</span>
                    </div>
                </div>

                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-3xl bg-slate-100 mb-6 aspect-video flex items-center justify-center border border-slate-100 shadow-sm transition-all group-hover:shadow-xl">
                        <span class="text-slate-400 font-medium">Project Image Here</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">SaaS Analytics Dashboard</h3>
                    <p class="text-slate-600 mb-4">Real-time data visualization platform for marketing agencies.</p>
                    <div class="flex gap-2">
                        <span class="px-3 py-1 bg-slate-100 rounded-md text-xs font-medium text-slate-600">Vue.js</span>
                        <span class="px-3 py-1 bg-slate-100 rounded-md text-xs font-medium text-slate-600">Tailwind</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
