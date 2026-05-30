<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Choose Your Study Plan</h1>
                <p class="text-xl text-slate-600">Unlock your full potential with Premium.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Free Plan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 flex flex-col">
                    <div class="mb-8">
                        <span class="px-4 py-1.5 rounded-full bg-slate-100 text-slate-600 text-sm font-bold uppercase tracking-wider">Free</span>
                        <h2 class="text-5xl font-black text-slate-900 mt-4 mb-2">₹0</h2>
                        <p class="text-slate-500">Perfect for getting started</p>
                    </div>
                    <ul class="space-y-4 mb-8 flex-1">
                        <li class="flex items-center gap-3 text-slate-700">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            View up to 2 notes per day
                        </li>
                        <li class="flex items-center gap-3 text-slate-700">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Join Study Groups
                        </li>
                        <li class="flex items-center gap-3 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            No AI Assistant Support
                        </li>
                    </ul>
                    @if(auth()->user()->plan_type === 'free')
                        <button class="w-full py-4 rounded-xl font-bold bg-slate-100 text-slate-400 cursor-not-allowed">Current Plan</button>
                    @endif
                </div>

                <!-- Premium Plan -->
                <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-3xl shadow-xl shadow-indigo-200 p-8 flex flex-col relative transform hover:-translate-y-1 transition-transform">
                    <div class="absolute -top-4 right-8 bg-amber-400 text-amber-900 text-xs font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-sm">Most Popular</div>
                    <div class="mb-8">
                        <span class="px-4 py-1.5 rounded-full bg-white/20 text-white text-sm font-bold uppercase tracking-wider">Premium</span>
                        <h2 class="text-5xl font-black text-white mt-4 mb-2">₹9 <span class="text-lg font-medium text-indigo-200">/one-time</span></h2>
                        <p class="text-indigo-100">Unlock everything forever</p>
                    </div>
                    <ul class="space-y-4 mb-8 flex-1">
                        <li class="flex items-center gap-3 text-white">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Unlimited Note Views & Downloads
                        </li>
                        <li class="flex items-center gap-3 text-white">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Full AI Assistant Support
                        </li>
                        <li class="flex items-center gap-3 text-white">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            AI Flashcard Generation
                        </li>
                    </ul>
                    @if(auth()->user()->plan_type !== 'premium')
                        <button onclick="document.getElementById('paymentModal').classList.remove('hidden')" class="w-full py-4 rounded-xl font-bold bg-white text-indigo-600 hover:bg-indigo-50 shadow-lg transition-colors">Upgrade via UPI</button>
                    @else
                        <button class="w-full py-4 rounded-xl font-bold bg-white/20 text-white cursor-not-allowed">Active</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl relative">
            <button onclick="document.getElementById('paymentModal').classList.add('hidden')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <h3 class="text-2xl font-black text-slate-900 mb-2">Scan to Pay ₹9</h3>
            <p class="text-slate-500 mb-6">Use any UPI app (GPay, PhonePe, Paytm)</p>
            
            <div class="bg-slate-50 p-4 rounded-2xl mb-6 inline-block border border-slate-200">
                <!-- Using a placeholder QR code for the showcase -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=admin@upi&pn=Stupowerhub&am=9.00&cu=INR" alt="UPI QR Code" class="w-48 h-48 mx-auto rounded-lg">
            </div>

            <form action="{{ route('subscription.upgrade') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-4 rounded-xl font-bold bg-indigo-600 text-white hover:bg-indigo-700 shadow-md transition-colors">
                    I have made the payment
                </button>
            </form>
            <p class="text-xs text-slate-400 mt-4">*This is a simulated project checkout.</p>
        </div>
    </div>
</x-app-layout>
