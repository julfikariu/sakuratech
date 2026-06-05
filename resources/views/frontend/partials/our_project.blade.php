<!-- OUR PROJECTS -->
<section id="projects" class="py-24 bg-white dark:bg-[#0B0F19] transition-colors duration-300">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">

		<!-- Heading -->
		<div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
			<span class="inline-block text-sm font-bold tracking-[0.15em] text-indigo-600 dark:text-indigo-400 uppercase mb-3">Featured Work</span>
			<h2 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight">
				Recent Projects by <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-500 dark:from-indigo-400 dark:to-violet-400">Sakura</span>
			</h2>
			<p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
				Explore the scalable products we've architected, engineered, and deployed using Laravel, modern frontend frameworks, and cloud infrastructure.
			</p>
		</div>

		<!-- Projects Grid -->
		<div class="mt-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

			<!-- Project 1 -->
			<article class="group rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-up" data-aos-delay="0">
				<div class="relative overflow-hidden aspect-[16/10]">
					<img src="{{ asset('frontend/img/ecom_admin.png')}}" alt="CommerceHub – ecommerce platform"
						loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

					<!-- Status chip -->
					<div class="absolute top-4 left-4 z-10">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/90 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 backdrop-blur-md border border-emerald-200/50 dark:border-emerald-500/30">
							<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Completed
						</span>
					</div>

					<!-- Hover overlay -->
					<div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px]">
						<a href="#" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors transform scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 duration-300 ease-out">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="p-8">
					<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">CommerceHub</h3>
					<p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
						High-performance multi-vendor ecommerce platform with robust subscription logic and a fully custom checkout flow.
					</p>

					<!-- tech badges -->
					<div class="flex flex-wrap gap-2 mb-6">
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Laravel</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Livewire</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">MySQL</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Docker</span>
					</div>

					<!-- actions -->
					<div class="flex items-center gap-6 pt-5 border-t border-slate-200 dark:border-slate-800">
						<a href="#" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-violet-600 dark:hover:text-violet-400 flex items-center gap-2 transition-colors">
							<i class="fas fa-external-link-alt text-xs"></i> Live Demo
						</a>
						<a href="#" class="text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white flex items-center gap-2 transition-colors">
							<i class="fab fa-github text-xs"></i> GitHub
						</a>
					</div>
				</div>
			</article>

			<!-- Project 2 -->
			<article class="group rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-up" data-aos-delay="100">
				<div class="relative overflow-hidden aspect-[16/10]">
					<img src="{{ asset('frontend/img/ecom_admin.png')}}" alt="ClinicPro – appointment & EMR"
						loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

					<div class="absolute top-4 left-4 z-10">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100/90 dark:bg-amber-500/20 text-amber-700 dark:text-amber-400 backdrop-blur-md border border-amber-200/50 dark:border-amber-500/30">
							<span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2 animate-pulse"></span> In Progress
						</span>
					</div>

					<div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px]">
						<a href="#" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors transform scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 duration-300 ease-out">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="p-8">
					<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">ClinicPro EMR</h3>
					<p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
						Comprehensive healthcare platform managing patient appointments, EMR data, and complex billing across multi-branch clinic networks.
					</p>

					<div class="flex flex-wrap gap-2 mb-6">
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Laravel</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Vue.js</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">PostgreSQL</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">AWS HIPAA</span>
					</div>

					<div class="flex items-center gap-6 pt-5 border-t border-slate-200 dark:border-slate-800">
						<a href="#" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-violet-600 dark:hover:text-violet-400 flex items-center gap-2 transition-colors">
							<i class="fas fa-book-open text-xs"></i> Read Case Study
						</a>
					</div>
				</div>
			</article>

			<!-- Project 3 -->
			<article class="group rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-up" data-aos-delay="200">
				<div class="relative overflow-hidden aspect-[16/10]">
					<img src="{{ asset('frontend/img/ecom_admin.png')}}" alt="EduFlow – LMS platform"
						loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

					<div class="absolute top-4 left-4 z-10">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/90 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 backdrop-blur-md border border-emerald-200/50 dark:border-emerald-500/30">
							<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Completed
						</span>
					</div>

					<div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px]">
						<a href="#" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors transform scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 duration-300 ease-out">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="p-8">
					<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">EduFlow LMS</h3>
					<p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
						Modern Learning Management System featuring interactive courses, real-time quizzes, secure payments, and instructor analytics.
					</p>

					<div class="flex flex-wrap gap-2 mb-6">
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Laravel</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Inertia.js</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">React</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Stripe API</span>
					</div>

					<div class="flex items-center gap-6 pt-5 border-t border-slate-200 dark:border-slate-800">
						<a href="#" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-violet-600 dark:hover:text-violet-400 flex items-center gap-2 transition-colors">
							<i class="fas fa-external-link-alt text-xs"></i> Live Demo
						</a>
					</div>
				</div>
			</article>

			<!-- Project 4 -->
			<article class="group rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-up" data-aos-delay="0">
				<div class="relative overflow-hidden aspect-[16/10]">
					<img src="{{ asset('frontend/img/helpdesk.png')}}" alt="LogiTrack – logistics & tracking"
						loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

					<div class="absolute top-4 left-4 z-10">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/90 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 backdrop-blur-md border border-emerald-200/50 dark:border-emerald-500/30">
							<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Completed
						</span>
					</div>

					<div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px]">
						<a href="#" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors transform scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 duration-300 ease-out">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="p-8">
					<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">LogiTrack</h3>
					<p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
						Enterprise logistics application featuring fleet management, dynamic route optimization, and real-time live shipment tracking.
					</p>

					<div class="flex flex-wrap gap-2 mb-6">
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Laravel</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Redis</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Maps API</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Docker</span>
					</div>

					<div class="flex items-center gap-6 pt-5 border-t border-slate-200 dark:border-slate-800">
						<a href="#" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-violet-600 dark:hover:text-violet-400 flex items-center gap-2 transition-colors">
							<i class="fas fa-book-open text-xs"></i> Read Case Study
						</a>
					</div>
				</div>
			</article>

			<!-- Project 5 -->
			<article class="group rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-up" data-aos-delay="100">
				<div class="relative overflow-hidden aspect-[16/10]">
					<img src="{{ asset('frontend/img/helpdesk.png')}}" alt="HRSpace – HR & payroll"
						loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

					<div class="absolute top-4 left-4 z-10">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/90 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 backdrop-blur-md border border-emerald-200/50 dark:border-emerald-500/30">
							<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Completed
						</span>
					</div>

					<div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px]">
						<a href="#" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors transform scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 duration-300 ease-out">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="p-8">
					<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">HRSpace Core</h3>
					<p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
						Centralized HR management suite handling employee attendance parsing, automated payroll generation, and performance reviews.
					</p>

					<div class="flex flex-wrap gap-2 mb-6">
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Laravel</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Alpine.js</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">MySQL</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">AWS S3</span>
					</div>

					<div class="flex items-center gap-6 pt-5 border-t border-slate-200 dark:border-slate-800">
						<a href="#" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-violet-600 dark:hover:text-violet-400 flex items-center gap-2 transition-colors">
							<i class="fas fa-external-link-alt text-xs"></i> Live Demo
						</a>
					</div>
				</div>
			</article>

			<!-- Project 6 -->
			<article class="group rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-up" data-aos-delay="200">
				<div class="relative overflow-hidden aspect-[16/10]">
					<img src="{{ asset('frontend/img/helpdesk.png')}}" alt="Eventix – ticketing platform"
						loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

					<div class="absolute top-4 left-4 z-10">
						<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/90 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 backdrop-blur-md border border-emerald-200/50 dark:border-emerald-500/30">
							<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Completed
						</span>
					</div>

					<div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px]">
						<a href="#" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors transform scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 duration-300 ease-out">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>

				<div class="p-8">
					<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Eventix Platform</h3>
					<p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
						High-traffic event ticketing platform featuring interactive SVG seat mapping and automated QR-code based venue check-ins.
					</p>

					<div class="flex flex-wrap gap-2 mb-6">
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Laravel</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Vue.js 3</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Stripe</span>
						<span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-500/20">Redis</span>
					</div>

					<div class="flex items-center gap-6 pt-5 border-t border-slate-200 dark:border-slate-800">
						<a href="#" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-violet-600 dark:hover:text-violet-400 flex items-center gap-2 transition-colors">
							<i class="fas fa-book-open text-xs"></i> Read Case Study
						</a>
					</div>
				</div>
			</article>

		</div>

		<!-- CTA -->
		<div class="text-center mt-20" data-aos="fade-up">
			<a href="{{ route('project') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-slate-900 hover:bg-slate-800 dark:bg-white dark:hover:bg-slate-100 text-white dark:text-slate-900 rounded-full font-bold hover:-translate-y-1 hover:shadow-[0_15px_30px_-10px_rgba(99,102,241,0.4)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]">
				View All Projects <i class="fas fa-arrow-right ml-2 text-sm"></i>
			</a>
		</div>
	</div>
</section>
