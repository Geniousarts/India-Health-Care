{{-- resources/views/components/backend/backend_component/specialty-form.blade.php --}}

<x-form.form :route="$isEdit ? route('specialties.update', $specialty->id) : route('specialties.store')" :isEdit="$isEdit" hasFiles>

    {{-- Name --}}
    <div class="mb-3">
        <x-form.input-label for="name" value="Specialty Name" />
        <x-form.text-input name="name" :value="$specialty->name ?? ''" required placeholder="Enter Specialty Name" />
        <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
    </div>



    {{-- Icon --}}
    <div class="mb-3">
        <x-form.input-label for="icon" value="Icon (CSS Class or Image Path)" />
        <x-form.text-input name="icon" :value="$specialty->icon ?? ''" placeholder="e.g., fa fa-heartbeat or /images/..." />
        <x-form.input-error :messages="$errors->get('icon')" class="mt-2" />
    </div>

    {{-- Color --}}
    <div class="mb-3">
        <x-form.input-label for="color" value="Color" />
        <x-form.text-input name="color" :value="$specialty->color ?? ''" placeholder="Hex code or color name (e.g., #ff0000)" />
        <x-form.input-error :messages="$errors->get('color')" class="mt-2" />
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <x-form.input-label for="text" value="Description" />
        <x-form.textarea name="text" rows="3" placeholder="Enter optional description">{!! $specialty->text ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('text')" class="mt-2" />
    </div>



    {{-- Submit Button --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Specialty' : 'Create Specialty' }}
    </x-form.button>

</x-form.form>

