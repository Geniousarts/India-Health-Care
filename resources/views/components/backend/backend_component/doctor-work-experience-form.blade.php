@props(['isEdit' => false, 'doctor', 'workExperience' => null])

<x-form.form :route="$isEdit ? route('doctors.work-experiences.update', [$doctor, $workExperience]) : route('doctors.work-experiences.store', $doctor)" :isEdit="$isEdit">
    <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

    <div class="row">
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="title" value="Job Title" required/>
            <x-form.text-input name="title" :value="old('title', $workExperience?->title)" required placeholder="e.g. Senior Consultant" />
            <x-form.input-error :messages="$errors->get('title')" class="pt-3" />
        </div>
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="organization" value="Organization" />
            <x-form.text-input name="organization" :value="old('organization', $workExperience?->organization)" placeholder="Hospital / Clinic / Company" />
            <x-form.input-error :messages="$errors->get('organization')" class="pt-3" />
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="start_year" value="Start Year" />
            <x-form.text-input name="start_year" type="number" min="1950" max="{{ date('Y') + 5 }}" :value="old('start_year', $workExperience?->start_year)" placeholder="e.g. 2005" />
            <x-form.input-error :messages="$errors->get('start_year')" class="pt-3" />
        </div>
        <div class="col-12 col-lg-6 mb-3">
            <x-form.input-label for="end_year" value="End Year" />
            <x-form.text-input name="end_year" type="number" min="1950" max="{{ date('Y') + 5 }}" :value="old('end_year', $workExperience?->end_year)" placeholder="e.g. 2015 (leave empty for present)" />
            <x-form.input-error :messages="$errors->get('end_year')" class="pt-3" />
        </div>
    </div>

    <div class="col-12 mb-3">
        <x-form.input-label for="description" value="Description" />
        <x-form.textarea name="description" rows="3" placeholder="Responsibilities, achievements, key contributions">{!! $workExperience?->description ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('description')" class="pt-3" />
    </div>

    <div class="mb-3 form-check">
        <x-form.checkbox name="status" :checked="isset($workExperience) ? (bool) $workExperience->status : false" value="1" />
        <label for="status" class="form-check-label">Active (<strong>Note:</strong> only active records show on the website)</label>
    </div>

    <x-form.button type="submit">
        {{ $isEdit ? 'Update Work Experience' : 'Create Work Experience' }}
    </x-form.button>
</x-form.form>
