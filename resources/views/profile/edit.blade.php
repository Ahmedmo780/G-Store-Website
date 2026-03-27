@extends('layouts.app')

@section('content')
    <!-- Navbar Component -->
    <x-navbar />

    <main class="pt-32 pb-20 px-8 max-w-4xl mx-auto min-h-screen" data-aos="fade-up">
        <h1 class="text-5xl font-black font-headline mb-12 tracking-tighter">Account Settings <span class="text-primary-container">.</span></h1>

        <div class="space-y-8">
            <!-- Profile Information Section -->
            <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10" data-aos="fade-up">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Update Password Section -->
            <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10" data-aos="fade-up" data-aos-delay="200">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Delete Account Section -->
            <div class="bg-surface-container-high rounded-2xl p-8 border border-outline-variant/10" data-aos="fade-up" data-aos-delay="400">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </main>
@endsection
