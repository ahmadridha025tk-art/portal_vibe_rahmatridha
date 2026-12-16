<x-layouts.public title="Masuk Admin - Portal Poliban" active="">
    <section class="bg-light-surface-container-low py-10 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="max-w-xl mx-auto">
                <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">admin_panel_settings</span>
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
                                <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">mail</span>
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
                                <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">lock</span>
                                <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="current-password" required
                                       placeholder="Masukkan kata sandi"
                                       class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-11 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-0">
                                <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-variant">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true" x-text="show ? 'visibility_off' : 'visibility'"></span>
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
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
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
