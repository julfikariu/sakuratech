@extends('frontend.layouts.layout')

@section('title', $service->title . ' — Sakura IT Solutions')

@section('content')

    <!-- Service Details Hero -->
    <section class="pt-28 pb-20 bg-slate-50 dark:bg-[#111827] transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <!-- Breadcrumb -->
            <nav class="mb-8 flex items-center text-sm text-slate-500 dark:text-slate-400" data-aos="fade-up">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Home</a>
                <i class="fas fa-chevron-right mx-3 text-xs"></i>
                <a href="{{ route('service') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Services</a>
                <i class="fas fa-chevron-right mx-3 text-xs"></i>
                <span class="text-slate-900 dark:text-white font-medium">{{ $service->title }}</span>
            </nav>

            <!-- Page Title -->
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-3xl mb-6">
                    <i class="{{ $service->icon }}"></i>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight transition-colors duration-300">
                    {{ $service->title }}
                </h1>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed transition-colors duration-300">
                    {{ $service->short_description }}
                </p>
            </div>

            <!-- Content Grid -->
            <div class="grid lg:grid-cols-3 gap-10" data-aos="fade-up">

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    @if($service->thumbnail_url)
                        <div class="overflow-hidden rounded-2xl shadow-md mb-10 border border-slate-200 dark:border-slate-800">
                            <img src="{{ $service->thumbnail_url }}"
                                 alt="{{ $service->title }}"
                                 class="w-full h-auto object-cover">
                        </div>
                    @endif

                    <div class="bg-white dark:bg-slate-900 rounded-2xl p-8 border border-slate-200 dark:border-slate-800 transition-colors duration-300">
                        <div class="prose prose-slate dark:prose-invert max-w-none
                            prose-headings:font-bold prose-headings:text-slate-900 dark:prose-headings:text-white
                            prose-p:text-slate-600 dark:prose-p:text-slate-400 prose-p:leading-relaxed
                            prose-li:text-slate-600 dark:prose-li:text-slate-400
                            prose-a:text-indigo-600 dark:prose-a:text-indigo-400">
                            {!! $service->description !!}
                        </div>

                        <div class="mt-10 pt-8 border-t border-slate-200 dark:border-slate-800">
                            <a href="{{ url('/#contact') }}"
                               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-3 rounded-full
                                      hover:shadow-[0_15px_30px_-10px_rgba(99,102,241,0.4)] transition-all duration-300">
                                Start Your Project
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-28">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4 transition-colors duration-300">
                            Other Services
                        </h3>
                        <div class="space-y-3">
                            @foreach($relatedServices as $related)
                                <a href="{{ route('service.details', $related->slug) }}"
                                   class="group flex items-center gap-4 bg-white dark:bg-slate-900 rounded-xl p-4
                                          border border-slate-200 dark:border-slate-800
                                          hover:border-indigo-500/30 dark:hover:border-indigo-500/30
                                          hover:shadow-md transition-all duration-300">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center
                                                text-indigo-600 dark:text-indigo-400 text-lg flex-shrink-0 transition-colors duration-300">
                                        <i class="{{ $related->icon }}"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors duration-300">
                                            {{ $related->title }}
                                        </h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">
                                            {{ $related->short_description }}
                                        </p>
                                    </div>
                                    <i class="fas fa-chevron-right text-xs text-slate-400 ml-auto"></i>
                                </a>
                            @endforeach
                        </div>

                        <a href="{{ route('service') }}"
                           class="inline-flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold text-sm mt-6 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">
                            <i class="fas fa-arrow-left text-xs"></i> View All Services
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection