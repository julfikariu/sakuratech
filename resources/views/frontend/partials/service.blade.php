<section id="services" class="py-24 bg-slate-50 dark:bg-[#111827] transition-colors duration-300">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">

		<!-- Heading -->
		<div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
			<span class="inline-block text-sm font-bold tracking-[0.15em] text-indigo-600 dark:text-indigo-400 uppercase mb-3 transition-colors duration-300">
				Our Capabilities
			</span>

			<h2 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight transition-colors duration-300">
				What We Build at
				<span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-500 dark:from-indigo-400 dark:to-violet-400">
					Sakura
				</span>
			</h2>

			<p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed transition-colors duration-300">
				From conceptualization to deployment — specializing in Laravel, API ecosystems, modern frontends, and cloud DevOps.
			</p>
		</div>

		<!-- Services Grid -->
		<div class="mt-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

			@php
				$colors = ['indigo', 'violet', 'emerald', 'sky', 'amber', 'rose', 'teal', 'indigo'];
			@endphp

			@foreach($services as $index => $service)
				@php $color = $colors[$index % count($colors)]; @endphp
				<div class="group bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800
					hover:border-{{ $color }}-500/30 dark:hover:border-{{ $color }}-500/30
					hover:shadow-lg
					transition-all duration-300 ease-in-out"
					data-aos="fade-up" data-aos-delay="{{ ($index % 4) * 100 }}">

					<div class="w-12 h-12 rounded-lg bg-{{ $color }}-50 dark:bg-{{ $color }}-500/10 flex items-center justify-center text-{{ $color }}-600 dark:text-{{ $color }}-400 text-xl mb-5
						transition-colors duration-300">
						<i class="{{ $service->icon }}"></i>
					</div>

					<h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2 transition-colors duration-300">
						{{ $service->title }}
					</h3>

					<p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mb-4 transition-colors duration-300">
						{{ $service->short_description }}
					</p>

					<a href="{{ route('service.details', $service->slug) }}"
						class="inline-flex items-center text-sm font-semibold text-indigo-600 dark:text-indigo-400
						group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors">
						Learn more <i class="fas fa-arrow-right ml-1.5 text-xs"></i>
					</a>
				</div>
			@endforeach

		</div>

		<!-- CTA -->
		<div class="text-center mt-20" data-aos="fade-up">
			<a href="{{ route('service') }}"
				class="inline-flex items-center justify-center px-8 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full font-bold
				hover:shadow-[0_15px_30px_-10px_rgba(99,102,241,0.4)]
				transition-all duration-300">
				Explore All Services <i class="fas fa-arrow-right ml-2 text-sm"></i>
			</a>
		</div>

	</div>
</section>
