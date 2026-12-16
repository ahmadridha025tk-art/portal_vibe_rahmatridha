<x-admin.layout title="Edit Testimoni" heading="Edit Testimoni" subheading="Perbarui testimoni.">
    <div class="max-w-3xl bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm p-6">
        <form method="POST" action="{{ route('admin.testimonials.update',$item) }}" enctype="multipart/form-data" class="space-y-5">@csrf @method('PUT') @include('admin.testimonials._form')
            <div class="flex items-center gap-3 pt-2"><button class="px-5 py-2.5 rounded-md bg-light-primary text-white font-medium">Simpan Perubahan</button><a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 rounded-md border border-light-outline-variant">Batal</a></div>
        </form>
    </div>
</x-admin.layout>
