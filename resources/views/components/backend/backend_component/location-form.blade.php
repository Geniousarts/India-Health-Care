<x-form.form :route="$isEdit ? route('locations.update', $location->id) : route('locations.store')" :isEdit="$isEdit">

    <div class="row">
        <div class="col-12 col-md-6">
            {{-- Location Name --}}
            <div class="mb-3">
                <x-form.input-label for="name" value="Location Name" required />
                <x-form.text-input name="name" :value="$location->name ?? ''" required placeholder="Enter Location Name" />
                <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
        </div>

        <div class="col-12 col-md-6">
            {{-- Parent Location --}}
            <div class="mb-3">
                <x-form.input-label for="parent_id" value="Parent Location" />
                <x-form.select name="parent_id" :options="$locationsList" :selected="$location->parent_id ?? null"
                    placeholder="Select Parent Location" />
                <x-form.input-error :messages="$errors->get('parent_id')" class="mt-2" />
            </div>
        </div>
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <x-form.input-label for="text" value="Description" />
        <x-form.textarea name="text" rows="3"
            placeholder="Optional description">{!! $location->text ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('text')" class="mt-2" />
    </div>

    {{-- Submit Button --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Location' : 'Create Location' }}
    </x-form.button>

</x-form.form>
