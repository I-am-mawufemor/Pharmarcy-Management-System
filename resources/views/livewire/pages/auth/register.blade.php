<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $role = '';
    

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
{
    $validated = $this->validate([
        'first_name' => ['required', 'string', 'max:255'],
        'last_name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'role' => ['required', 'string'],
    ]);

    $password = $this->generatePassword(6);
    $validated['password'] = Hash::make($password);

    event(new Registered($user = User::create($validated)));

    Mail::to($user->email)->send(new \App\Mail\GenericNotificationMail(
        'Your Account Has Been Created',
        "Welcome to PharmCare!<br><br>Your account has been created.<br>Email: {$user->email}<br>Temporary password: <strong>{$password}</strong><br><br>Please log in and change your password."
    ));

    session()->flash('success', 'User created and notified via email.');
    $this->redirect(route('admin.register'), navigate: true);
}
}; ?>

<div>
    <div class="max-w-xl mx-auto mt-8 bg-white p-6 rounded-lg shadow-sm">
    <form wire:submit="register">
         <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
        <div >
            <x-input-label for="first_name" :value="__('First Name')" />
            <x-text-input wire:model="first_name" id="first_name" class="block mt-1 w-full" type="text" name="first_name" required autofocus autocomplete="given-name" />
            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="last_name" :value="__('Last Name')" />
            <x-text-input wire:model="last_name" id="last_name" class="block mt-1 w-full" type="text" name="last_name" required autocomplete="family-name" />
            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <!-- Role -->
<div class="mt-4">
    <x-input-label for="role" :value="__('Role')" />
    <select wire:model="role" id="role" name="role" required
        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
        <option value="">Select a role</option>
        <option value="pharmacist">Pharmacist</option>
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
    </select>

    <x-input-error :messages="$errors->get('role')" class="mt-2" />
</div>
       
        <div class="flex items-center justify-end mt-4">
            {{-- <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}" wire:navigate>
                {{ __('Already registered?') }}
            </a> --}}

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</div>
</div>