@props(['isEdit' => false, 'video' => null, 'hospitals' => null, 'doctors' => null])

@php
    $selectedType = $video->type ?? old('type', 'hospital');
    $selectedId = $video->type_id ?? old('type_id', '');
@endphp

<x-form.form :route="$isEdit ? route('videos.update', $video) : route('videos.store')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit">
    <div class="row">
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="title" value="Title" required/>
            <x-form.text-input name="title" :value="old('title', $video?->title)" required placeholder="Title" />
            <x-form.input-error :messages="$errors->get('title')" class="pt-3" />
        </div>

        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="url" value="Url" required/>
            <x-form.text-input name="url" :value="old('url', $video?->url)" required placeholder="Url" />
            <x-form.input-error :messages="$errors->get('url')" class="pt-3" />
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="type" value="Type" required />
            <select name="type" id="video-type" required class="form-select mb-3">
                <option value="hospital" @selected($selectedType === 'hospital')>Hospital</option>
                <option value="doctor" @selected($selectedType === 'doctor')>Doctor</option>
            </select>
            <x-form.input-error :messages="$errors->get('type')" class="mt-2" />
        </div>

        <div class="col-12 col-lg-6 mb-3">
            <div id="video-owner-hospital-wrap" @if ($selectedType !== 'hospital') style="display: none" @endif>
                <x-form.input-label for="type_id" value="Hospital" />
                <x-form.select name="type_id" id="video-owner-hospital" :options="$hospitals" :selected="$selectedId" :disabled="$selectedType !== 'hospital'" />
            </div>

            <div id="video-owner-doctor-wrap" @if ($selectedType !== 'doctor') style="display: none" @endif>
                <x-form.input-label for="type_id" value="Doctor" />
                <x-form.select name="type_id" id="video-owner-doctor" :options="$doctors" :selected="$selectedId" :disabled="$selectedType !== 'doctor'" />
            </div>

            <x-form.input-error :messages="$errors->get('type_id')" class="mt-2" />
        </div>
    </div>

    <x-form.button type="submit">
        {{ $isEdit ? 'Update Video' : 'Create Video' }}
    </x-form.button>
</x-form.form>

<script>
    (function () {
        var typeSelect = document.getElementById('video-type');

        if (!typeSelect) {
            return;
        }

        function toggleOwner() {
            var isDoctor = typeSelect.value === 'doctor';
            var hospitalWrap = document.getElementById('video-owner-hospital-wrap');
            var doctorWrap = document.getElementById('video-owner-doctor-wrap');
            var hospitalSelect = document.getElementById('video-owner-hospital');
            var doctorSelect = document.getElementById('video-owner-doctor');

            hospitalWrap.style.display = isDoctor ? 'none' : '';
            doctorWrap.style.display = isDoctor ? '' : 'none';
            hospitalSelect.disabled = isDoctor;
            doctorSelect.disabled = !isDoctor;
        }

        typeSelect.addEventListener('change', toggleOwner);
        toggleOwner();
    })();
</script>
