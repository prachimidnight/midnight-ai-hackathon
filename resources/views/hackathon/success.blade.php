@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#0B0C10] flex items-center justify-center p-4">
    <div class="max-w-2xl w-full bg-gradient-to-br from-[#1F2833] to-[#0B0C10] rounded-2xl p-8 md:p-12 border-2 border-[#00FFFF] shadow-2xl shadow-[#00FFFF]/20 text-center">
        <i class="fas fa-check-circle text-8xl text-[#00FFFF] mb-6 animate-bounce"></i>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
            🎉 Thank you for registering!
        </h2>
        <p class="text-xl text-[#00FFFF] mb-8">
            Your idea has been submitted successfully for Midnight AI Challenge 2025!
        </p>
        <p class="text-gray-300 mb-8">
            We'll review your submission and get back to you soon. Check Website for further updates.
        </p>
        <a href="{{ route('hackathon.index') }}"
           class="inline-block bg-[#00FFFF] text-[#0B0C10] px-8 py-3 rounded-lg font-semibold hover:bg-white transition-all duration-300 hover:shadow-lg hover:shadow-[#00FFFF]/50">
            Back to Home
        </a>
    </div>
</div>
@endsection