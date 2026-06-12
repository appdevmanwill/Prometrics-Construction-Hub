<x-layouts.app title="Material Estimators">
    <div class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-24">
                <div>
                    <h1 class="text-5xl font-bold text-pch-navy mb-6 font-display tracking-tight leading-tight">{!! content('calculators.hero.title', 'Material Estimators') !!}</h1>
                    <p class="text-gray-600 text-lg leading-relaxed mb-8">
                        {!! content('calculators.hero.desc', "We don't just build; we engineer. Our technical team utilizes advanced modeling, stress testing, and material optimization tools to ensure every structure is a masterpiece of safety and efficiency.") !!}
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 bg-pch-navy/10 rounded-lg flex items-center justify-center text-pch-navy">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="font-bold text-pch-navy">BIM Modeling Standard</span>
                        </div>
                        <div class="flex items-center space-x-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 bg-pch-navy/10 rounded-lg flex items-center justify-center text-pch-navy">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <span class="font-bold text-pch-navy">Structural Optimization</span>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <img src="{{ media_url(content('calculators.hero.img'), 'images/technical_hero.png') }}" alt="Technical Blueprints" class="rounded-3xl shadow-2xl">
                    <div class="absolute -bottom-6 -left-6 bg-pch-navy p-8 rounded-2xl shadow-xl text-white max-w-xs">
                        <p class="text-xs uppercase tracking-widest font-bold text-pch-grey mb-2">Did you know?</p>
                        <p class="text-sm italic">"Precision in estimation leads to 30% reduction in material waste."</p>
                    </div>
                </div>
            </div>

            <div class="bg-pch-navy rounded-[3rem] p-12 lg:p-20 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <div class="max-w-2xl">
                        <h2 class="text-4xl font-bold font-display mb-6">Material Estimator</h2>
                        <p class="text-gray-400 mb-12">Calculate the approximate materials required for your project foundation. Select the unit and enter dimensions below.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Estimator</label>
                                <select id="estimator_type" onchange="calculate()" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all">
                                    <option value="concrete">Concrete Slab</option>
                                    <option value="steel">Structural Steel</option>
                                    <option value="brick">Brick Wall</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Length / Span (m)</label>
                                <input type="number" id="length" value="10" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Width / Height (m)</label>
                                <input type="number" id="width" value="10" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Depth / Thickness (m)</label>
                                <input type="number" id="depth" value="0.5" step="0.1" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 focus:ring-2 focus:ring-pch-grey outline-none transition-all">
                            </div>
                            <div id="steel-options" class="hidden grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Bar Dia. (mm)</label>
                                    <input type="number" id="bar_diameter" value="12" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pch-grey outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Spacing (mm)</label>
                                    <input type="number" id="bar_spacing" value="150" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pch-grey outline-none transition-all">
                                </div>
                            </div>
                            <button onclick="calculate()" class="w-full py-5 bg-white text-pch-navy font-bold rounded-xl shadow-lg shadow-pch-grey/20 hover:scale-[1.02] transition-all">Calculate Requirements</button>
                        </div>

                        <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="bg-white/5 rounded-2xl p-8 border border-white/10">
                                <h4 id="result1-title" class="text-gray-400 font-bold text-xs uppercase mb-4">Concrete Volume</h4>
                                <div class="text-5xl font-bold text-pch-grey mb-2"><span id="result1">50.0</span> <span id="result1-unit" class="text-xl">m3</span></div>
                                <p id="result1-desc" class="text-sm text-gray-500">Total volume of concrete needed for the specified slab.</p>
                            </div>
                            <div class="bg-white/5 rounded-2xl p-8 border border-white/10">
                                <h4 id="result2-title" class="text-gray-400 font-bold text-xs uppercase mb-4">Est. Cement Bags</h4>
                                <div class="text-5xl font-bold text-white mb-2"><span id="result2">350</span> <span id="result2-unit" class="text-xl"></span></div>
                                <p id="result2-desc" class="text-sm text-gray-500">Based on standard 1:2:4 ratio (50kg bags).</p>
                            </div>
                            <div class="bg-white/5 rounded-2xl p-8 border border-white/10">
                                <h4 id="result3-title" class="text-gray-400 font-bold text-xs uppercase mb-4">Sand Required</h4>
                                <div class="text-5xl font-bold text-white mb-2"><span id="result3">25</span> <span id="result3-unit" class="text-xl">ton</span></div>
                                <p id="result3-desc" class="text-sm text-gray-500">Approximate quantity of sharp sand.</p>
                            </div>
                            <div class="bg-white/5 rounded-2xl p-8 border border-white/10">
                                <h4 id="result4-title" class="text-gray-400 font-bold text-xs uppercase mb-4">Granite Required</h4>
                                <div class="text-5xl font-bold text-white mb-2"><span id="result4">50</span> <span id="result4-unit" class="text-xl">ton</span></div>
                                <p id="result4-desc" class="text-sm text-gray-500">Total crushed stone or granite needed.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Decoration -->
                <div class="absolute top-0 right-0 w-1/3 h-full opacity-10 pointer-events-none">
                    <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 100 L100 0 L100 100 Z" fill="white"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <script>
        function calculate() {
            const mode = document.getElementById('estimator_type').value;
            const l = Math.max(0, parseFloat(document.getElementById('length').value) || 0);
            const w = Math.max(0, parseFloat(document.getElementById('width').value) || 0);
            const d = Math.max(0, parseFloat(document.getElementById('depth').value) || 0);
            const steelOptions = document.getElementById('steel-options');

            steelOptions.classList.toggle('hidden', mode !== 'steel');

            const setResult = (index, title, value, unit, desc) => {
                document.getElementById(`result${index}-title`).innerText = title;
                document.getElementById(`result${index}`).innerText = value;
                document.getElementById(`result${index}-unit`).innerText = unit;
                document.getElementById(`result${index}-desc`).innerText = desc;
            };

            if (mode === 'steel') {
                const diameter = Math.max(1, parseFloat(document.getElementById('bar_diameter').value) || 12);
                const spacing = Math.max(50, parseFloat(document.getElementById('bar_spacing').value) || 150);
                const barsEachWay = Math.ceil((w * 1000) / spacing) + Math.ceil((l * 1000) / spacing);
                const totalLength = barsEachWay * Math.max(l, w);
                const weightPerMeter = (diameter * diameter) / 162;
                const totalWeight = totalLength * weightPerMeter;

                setResult(1, 'Estimated Bar Length', totalLength.toFixed(1), 'm', 'Total reinforcement length before laps and waste.');
                setResult(2, 'Steel Weight', totalWeight.toFixed(1), 'kg', 'Approximate reinforcement weight using standard diameter formula.');
                setResult(3, 'Bar Count', barsEachWay, 'pcs', 'Estimated bars required across both directions.');
                setResult(4, 'Waste Allowance', (totalWeight * 1.1).toFixed(1), 'kg', 'Includes a 10% allowance for laps, cuts, and site waste.');
                return;
            }

            if (mode === 'brick') {
                const wallArea = l * w;
                const openingsAllowance = wallArea * 0.9;
                const bricks = Math.ceil(openingsAllowance * 60);
                const mortar = openingsAllowance * d * 0.3;

                setResult(1, 'Wall Area', wallArea.toFixed(1), 'm2', 'Gross wall area before openings allowance.');
                setResult(2, 'Estimated Bricks', bricks, 'pcs', 'Based on roughly 60 standard blocks or bricks per square metre.');
                setResult(3, 'Mortar Volume', mortar.toFixed(2), 'm3', 'Approximate mortar required for laying and joints.');
                setResult(4, 'Waste Allowance', Math.ceil(bricks * 1.05), 'pcs', 'Includes a 5% allowance for breakage and cuts.');
                return;
            }

            const vol = l * w * d;
            const cementBags = Math.ceil(vol * 7);
            const sandTon = (vol * 0.5 * 1.6).toFixed(1);
            const graniteTon = (vol * 1.0 * 2.0).toFixed(1);

            setResult(1, 'Concrete Volume', vol.toFixed(1), 'm3', 'Total volume of concrete needed for the specified slab.');
            setResult(2, 'Est. Cement Bags', cementBags, '', 'Based on standard 1:2:4 ratio using 50kg bags.');
            setResult(3, 'Sand Required', sandTon, 'ton', 'Approximate quantity of sharp sand.');
            setResult(4, 'Granite Required', graniteTon, 'ton', 'Total crushed stone or granite needed.');
        }
        
        document.querySelectorAll('#length, #width, #depth, #bar_diameter, #bar_spacing').forEach((input) => {
            input.addEventListener('input', calculate);
        });

        calculate();
    </script>
</x-layouts.app>
