{{-- resources/views/components/backend/backend_component/doctor-form.blade.php --}}

<x-form.form :route="$isEdit ? route('doctors.update', $doctor->id) : route('doctors.store')" :isEdit="$isEdit" hasFiles>

    {{-- Profile Image --}}
    @php
    $profileImage = is_array($doctor->profile_image ?? null)
        ? ($doctor->profile_image[0] ?? '')
        : ($doctor->profile_image ?? '');

    if (!empty($profileImage)) {
        $pathInfo = pathinfo($profileImage);

        $thumbImage = $pathInfo['dirname'] . '/' .
                      $pathInfo['filename'] . '_thumb.' .
                      $pathInfo['extension'];

        // Check if thumb file exists
        if (file_exists(public_path($thumbImage))) {
            $small_img = $thumbImage;
        } else {
            $small_img = $profileImage;
        }
    } else {
        $small_img = '/upload/no_image.jpg';
    }
@endphp
    <div class="row">
        <div class="col-12 col-md-8 col-lg-10">
            <x-form.input-label for="profile_image" value="Image" />
            <x-form.file-input name="profile_image" onchange="mainThamUrl(this)" />
            <x-form.input-error :messages="$errors->get('profile_image')" class="mt-2" />
            <img src="" class="img-thumbnail img-fluid w-10 my-3" id="mainThmb" />
        </div>
        <div class="col-12 col-md-4 col-lg-2 mt-3">
            <img src="{{ asset($small_img) }}" class="img-thumbnail img-fluid w-10" />
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-4">
            {{-- First Name --}}
            <div class="mb-3">
                <x-form.input-label for="first_name" value="First Name" required />
                <x-form.text-input name="first_name" :value="$doctor->first_name ?? ''" required placeholder="First Name" />
                <x-form.input-error :messages="$errors->get('first_name')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-4">
            {{-- Middle Name --}}
            <div class="mb-3">
                <x-form.input-label for="middle_name" value="Middle Name" />
                <x-form.text-input name="middle_name" :value="$doctor->middle_name ?? ''" placeholder="Middle Name" />
                <x-form.input-error :messages="$errors->get('middle_name')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-4">
            {{-- Last Name --}}
            <div class="mb-3">
                <x-form.input-label for="last_name" value="Last Name" required/>
                <x-form.text-input name="last_name" :value="$doctor->last_name ?? ''" required  placeholder="Last Name" />
                <x-form.input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>
        </div>
    </div>




    <div class="row">
        <div class="col-12 col-md-4">
            {{-- Email --}}
            <div class="mb-3">
                <x-form.input-label for="email" value="Email" />
                <x-form.text-input name="email" type="email" :value="$doctor->email ?? ''"  placeholder="Email" />
                <x-form.input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-4">
             {{-- Phone --}}
            <div class="mb-3">
                <x-form.input-label for="phone" value="Phone" />
                <x-form.text-input name="phone" :value="$doctor->phone ?? ''" placeholder="Phone" />
                <x-form.input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-4">
            {{-- Gender --}}
            <div class="mb-3">
                <x-form.input-label for="gender" value="Gender" />
                <x-form.select name="gender" :options="['male' => 'Male', 'female' => 'Female', 'other' => 'Other']" :selected="$doctor->gender ?? ''" placeholder="Select Gender" />
                <x-form.input-error :messages="$errors->get('gender')" class="mt-2" />
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12 col-md-4">
            {{-- Specialties --}}
            <div class="mb-3">
                <x-form.input-label for="specialty_ids" value="Specialties" />
                <x-form.select name="specialty_ids[]" :options="$specialties" :selected="isset($doctor) ? $doctor->specialties->pluck('id')->all() : []" multiple
                    class="taggings" /><x-form.input-error :messages="$errors->get('specialty_ids')" class="mt-2" />
                <x-form.input-error :messages="$errors->get('specialty_ids')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-4">
            {{-- Services --}}
            <div class="mb-3">
                <x-form.input-label for="service_ids" value="Services" />
                <x-form.select name="service_ids[]" :options="$services" :selected="isset($doctor) ? $doctor->services->pluck('id')->all() : []" multiple
                    class="taggings" /><x-form.input-error :messages="$errors->get('service_ids')" class="mt-2" />
                <x-form.input-error :messages="$errors->get('service_ids')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-4">
            {{-- Doctor-wise Management Links --}}
            <div class="mb-3">
                <x-form.input-label for="doctor_manage" value="Doctor Content" />
                @if (isset($doctor))
                    <div class="d-grid gap-2">
                        <a href="{{ route('doctors.educations.index', $doctor) }}" class="btn btn-outline-primary btn-sm btn-block">
                            <i data-feather="book"></i> Manage Education ({{ $doctor->educations->count() }})
                        </a>
                        <a href="{{ route('doctors.work-experiences.index', $doctor) }}" class="btn btn-outline-primary btn-sm btn-block">
                            <i data-feather="briefcase"></i> Manage Work Experience ({{ $doctor->workExperiences->count() }})
                        </a>
                        <a href="{{ route('doctors.videos.index', $doctor) }}" class="btn btn-outline-primary btn-sm btn-block">
                            <i data-feather="video"></i> Manage Videos ({{ $doctor->videos->count() }})
                        </a>
                    </div>
                @else
                    <p class="text-muted small mb-0">Education, work experience and videos can be added after the doctor is created.</p>
                @endif
            </div>
        </div>
    </div>


    <div class="row">
         <div class="col-12 col-md-4">
            {{-- Hospital --}}
            <div class="mb-3">
                <x-form.input-label for="hospital_id" value="Hospital" required/>
                <x-form.select name="hospital_id" :options="$hospitals" required :selected="$doctor->hospital_id ?? ''"
                    placeholder="Select Hospital" />
                <x-form.input-error :messages="$errors->get('hospital_id')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-4">
            {{-- Consultation Price --}}
            <div class="mb-3">
                <x-form.input-label for="consultation_price" value="Consultation Price" />
                <x-form.text-input name="consultation_price" type="number" step="0.01" :value="$doctor->consultation_price ?? ''"
                    placeholder="Consultation Fee" />
                <x-form.input-error :messages="$errors->get('consultation_price')" class="mt-2" />
            </div>

        </div>
        <div class="col-12 col-md-4">
            {{-- Rating --}}
            <div class="mb-3">
                <x-form.input-label for="rating" value="Rating" />
                <x-form.text-input name="rating" type="number" step="0.01" :value="$doctor->rating ?? 0"
                    placeholder="Rating (0-5)" min="0" max="5" />
                <x-form.input-error :messages="$errors->get('rating')" class="mt-2" />
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12 col-md-6">
            {{-- Address --}}
            <div class="mb-3">
                <x-form.input-label for="address" value="Address" />
                <x-form.textarea name="address" rows="3"
                    placeholder="Address">{!! $doctor->address ?? '' !!}</x-form.textarea>
                <x-form.input-error :messages="$errors->get('address')" class="mt-2" />
            </div>
        </div>
        <div class="col-12 col-md-6">
            {{-- Bio --}}
            <div class="mb-3">
                <x-form.input-label for="bio" value="Bio" />
                <x-form.textarea name="bio" rows="3"
                    placeholder="Doctor Bio">{!! $doctor->bio ?? '' !!}</x-form.textarea>
                <x-form.input-error :messages="$errors->get('bio')" class="mt-2" />
            </div>
        </div>
    </div>

    {{-- Text --}}
    <div class="mb-3">
        <x-form.input-label for="text" value="Text" />
        <x-form.textarea name="text" rows="3" id="editor"
            placeholder="Additional Info">{!! $doctor->text ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('text')" class="mt-2" />
    </div>

    {{-- Short Description --}}
    <div class="mb-3">
        <x-form.input-label for="short_description" value="Short Description" />
        <x-form.textarea name="short_description" rows="3"
            placeholder="Short Description">{!! $doctor->short_description ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('short_description')" class="mt-2" />
    </div>
    {{-- Featured --}}
    <div class="mb-3 form-check">
        <x-form.checkbox name="featured" :checked="isset($doctor) ? (bool) $doctor->featured : false" value="1" />
        <label for="featured" class="form-check-label">Featured</label>
        <x-form.input-error :messages="$errors->get('featured')" class="mt-2" />
    </div>
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <x-form.input-label for="meta_title" value="Meta Title" />
                <x-form.text-input name="meta_title" :value="$doctor->meta->meta_title ?? ''" placeholder="Meta Title" />
                <x-form.input-error :messages="$errors->get('meta_title')" class="mt-2" />
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-3">
                <x-form.input-label for="type" value="Meta Description" />
                <x-form.textarea name="meta_description" :value="$doctor->meta->meta_description ?? ''" class="meta_des" :rows="5"
                    placeholder="Meta Description" />

            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-3">
                <x-form.input-label for="meta_keywords" value="Meta Keywords" />
                <x-form.textarea name="meta_keywords" :value="$doctor->meta->meta_keywords ?? ''" class="meta_key" :rows="5"
                    placeholder="Meta Keywords" />
            </div>
        </div>
    </div>
    {{-- Submit Button --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Doctor' : 'Create Doctor' }}
    </x-form.button>

</x-form.form>
