<?php

namespace App\Console\Commands;

use App\Models\User;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class GenerateModelsWithMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:gen';

    protected $description = 'Generate multiple models with resource controller methods and migration';

    public function handle()
    {
        // Define the models and their fields with types and options
        $models = [
            'appointment' => [
                'id' => ['type' => 'id', 'options' => []],
                'doctor_id' => ['type' => 'unsignedBigInteger', 'options' => ['nullable' => false]],
                'patient_id' => ['type' => 'unsignedBigInteger', 'options' => ['nullable' => false]],
                'scheduled_at' => ['type' => 'timestamp', 'options' => ['nullable' => false]],
                'status' => [
                    'type' => 'enum',
                    'options' => ['values' => ['scheduled', 'completed', 'cancelled'], 'default' => "'scheduled'"],
                ],
                'reason' => ['type' => 'text', 'options' => ['nullable' => true]],
                'notes' => ['type' => 'text', 'options' => ['nullable' => true]],
                'created_at' => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
                'updated_at' => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
            ],
        ];

        foreach ($models as $model => $fields) {
            $form_name = $model.'Form';
            try {
                // 1. Artisan commands (model, migration, resource controller)
                $this->call('make:model', [
                    'name' => Str::ucfirst($model),
                    '--migration' => true,
                    '--resource' => true,
                ]);

                // 2. Blade files
                $this->createBladeFiles(strtolower($model));

                // 3. Permissions
                $this->createPermissions($model);

                // 4. Component with dummy data
                $this->createComponentWithDummyData($form_name, strtolower($model));

                // 5. Update migration file with provided schema fields
                $this->addFieldsToMigration($model, $fields);

                $this->info("✔ Model $model, $form_name, and migration created successfully.");
            } catch (Exception $e) {
                $this->error("❌ Error generating code for $model: {$e->getMessage()}");
            }
        }
    }

    protected function addFieldsToMigration($model, $fields)
    {
        // Get latest migration file
        $migrationFile = $this->getLastMigrationFile($model);
        if (! $migrationFile || ! File::exists($migrationFile)) {
            $this->error("❌ Migration file not found for $model.");

            return;
        }

        // Build migration code for the fields
        $fieldLines = '';
        foreach ($fields as $field => $properties) {
            if ($field === 'id' || in_array($field, ['created_at', 'updated_at'])) {
                // Laravel includes these by default
                continue;
            }
            // ENUM fields
            if ($properties['type'] === 'enum') {
                $values = $properties['options']['values'];
                $valuesStr = implode(', ', array_map(function ($v) {
                    return "'$v'";
                }, $values));
                $line = "\$table->enum('$field', [$valuesStr])";
            } else {
                $line = "\$table->{$properties['type']}('$field'";
                if (isset($properties['options']['maxLength'])) {
                    $line .= ", {$properties['options']['maxLength']}";
                }
                $line .= ')';
            }
            // Options (nullable, default, useCurrent, etc.)
            if (! empty($properties['options'])) {
                foreach ($properties['options'] as $option => $value) {
                    if ($option === 'nullable' && $value) {
                        $line .= '->nullable()';
                    }
                    if ($option === 'default') {
                        // Wrap string default in quotes, otherwise use as-is
                        $defaultVal = is_string($value) && $properties['type'] !== 'enum' ? "'$value'" : $value;
                        $line .= "->default($defaultVal)";
                    }
                    if ($option === 'useCurrent' && $value) {
                        $line .= '->useCurrent()';
                    }
                }
            }
            $fieldLines .= "\n            $line;";
        }

        // Now update the migration file
        $migrationContent = file_get_contents($migrationFile);

        // Replace inside Schema::create for this table only
        $tableName = Str::plural($model);

        $pattern = "/(Schema::create\(['\"]{$tableName}['\"],\s*function\s*\(Blueprint\s*\$table\)\s*{)([\s\S]*?)(}\);)/";
        if (! preg_match($pattern, $migrationContent)) {
            $this->error('Could not find Schema::create for '.$tableName.' in migration.');

            return;
        }

        $replacement = "\$1\n$fieldLines\n        \$3";
        $newMigrationContent = preg_replace($pattern, $replacement, $migrationContent);

        if ($newMigrationContent === null) {
            $this->error("Regex error updating migration for $model.");

            return;
        }

        file_put_contents($migrationFile, $newMigrationContent);
        $this->info('Fields added to migration: '.basename($migrationFile));
    }

    protected function getLastMigrationFile()
    {
        $files = glob(database_path('migrations/*.php'));

        return $files ? end($files) : null;
    }

    protected function createBladeFiles($name)
    {
        $bladeDirectory = resource_path("views/backend/{$name}");
        try {
            if (! File::exists($bladeDirectory)) {
                File::makeDirectory($bladeDirectory, 0755, true);
                $this->info("Blade directory created: {$bladeDirectory}");
            }
            $filePaths = [
                'create' => resource_path('views/templates/create.blade.php'),
                'edit' => resource_path('views/templates/edit.blade.php'),
                'show' => resource_path('views/templates/show.blade.php'),
            ];
            foreach ($filePaths as $type => $path) {
                if (File::exists($path)) {
                    $bladeContent = File::get($path);
                    File::put("{$bladeDirectory}/{$type}_{$name}.blade.php", $bladeContent);
                    $this->info("Blade file created: {$bladeDirectory}/{$type}_{$name}.blade.php");
                } else {
                    $this->warn("Template not found: {$path}");
                }
            }
        } catch (Exception $e) {
            $this->error("Unable to create blade files for $name: {$e->getMessage()}");
        }
    }

    protected function createPermissions(string $model)
    {
        try {
            $actions = ['menu', 'create', 'index', 'edit', 'status', 'delete'];
            $permissions = [];

            foreach ($actions as $action) {
                $permissionName = strtolower($model).'.'.$action;
                $permission = Permission::firstOrCreate(['name' => $permissionName, 'group_name' => strtolower($model)]);
                $permissions[] = $permission;
            }

            $user = User::find(1); // It may be better to use Auth::user() if running as logged user
            if ($user && $user->roles) {
                foreach ($user->roles as $role) {
                    $role->givePermissionTo($permissions);
                    $this->info('Permissions assigned to role: '.$role->name);
                }
            } else {
                $this->warn('No authenticated user or user role found.');
            }

            $this->info("Permissions created for model: $model");
        } catch (Exception $e) {
            $this->error("Failed creating permissions for $model: {$e->getMessage()}");
        }
    }

    protected function createComponentWithDummyData($form_name, $model)
    {
        try {
            $this->call('make:component', ['name' => "backend/backend_component/{$form_name}"]);
            $slug = $model.'-form';
            $componentPath = resource_path("views/components/backend/backend_component/{$slug}.blade.php");
            $dummyTemplatePath = resource_path('views/templates/component-form.blade.php'); // Adjust path if needed

            if (File::exists($componentPath)) {
                if (File::exists($dummyTemplatePath)) {
                    $bladeContent = File::get($dummyTemplatePath);
                    File::put($componentPath, $bladeContent);
                    $this->info("Component created with dummy data: {$componentPath}");
                } else {
                    $this->warn("Dummy template file not found: {$dummyTemplatePath}");
                }
            } else {
                $this->error("Failed to create component view: {$componentPath}");
            }
        } catch (Exception $e) {
            $this->error("Failed to create component/dummy for $form_name: ".$e->getMessage());
        }
    }
}
