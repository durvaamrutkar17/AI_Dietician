<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ARIA | Dietitian Desk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f0fdf4] min-h-screen">

    <nav class="bg-[#064e3b] text-white p-4 shadow-lg flex justify-between items-center px-10 sticky top-0 z-50">
        <div class="flex items-center space-x-2">
            <div class="bg-white p-1 rounded-lg text-[#064e3b]"><i class="fas fa-robot text-xl"></i></div>
            <h1 class="text-xl font-bold uppercase tracking-tight">ARIA DIETITIAN DESK</h1>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('home') }}" class="text-xs bg-white/10 px-4 py-2 rounded-full border border-white/20 hover:bg-white/20 transition">Pathology Desk</a>
            <a href="{{ route('report.database') }}" class="text-xs bg-white/10 px-4 py-2 rounded-full border border-white/20 hover:bg-white/20 transition">Records</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5">
            <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-emerald-100 sticky top-24">
                <h2 class="text-xl font-bold text-[#064e3b] mb-8 text-center italic underline decoration-emerald-200 underline-offset-8">Personal Health Profile</h2>
                
                <form action="{{ route('dietitian.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="patient_name" value="{{ $profile->patient_name ?? session('current_patient') }}" placeholder="Patient Name" required 
                        class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm font-bold outline-none focus:ring-2 focus:ring-emerald-500 capitalize">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <input type="number" name="age" value="{{ $profile->age ?? '' }}" placeholder="Age" class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm outline-none">
                        <select name="gender" class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm outline-none">
                            <option value="Male" {{ ($profile->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ ($profile->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="weight" value="{{ $profile->weight ?? '' }}" placeholder="Weight (kg)" class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm outline-none">
                        <input type="text" name="height" value="{{ $profile->height ?? '' }}" placeholder="Height (cm)" class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm outline-none">
                    </div>

                    <select name="goal" class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm outline-none">
                        <option value="Lose Weight" {{ ($profile->goal ?? '') == 'Lose Weight' ? 'selected' : '' }}>Lose Weight</option>
                        <option value="Build Muscle" {{ ($profile->goal ?? '') == 'Build Muscle' ? 'selected' : '' }}>Build Muscle</option>
                        <option value="Manage a Condition" {{ ($profile->goal ?? '') == 'Manage a Condition' ? 'selected' : '' }}>Manage a Condition</option>
                        <option value="Just Eat Healthier" {{ ($profile->goal ?? '') == 'Just Eat Healthier' ? 'selected' : '' }}>Just Eat Healthier</option>
                    </select>

                    <select name="condition" class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm font-semibold outline-none">
                        <option value="None" {{ ($profile->condition ?? '') == 'None' ? 'selected' : '' }}>No Conditions</option>
                        <option value="Diabetes" {{ ($profile->condition ?? '') == 'Diabetes' ? 'selected' : '' }}>Diabetes</option>
                        <option value="PCOD/PCOS" {{ ($profile->condition ?? '') == 'PCOD/PCOS' ? 'selected' : '' }}>PCOD/PCOS</option>
                        <option value="Thyroid" {{ ($profile->condition ?? '') == 'Thyroid' ? 'selected' : '' }}>Thyroid</option>
                        <option value="Hypertension" {{ ($profile->condition ?? '') == 'Hypertension' ? 'selected' : '' }}>Hypertension</option>
                    </select>

                    <select name="restrictions" class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm outline-none font-medium">
                        <option value="No Restrictions" {{ ($profile->restrictions ?? '') == 'No Restrictions' ? 'selected' : '' }}>No Restrictions</option>
                        <option value="Vegetarian" {{ ($profile->restrictions ?? '') == 'Vegetarian' ? 'selected' : '' }}>Vegetarian</option>
                        <option value="Non-Vegetarian" {{ ($profile->restrictions ?? '') == 'Non-Vegetarian' ? 'selected' : '' }}>Non-Vegetarian</option>
                        <option value="Eggitarian" {{ ($profile->restrictions ?? '') == 'Eggitarian' ? 'selected' : '' }}>Eggitarian (Veg + Egg)</option>
                        <option value="Vegan" {{ ($profile->restrictions ?? '') == 'Vegan' ? 'selected' : '' }}>Vegan</option>
                        <option value="Pescatarian" {{ ($profile->restrictions ?? '') == 'Pescatarian' ? 'selected' : '' }}>Pescatarian</option>
                        <option value="Jain" {{ ($profile->restrictions ?? '') == 'Jain' ? 'selected' : '' }}>Jain</option>
                        <option value="Gluten-Free" {{ ($profile->restrictions ?? '') == 'Gluten-Free' ? 'selected' : '' }}>Gluten-Free</option>
                    </select>

                    <select name="cuisine" class="w-full bg-[#ecfdf5] border border-emerald-200 rounded-2xl p-4 text-sm font-bold text-emerald-800 outline-none">
                        <option value="South Indian" {{ ($profile->cuisine ?? '') == 'South Indian' ? 'selected' : '' }}>South Indian</option>
                        <option value="Tamil" {{ ($profile->cuisine ?? '') == 'Tamil' ? 'selected' : '' }}>Tamil</option>
                        <option value="Kerala" {{ ($profile->cuisine ?? '') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                        <option value="Andhra / Telangana" {{ ($profile->cuisine ?? '') == 'Andhra / Telangana' ? 'selected' : '' }}>Andhra / Telangana</option>
                        <option value="Karnataka" {{ ($profile->cuisine ?? '') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                        <option value="Punjabi" {{ ($profile->cuisine ?? '') == 'Punjabi' ? 'selected' : '' }}>Punjabi</option>
                        <option value="Rajasthani" {{ ($profile->cuisine ?? '') == 'Rajasthani' ? 'selected' : '' }}>Rajasthani</option>
                        <option value="Awadhi" {{ ($profile->cuisine ?? '') == 'Awadhi' ? 'selected' : '' }}>Awadhi</option>
                        <option value="Gujarati" {{ ($profile->cuisine ?? '') == 'Gujarati' ? 'selected' : '' }}>Gujarati</option>
                        <option value="Maharashtrian" {{ ($profile->cuisine ?? '') == 'Maharashtrian' ? 'selected' : '' }}>Maharashtrian</option>
                        <option value="Goan" {{ ($profile->cuisine ?? '') == 'Goan' ? 'selected' : '' }}>Goan</option>
                        <option value="Bengali" {{ ($profile->cuisine ?? '') == 'Bengali' ? 'selected' : '' }}>Bengali</option>
                        <option value="Odia" {{ ($profile->cuisine ?? '') == 'Odia' ? 'selected' : '' }}>Odia</option>
                        <option value="Assamese" {{ ($profile->cuisine ?? '') == 'Assamese' ? 'selected' : '' }}>Assamese</option>
                        <option value="Kashmiri" {{ ($profile->cuisine ?? '') == 'Kashmiri' ? 'selected' : '' }}>Kashmiri</option>
                        <option value="Jain" {{ ($profile->cuisine ?? '') == 'Jain' ? 'selected' : '' }}>Jain Cuisine</option>
                        <option value="Sattvic" {{ ($profile->cuisine ?? '') == 'Sattvic' ? 'selected' : '' }}>Sattvic</option>
                    </select>

                    <textarea name="query_text" rows="2" placeholder="Compare my pathology desk results and suggest my 7-day diet plan..." class="w-full bg-[#f0fdf4] border border-emerald-100 rounded-2xl p-4 text-sm outline-none"></textarea>

                    <button type="submit" class="w-full bg-[#059669] text-white font-bold py-4 rounded-2xl shadow-xl hover:bg-[#047857] transition">Get Guidance</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-7">
            @if(session('aria_response'))
                <div class="bg-white rounded-[2rem] shadow-xl border border-emerald-200 overflow-hidden">
                    <div class="p-10 prose prose-emerald max-w-none text-slate-700 leading-relaxed">
                        {!! \Illuminate\Mail\Markdown::parse(session('aria_response')) !!}
                    </div>
                </div>
            @else
                <div class="h-full flex flex-col items-center justify-center opacity-40 p-20 border-2 border-dashed rounded-[2rem] border-emerald-200 text-emerald-900">
                    <i class="fas fa-utensils text-6xl mb-4"></i>
                    <p class="font-bold uppercase tracking-widest text-xs">Awaiting profile for 7-day plan</p>
                </div>
            @endif
        </div>
    </main>
</body>
</html>