<?php

use App\Http\Middleware\RedirectIfAuthenticated;
use App\Models\Branch;
use App\Models\Hospital;
use App\Models\User;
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

it('creates branches submitted without an id', function () {
    $this->put(route('hospitals.update', $this->hospital), [
        'name' => 'Updated Hospital',
        'branches' => [
            ['name' => 'Downtown Branch', 'address' => '123 Main Street'],
            ['name' => 'Airport Branch', 'address' => '456 Airport Road'],
        ],
    ])->assertRedirect();

    expect($this->hospital->branches()->count())->toBe(2)
        ->and($this->hospital->branches()->first()->name)->toBe('Downtown Branch');
});

it('updates existing branches and keeps the same ids', function () {
    $branch = Branch::create([
        'name' => 'Old Name',
        'address' => 'Old Address',
        'hospital_id' => $this->hospital->id,
    ]);

    $this->put(route('hospitals.update', $this->hospital), [
        'name' => 'Updated Hospital',
        'branches' => [
            ['id' => $branch->id, 'name' => 'New Name', 'address' => 'New Address'],
        ],
    ])->assertRedirect();

    expect(Branch::find($branch->id))->toMatchArray([
        'name' => 'New Name',
        'address' => 'New Address',
        'hospital_id' => $this->hospital->id,
    ]);
});

it('deletes branches that are removed from the form', function () {
    $kept = Branch::create(['name' => 'Kept', 'hospital_id' => $this->hospital->id]);
    $removed = Branch::create(['name' => 'Removed', 'hospital_id' => $this->hospital->id]);

    $this->put(route('hospitals.update', $this->hospital), [
        'name' => 'Updated Hospital',
        'branches' => [
            ['id' => $kept->id, 'name' => 'Kept', 'address' => null],
        ],
    ])->assertRedirect();

    expect(Branch::find($kept->id))->not->toBeNull()
        ->and(Branch::find($removed->id))->toBeNull();
});

it('deletes all branches when every row is removed', function () {
    $branch = Branch::create(['name' => 'Solo', 'hospital_id' => $this->hospital->id]);

    $this->put(route('hospitals.update', $this->hospital), [
        'name' => 'Updated Hospital',
        'branches' => [],
    ])->assertRedirect();

    expect(Branch::find($branch->id))->toBeNull();
});

it('does not touch branches belonging to other hospitals', function () {
    $otherHospital = Hospital::factory()->create();
    $otherBranch = Branch::create(['name' => 'Theirs', 'hospital_id' => $otherHospital->id]);

    $this->put(route('hospitals.update', $this->hospital), [
        'name' => 'Updated Hospital',
        'branches' => [
            ['name' => 'Mine', 'address' => null],
        ],
    ])->assertRedirect();

    expect(Branch::find($otherBranch->id))->not->toBeNull()
        ->and($otherBranch->fresh()->name)->toBe('Theirs');
});
