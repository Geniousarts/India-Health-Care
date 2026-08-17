<?php

use App\Http\Middleware\RedirectIfAuthenticated;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\WorkExperience;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->withoutMiddleware(RedirectIfAuthenticated::class);

    Gate::before(fn ($user) => $user->hasRole('admin') ? true : null);

    SiteSetting::create(['id' => 1, 'site_title' => 'Test Portal']);

    $admin = User::factory()->create(['role' => 'admin']);
    $role = Role::create(['name' => 'admin']);
    $admin->assignRole($role);

    $this->actingAs($admin);

    $this->hospital = Hospital::factory()->create();
});

it('can store a work experience record for a specific doctor', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);

    $this->post(route('doctors.work-experiences.store', $doctor), [
        'title' => 'Senior Consultant',
        'organization' => 'Apollo Hospitals',
        'start_year' => 2008,
        'end_year' => 2018,
        'status' => 1,
    ])->assertRedirect(route('doctors.work-experiences.index', $doctor));

    $this->assertDatabaseHas('work_experiences', [
        'doctor_id' => $doctor->id,
        'title' => 'Senior Consultant',
        'organization' => 'Apollo Hospitals',
        'start_year' => 2008,
        'end_year' => 2018,
    ]);
});

it('can update a work experience record scoped to its doctor', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $experience = WorkExperience::factory()->create(['doctor_id' => $doctor->id]);

    $this->put(route('doctors.work-experiences.update', [$doctor, $experience]), [
        'title' => 'Head of Department',
        'organization' => 'Fortis Hospital',
        'start_year' => 2010,
        'end_year' => null,
    ])->assertRedirect(route('doctors.work-experiences.index', $doctor));

    expect($experience->fresh())->toMatchArray([
        'title' => 'Head of Department',
        'organization' => 'Fortis Hospital',
        'start_year' => 2010,
        'end_year' => null,
    ]);
});

it('can delete a work experience record', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $experience = WorkExperience::factory()->create(['doctor_id' => $doctor->id]);

    $this->delete(route('doctors.work-experiences.destroy', [$doctor, $experience]))
        ->assertRedirect(route('doctors.work-experiences.index', $doctor));

    expect(WorkExperience::find($experience->id))->toBeNull();
});

it('forbids managing a work experience record under a different doctor', function () {
    $doctorA = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $doctorB = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $experience = WorkExperience::factory()->create(['doctor_id' => $doctorA->id]);

    $this->get(route('doctors.work-experiences.edit', [$doctorB, $experience]))->assertNotFound();
    $this->put(route('doctors.work-experiences.update', [$doctorB, $experience]), [
        'title' => 'Hacked Title',
    ])->assertNotFound();
    $this->delete(route('doctors.work-experiences.destroy', [$doctorB, $experience]))->assertNotFound();
});

it('requires a title when storing a work experience record', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);

    $this->post(route('doctors.work-experiences.store', $doctor), [
        'organization' => 'Apollo Hospitals',
    ])->assertSessionHasErrors('title');

    expect($doctor->workExperiences()->count())->toBe(0);
});

it('shows active work experience on the frontend doctor page', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id, 'status' => 0]);
    WorkExperience::factory()->create([
        'doctor_id' => $doctor->id,
        'title' => 'Chief Consultant',
        'status' => 0,
    ]);

    $this->get(route('front.doctors.show', $doctor->slug))
        ->assertOk()
        ->assertSee('Chief Consultant')
        ->assertSee('Work experience');
});
