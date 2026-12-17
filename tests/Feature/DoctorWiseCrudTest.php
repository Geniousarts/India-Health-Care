<?php

use App\Http\Middleware\RedirectIfAuthenticated;
use App\Models\Doctor;
use App\Models\Education;
use App\Models\Hospital;
use App\Models\Service;
use App\Models\Specialty;
use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->withoutMiddleware(RedirectIfAuthenticated::class);

    Gate::before(fn ($user) => $user->hasRole('admin') ? true : null);

    $admin = User::factory()->create(['role' => 'admin']);
    $role = Role::create(['name' => 'admin']);
    $admin->assignRole($role);

    $this->actingAs($admin);

    $this->hospital = Hospital::factory()->create();
});

it('can store an education record for a specific doctor', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);

    $this->post(route('doctors.educations.store', $doctor), [
        'degree' => 'MD Cardiology',
        'institution' => 'All India Institute of Medical Sciences',
        'field_of_study' => 'Cardiology',
        'year_completed' => 2015,
        'status' => 1,
    ])->assertRedirect(route('doctors.educations.index', $doctor));

    $this->assertDatabaseHas('educations', [
        'doctor_id' => $doctor->id,
        'degree' => 'MD Cardiology',
        'institution' => 'All India Institute of Medical Sciences',
        'year_completed' => 2015,
    ]);
});

it('can update an education record scoped to its doctor', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $education = Education::factory()->create(['doctor_id' => $doctor->id]);

    $this->put(route('doctors.educations.update', [$doctor, $education]), [
        'degree' => 'MS Surgery',
        'institution' => 'Seth GS Medical College',
        'year_completed' => 2012,
    ])->assertRedirect(route('doctors.educations.index', $doctor));

    expect($education->fresh()->degree)->toBe('MS Surgery');
});

it('can delete an education record', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $education = Education::factory()->create(['doctor_id' => $doctor->id]);

    $this->delete(route('doctors.educations.destroy', [$doctor, $education]))
        ->assertRedirect(route('doctors.educations.index', $doctor));

    expect(Education::find($education->id))->toBeNull();
});

it('forbids managing an education record under a different doctor', function () {
    $doctorA = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $doctorB = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $education = Education::factory()->create(['doctor_id' => $doctorA->id]);

    $this->get(route('doctors.educations.edit', [$doctorB, $education]))->assertNotFound();
    $this->put(route('doctors.educations.update', [$doctorB, $education]), [
        'degree' => 'Hacked Degree',
    ])->assertNotFound();
    $this->delete(route('doctors.educations.destroy', [$doctorB, $education]))->assertNotFound();
});

it('can store a video for a specific doctor', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);

    $this->post(route('doctors.videos.store', $doctor), [
        'title' => 'Ask the Doctor - Cardiology',
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'status' => 1,
    ])->assertRedirect(route('doctors.videos.index', $doctor));

    $this->assertDatabaseHas('videos', [
        'title' => 'Ask the Doctor - Cardiology',
        'type' => 'doctor',
        'type_id' => $doctor->id,
    ]);
});

it('can update and delete a video scoped to its doctor', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $video = Video::factory()->create(['type' => 'doctor', 'type_id' => $doctor->id]);

    $this->put(route('doctors.videos.update', [$doctor, $video]), [
        'title' => 'Updated Title',
        'url' => 'https://youtu.be/abc123',
    ])->assertRedirect(route('doctors.videos.index', $doctor));

    expect($video->fresh()->title)->toBe('Updated Title');

    $this->delete(route('doctors.videos.destroy', [$doctor, $video]))
        ->assertRedirect(route('doctors.videos.index', $doctor));

    expect(Video::find($video->id))->toBeNull();
});

it('forbids managing a video under a different doctor', function () {
    $doctorA = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $doctorB = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $video = Video::factory()->create(['type' => 'doctor', 'type_id' => $doctorA->id]);

    $this->get(route('doctors.videos.edit', [$doctorB, $video]))->assertNotFound();
    $this->delete(route('doctors.videos.destroy', [$doctorB, $video]))->assertNotFound();
});

it('synces specialties and services when storing a doctor', function () {
    $specialties = Specialty::factory()->count(2)->create();
    $services = Service::factory()->count(2)->create();

    $this->post(route('doctors.store'), [
        'first_name' => 'Test',
        'last_name' => 'Doctor',
        'hospital_id' => $this->hospital->id,
        'specialty_ids' => $specialties->pluck('id')->all(),
        'service_ids' => $services->pluck('id')->all(),
    ]);

    $doctor = Doctor::where('first_name', 'Test')->latest('id')->first();

    expect($doctor->specialties->pluck('id')->all())->toEqual($specialties->pluck('id')->all())
        ->and($doctor->services->pluck('id')->all())->toEqual($services->pluck('id')->all());
});

it('syncs specialties and services when updating a doctor', function () {
    $doctor = Doctor::factory()->create(['hospital_id' => $this->hospital->id]);
    $specialty = Specialty::factory()->create();
    $service = Service::factory()->create();

    $this->put(route('doctors.update', $doctor), [
        'first_name' => 'Updated',
        'last_name' => 'Doctor',
        'hospital_id' => $this->hospital->id,
        'specialty_ids' => [$specialty->id],
        'service_ids' => [$service->id],
    ]);

    expect($doctor->fresh()->specialties->pluck('id'))->toContain($specialty->id)
        ->and($doctor->fresh()->services->pluck('id'))->toContain($service->id);
});

it('filters doctors by specialty on the frontend', function () {
    $specialty = Specialty::factory()->create(['status' => 0]);

    $matching = Doctor::factory()->create(['hospital_id' => $this->hospital->id, 'status' => 0]);
    $matching->specialties()->attach($specialty);

    $other = Doctor::factory()->create(['hospital_id' => $this->hospital->id, 'status' => 0]);

    $this->get(route('front.doctors.index', ['specialty' => $specialty->id]))
        ->assertOk()
        ->assertSee($matching->full_name)
        ->assertDontSee($other->full_name);
});
