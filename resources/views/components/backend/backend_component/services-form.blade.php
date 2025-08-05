{{-- resources/views/components/backend/backend_component/blog-form.blade.php --}}

<x-form.form :route="$isEdit ? route('blog.update', $blog->id) : route('blog.store')" :isEdit="$isEdit" hasFiles>

    {{-- Blog Category --}}
    <div class="mb-3">
        <x-form.input-label for="blogcat_id" value="Blog Category" />
        <x-form.select name="blogcat_id" :options="$blogCategories" :selected="$blog->blogcat_id ?? null" placeholder="Select Blog Category" />
        <x-form.input-error :messages="$errors->get('blogcat_id')" class="mt-2" />
    </div>


    {{-- Post Title --}}
    <div class="mb-3">
        <x-form.input-label for="post_title" value="Post Title" />
        <x-form.text-input name="post_title" :value="$blog->post_title ?? ''" required placeholder="Post Title" />
        <x-form.input-error :messages="$errors->get('post_title')" class="mt-2" />
    </div>



    {{-- Submit --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update' : 'Submit' }}
    </x-form.button>

</x-form.form>
