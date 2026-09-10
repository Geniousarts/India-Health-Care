@props(['isEdit' => false, 'branch' => null, 'hospitals_list' => null])

<x-form.form :route="$isEdit ? route('branches.update', $branch) : route('branches.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit" hasFiles>
    <div class="row">
        {{-- Hospital --}}
        <div class="col-12 col-md-6 col-lg-4 mb-3">
            <x-form.input-label for="hospital_id" value="Hospital" />
            <x-form.select name="hospital_id" :options="$hospitals_list" :selected="old('hospital_id', $branch?->hospital_id)" />
            <x-form.input-error :messages="$errors->get('hospital_id')" class="mt-2" />
        </div>

        {{-- Name --}}
        <div class="col-12 col-md-6 col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" required/>
            <x-form.text-input name="name" :value="old('name', $branch?->name)" required placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Address --}}
        <div class="col-12 col-md-6 col-lg-4 mb-3">
            <x-form.input-label for="address" value="Address" />
            <x-form.text-input name="address" :value="old('address', $branch?->address)" placeholder="Address" />
            <x-form.input-error :messages="$errors->get('address')" class="mt-2" />
        </div>
    </div>

    {{-- Image --}}
    @php
        $small_img = !empty($branch?->image)
            ? pathinfo($branch->image, PATHINFO_DIRNAME) .
                '/' .
                pathinfo($branch->image, PATHINFO_FILENAME) .
                '_thumb.' .
                pathinfo($branch->image, PATHINFO_EXTENSION)
            : '/upload/no_image.jpg';
    @endphp

    <div class="row mb-3">
        <div class="col-12 col-md-8 col-lg-10">
            <x-form.input-label for="image" value="Image" />
            <x-form.file-input name="image" onchange="mainThamUrl(this)" />
            <x-form.input-error :messages="$errors->get('image')" class="mt-2" />

            <img src="" id="mainThmb" class="img-thumbnail img-fluid my-3" style="max-width: 180px;"
                alt="Image Preview">
        </div>

        <div class="col-12 col-md-4 col-lg-2 mt-3 mt-md-0">
            <x-form.input-label value="Current Image" />
            <img src="{{ asset($small_img) }}" class="img-thumbnail img-fluid" style="max-width: 180px;"
                alt="Current Image">
        </div>
    </div>

    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Create' }}
    </x-form.button>
</x-form.form>

