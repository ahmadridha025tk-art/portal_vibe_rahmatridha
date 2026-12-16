<x-admin.layout title="Edit Program Studi" heading="Edit Program Studi" subheading="Perbarui data program studi.">
    <div class="max-w-3xl bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm p-6">
        <form method="POST" action="{{ route('admin.study-programs.update',$item) }}" enctype="multipart/form-data" class="space-y-5">@csrf @method('PUT') @include('admin.study-programs._form')
            <div class="flex items-center gap-3 pt-2"><button class="px-5 py-2.5 rounded-md bg-light-primary text-white font-medium">Simpan Perubahan</button><a href="{{ route('admin.study-programs.index') }}" class="px-5 py-2.5 rounded-md border border-light-outline-variant">Batal</a></div>
        </form>
    </div>
</x-admin.layout>
