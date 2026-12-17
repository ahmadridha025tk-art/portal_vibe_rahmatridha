<x-layouts.public title="Masuk Admin - Portal Poliban" active="">
    <section class="bg-light-surface-container-low py-10 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="max-w-xl mx-auto">
                <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-label text-label-md text-light-primary">Portal Resmi Poliban</p>
                            <h1 class="font-headline text-headline-md text-light-on-surface">Masuk ke Portal Admin</h1>
                        </div>
                    </div>

                    <p class="font-body text-body-md text-light-on-surface-variant mb-6">
                        Gunakan akun email institusi Poliban dan kata sandi yang terdaftar.
                    </p>

                    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5" novalidate>
                        @csrf

                        <div class="flex flex-col gap-1.5">
                            <label for="email" class="font-label text-label-lg text-light-on-surface">Email Institusi</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 7.5v9a2.25 2.25 0 0 1-2.25 2.25h-15A2.25 2.25 0 0 1 2.25 16.5v-9m19.5 0A2.25 2.25 0 0 0 19.5 5.25h-15A2.25 2.25 0 0 0 2.25 7.5m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 9.66A2.25 2.25 0 0 1 2.25 7.743V7.5"/>
                                    </svg>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                                       placeholder="nama@poliban.ac.id"
                                       class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-0">
                            </div>
                            @error('email')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-3">
                                <label for="password" class="font-label text-label-lg text-light-on-surface">Kata Sandi</label>
                            </div>
                            <div class="relative" x-data="{ show: false }">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                    </svg>
                                </span>
                                <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="current-password" required
                                       placeholder="Masukkan kata sandi"
                                       class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-11 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-0">
                                <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-variant">
                                    <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                    <svg x-show="show" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="w-4 h-4 rounded border-light-outline text-light-primary focus:ring-0">
                            <span class="font-body text-body-md text-light-on-surface">Ingat sesi masuk saya</span>
                        </label>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/>
                            </svg>
                            <span class="font-label text-label-lg">Masuk</span>
                        </button>
                    </form>

                    <p class="mt-6 font-body text-body-sm text-light-on-surface-variant">
                        Akses ini khusus admin dan editor. Untuk bantuan akun, hubungi administrator situs.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
