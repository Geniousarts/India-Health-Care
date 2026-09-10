{{-- resources/views/components/backend/backend_component/hospital-form.blade.php --}}

<x-form.form :route="$isEdit ? route('hospitals.update', $hospital->id) : route('hospitals.store')" :isEdit="$isEdit" hasFiles>

    {{-- Logo --}}
    @php
        $image = !empty($hospital->image) ? $hospital->image : '/upload/no_image.jpg';
        $small_image = !empty($hospital->small_image) ? $hospital->small_image : '/upload/no_image.jpg';
        $logo_img = !empty($hospital->logo) ? $hospital->logo : '/upload/no_image.jpg';

        $selectedValues = static function ($oldKey, $value) {
            $oldValue = old($oldKey);

            if (is_array($oldValue)) {
                return $oldValue;
            }

            if (blank($value)) {
                return [];
            }

            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }

            return array_filter(array_map('trim', explode(',', $value)));
        };
    @endphp

    <div class="row">
        <div class="col-12 col-md-8 col-lg-10">
            <x-form.input-label for="logo" value="Hospital Logo" />
            <x-form.file-input name="logo" onchange="mainThamUrl(this)" />
            <x-form.input-error :messages="$errors->get('logo')" class="mt-2" />
            <img src="" class="img-thumbnail img-fluid w-10 my-3" id="mainThmb" />
        </div>

        <div class="col-12 col-md-4 col-lg-2 mt-3">
            <img src="{{ asset($logo_img) }}" class="img-thumbnail img-fluid w-10" />
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-8 col-lg-10">
            <x-form.input-label for="small_image" value="Hospital Small Image" />
            <x-form.file-input name="small_image" onchange="mainThamUrl(this)" />
            <x-form.input-error :messages="$errors->get('small_image')" class="mt-2" />
            <img src="" class="img-thumbnail img-fluid w-10 my-3" id="mainThmb" />
        </div>

        <div class="col-12 col-md-4 col-lg-2 mt-3">
            <img src="{{ asset($small_image) }}" class="img-thumbnail img-fluid w-10" />
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-8 col-lg-10">
            <x-form.input-label for="image" value="Hospital Large Image" />
            <x-form.file-input name="image" onchange="mainThamUrl(this)" />
            <x-form.input-error :messages="$errors->get('image')" class="mt-2" />
            <img src="" class="img-thumbnail img-fluid w-10 my-3" id="mainThmb" />
        </div>

        <div class="col-12 col-md-4 col-lg-2 mt-3">
            <img src="{{ asset($image) }}" class="img-thumbnail img-fluid w-10" />
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-6">
            {{-- Name --}}
            <div class="mb-3">
                <x-form.input-label for="name" value="Hospital Name" required/>
                <x-form.text-input name="name" :value="$hospital->name ?? ''" required placeholder="Hospital Name" />
                <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
        </div>

        <div class="col-12 col-md-6">
            {{-- Slug --}}
            <div class="mb-3">
                <x-form.input-label for="slug" value="Slug" />
                <x-form.text-input name="slug" :value="$hospital->slug ?? ''" required placeholder="hospital-name" />
                <x-form.input-error :messages="$errors->get('slug')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-6">
            {{-- Phone --}}
            <div class="mb-3">
                <x-form.input-label for="phone" value="Phone" />
                <x-form.text-input name="phone" :value="$hospital->phone ?? ''" placeholder="Phone" />
                <x-form.input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>

        <div class="col-12 col-md-6">
            {{-- Email --}}
            <div class="mb-3">
                <x-form.input-label for="email" value="Email" />
                <x-form.text-input type="email" name="email" :value="$hospital->email ?? ''" placeholder="Email" />
                <x-form.input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
        </div>
    </div>

    {{-- Address --}}
    <div class="mb-3">
        <x-form.input-label for="address" value="Address" />
        <x-form.textarea name="address" rows="3" placeholder="Address">{!! $hospital->address ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('address')" class="mt-2" />
    </div>

    <div class="row">
        <div class="col-12 col-md-6">
            {{-- Year Established --}}
            <div class="mb-3">
                <x-form.input-label for="year_established" value="Year Established" />
                <x-form.text-input type="number" name="year_established" :value="$hospital->year_established ?? ''" placeholder="YYYY" />
                <x-form.input-error :messages="$errors->get('year_established')" class="mt-2" />
            </div>
        </div>

        <div class="col-12 col-md-6">
            {{-- Number of Beds --}}
            <div class="mb-3">
                <x-form.input-label for="number_of_beds" value="Number of Beds" />
                <x-form.text-input type="number" name="number_of_beds" :value="$hospital->number_of_beds ?? ''" placeholder="Number of Beds" />
                <x-form.input-error :messages="$errors->get('number_of_beds')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-6">
            {{-- Specialties --}}
            <div class="mb-3">
                <x-form.input-label for="specialty_ids" value="Specialties" />
                <x-form.select name="specialty_ids[]" :options="$specialties" :selected="$selectedValues('specialty_ids', $hospital->specialty_ids ?? null)" multiple
                    class="taggings" />
                <x-form.input-error :messages="$errors->get('specialty_ids')" class="mt-2" />
            </div>
        </div>

        <div class="col-12 col-md-6">
            {{-- Facilities --}}
            <div class="mb-3">
                <x-form.input-label for="facilities_ids" value="Facilities" />
                <x-form.select name="facilities_ids[]" :options="$facilities" :selected="$selectedValues('facilities_ids', $hospital->facilities_ids ?? null)" multiple
                    class="taggings" />
                <x-form.input-error :messages="$errors->get('facilities_ids')" class="mt-2" />
            </div>
        </div>
    </div>

    {{-- Short Description --}}
    <div class="mb-3">
        <x-form.input-label for="short_description" value="Short Description" />
        <x-form.textarea name="short_description" rows="2"
            placeholder="Short Description">{!! $hospital->short_description ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('short_description')" class="mt-2" />
    </div>

    {{-- Full Text --}}
    <div class="mb-3">
        <x-form.input-label for="text" value="Description" />
        <x-form.textarea name="text" rows="4" id="editor"
            placeholder="Full Description">{!! $hospital->text ?? '' !!}</x-form.textarea>
        <x-form.input-error :messages="$errors->get('text')" class="mt-2" />
    </div>

    <div class="row">
        <div class="col-12 col-md-4">
            {{-- Rating --}}
            <div class="mb-3">
                <x-form.input-label for="rating" value="Rating" />
                <x-form.text-input type="number" step="0.1" name="rating" :value="$hospital->rating ?? 0" min="0"
                    max="5" placeholder="Rating (0-5)" />
            </div>
        </div>

        <div class="col-12 col-md-4">
            {{-- Location --}}
            <div class="mb-3">
                <x-form.input-label for="location_ids" value="Locations" />
                <x-form.select name="location_ids[]" :options="$locations" :selected="$selectedValues('location_ids', $hospital->location_ids ?? null)" multiple
                    class="taggings" />
            </div>
        </div>

        <div class="col-12 col-md-4">
            {{-- Location --}}
            <div class="mb-3">
                <x-form.input-label for="doctor_ids" value="Doctors" />
                <x-form.select name="doctor_ids[]" :options="$doctors" :selected="$selectedValues('doctor_ids', $hospital->doctor_ids ?? null)" multiple class="taggings" />
            </div>
        </div>

        <div class="col-12 col-md-4">
            {{-- Hospital-wise Management Links --}}
            <div class="mb-3">
                <x-form.input-label for="hospital_manage" value="Hospital Content" />
                @if (isset($hospital) && $hospital->id)
                    <div class="d-grid gap-2">
                        <a href="{{ route('hospitals.videos.index', $hospital) }}" class="btn btn-outline-primary btn-sm btn-block">
                            <i data-feather="video"></i> Manage Videos ({{ $hospital->videos->count() }})
                        </a>
                    </div>
                @else
                    <p class="text-muted small mb-0">Videos can be added after the hospital is created.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <x-form.input-label for="meta_title" value="Meta Title" />
                <x-form.text-input name="meta_title" :value="$hospital->meta->meta_title ?? ''" placeholder="Meta Title" />
                <x-form.input-error :messages="$errors->get('meta_title')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <x-form.input-label for="type" value="Meta Description" />
                <x-form.textarea name="meta_description" :value="$hospital->meta->meta_description ?? ''" class="meta_des" :rows="5"
                    placeholder="Meta Description" />
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="mb-3">
                <x-form.input-label for="meta_keywords" value="Meta Keywords" />
                <x-form.textarea name="meta_keywords" :value="$hospital->meta->meta_keywords ?? ''" class="meta_key" :rows="5"
                    placeholder="Meta Keywords" />
            </div>
        </div>
    </div>

    {{-- Branches --}}
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <x-form.input-label for="branches" value="Branches" />
            @if (isset($hospital) && $hospital->id)
                <button type="button" class="btn btn-sm btn-primary" id="addBranchBtn">
                    <i data-feather="plus"></i> Add Branch
                </button>
            @endif
        </div>

        @if (isset($hospital) && $hospital->id)
            <div id="branchesWrap">
                @foreach ($hospital->branches as $branch)
                    <div class="branch-row border rounded p-3 mb-3">
                        <input type="hidden" name="branches[{{ $loop->index }}][id]" value="{{ $branch->id }}" />

                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted mb-1">Name</label>
                                <x-form.text-input name="branches[{{ $loop->index }}][name]" :value="$branch->name" placeholder="Branch Name" />
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted mb-1">Address</label>
                                <x-form.text-input name="branches[{{ $loop->index }}][address]" :value="$branch->address" placeholder="Branch Address" />
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label small text-muted mb-1">Image</label>
                                <input type="file" name="branches[{{ $loop->index }}][image]" class="form-control" accept="image/*" />
                                <img src="{{ $branch->image ? asset($branch->image) : '' }}"
                                    class="img-thumbnail mt-2 branch-preview-img {{ $branch->image ? '' : 'd-none' }}" width="70" />
                            </div>

                            <div class="col-12 col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-sm btn-danger remove-branch-row">
                                    <i data-feather="trash-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="text-muted small">Remove a row to delete that branch. Leave the image empty to keep the existing one.</p>

            <template id="branch-row-template">
                <div class="branch-row border rounded p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small text-muted mb-1">Name</label>
                            <input type="text" name="branches[__INDEX__][name]" class="form-control" placeholder="Branch Name" />
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small text-muted mb-1">Address</label>
                            <input type="text" name="branches[__INDEX__][address]" class="form-control" placeholder="Branch Address" />
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label small text-muted mb-1">Image</label>
                            <input type="file" name="branches[__INDEX__][image]" class="form-control" accept="image/*" />
                            <img src="" class="img-thumbnail mt-2 branch-preview-img d-none" width="70" />
                        </div>

                        <div class="col-12 col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-sm btn-danger remove-branch-row">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <script>
                (function () {
                    var wrap = document.getElementById('branchesWrap');
                    var template = document.getElementById('branch-row-template');
                    var addBtn = document.getElementById('addBranchBtn');

                    function reindex() {
                        wrap.querySelectorAll('.branch-row').forEach(function (row, i) {
                            row.querySelectorAll('[name^="branches["]').forEach(function (input) {
                                input.name = input.name.replace(/branches\[\d+\]/, 'branches[' + i + ']');
                            });
                        });
                    }

                    if (addBtn) {
                        addBtn.addEventListener('click', function () {
                            var div = document.createElement('div');
                            div.innerHTML = template.innerHTML.replace(/__INDEX__/g, wrap.querySelectorAll('.branch-row').length);
                            wrap.appendChild(div.firstElementChild);

                            if (window.feather) feather.replace();
                        });
                    }

                    wrap.addEventListener('click', function (e) {
                        var removeBtn = e.target.closest('.remove-branch-row');

                        if (removeBtn) {
                            removeBtn.closest('.branch-row').remove();
                            reindex();

                            if (window.feather) feather.replace();
                        }
                    });

                    wrap.addEventListener('change', function (e) {
                        var input = e.target.closest('input[type="file"]');

                        if (!input || !input.files || !input.files[0]) {
                            return;
                        }

                        var preview = input.closest('.branch-row').querySelector('.branch-preview-img');

                        if (preview) {
                            preview.src = URL.createObjectURL(input.files[0]);
                            preview.classList.remove('d-none');
                        }
                    });
                })();
            </script>
        @else
            <p class="text-muted small mb-0">Branches can be added after the hospital is created.</p>
        @endif
    </div>

    {{-- Featured --}}
    <div class="mb-3 form-check">
        <x-form.checkbox name="featured" :checked="isset($hospital) ? (bool) $hospital->featured : false" value="1" />
        <label for="featured" class="form-check-label">Featured</label>
    </div>

    {{-- Status --}}
    <div class="mb-3 form-check">
        <x-form.checkbox name="status" :checked="isset($hospital) ? (bool) $hospital->status : false" value="1" />
        <label for="status" class="form-check-label">Active</label>
    </div>

    {{-- Submit --}}
    <x-form.button type="submit">
        {{ $isEdit ? 'Update Hospital' : 'Create Hospital' }}
    </x-form.button>

</x-form.form>
