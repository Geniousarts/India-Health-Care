
{{-- resources/views/components/backend/backend_component/blog-category-form.blade.php --}}
<x-form.form :route="$isEdit ? route('blogcategory.update', $blogcategory->id) : route('blogcategory.store')" :isEdit="$isEdit">
   <div class="col-12 col-md-8 col-lg-6">
        <div class="mb-3">
            <x-form.input-label for="name" value="Name" required/>
            <x-form.text-input name="name" :value="old('name', $blogcategory->name ?? '')" required placeholder="Category Name" />
            <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
    </div>

    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>
</x-form.form>

