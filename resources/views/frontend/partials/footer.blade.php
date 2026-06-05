{{-- Footer --}}
<footer class="bg-slate-900 dark:bg-[#060811] text-slate-400 pt-20 pb-8 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 mb-16">

            <!-- Company Info -->
            <div class="lg:pr-8">
                <a href="{{ url('/') }}" class="inline-flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <i class="fas fa-code text-white"></i>
                    </div>
                    <span class="text-2xl font-bold text-white">
                        Sakura<span class="font-light text-slate-400">SoftTech</span>
                    </span>
                </a>
                <p class="text-sm leading-relaxed mb-8">
                    We architect and build high-performance, scalable web solutions leveraging Laravel, Vue, and modern cloud DevOps practices.
                </p>
                
                <!-- Social Links -->
                <div class="flex space-x-3">
                    <a href="#" aria-label="Facebook" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-indigo-600 hover:text-white transition-all duration-300">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" aria-label="Twitter" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-sky-500 hover:text-white transition-all duration-300">
                        <i class="fab fa-twitter text-sm"></i>
                    </a>
                    <a href="#" aria-label="LinkedIn" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all duration-300">
                        <i class="fab fa-linkedin-in text-sm"></i>
                    </a>
                    <a href="#" aria-label="GitHub" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-slate-700 hover:text-white transition-all duration-300">
                        <i class="fab fa-github text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-bold mb-6 tracking-[0.15em] text-sm uppercase">Quick Links</h3>
                <ul class="space-y-4">
                    <li><a href="#home" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> About Us</a></li>
                    <li><a href="#services" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Our Services</a></li>
                    <li><a href="{{ route('portfolio') }}" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Portfolio</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h3 class="text-white font-bold mb-6 tracking-[0.15em] text-sm uppercase">Core Expertise</h3>
                <ul class="space-y-4">
                    <li><a href="#" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Laravel Architecture</a></li>
                    <li><a href="#" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> API Development</a></li>
                    <li><a href="#" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Cloud & DevOps</a></li>
                    <li><a href="#" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Vue/React Frontends</a></li>
                    <li><a href="#" class="text-sm hover:text-white flex items-center transition-colors"><i class="fas fa-chevron-right text-[10px] mr-2 text-indigo-500"></i> Enterprise eCommerce</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-white font-bold mb-6 tracking-[0.15em] text-sm uppercase">Get in Touch</h3>
                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-indigo-500 mt-1"></i>
                        <span class="text-sm text-slate-300">123 Sakura Street<br>Dhaka, Bangladesh</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-phone-alt text-indigo-500"></i>
                        <span class="text-sm text-slate-300">+880 1234 567 890</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-envelope text-indigo-500"></i>
                        <span class="text-sm text-slate-300">info@sakurait.com</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-slate-500 text-center md:text-left">
                © <span id="year">{{ date('Y') }}</span> Sakura SoftTech. All rights reserved.
            </p>
            <div class="flex space-x-6 text-sm text-slate-500 font-medium">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>