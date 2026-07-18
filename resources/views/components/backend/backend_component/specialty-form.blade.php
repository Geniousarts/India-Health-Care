{{-- resources/views/components/backend/backend_component/specialty-form.blade.php --}}

<x-form.form :route="$isEdit ? route('specialty.update', $specialty->id) : route('specialty.store')" :isEdit="$isEdit" hasFiles>

     {{--  Category --}}
    <div class="mb-3">
        <x-form.input-label for="category_id" value="Blog Category" />
        <x-form.select name="category_id" :options="STYPE" :selected="$specialty->category_id ?? null" placeholder="Select Category" />
        <x-form.input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>
    <div class="row">
        <div class="col-4">
            {{-- Name --}}
            <div class="mb-3">
                <x-form.input-label for="name" value="Specialty Name" />
                <x-form.text-input name="name" :value="$specialty->name ?? ''" required placeholder="Specialty Name" />
                <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
        </div>
        <div class="col-4">
             {{-- Icon --}}
            <div class="mb-3">
                <x-form.input-label for="icon" value="Icon " />
                <x-form.text-input name="icon" :value="$specialty->icon ?? ''" placeholder="Icon " />
                <x-form.input-error :messages="$errors->get('icon')" class="mt-2" />
            </div>
        </div>
        <div class="col-4">
            {{-- Color --}}
            <div class="mb-3">
                <x-form.input-label for="color" value="Color Code" />
                <x-form.text-input name="color" :value="$specialty->color ?? ''"
                    placeholder="Hex code or color name (e.g., #ff0000)" />
                <x-form.input-error :messages="$errors->get('color')" class="mt-2" />
            </div>
        </div>
         <div class="col-4">
            {{-- Color --}}
            <div class="mb-3">
                <x-form.input-label for="bg_color" value="Background Color Code" />
                <x-form.text-input name="bg_color" :value="$specialty->bg_color ?? ''"
                    placeholder="Hex code or color name (e.g., #ff0000)" />
                <x-form.input-error :messages="$errors->get('bg_color')" class="mt-2" />
            </div>
        </div>
    </div>
    {{-- Description --}}
    <div class="mb-3">
        <x-form.input-label for="text" value="Description" />
        <x-form.textarea name="text" rows="3"
            placeholder="Enter optional description">{!! $specialty->text ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('text')" class="mt-2" />
    </div>



    {{-- Submit Button --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Specialty' : 'Create Specialty' }}
    </x-form.button>

</x-form.form>
