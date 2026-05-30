@extends('layouts.app')

@section('title', 'Attendance Tracker')

@section('content')
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="font-heading text-3xl font-extrabold text-slate-900">Attendance Tracker 📅</h1>
            <p class="text-slate-500 mt-1">Keep track of your classes and hit your attendance goals.</p>
        </div>
        <button onclick="document.getElementById('addSubjectModal').classList.remove('hidden')" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition-all shadow-md shadow-indigo-200 focus:ring-4 focus:ring-indigo-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Subject
        </button>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Attendance Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @forelse($attendances as $subject)
            <div x-data="attendanceCard({
                    id: {{ $subject->id }},
                    subject: '{{ addslashes($subject->subject) }}',
                    target: {{ $subject->target_percentage }},
                    initialAttended: {{ $subject->attended }},
                    initialTotal: {{ $subject->total_classes }}
                })"
                class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 relative flex flex-col items-center">
                
                <!-- Delete Button -->
                <form action="{{ route('attendance.destroy', $subject) }}" method="POST" onsubmit="return confirm('Delete this subject?');" class="absolute top-4 right-4">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-300 hover:text-rose-500 hover:bg-rose-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>

                <h3 class="font-black text-xl text-slate-900 mb-1 w-full text-center truncate" title="{{ $subject->subject }}">{{ $subject->subject }}</h3>
                <p class="text-xs text-slate-500 font-bold tracking-widest uppercase mb-6">Target: {{ (float)$subject->target_percentage }}%</p>
                
                <!-- Circular Progress Ring -->
                <div class="relative w-40 h-40 mb-6 flex items-center justify-center">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                        <!-- Background Circle -->
                        <path class="text-slate-100" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <!-- Progress Circle -->
                        <path :class="isSafe ? 'text-emerald-500' : 'text-rose-500'" 
                              class="transition-all duration-700 ease-out" 
                              stroke-width="3" 
                              stroke-dasharray="100, 100" 
                              :stroke-dashoffset="100 - progress" 
                              stroke="currentColor" fill="none" stroke-linecap="round" 
                              d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                    
                    <div class="absolute flex flex-col items-center justify-center text-center">
                        <span class="text-3xl font-black font-heading tracking-tighter" :class="isSafe ? 'text-emerald-600' : 'text-rose-600'" x-text="percentage + '%'"></span>
                    </div>
                </div>

                <!-- Status Message -->
                <div class="h-10 text-xs font-bold px-4 py-2 rounded-xl mb-6 flex items-center text-center justify-center w-full"
                     :class="isSafe ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'">
                    <span x-html="statusMessage"></span>
                </div>

                <!-- Systematic Controls -->
                <div class="w-full space-y-4">
                    <!-- Attended Row -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-sm font-bold text-slate-700 w-20">Attended</span>
                        <div class="flex items-center gap-4">
                            <button @click="update('attended', -1)" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-500 flex items-center justify-center hover:bg-slate-100 hover:text-slate-900 transition-colors focus:ring-2 focus:ring-slate-200" :disabled="attended <= 0">-</button>
                            <span class="font-black text-xl text-slate-900 w-6 text-center" x-text="attended"></span>
                            <button @click="update('attended', 1)" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-500 flex items-center justify-center hover:bg-slate-100 hover:text-slate-900 transition-colors focus:ring-2 focus:ring-slate-200" :disabled="attended >= total">+</button>
                        </div>
                    </div>

                    <!-- Total Row -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-sm font-bold text-slate-700 w-20">Total</span>
                        <div class="flex items-center gap-4">
                            <button @click="update('total', -1)" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-500 flex items-center justify-center hover:bg-slate-100 hover:text-slate-900 transition-colors focus:ring-2 focus:ring-slate-200" :disabled="total <= 0 || total <= attended">-</button>
                            <span class="font-black text-xl text-slate-900 w-6 text-center" x-text="total"></span>
                            <button @click="update('total', 1)" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-500 flex items-center justify-center hover:bg-slate-100 hover:text-slate-900 transition-colors focus:ring-2 focus:ring-slate-200">+</button>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions (Full Class) -->
                <div class="w-full grid grid-cols-2 gap-3 mt-4">
                    <button @click="quickMark('attended')" :disabled="isSyncing" class="py-2.5 bg-emerald-500 text-white font-bold rounded-xl hover:bg-emerald-600 transition-colors shadow-sm shadow-emerald-200 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        I Attended!
                    </button>
                    <button @click="quickMark('missed')" :disabled="isSyncing" class="py-2.5 bg-rose-50 text-rose-600 font-bold rounded-xl border border-rose-100 hover:bg-rose-100 transition-colors active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        I Missed
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center py-16 bg-white rounded-3xl border border-slate-100 shadow-sm text-center">
                <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mb-6 text-indigo-300">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-slate-800 mb-2">No subjects tracked yet</h3>
                <p class="text-slate-500 mb-8 max-w-sm">Start tracking your attendance systematically by adding your first subject.</p>
                <button onclick="document.getElementById('addSubjectModal').classList.remove('hidden')" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors shadow-md shadow-indigo-200">Add a subject now</button>
            </div>
        @endforelse
    </div>

    <!-- Modal for Adding Subject -->
    <div id="addSubjectModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl shadow-xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-black text-xl text-slate-800">Add New Subject</h3>
                <button onclick="document.getElementById('addSubjectModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 bg-white rounded-full p-2 shadow-sm border border-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form action="{{ route('attendance.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Subject Name</label>
                    <input type="text" name="subject" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-shadow" placeholder="e.g. Mathematics" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Target Attendance %</label>
                    <input type="number" name="target_percentage" value="75" min="1" max="100" step="0.1" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-shadow font-mono text-lg" required>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-black rounded-xl hover:bg-indigo-700 shadow-md shadow-indigo-200 transition-colors text-lg">Start Tracking</button>
                </div>
            </form>
        </div>
    </div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('attendanceCard', (data) => ({
            id: data.id,
            subject: data.subject,
            target: data.target,
            attended: data.initialAttended,
            total: data.initialTotal,
            isSyncing: false,
            
            get percentage() {
                if (this.total === 0) return 0;
                return Math.round((this.attended / this.total) * 100 * 10) / 10;
            },
            
            get progress() {
                return Math.min(this.percentage, 100);
            },
            
            get isSafe() {
                return this.percentage >= this.target;
            },
            
            get statusMessage() {
                if (this.total === 0) return "No classes yet.";
                let targetDec = this.target / 100;
                
                if (this.isSafe) {
                    let canMiss = Math.floor((this.attended / targetDec) - this.total);
                    return `You can safely miss <strong class="mx-1">${Math.max(0, canMiss)}</strong> classes.`;
                } else {
                    if (targetDec >= 1) return "Impossible to reach 100%.";
                    let needed = Math.ceil((targetDec * this.total - this.attended) / (1 - targetDec));
                    return `Attend <strong class="mx-1">${needed}</strong> more classes to reach target.`;
                }
            },
            
            quickMark(action) {
                if(this.isSyncing) return;
                this.isSyncing = true; // Lock the button
                
                if(action === 'attended') {
                    this.total++;
                    this.attended++;
                } else if(action === 'missed') {
                    this.total++;
                }
                this.sync();
                
                // Unlock after 800ms
                setTimeout(() => {
                    this.isSyncing = false;
                }, 800);
            },
            
            update(field, change) {
                if(this.isSyncing) return;
                this.isSyncing = true;
                
                if (field === 'attended') {
                    let newVal = this.attended + change;
                    if(newVal >= 0 && newVal <= this.total) {
                        this.attended = newVal;
                        this.sync();
                    } else {
                        this.isSyncing = false;
                    }
                } else if (field === 'total') {
                    let newVal = this.total + change;
                    if(newVal >= 0 && newVal >= this.attended) {
                        this.total = newVal;
                        this.sync();
                    } else {
                        this.isSyncing = false;
                    }
                }
                
                setTimeout(() => {
                    this.isSyncing = false;
                }, 300);
            },
            
            sync() {
                fetch(`/attendance/${this.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'set',
                        total_classes: this.total,
                        attended: this.attended
                    })
                }).then(res => res.json())
                  .then(data => {
                      if(!data.success) {
                          console.error("Failed to sync");
                      }
                  }).catch(err => console.error(err));
            }
        }));
    });
</script>
@endsection
