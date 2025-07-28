<?php

namespace App\Console\Commands;

use App\Models\User;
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

    //protected $hidden = true; //Hide your custom command
    public function handle()
    {

        // Define the models and their fields with types and options
        $models = [

            'appointment' => [
                'id' => ['type' => 'id', 'options' => []],

                'doctor_id' => ['type' => 'unsignedBigInteger', 'options' => ['nullable' => false]],
                'patient_id' => ['type' => 'unsignedBigInteger', 'options' => ['nullable' => false]],
                'scheduled_at' => ['type' => 'timestamp', 'options' => ['nullable' => false]],
                'status' => ['type' => 'enum', 'options' => ['values' => ['scheduled', 'completed', 'cancelled'], 'default' => 'scheduled']],
                'reason' => ['type' => 'text', 'options' => ['nullable' => true]],
                'notes' => ['type' => 'text', 'options' => ['nullable' => true]],

                'created_at' => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
                'updated_at' => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
            ],

        ];


        // Loop through the models and create each one with migration and resource methods
        foreach ($models as $model => $fields) {
            $form_name = $model . "Form";
            // Create the model with migration and resource options
            $this->call('make:model', [
                'name' => Str::ucfirst($model),
                '--migration' => true,
                '--resource' => true,
            ]);
            // Create Export Table
            // $this->call('make:export', [
            //     'name' => Str::ucfirst($model)."Export",
            //     '--model' => Str::ucfirst($model)
            // ]);

            // Create Import Table
            // $this->call('make:import', [
            //     'name' => Str::ucfirst($model)."Import",
            //     '--model' => Str::ucfirst($model)
            // ]);

            // Create custom Blade files
            $this->createBladeFiles(strtolower($model));
            $this->createPermissions($model);
            $this->createComponentWithDummyData($form_name, strtolower($model));

            // Update the migration file with the specified fields
            $this->addFieldsToMigration($model, $fields);
            $this->info("Model $model , $form_name, Migartion created successfully with migration and resource controller methods.");
        }
    }

    protected function addFieldsToMigration($model, $fields)
    {
        // Get the last migration file created
        $migrationFile = $this->getLastMigrationFile();

        // Prepare the fields to be added to the migration
        $fieldLines = '';
        foreach ($fields as $field => $properties) {
            $line = "\$table->{$properties['type']}('{$field}'"; // Start line

            // Add maxLength if it exists
            if (isset($properties['options']['maxLength'])) {
                $maxLength = $properties['options']['maxLength'];
                $line .= ", {$maxLength}"; // Append maxLength
            }
            // Add options
            if (isset($properties['options'])) {
                foreach ($properties['options'] as $option => $value) {
                    if ($option === 'default') {
                        $line .= ")->default({$value}"; // Default value
                    } elseif ($option === 'nullable' && $value) {
                        $line .= ")->nullable("; // Nullable
                    } elseif ($option === 'useCurrent' && $value) {
                        $line .= ")->useCurrent("; // Use current timestamp
                    }
                }
            }

            $line .= ");"; // Close the line with a semicolon
            $fieldLines .= "\n" . $line; // Append to field lines
        }


        // Read the migration file content
        $migrationContent = file_get_contents($migrationFile);
        $model = Str::plural($model);
        // Prepare the new content with fields, excluding the default id and timestamps
        $newMigrationContent = preg_replace(
            '/Schema::create\(\s*\'(.*?)\'\s*,\s*function\s*\(Blueprint\s*\$table\)\s*{[^}]*?}/',
            "Schema::create('$model', function (Blueprint \$table) {\n$fieldLines\n}",
            $migrationContent
        );

        // Write the updated content back to the migration file
        file_put_contents($migrationFile, $newMigrationContent);
    }




    protected function getLastMigrationFile()
    {
        $files = glob(database_path('migrations/*.php'));
        return end($files);
    }

    protected function createBladeFiles($name)
    {
        $bladeDirectory = resource_path("views/backend/{$name}");

        if (!File::exists($bladeDirectory)) {
            File::makeDirectory($bladeDirectory, 0755, true);
            $this->info("Blade directory created: {$bladeDirectory}");
        }

        // Define paths for the template files
        $filePaths = [
            'create' => resource_path("views/templates/create.blade.php"),
            'edit' => resource_path("views/templates/edit.blade.php"),
            'show' => resource_path("views/templates/show.blade.php"),
        ];

        // Loop through the array to create each Blade file
        foreach ($filePaths as $type => $path) {
            if (File::exists($path)) {
                $bladeContent = File::get($path);
                File::put("{$bladeDirectory}/{$type}_{$name}.blade.php", $bladeContent);
                $this->info("Blade file created: {$bladeDirectory}/{$type}_{$name}.blade.php");
            } else {
                $this->error("Template file not found: {$path}");
            }
        }
    }
    protected function createPermissions(string $model)
    {
        $actions = ['menu', 'create', 'index', 'edit', 'status', 'delete'];
        $permissions = [];

        foreach ($actions as $action) {
            $permissionName = strtolower($model) . '.' . $action;

            // Create permission if it doesn't exist
            $permission = Permission::firstOrCreate(['name' => $permissionName, 'group_name' => strtolower($model)]);

            $permissions[] = $permission;
        }

        // Assign permissions to the current user's role
        $user = User::find(1);

        if ($user && $user->roles) {
            foreach ($user->roles as $role) {
                $role->givePermissionTo($permissions);
                $this->info('Permissions assigned to role: ' . $role->name);
            }
        } else {
            $this->warn('No authenticated user or user role found.');
        }

        $this->info("Permissions created for model: $model");
    }
    protected function createComponentWithDummyData($form_name, $model)
    {
        // Call the make:component command to create the component
        $this->call('make:component', ['name' => "backend/backend_component/{$form_name}"]);

        $slug = $model . "-form";
        // Define the path to the newly created component view
        $componentPath = resource_path("views/components/backend/backend_component/{$slug}.blade.php");

        $dummyTemplatePath = resource_path("views/templates/component-form.blade.php"); // Adjust the path as necessary

        // Check if the component view exists
        if (File::exists($componentPath)) {
            // Check if the dummy template exists
            if (File::exists($dummyTemplatePath)) {
                // Read the content from the dummy template
                $bladeContent = File::get($dummyTemplatePath);

                // Write the dummy content to the component view
                File::put($componentPath, $bladeContent);
                $this->info("Component created with dummy data: {$componentPath}");
            } else {
                $this->error("Dummy template file not found: {$dummyTemplatePath}");
            }
        } else {
            $this->error("Failed to create component view: {$componentPath}");
        }
    }
}
