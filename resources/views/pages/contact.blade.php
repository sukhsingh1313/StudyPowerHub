<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - StudyPowerHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="container mx-auto px-6 py-12 max-w-4xl">
        <a href="/" class="text-indigo-600 font-bold mb-8 inline-block">&larr; Back to Home</a>
        <h1 class="text-4xl font-black text-slate-900 mb-6">Contact Us</h1>
        
        <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm mt-8">
            <h2 class="text-2xl font-bold mb-6 text-slate-800">Get in touch</h2>
            <form action="#" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Name</label>
                    <input type="text" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50/50 py-3 px-4" placeholder="Your name">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                    <input type="email" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50/50 py-3 px-4" placeholder="you@example.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Message</label>
                    <textarea rows="4" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50/50 py-3 px-4" placeholder="How can we help?"></textarea>
                </div>
                <button type="button" onclick="alert('Message sent successfully! We will get back to you soon.')" class="w-full sm:w-auto px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors shadow-md">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</body>
</html>
