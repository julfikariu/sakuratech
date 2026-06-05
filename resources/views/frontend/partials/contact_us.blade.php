<section id="contact" class="py-24 bg-slate-50 dark:bg-[#111827] transition-colors duration-300">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">
		
		<div class="text-center mb-16" data-aos="fade-up">
			<span class="inline-block text-sm font-bold tracking-[0.15em] text-indigo-600 dark:text-indigo-400 uppercase mb-3">Get in Touch</span>
			<h2 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight">
				Ready to Build <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-500 dark:from-indigo-400 dark:to-violet-400">Something Amazing?</span>
			</h2>
			<p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
				Whether you have a clear vision or need technical guidance, our team is ready to help you launch your next big project.
			</p>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-start">
			
			<!-- Contact Info Cards (Left) -->
			<div class="lg:col-span-5 space-y-6">
				
				<div class="group bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-right" data-aos-delay="0">
					<div class="flex items-center gap-5">
						<div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-xl group-hover:scale-110 transition-transform">
							<i class="fas fa-map-marker-alt"></i>
						</div>
						<div>
							<h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Our HQ</h3>
							<p class="text-slate-600 dark:text-slate-400 text-sm">123 Sakura Street<br>Dhaka, Bangladesh</p>
						</div>
					</div>
				</div>

				<div class="group bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-right" data-aos-delay="100">
					<div class="flex items-center gap-5">
						<div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-xl group-hover:scale-110 transition-transform">
							<i class="fas fa-phone-alt"></i>
						</div>
						<div>
							<h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Call Us</h3>
							<p class="text-slate-600 dark:text-slate-400 text-sm">
								<a href="tel:+8801234567890" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">+880 1234 567 890</a>
							</p>
						</div>
					</div>
				</div>

				<div class="group bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] dark:hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]" data-aos="fade-right" data-aos-delay="200">
					<div class="flex items-center gap-5">
						<div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-xl group-hover:scale-110 transition-transform">
							<i class="fas fa-envelope"></i>
						</div>
						<div>
							<h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Email Us</h3>
							<p class="text-slate-600 dark:text-slate-400 text-sm">
								<a href="mailto:info@sakurait.com" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">info@sakurait.com</a>
							</p>
						</div>
					</div>
				</div>

			</div>

			<!-- Contact Form (Right) -->
			<div class="lg:col-span-7" data-aos="fade-left">
				<div class="bg-white dark:bg-slate-900 rounded-3xl p-8 md:p-10 border border-slate-200 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none">
					<form id="contactForm" action="{{ route('contact.store') }}" method="POST" class="space-y-6">
						@csrf
						<h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Send a Message</h3>
						
						@if(session('success'))
							<div class="text-sm font-semibold p-4 rounded-xl border border-green-200 bg-green-50 text-green-700 dark:bg-green-900/30 dark:border-green-800 dark:text-green-400">
								{{ session('success') }}
							</div>
						@endif

						<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
							<div class="space-y-2">
								<label for="name" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Full Name</label>
								<input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="John Doe" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 dark:text-white placeholder-slate-400 outline-none transition-all">
								@error('name')
									<span class="text-red-500 text-xs mt-1">{{ $message }}</span>
								@enderror
							</div>
							<div class="space-y-2">
								<label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Email Address</label>
								<input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 dark:text-white placeholder-slate-400 outline-none transition-all">
								@error('email')
									<span class="text-red-500 text-xs mt-1">{{ $message }}</span>
								@enderror
							</div>
						</div>

						<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
							<div class="space-y-2">
								<label for="phone" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Phone Number</label>
								<input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+880 1234 567 890" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 dark:text-white placeholder-slate-400 outline-none transition-all">
								@error('phone')
									<span class="text-red-500 text-xs mt-1">{{ $message }}</span>
								@enderror
							</div>
							<div class="space-y-2">
								<label for="service_id" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Service</label>
								<select id="service_id" name="service_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 dark:text-white placeholder-slate-400 outline-none transition-all appearance-none">
									<option value="">Select a service</option>
									@if(isset($services))
										@foreach($services as $service)
											<option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>{{ $service->title }}</option>
										@endforeach
									@endif
								</select>
								@error('service_id')
									<span class="text-red-500 text-xs mt-1">{{ $message }}</span>
								@enderror
							</div>
						</div>

						<div class="space-y-2">
							<label for="subject" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Project Subject</label>
							<input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="E.g., New eCommerce Platform" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 dark:text-white placeholder-slate-400 outline-none transition-all">
							@error('subject')
								<span class="text-red-500 text-xs mt-1">{{ $message }}</span>
							@enderror
						</div>

						<div class="space-y-2">
							<label for="message" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Project Details</label>
							<textarea id="message" name="message" rows="5" required placeholder="Tell us about your project requirements, timeline, and budget..." class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 dark:text-white placeholder-slate-400 outline-none transition-all resize-none">{{ old('message') }}</textarea>
							@error('message')
								<span class="text-red-500 text-xs mt-1">{{ $message }}</span>
							@enderror
						</div>

						<!-- Form status message -->
						<div id="formMessage" class="hidden text-sm font-semibold p-4 rounded-xl border"></div>

						<button type="submit" class="flex items-center justify-center w-full py-4 bg-slate-900 hover:bg-slate-800 dark:bg-indigo-600 dark:hover:bg-indigo-500 text-white rounded-xl font-bold hover:-translate-y-1 hover:shadow-[0_15px_30px_-10px_rgba(99,102,241,0.4)] transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)] mt-4">
							Send Message <i class="fas fa-paper-plane ml-2"></i>
						</button>
					</form>
				</div>
			</div>

		</div>
	</div>
</section>