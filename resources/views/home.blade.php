<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ARIA | Pathology Intelligence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
    </style>
</head>
<body class="min-h-screen text-slate-900">

    <nav class="bg-[#1e1b4b] text-white p-4 shadow-xl flex justify-between items-center px-10 sticky top-0 z-50">
        <div class="flex items-center space-x-3">
            <div class="bg-indigo-500 p-2 rounded-xl"><i class="fas fa-microscope text-xl"></i></div>
            <h1 class="text-xl font-extrabold uppercase tracking-tight">ARIA PATHOLOGY <span class="text-indigo-400">DESK</span></h1>
        </div>
        <a href="{{ route('dietitian.index') }}" class="text-xs bg-white/10 px-5 py-2.5 rounded-full border border-white/20 hover:bg-white/20 transition font-bold">Dietitian Desk →</a>
    </nav>

    <main class="max-w-7xl mx-auto p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- FORM SIDE -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-[2.5rem] p-8 shadow-2xl border border-indigo-100 sticky top-28">
                <h2 class="text-xl font-black text-indigo-900 mb-8 text-center italic underline underline-offset-8">Report Analysis</h2>
                
                <form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="text" name="patient_name" placeholder="Patient Full Name" required 
                        class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500">
                    
                    <div id="report-inputs" class="space-y-3">
                        <div class="p-4 bg-indigo-50 rounded-2xl border border-indigo-100">
                            <select name="reports[0][type]" class="w-full bg-transparent text-sm font-bold text-indigo-900 mb-2 outline-none">
                                <option>BLOOD TEST RESULT</option>
                                <option>MRI SCAN</option>
                                <option>CT SCAN</option>
                                <option>X-RAY</option>
                            </select>
                            <input type="file" name="reports[0][file]" required class="text-xs text-slate-500 file:bg-indigo-600 file:text-white file:border-0 file:rounded-full file:px-4 file:py-1 file:mr-4">
                        </div>
                    </div>

                    <button type="button" onclick="addRow()" class="w-full text-xs font-bold text-indigo-600">+ Add Another Report</button>
                    <button type="submit" class="w-full bg-indigo-600 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-indigo-700 transition">Analyze & Discard File</button>
                </form>
            </div>
        </div>

        <!-- RESULTS SIDE -->
        <div class="lg:col-span-8">
            @if(isset($reports) && $reports->count() > 0)
                <div class="space-y-8">
                    <h2 class="text-3xl font-black text-slate-800">Results for <span class="text-indigo-600">{{ $displayName }}</span></h2>
                    
                    @if(!empty($reports->first()->details['metrics']))
                        <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-indigo-50">
                            <h6 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-4">Laboratory Parameter Profile</h6>
                            <div style="height: 350px;"><canvas id="fullHealthChart"></canvas></div>
                        </div>
                    @endif

                    @foreach($reports as $report)
                        <div class="bg-white rounded-[2.5rem] shadow-xl border border-indigo-50 overflow-hidden">
                            <div class="p-6 bg-indigo-50 border-b border-indigo-100 flex justify-between">
                                <span class="font-black text-indigo-900 uppercase text-sm">{{ $report->report_type }}</span>
                                <span class="text-xs font-bold text-slate-400">{{ $report->created_at->format('d M, Y') }}</span>
                            </div>
                            <div class="p-10 space-y-6">
                                <div>
                                    <h6 class="text-[10px] font-black text-indigo-400 uppercase mb-2 text-xs">Stored Clinical Findings</h6>
                                    <div class="flex flex-wrap gap-2">
                                        @php $kws = explode(',', $report->details['keywords'] ?? 'Health'); @endphp
                                        @foreach($kws as $kw)
                                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-lg text-xs font-bold">{{ trim($kw) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <h6 class="text-[10px] font-black text-indigo-400 uppercase mb-2 text-xs">Detailed Interpretation</h6>
                                    <p class="text-slate-600 leading-relaxed text-sm">{{ $report->details['summary'] }}</p>
                                </div>
                                <div class="bg-emerald-50 rounded-3xl p-6 border border-emerald-100">
                                    <h6 class="text-[10px] font-black text-emerald-600 uppercase mb-2 text-xs">Plan-Aware Diet Correction</h6>
                                    <p class="text-emerald-900 text-sm leading-relaxed whitespace-pre-line">{{ $report->details['correction'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="h-full flex flex-col items-center justify-center opacity-20 p-20 border-4 border-dashed rounded-[3rem] border-indigo-200">
                    <i class="fas fa-file-medical text-8xl mb-4 text-indigo-900"></i>
                    <p class="font-black uppercase tracking-widest text-sm text-indigo-900">Ready for AI Pathology Analysis</p>
                </div>
            @endif
        </div>
    </main>

    <script>
        function addRow() {
            let count = document.querySelectorAll('#report-inputs > div').length;
            const html = `
                <div class="p-4 bg-indigo-50 rounded-2xl border border-indigo-100 mt-2">
                    <select name="reports[${count}][type]" class="w-full bg-transparent text-sm font-bold text-indigo-900 mb-2 outline-none">
                        <option>BLOOD TEST RESULT</option><option>MRI SCAN</option><option>CT SCAN</option>
                    </select>
                    <input type="file" name="reports[${count}][file]" required class="text-xs text-slate-500">
                </div>`;
            document.getElementById('report-inputs').insertAdjacentHTML('beforeend', html);
        }

        @if(isset($reports) && $reports->count() > 0 && !empty($reports->first()->details['metrics']))
        const metrics = {!! json_encode($reports->first()->details['metrics']) !!};
        new Chart(document.getElementById('fullHealthChart'), {
            type: 'line',
            data: {
                labels: Object.keys(metrics),
                datasets: [{
                    data: Object.values(metrics),
                    borderColor: '#4f46e5',
                    borderWidth: 5,
                    tension: 0.4,
                    pointStyle: 'circle',
                    pointRadius: 8,
                    pointBackgroundColor: '#fff',
                    pointBorderWidth: 4,
                    fill: true,
                    backgroundColor: 'rgba(79, 70, 229, 0.05)'
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                scales: { y: { beginAtZero: true } }, 
                plugins: { legend: { display: false } } 
            }
        });
        @endif
    </script>
</body>
</html>