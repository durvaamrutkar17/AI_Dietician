<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinical Records | ARIA Health</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f0f4f8] min-h-screen">

    <nav class="bg-[#2d2a70] text-white py-6 px-10 shadow-lg mb-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" class="bg-white/10 hover:bg-white/20 h-10 w-10 flex items-center justify-center rounded-xl transition">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl font-black uppercase tracking-tight">Clinical Database</h1>
            </div>
            <div class="text-right">
                <span class="text-3xl font-black text-indigo-300 leading-none">{{ count($reports) }}</span>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Entries</p>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pb-20">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <th class="px-8 py-6">Ref ID</th>
                            <th class="px-8 py-6">Patient Name</th>
                            <th class="px-8 py-6">Extracted Lab Metrics (JSON)</th>
                            <th class="px-8 py-6">Category</th>
                            <th class="px-8 py-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($reports as $report)
                        <tr class="hover:bg-indigo-50/30 transition group">
                            <td class="px-8 py-6 text-sm font-bold text-slate-300">#{{ $report->id }}</td>
                            <td class="px-8 py-6">
                                <div class="font-bold text-slate-800 capitalize text-md">{{ $report->patient_name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">{{ $report->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-wrap gap-2">
                                    @if(isset($report->details['metrics']) && is_array($report->details['metrics']))
                                        @foreach($report->details['metrics'] as $key => $val)
                                        <div class="bg-white border border-slate-200 rounded-xl px-3 py-1.5 shadow-sm flex flex-col min-w-[70px]">
                                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-tighter">{{ $key }}</span>
                                            <span class="text-[10px] font-bold text-indigo-600">{{ $val }}</span>
                                        </div>
                                        @endforeach
                                    @else
                                        <span class="text-[10px] text-slate-300 italic">No lab data found</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-[10px] font-black px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-full border border-indigo-100 uppercase">
                                    {{ $report->report_type }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <a href="{{ route('report.show', $report->id) }}" class="bg-[#4c3ccf] hover:bg-[#3b2db0] text-white px-5 py-2 rounded-xl text-xs font-bold shadow-md transition inline-flex items-center">
                                    Interpret <i class="fas fa-chevron-right ml-2 text-[10px]"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($reports) == 0)
                <div class="p-32 text-center text-slate-300 font-bold italic">
                    <i class="fas fa-folder-open text-5xl mb-4"></i>
                    <p>No health journey logs found in the database.</p>
                </div>
            @endif
        </div>
    </main>

    <footer class="text-center py-10 text-[10px] text-slate-400 font-bold uppercase tracking-widest">
        &copy; {{ date('Y') }} ARIA Health Management System
    </footer>

</body>
</html>