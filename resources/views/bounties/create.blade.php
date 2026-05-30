@extends('layouts.app')

@section('title', 'Post a Bounty - StudyPowerHub')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-heading text-3xl font-extrabold text-slate-900">Post a New Bounty 🎯</h1>
            <p class="text-slate-500 mt-1">Can't find the notes you need? Post what you need and let the community help.</p>
        </div>
        <a href="{{ route('bounties.index') }}" class="text-indigo-600 font-semibold hover:underline">Back to Bounties</a>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 text-rose-700 rounded-xl border border-rose-100 font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">


        <form action="{{ route('bounties.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label for="title" class="block text-sm font-bold text-slate-700 mb-2">Bounty Title</label>
                <input type="text" name="title" id="title" required value="{{ old('title') }}" placeholder="e.g. Need comprehensive notes on Thermodynamics" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('title')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Description / Requirements</label>
                <textarea name="description" id="description" rows="4" required placeholder="What exactly do you need? Mention topics, format, etc." class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>



            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-sm shadow-indigo-200 transition-colors">
                    Post Bounty
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
