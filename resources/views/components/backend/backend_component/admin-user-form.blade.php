<x-form.form :route="$isEdit ? route('update.admin', $user->id) : route('store.admin')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit" enctype="multipart/form-data">

    {{-- Image Upload --}}
    <div class="row mb-4">
        <div class="col-12 col-md-8 col-lg-10">
            <x-form.input-label for="image" value="Image" />

            <x-form.file-input name="image" onchange="mainThamUrl(this)" />

            <x-form.input-error :messages="$errors->get('image')" />

            <img src="" id="mainThmb" class="img-thumbnail img-fluid my-3" style="max-width: 150px;">
        </div>

        @if (!empty($user->photo))
            <div class="col-12 col-md-4 col-lg-2 mt-3 mt-md-0">
                <x-form.input-label value="Current Image" />

                <div>
                    <img src="{{ asset(preg_replace('/\.(?=[^.]*$)/', '_thumb.', $user->photo)) }}"
                        class="img-thumbnail img-fluid" style="max-width: 150px;">
                </div>
            </div>
        @endif
    </div>


    {{-- User Info --}}
    <div class="row mb-3">

        <div class="col-12 col-md-6 mb-3 mb-md-0">
            <x-form.input-label for="username" value="User Name" required/>

            <x-form.text-input name="username" :value="old('username', $user->username ?? '')" required placeholder="User Name" />

            <x-form.input-error :messages="$errors->get('username')" />
        </div>

        <div class="col-12 col-md-6">
            <x-form.input-label for="name" value="Full Name" required/>

            <x-form.text-input name="name" :value="old('name', $user->name ?? '')" required placeholder="Full Name" />

            <x-form.input-error :messages="$errors->get('name')" />
        </div>

    </div>


    {{-- Contact Info --}}
    <div class="row mb-3">

        <div class="col-12 col-md-6 mb-3 mb-md-0">
            <x-form.input-label for="email" value="Email" required/>

            <x-form.text-input type="email" name="email" :value="old('email', $user->email ?? '')" required placeholder="Email" />

            <x-form.input-error :messages="$errors->get('email')" />
        </div>

        <div class="col-12 col-md-6">
            <x-form.input-label for="phone" value="Phone" />

            <x-form.text-input name="phone" :value="old('phone', $user->phone ?? '')" placeholder="Phone" />

            <x-form.input-error :messages="$errors->get('phone')" />
        </div>

    </div>


    {{-- Address & Password --}}
    <div class="row mb-3">

        <div class="col-12 col-md-6 mb-3 mb-md-0">
            <x-form.input-label for="address" value="Address" />

            <x-form.text-input name="address" :value="old('address', $user->address ?? '')" placeholder="Address" />

            <x-form.input-error :messages="$errors->get('address')" />
        </div>

        <div class="col-12 col-md-6">
            <x-form.input-label for="password" value="Password" />

            <x-form.text-input type="password" name="password"
                placeholder="{{ $isEdit ? 'Leave blank to keep current password' : 'Password' }}" />

            <x-form.input-error :messages="$errors->get('password')" />
        </div>

    </div>


    {{-- Roles --}}
    <div class="row mb-3">

        <div class="col-12 col-md-6">
            <x-form.input-label for="roles" value="Role Name" />

            <x-form.select name="roles" :options="$roles" :selected="old('roles', isset($user) ? $user->roles->first()?->id : null)" placeholder="Select Role" />

            <x-form.input-error :messages="$errors->get('roles')" />
        </div>

    </div>


    {{-- Toggle Top --}}
    @if (isset($user) && $user->role == 'user')
        <div class="row mb-3">

            <div class="col-12">
                <div class="form-switch-custom switch-inline">
                    <x-form.text-input name="top" :checked="$user->top != 0" id="form-custom-switch-inner-text"
                        label="Top" />
                </div>
            </div>

        </div>
    @endif


    {{-- Submit Button --}}
    <div class="mt-4">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update' : 'Submit' }}
        </x-form.button>
    </div>
    ```blade
    <x-form.form :route="$isEdit ? route('update.admin', $user->id) : route('store.admin')" :method="$isEdit ? 'PUT' : 'POST'" :isEdit="$isEdit" enctype="multipart/form-data">

        {{-- Image Upload --}}
        <div class="row mb-4">
            <div class="col-12 col-md-8 col-lg-10">
                <x-form.input-label for="image" value="Image" />

                <x-form.file-input name="image" onchange="mainThamUrl(this)" />

                <x-form.input-error :messages="$errors->get('image')" />

                <img src="" id="mainThmb" class="img-thumbnail img-fluid my-3" style="max-width: 150px;">
            </div>

            @if (!empty($user->photo))
                <div class="col-12 col-md-4 col-lg-2 mt-3 mt-md-0">
                    <x-form.input-label value="Current Image" />

                    <div>
                        <img src="{{ asset(preg_replace('/\.(?=[^.]*$)/', '_thumb.', $user->photo)) }}"
                            class="img-thumbnail img-fluid" style="max-width: 150px;">
                    </div>
                </div>
            @endif
        </div>


        {{-- User Info --}}
        <div class="row mb-3">

            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <x-form.input-label for="username" value="User Name" required/>

                <x-form.text-input name="username" :value="old('username', $user->username ?? '')" required placeholder="User Name" />

                <x-form.input-error :messages="$errors->get('username')" />
            </div>

            <div class="col-12 col-md-6">
                <x-form.input-label for="name" value="Full Name" required/>

                <x-form.text-input name="name" :value="old('name', $user->name ?? '')" required placeholder="Full Name" />

                <x-form.input-error :messages="$errors->get('name')" />
            </div>

        </div>


        {{-- Contact Info --}}
        <div class="row mb-3">

            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <x-form.input-label for="email" value="Email" required/>

                <x-form.text-input type="email" name="email" :value="old('email', $user->email ?? '')" required placeholder="Email" />

                <x-form.input-error :messages="$errors->get('email')" />
            </div>

            <div class="col-12 col-md-6">
                <x-form.input-label for="phone" value="Phone" />

                <x-form.text-input name="phone" :value="old('phone', $user->phone ?? '')" placeholder="Phone" />

                <x-form.input-error :messages="$errors->get('phone')" />
            </div>

        </div>


        {{-- Address & Password --}}
        <div class="row mb-3">

            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <x-form.input-label for="address" value="Address" />

                <x-form.text-input name="address" :value="old('address', $user->address ?? '')" placeholder="Address" />

                <x-form.input-error :messages="$errors->get('address')" />
            </div>

            <div class="col-12 col-md-6">
                <x-form.input-label for="password" value="Password" />

                <x-form.text-input type="password" name="password"
                    placeholder="{{ $isEdit ? 'Leave blank to keep current password' : 'Password' }}" />

                <x-form.input-error :messages="$errors->get('password')" />
            </div>

        </div>


        {{-- Roles --}}
        <div class="row mb-3">

            <div class="col-12 col-md-6">
                <x-form.input-label for="roles" value="Role Name" />

                <x-form.select name="roles" :options="$roles" :selected="old('roles', isset($user) ? $user->roles->first()?->id : null)" placeholder="Select Role" />

                <x-form.input-error :messages="$errors->get('roles')" />
            </div>

        </div>


        {{-- Toggle Top --}}
        @if (isset($user) && $user->role == 'user')
            <div class="row mb-3">

                <div class="col-12">
                    <div class="form-switch-custom switch-inline">
                        <x-form.text-input name="top" :checked="$user->top != 0" id="form-custom-switch-inner-text"
                            label="Top" />
                    </div>
                </div>

            </div>
        @endif


        {{-- Submit Button --}}
        <div class="mt-4">
            <x-form.button type="submit">
                {{ $isEdit ? 'Update' : 'Submit' }}
            </x-form.button>
        </div>

    </x-form.form>

    ```
