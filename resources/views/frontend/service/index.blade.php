@extends('frontend.layouts.layout')

@section('title', 'Our Services — Sakura IT Solutions')

@section('content')

    <section class="pt-28 pb-20 bg-slate-50 dark:bg-[#111827] transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <!-- Heading -->
            <div class="text-center max-w-3xl mx-auto mb-14" data-aos="fade-up">
                <span class="inline-block text-sm font-bold tracking-[0.15em] text-indigo-600 dark:text-indigo-400 uppercase mb-3 transition-colors duration-300">
                    All Our Services
                </span>
                <h1 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white tracking-tight transition-colors duration-300">
                    What We Do at
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-500 dark:from-indigo-400 dark:to-violet-400">
                        Sakura
                    </span>
                </h1>
                <p class="mt-3 text-slate-600 dark:text-slate-400 leading-relaxed transition-colors duration-300">
                    From simple APIs to complex enterprise dashboards, we provide end-to-end development services tailored to your business needs.
                </p>
            </div>

            <!-- Grid -->
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($services as $service)
                    <a href="{{ route('service.details', $service->slug) }}"
                       class="group bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm hover:shadow-xl
                              transition-all duration-300 ease-in-out border border-slate-200 dark:border-slate-800
                              hover:border-indigo-500/30 dark:hover:border-indigo-500/30"
                       data-aos="fade-up">

                        <div class="h-14 w-14 flex items-center justify-center rounded-xl
                            bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-2xl mb-4
                            transition-colors duration-300">
                            <i class="{{ $service->icon }}"></i>
                        </div>

                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors duration-300">
                            {{ $service->title }}
                        </h3>

                        <p class="mt-2 text-slate-600 dark:text-slate-400 text-sm leading-relaxed transition-colors duration-300">
                            {{ $service->short_description }}
                        </p>

                        <span class="inline-flex items-center gap-2 mt-4 text-indigo-600 dark:text-indigo-400 font-medium text-sm
                               group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors">
                            View Details <i class="fa-solid fa-arrow-right text-xs"></i>
                        </span>
                    </a>
                @endforeach

            </div>

        </div>
    </section>

@endsection