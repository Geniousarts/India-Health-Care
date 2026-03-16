@props(['isEdit' => false, 'facility' => null])

<x-form.form
    :route="$isEdit ? route('facilities.update', $facility) : route('facilities.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>

    <div class="row">

        {{-- Name --}}
        <div class="col-6">
            <div class="mb-3">
                <x-form.input-label for="name" value="Name" />
                <x-form.text-input
                    name="name"
                    :value="old('name', $facility?->name)"
                    required
                    placeholder="Facility Name"
                />
                <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
        </div>

        {{-- Icon --}}
        <div class="col-6">
            <div class="mb-3">
                <x-form.input-label for="icon" value="Icon" />
                <x-form.text-input
                    name="icon"
                    :value="old('icon', $facility?->icon)"
                    required
                    placeholder="Icon Class"
                />
                <x-form.input-error :messages="$errors->get('icon')" class="mt-2" />
            </div>
        </div>

    </div>


    <div class="row">

        {{-- Description --}}
        <div class="col-12">
            <div class="mb-3">
                <x-form.input-label for="description" value="Description" />
                <x-form.textarea
                    name="description"
                    rows="3"
                    placeholder="Description"
                >{{ old('description', $facility?->description) }}</x-form.textarea>

                <x-form.input-error :messages="$errors->get('description')" class="mt-2" />
            </div>
        </div>

    </div>


    {{-- Submit --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Facility' : 'Create Facility' }}
    </x-form.button>

</x-form.form>
