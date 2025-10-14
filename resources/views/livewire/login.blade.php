<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite(['resources/css/app.css'])
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/image/icon/favicon.ico') }}">

        <title>{{ $title ?? 'Ilab PPLG Neskar' }}</title>
        @fluxAppearance()
    </head>
    <body>
        <div class="flex min-h-screen">
            <div class="flex-1 flex justify-center items-center">
                <div class="w-80 max-w-80 space-y-6">

                    <flux:heading class="text-center" size="xl">Selamat datang di Labify.</flux:heading>
                    <form wire:submit.prevent="login">
                        <div class="flex flex-col gap-6">
                            <flux:input wire:model="email" label="Email" type="email" placeholder="email@example.com" />
                            @error('email') <div class="text-sm italic">{{ $message }}</div> @enderror
                            
                            <flux:field>
                                <div class="mb-3 flex justify-between">
                                    <flux:label>Password</flux:label>
                                </div>
                                <flux:input wire:model="password" type="password" placeholder="Your password" />
                            </flux:field>
                            
                            <flux:checkbox label="Ingat saya" wire:model.live="remember" wire:key="remember-checkbox" />

                            <flux:button type="submit" variant="primary" class="w-full">Log in</flux:button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="flex-1 p-4 max-lg:hidden">
                
                <div class="text-white relative rounded-lg h-full w-full bg-zinc-900 flex flex-col items-start justify-end p-16" style="background-image: url('/img/demo/auth_aurora_2x.png'); background-size: cover">
                    <div class="flex gap-2 mb-4">
                        <flux:icon.star variant="solid" /> 
                        <flux:icon.star variant="solid" /> 
                        <flux:icon.star variant="solid" />  
                        <flux:icon.star variant="solid" /> 
                        <flux:icon.star variant="solid" />  
                    </div>
                    <div class="mb-6 italic font-base text-3xl xl:text-4xl">
                        Labify mempermudah saya untuk melihat jadwal pelajaran selanjutnya.
                    </div>

                    <div class="flex gap-4">
                        <flux:avatar src="{{ asset('storage/image/user.jpeg') }}" size="xl" />

                        <div class="flex flex-col justify-center font-medium">
                            <div class="text-lg">Sultan</div>
                            <div class="text-zinc-300">Siswa XII RPL 2</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
