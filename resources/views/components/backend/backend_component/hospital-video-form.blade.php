@props(['isEdit' => false, 'hospital', 'video' => null])

<x-form.form :route="$isEdit ? route('hospitals.videos.update', [$hospital, $video]) : route('hospitals.videos.store', $hospital)" :isEdit="$isEdit">
    <input type="hidden" name="hospital_id" value="{{ $hospital->id }}">
    <input type="hidden" name="type" value="hospital">

    <div class="row">
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="title" value="Title" required/>
            <x-form.text-input name="title" :value="old('title', $video?->title)" required placeholder="e.g. Hospital Tour - Cardiology Center" />
            <x-form.input-error :messages="$errors->get('title')" class="pt-3" />
        </div>
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="url" value="Video URL" required/>
            <x-form.text-input name="url" :value="old('url', $video?->url)" required placeholder="https://www.youtube.com/watch?v=..." />
            <x-form.input-error :messages="$errors->get('url')" class="pt-3" />
        </div>
    </div>

    <div class="mb-3 form-check">
        <x-form.checkbox name="status" :checked="isset($video) ? (bool) $video->status : false" value="1" />
        <label for="status" class="form-check-label">Active (<strong>Note:</strong> only active videos show on the website)</label>
    </div>

    <x-form.button type="submit">
        {{ $isEdit ? 'Update Video' : 'Create Video' }}
    </x-form.button>
</x-form.form>
