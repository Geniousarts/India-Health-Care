{{-- resources/views/components/backend/backend_component/service-form.blade.php --}}

<x-form.form :route="$isEdit ? route('services.update', $service->id) : route('services.store')" :isEdit="$isEdit" hasFiles>

    {{-- Name --}}
    <div class="mb-3">
        <x-form.input-label for="name" value="Name" required/>
        <x-form.text-input name="name" :value="$service->name ?? ''" required placeholder="Name" />
        <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    {{-- Text Area (Editor) --}}
    <div class="mb-3">
        <x-form.input-label for="text" value="Text" />
        <x-form.textarea name="text" :value="$service->text ?? ''" id="editor" placeholder="Text" />
    </div>

    {{-- Submit --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>

</x-form.form>
