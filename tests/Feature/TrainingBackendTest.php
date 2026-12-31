<?php

use App\Enums\TrainingSection;
use App\Filament\Pages\ManageTrainingPage;
use App\Filament\Resources\Trainings\Pages\CreateTraining;
use App\Filament\Resources\Trainings\Pages\EditTraining;
use App\Filament\Resources\Trainings\Pages\ListTrainings;
use App\Models\Training;
use App\Models\TrainingSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->superAdmin = User::where('email', 'admin@example.com')->firstOrFail();
});

test('super admin can list, create, edit, and delete trainings via filament', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(ListTrainings::class)
        ->assertSuccessful()
        ->assertActionExists('breadcrumb_settings');

    Livewire::test(CreateTraining::class)
        ->fillForm([
            'section' => TrainingSection::RecentMff->value,
            'title' => 'Assistive Technology for Inclusive Classrooms',
            'slug' => 'assistive-technology-for-inclusive-classrooms',
            'facilitator' => 'Ms. Hoor Afzal',
            'audience' => 'Primary & Middle Teachers',
            'period' => 'March 2026',
            'description' => '<p>Hands-on workshop on classroom assistive tools.</p>',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $training = Training::where('slug', 'assistive-technology-for-inclusive-classrooms')->firstOrFail();

    expect($training->title)->toBe('Assistive Technology for Inclusive Classrooms')
        ->and($training->section)->toBe(TrainingSection::RecentMff)
        ->and($training->facilitator)->toBe('Ms. Hoor Afzal')
        ->and($training->is_featured)->toBeTrue();

    Livewire::test(EditTraining::class, ['record' => $training->getRouteKey()])
        ->fillForm([
            'title' => 'Updated Assistive Technology Workshop',
            'is_active' => false,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($training->refresh()->title)->toBe('Updated Assistive Technology Workshop')
        ->and($training->is_active)->toBeFalse();

    Livewire::test(EditTraining::class, ['record' => $training->getRouteKey()])
        ->callAction('delete');

    $this->assertModelMissing($training);
});

test('creating a training validates required fields', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(CreateTraining::class)
        ->fillForm([
            'section' => TrainingSection::LongProgramme->value,
            'title' => '',
            'slug' => '',
            'participant_name' => '',
            'partner_or_institute' => '',
            'period' => '',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'title' => 'required',
            'slug' => 'required',
            'participant_name' => 'required',
            'partner_or_institute' => 'required',
            'period' => 'required',
        ]);

    expect(Training::query()->count())->toBe(0);
});

test('authorized admin can update training page settings', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(ManageTrainingPage::class)
        ->assertSuccessful()
        ->fillForm([
            'hero_title' => 'MFF Staff Trainings & Growth',
            'online_empty_message' => 'New online workshops launching this autumn.',
            'is_active' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $setting = TrainingSetting::current()->refresh();

    expect($setting->hero_title)->toBe('MFF Staff Trainings & Growth')
        ->and($setting->online_empty_message)->toBe('New online workshops launching this autumn.');
});

test('training policy enforces granular role-based permissions', function () {
    $training = Training::factory()->create();

    $limitedRole = Role::create(['name' => 'Training Viewer', 'guard_name' => 'web']);
    $limitedRole->syncPermissions(['access_admin_panel', 'ViewAny:Training', 'View:Training']);

    $viewer = User::factory()->create(['is_active' => true]);
    $viewer->assignRole($limitedRole);

    $editor = User::factory()->create(['is_active' => true]);
    $editor->assignRole('Editor');

    $noTrainingRole = Role::create(['name' => 'Basic Staff', 'guard_name' => 'web']);
    $noTrainingRole->syncPermissions(['access_admin_panel', 'view_records']);

    $basicStaff = User::factory()->create(['is_active' => true]);
    $basicStaff->assignRole($noTrainingRole);

    expect(Gate::forUser($viewer)->allows('viewAny', Training::class))->toBeTrue()
        ->and(Gate::forUser($viewer)->allows('view', $training))->toBeTrue()
        ->and(Gate::forUser($viewer)->allows('create', Training::class))->toBeFalse()
        ->and(Gate::forUser($viewer)->allows('update', $training))->toBeFalse()
        ->and(Gate::forUser($viewer)->allows('delete', $training))->toBeFalse();

    expect(Gate::forUser($editor)->allows('viewAny', Training::class))->toBeTrue()
        ->and(Gate::forUser($editor)->allows('create', Training::class))->toBeTrue()
        ->and(Gate::forUser($editor)->allows('update', $training))->toBeTrue()
        ->and(Gate::forUser($editor)->allows('delete', $training))->toBeFalse();

    expect(Gate::forUser($basicStaff)->allows('viewAny', Training::class))->toBeFalse()
        ->and(Gate::forUser($basicStaff)->allows('create', Training::class))->toBeFalse()
        ->and(Gate::forUser($basicStaff)->allows('update', $training))->toBeFalse()
        ->and(Gate::forUser($basicStaff)->allows('delete', $training))->toBeFalse();
});

test('panel user without training permissions receives 403 on training resource and settings page', function () {
    $restrictedRole = Role::create(['name' => 'Restricted Panel User', 'guard_name' => 'web']);
    $restrictedRole->syncPermissions(['access_admin_panel']);

    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole($restrictedRole);

    $this->actingAs($user)
        ->get('/cms_admin_access/trainings')
        ->assertForbidden();

    $this->actingAs($user)
        ->get('/cms_admin_access/training-page-settings')
        ->assertForbidden();
});

test('panel user with training permissions can access training resource and settings page', function () {
    $trainingAdminRole = Role::create(['name' => 'Training Coordinator', 'guard_name' => 'web']);
    $trainingAdminRole->syncPermissions([
        'access_admin_panel',
        'ViewAny:Training',
        'View:Training',
        'Create:Training',
        'Update:Training',
        'View:ManageTrainingPage',
    ]);

    $coordinator = User::factory()->create(['is_active' => true]);
    $coordinator->assignRole($trainingAdminRole);

    $this->actingAs($coordinator)
        ->get('/cms_admin_access/trainings')
        ->assertOk()
        ->assertSee('Trainings &amp; Sessions', false);

    $this->actingAs($coordinator)
        ->get('/cms_admin_access/training-page-settings')
        ->assertOk()
        ->assertSee('Trainings &amp; Professional Development Settings', false);
});
