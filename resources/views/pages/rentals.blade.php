<x-layouts.app title="Equipment Rentals">
    <div class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h1 class="text-5xl font-bold text-pch-navy mb-4 font-display tracking-tight">{!! content('rentals.hero.title', 'Equipment Rentals') !!}</h1>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                    {!! content('rentals.hero.desc', 'Access our fleet of high-performance construction machinery. Maintained to the highest standards, ready to power your next project.') !!}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Equipment Item 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition-all border border-gray-100">
                    <div class="h-48 mb-6 rounded-xl overflow-hidden">
                        <img src="{{ media_url(content('rentals.hero.img1'), 'images/crane_rental.png') }}" alt="Tower Crane" class="w-full h-full object-cover">
                    </div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-pch-navy font-display">Tower Crane L-Series</h3>
                            <p class="text-sm text-gray-500">Max Reach: 60m | Capacity: 12t</p>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold uppercase rounded-full">Available</span>
                    </div>
                    <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                        <div class="text-pch-navy font-bold">NGN 1,850,000 <span class="text-xs text-gray-400 font-normal">/ day</span></div>
                        <a href="#hiring-form" onclick="selectHireItem('equipment', 'Tower Crane L-Series')" class="px-6 py-2 bg-pch-navy text-white text-xs font-bold rounded-lg hover:bg-pch-navy transition-colors">Rent Now</a>
                    </div>
                </div>

                <!-- Equipment Item 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition-all border border-gray-100">
                    <div class="h-48 mb-6 rounded-xl overflow-hidden">
                        <img src="{{ media_url(content('rentals.hero.img2'), 'images/industrial_hub.png') }}" alt="Excavator" class="w-full h-full object-cover">
                    </div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-pch-navy font-display">CAT 336 Next Gen</h3>
                            <p class="text-sm text-gray-500">Engine Power: 232kW | Weight: 37t</p>
                        </div>
                        <span class="px-3 py-1 bg-red-100 text-red-700 text-[10px] font-bold uppercase rounded-full">Booked</span>
                    </div>
                    <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                        <div class="text-pch-navy font-bold">NGN 950,000 <span class="text-xs text-gray-400 font-normal">/ day</span></div>
                        <button disabled class="px-6 py-2 bg-gray-100 text-gray-400 text-xs font-bold rounded-lg cursor-not-allowed">Unavailable</button>
                    </div>
                </div>

                <!-- Equipment Item 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition-all border border-gray-100">
                    <div class="h-48 mb-6 rounded-xl overflow-hidden bg-gray-100 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-pch-navy font-display">Concrete Mixer Truck</h3>
                            <p class="text-sm text-gray-500">Volume: 8m3 | Auto-Dispense</p>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold uppercase rounded-full">Available</span>
                    </div>
                    <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                        <div class="text-pch-navy font-bold">NGN 450,000 <span class="text-xs text-gray-400 font-normal">/ day</span></div>
                        <a href="#hiring-form" onclick="selectHireItem('equipment', 'Concrete Mixer Truck')" class="px-6 py-2 bg-pch-navy text-white text-xs font-bold rounded-lg hover:bg-pch-navy transition-colors">Rent Now</a>
                    </div>
                </div>
            </div>

            <!-- Specialized Workforce Section -->
            <div class="mt-32">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-pch-navy mb-4 font-display">Specialized Workforce</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Hire our certified professionals for your specific project needs.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Worker 1 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center flex flex-col justify-between">
                        <div>
                            <div class="w-20 h-20 bg-pch-navy/5 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <h3 class="font-bold text-pch-navy mb-2">Structural Engineer</h3>
                            <p class="text-xs text-gray-500 mb-4">COREN Certified</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-pch-navy mb-4">NGN 150,000 <span class="text-[10px] text-gray-400">/ day</span></p>
                            <a href="#hiring-form" onclick="selectHireItem('worker', 'Structural Engineer')" class="w-full py-2.5 bg-pch-navy/5 text-pch-navy text-xs font-bold rounded-lg hover:bg-pch-navy hover:text-white transition-all inline-block">Hire Personnel</a>
                        </div>
                    </div>
                    <!-- Worker 2 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center flex flex-col justify-between">
                        <div>
                            <div class="w-20 h-20 bg-pch-navy/5 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                            <h3 class="font-bold text-pch-navy mb-2">Site Supervisor</h3>
                            <p class="text-xs text-gray-500 mb-4">Safety & Logistics</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-pch-navy mb-4">NGN 80,000 <span class="text-[10px] text-gray-400">/ day</span></p>
                            <a href="#hiring-form" onclick="selectHireItem('worker', 'Site Supervisor')" class="w-full py-2.5 bg-pch-navy/5 text-pch-navy text-xs font-bold rounded-lg hover:bg-pch-navy hover:text-white transition-all inline-block">Hire Personnel</a>
                        </div>
                    </div>
                    <!-- Worker 3 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center flex flex-col justify-between">
                        <div>
                            <div class="w-20 h-20 bg-pch-navy/5 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            </div>
                            <h3 class="font-bold text-pch-navy mb-2">Machine Operator</h3>
                            <p class="text-xs text-gray-500 mb-4">Heavy Equipment</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-pch-navy mb-4">NGN 50,000 <span class="text-[10px] text-gray-400">/ day</span></p>
                            <a href="#hiring-form" onclick="selectHireItem('worker', 'Machine Operator')" class="w-full py-2.5 bg-pch-navy/5 text-pch-navy text-xs font-bold rounded-lg hover:bg-pch-navy hover:text-white transition-all inline-block">Hire Personnel</a>
                        </div>
                    </div>
                    <!-- Worker 4 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center flex flex-col justify-between">
                        <div>
                            <div class="w-20 h-20 bg-pch-navy/5 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-pch-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4H7a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path></svg>
                            </div>
                            <h3 class="font-bold text-pch-navy mb-2">Skilled Mason</h3>
                            <p class="text-xs text-gray-500 mb-4">Finishing & Structural</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-pch-navy mb-4">NGN 25,000 <span class="text-[10px] text-gray-400">/ day</span></p>
                            <a href="#hiring-form" onclick="selectHireItem('worker', 'Skilled Mason')" class="w-full py-2.5 bg-pch-navy/5 text-pch-navy text-xs font-bold rounded-lg hover:bg-pch-navy hover:text-white transition-all inline-block">Hire Personnel</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hiring Form & Calculator Section -->
            <div id="hiring-form" class="mt-32 bg-pch-navy rounded-[3rem] p-12 lg:p-20 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-20">
                        <div>
                            <h2 class="text-4xl font-bold font-display mb-6">Hiring Request</h2>
                            <p class="text-gray-400 mb-12 text-lg">Calculate your estimated cost and submit a formal request for personnel or equipment.</p>

                            @if(session('success'))
                                <div class="mb-10 p-6 bg-white/10 border-l-4 border-pch-grey text-white rounded-r-xl flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-pch-grey text-pch-navy rounded-full flex items-center justify-center shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <p class="font-bold">Request Submitted</p>
                                        <p class="text-sm opacity-80">{{ session('success') }}</p>
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('rentals.submit') }}" method="POST" class="space-y-6">
                                @csrf
                                <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Full Name</label>
                                        <input type="text" name="name" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all" placeholder="John Doe">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Phone Number</label>
                                        <input type="tel" name="phone" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all" placeholder="+234 ...">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Email Address</label>
                                        <input type="email" name="email" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all" placeholder="john@example.com">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Company Name (Optional)</label>
                                        <input type="text" id="company-name" name="company" oninput="calculateHiring()" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all" placeholder="Acme Corp">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Project Site Address</label>
                                    <input type="text" id="project-location" name="location" oninput="calculateHiring()" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all" placeholder="Victoria Island, Lagos">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Select Category</label>
                                        <select id="hire-category" onchange="updateRates()" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all appearance-none">
                                            <option value="worker" class="bg-pch-navy">Personnel (Workers)</option>
                                            <option value="equipment" class="bg-pch-navy">Equipment & Tools</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Duration (Days)</label>
                                        <input type="number" id="hire-days" name="duration" value="1" min="1" oninput="calculateHiring()" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Select Specific Type</label>
                                    <select id="hire-type" name="message_type" onchange="calculateHiring()" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all appearance-none">
                                        <!-- Options injected by JS -->
                                    </select>
                                </div>

                                <input type="hidden" name="message" id="form-message">

                                <button type="submit" class="w-full py-5 bg-white text-pch-navy font-bold rounded-xl shadow-lg shadow-pch-grey/20 hover:scale-[1.02] transition-all">Submit Professional Request</button>
                            </form>
                        </div>

                        <div class="flex flex-col justify-center">
                            <div class="bg-white/5 rounded-[2rem] p-12 border border-white/10 backdrop-blur-sm relative overflow-hidden">
                                <h3 class="text-gray-400 font-bold text-sm uppercase tracking-widest mb-8">Estimated Investment</h3>
                                
                                <div class="mb-12">
                                    <div class="text-6xl font-bold text-pch-grey mb-4">NGN <span id="total-price">0</span></div>
                                    <p class="text-gray-400 italic text-sm">* This is an estimate based on daily rates. Final cost may vary based on logistics and project location.</p>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-400">Daily Rate:</span>
                                        <span class="font-bold">NGN <span id="daily-rate">0</span></span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-400">Duration:</span>
                                        <span class="font-bold"><span id="display-days">1</span> Day(s)</span>
                                    </div>
                                    <div class="pt-4 border-t border-white/10 flex justify-between">
                                        <span class="text-white font-bold">Subtotal:</span>
                                        <span class="text-pch-grey font-bold">NGN <span id="subtotal">0</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="mt-32 grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-4 text-pch-navy">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="font-bold text-pch-navy mb-2">Rapid Deployment</h4>
                    <p class="text-xs text-gray-500">Delivery to site within 24 hours.</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-4 text-pch-navy">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 21.401l-2-2m2 2l2-2m-2 2v-4.682"></path></svg>
                    </div>
                    <h4 class="font-bold text-pch-navy mb-2">Certified Safety</h4>
                    <p class="text-xs text-gray-500">All machines ISO 9001 certified.</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-4 text-pch-navy">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    </div>
                    <h4 class="font-bold text-pch-navy mb-2">24/7 Support</h4>
                    <p class="text-xs text-gray-500">On-site technical support available.</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-4 text-pch-navy">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="font-bold text-pch-navy mb-2">Flexible Terms</h4>
                    <p class="text-xs text-gray-500">Daily, weekly, and monthly rates.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const rates = {
            worker: {
                "Structural Engineer": 150000,
                "Site Supervisor": 80000,
                "Machine Operator": 50000,
                "Skilled Mason": 25000
            },
            equipment: {
                "Tower Crane L-Series": 1850000,
                "CAT 336 Excavator": 950000,
                "Concrete Mixer Truck": 450000,
                "Scaffolding System (Large)": 150000
            }
        };

        function updateRates() {
            const category = document.getElementById('hire-category').value;
            const typeSelect = document.getElementById('hire-type');
            typeSelect.innerHTML = '';
            
            for (const [name, price] of Object.entries(rates[category])) {
                const option = document.createElement('option');
                option.value = name;
                option.textContent = `${name} - NGN ${price.toLocaleString()}/day`;
                option.className = "bg-pch-navy";
                typeSelect.appendChild(option);
            }
            calculateHiring();
        }

        function calculateHiring() {
            const category = document.getElementById('hire-category').value;
            const type = document.getElementById('hire-type').value;
            const days = parseInt(document.getElementById('hire-days').value) || 1;
            
            if (!rates[category][type]) return;

            const rate = rates[category][type];
            const total = rate * days;

            document.getElementById('daily-rate').innerText = rate.toLocaleString();
            document.getElementById('display-days').innerText = days;
            document.getElementById('total-price').innerText = total.toLocaleString();
            document.getElementById('subtotal').innerText = total.toLocaleString();

            // Prepare hidden message field
            const company = document.getElementById('company-name').value || 'N/A';
            const location = document.getElementById('project-location').value || 'Not specified';
            
            document.getElementById('form-message').value = `Hiring Request Details:\n` +
                `------------------------\n` +
                `Category: ${category.toUpperCase()}\n` +
                `Type: ${type}\n` +
                `Duration: ${days} days\n` +
                `Company: ${company}\n` +
                `Project Location: ${location}\n` +
                `------------------------\n` +
                `Estimated Total Investment: NGN ${total.toLocaleString()}`;
        }

        function selectHireItem(category, type) {
            const categorySelect = document.getElementById('hire-category');
            categorySelect.value = category;
            updateRates();
            const typeSelect = document.getElementById('hire-type');
            typeSelect.value = type;
            calculateHiring();
        }

        // Initialize
        updateRates();
    </script>
</x-layouts.app>
