<!-- OUR PORTFOLIOS -->
<section id="projects" class="py-24 bg-white dark:bg-[#0B0F19] transition-colors duration-300">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">

		<!-- Heading -->
		<div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
			<span class="inline-block text-sm font-bold tracking-[0.15em] text-indigo-600 dark:text-indigo-400 uppercase mb-3">Featured Work</span>
			<h2 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight">
				Recent Portfolios by <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-500 dark:from-indigo-400 dark:to-violet-400">Sakura</span>
			</h2>
			<p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
				Explore the scalable products we've architected, engineered, and deployed using Laravel, modern frontend frameworks, and cloud infrastructure.
			</p>
		</div>

		<!-- Portfolios Grid -->
		<div class="mt-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach ($portfolios as $portfolio)
			<article class="group rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
				<div class="relative overflow-hidden aspect-[16/10]">
					<img src="{{ $portfolio->thumb_url }}" alt="{{ $portfolio->title }}"
						loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

					<!-- Status chip -->
					<div class="absolute top-4 left-4 z-10">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/90 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 backdrop-blur-md border border-emerald-200/50 dark:border-emerald-500/30">
							<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Completed
						</span>
					</div>

					<!-- Hover overlay -->
					<div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px]">
						<a href="{{ $portfolio->link }}" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors transform scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 duration-300 ease-out">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="p-8">
					<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">{{ $portfolio->title }}</h3>
					<p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
						{{ $portfolio->description }}
					</p>

					<!-- actions -->
					<div class="flex items-center gap-6 pt-5 border-t border-slate-200 dark:border-slate-800">
						<a href="{{ $portfolio->link }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-violet-600 dark:hover:text-violet-400 flex items-center gap-2 transition-colors">
							<i class="fas fa-external-link-alt text-xs"></i> Live Demo
						</a>
					</div>
				</div>
			</article>
            @endforeach

		</div>

		<!-- CTA -->
		<div class="text-center mt-20" data-aos="fade-up">
			<a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-slate-900 hover:bg-slate-800 dark:bg-white dark:hover:bg-slate-100 text-white dark:text-slate-900 rounded-full font-bold hover:-translate-y-1 hover:shadow-[0_15px_30px_-10px_rgba(99,102,241,0.4)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]">
				View All Portfolios <i class="fas fa-arrow-right ml-2 text-sm"></i>
			</a>
		</div>
	</div>
</section>
