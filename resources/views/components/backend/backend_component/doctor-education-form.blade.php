@props(['isEdit' => false, 'doctor', 'education' => null])

<x-form.form :route="$isEdit ? route('doctors.educations.update', [$doctor, $education]) : route('doctors.educations.store', $doctor)" :isEdit="$isEdit">
    <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

    <div class="row">
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="degree" value="Degree" />
            <x-form.text-input name="degree" :value="old('degree', $education?->degree)" placeholder="e.g. MBBS, MD" />
            <x-form.input-error :messages="$errors->get('degree')" class="pt-3" />
        </div>
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="institution" value="Institution" />
            <x-form.text-input name="institution" :value="old('institution', $education?->institution)" placeholder="University / College" />
            <x-form.input-error :messages="$errors->get('institution')" class="pt-3" />
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="field_of_study" value="Field of Study" />
            <x-form.text-input name="field_of_study" :value="old('field_of_study', $education?->field_of_study)" placeholder="e.g. Cardiology" />
            <x-form.input-error :messages="$errors->get('field_of_study')" class="pt-3" />
        </div>
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="year_completed" value="Year Completed" />
            <x-form.text-input name="year_completed" type="number" min="1900" max="{{ date('Y') + 5 }}" :value="old('year_completed', $education?->year_completed)" placeholder="e.g. 2015" />
            <x-form.input-error :messages="$errors->get('year_completed')" class="pt-3" />
        </div>
    </div>

    <div class="col-lg-12 mb-3">
        <x-form.input-label for="text" value="Description" />
        <x-form.textarea name="text" rows="3" placeholder="Additional details about this qualification">{!! $education?->text ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('text')" class="pt-3" />
    </div>

    <div class="mb-3 form-check">
        <x-form.checkbox name="status" :checked="isset($education) ? (bool) $education->status : false" value="1" />
        <label for="status" class="form-check-label">Active (<strong>Note:</strong> only active records show on the website)</label>
    </div>

    <x-form.button type="submit">
        {{ $isEdit ? 'Update Education' : 'Create Education' }}
    </x-form.button>
</x-form.form>