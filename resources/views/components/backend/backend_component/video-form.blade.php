@props(['isEdit' => false, 'video' => null,'hospitals'=>null])

<x-form.form :route="$isEdit ? route('videos.update', $video) : route('videos.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit">
    {{-- Auto-generated form fields --}}
    {{-- Title Input --}}
    <div class="row">
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="title" value="Title" />
            <x-form.text-input name="title" :value="old('title', $video?->title)" placeholder="Title" />
            <x-form.input-error :messages="$errors->get('title')" class="pt-3" />
        </div>

        {{-- Url Input --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="url" value="Url" />
            <x-form.text-input name="url" :value="old('url', $video?->url)" placeholder="Url" />
            <x-form.input-error :messages="$errors->get('url')" class="pt-3" />
        </div>


        <div class="col-lg-6 mb-3">
            <x-form.input-label for="type_id" value="Hospitals" />
            <x-form.select name="type_id" :options="$hospitals" :selected="old('type_id', $video->type_id ?? '')" />
            <x-form.input-error :messages="$errors->get('type_id')" class="mt-2" />
        </div>
    </div>


    <x-form.button type="submit">
        {{ $isEdit ? 'Update Video' : 'Create Video' }}
    </x-form.button>
</x-form.form>
