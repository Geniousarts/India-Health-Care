@props(['isEdit' => false, 'education' => null])

<x-form.form :route="$isEdit ? route('education.update', $education) : route('education.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit">
    <div class="row mb-3">
        <div class="col-lg-12 ">
            <x-form.input-label for="name" value="Degree" />
            <x-form.text-input name="name" :value="old('name', $education?->name)" placeholder="Degree" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>
    </div>

    {{-- Test Input --}}
    <div class="col-lg-12 mb-3">
        <x-form.input-label for="text" value="Description" />
        <x-form.text-input name="text" :value="old('text', $education?->text)" placeholder="Description" />
        <x-form.input-error :messages="$errors->get('text')" class="pt-3" />
    </div>




    <x-form.button type="submit">
        {{ $isEdit ? 'Update Education' : 'Create Education' }}
    </x-form.button>
</x-form.form>
