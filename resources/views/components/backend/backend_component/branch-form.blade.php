@props(['isEdit' => false, 'branch' => null,'hospitals_list'=>null])

<x-form.form
    :route="$isEdit ? route('branches.update', $branch) : route('branches.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
 <div class="row">
    {{-- Hospital Id Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="hospital_id" value="Hospitals" />
            <x-form.select name="hospital_id" :options="$hospitals_list" :selected="old('hospital_id', $branch->hospital_id ?? '')" />
            <x-form.input-error :messages="$errors->get('hospital_id')" class="mt-2" />
        </div>
    {{-- Auto-generated form fields --}}
    {{-- Name Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input name="name" :value="old('name', $branch?->name)" placeholder="Name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-3" />
        </div>



{{-- Address Input --}}
        <div class="col-lg-4 mb-3">
            <x-form.input-label for="address" value="Address" />
            <x-form.text-input name="address" :value="old('address', $branch?->address)" placeholder="Address" />
            <x-form.input-error :messages="$errors->get('address')" class="pt-3" />
        </div>



   </div>
   <div class="row">
        <div class="col-sm-10">
            @php
                $small_img = !empty($module->image)
                    ? explode('.', $module->image)[0] . '_thumb.' . explode('.', $module->image)[1]
                    : '/upload/no_image.jpg';
            @endphp
            <x-form.input-label for="image" value="Image" />
            <x-form.file-input name="image" onchange="mainThamUrl(this)" placeholder="Main Thumbnail" />
            <x-form.input-error :messages="$errors->get('image')" class="pt-3" />
            <img src="" class="img-thumbnail img-fluid img-responsive w-10 my-3" id="mainThmb">
        </div>
        <div class="mt-3 col-sm-2">
            <img src="{{ asset($small_img) }}" class="img-thumbnail img-fluid img-responsive w-10">
        </div>
    </div>

  <x-form.button type="submit">
        {{ $isEdit ? 'Update Video' : 'Create Video' }}
    </x-form.button>
</x-form.form>
