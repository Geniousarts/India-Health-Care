{{-- resources/views/components/backend/backend_component/blog-tag-form.blade.php --}}

<x-form.form :route="$isEdit ? route('tag.update', $tag->id) : route('tag.store')" :isEdit="$isEdit">

    {{-- Tag Name --}}
    <div class="row mb-3">
        <div class="col-12 col-md-8 col-lg-6 mb-3">
            <x-form.input-label for="name" value="Name" required/>
            <x-form.text-input name="name" :value="$tag->name ?? ''" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
    </div>
    {{-- Submit --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>

</x-form.form>
