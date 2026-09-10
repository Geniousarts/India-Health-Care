@props(['isEdit' => false, 'doctor', 'video' => null])

<x-form.form :route="$isEdit ? route('doctors.videos.update', [$doctor, $video]) : route('doctors.videos.store', $doctor)" :isEdit="$isEdit">
    <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
    <input type="hidden" name="type" value="doctor">

    <div class="row">
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="title" value="Title" required/>
            <x-form.text-input name="title" :value="old('title', $video?->title)" required placeholder="e.g. Ask the Doctor - Heart Health" />
            <x-form.input-error :messages="$errors->get('title')" class="pt-3" />
        </div>
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="url" value="Video URL" required />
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
