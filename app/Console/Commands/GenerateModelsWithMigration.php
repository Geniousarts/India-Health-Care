<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class GenerateModelsWithMigration extends Command
{
    protected $signature = 'app:gen {--force} {--dry-run} {--with-api}';

    protected $description = 'Generate models, controllers, migrations, views, datatables, and components.';

    protected string $stubDir          = 'resources/views/templates/stubs';
    protected string $crudTemplateDir  = 'resources/views/templates/crud';
    protected string $backendViewDir   = 'resources/views/backend';
    protected string $componentViewDir = 'resources/views/components/backend/backend_component';
    protected string $controllerDir    = 'app/Http/Controllers/Backend';
    protected string $dataTableDir     = 'app/DataTables';
    protected string $apiControllerDir = 'app/Http/Controllers/Api';
    protected string $webRoutesPath    = 'routes/admin.php';
    protected string $apiRoutesPath    = 'routes/api.php';

    protected function configuration(): array
    {
        return [
             'facilities' => [
                'id'          => ['type' => 'id', 'options' => []],
                'name'        => ['type' => 'string', 'options' => ['length' => 255]],
                'description' => ['type' => 'text', 'options' => ['nullable' => true]],
                'icon'        => ['type' => 'string', 'options' => ['nullable' => true, 'length' => 255]],
                'status'      => ['type' => 'boolean', 'options' => ['default' => 1]],
                'created_at'  => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
                'updated_at'  => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
            ],
        ];
    }

    public function handle(): int
    {
        if ($this->option('dry-run')) {
            $this->warn('DRY RUN mode — no files will be written.');
        }

        foreach ($this->configuration() as $modelName => $fields) {
            $meta = $this->buildMeta($modelName);

            $this->info("\nProcessing: {$meta['studly']}");

            if (!$this->option('dry-run')) {
                $this->call('make:model', ['name' => $meta['studly']]);
            }

            $this->generateController($meta);
            $this->generateBladeFiles($meta);
            $this->generateComponent($meta, $fields);
            $this->appendRoutes($meta, withApi: $this->option('with-api'));
            $this->generateMigration($meta, $fields);
            $this->generateDataTable($meta, $fields);
            $this->createPermissions($meta['lower']);

            if ($this->option('with-api')) {
                $this->generateApiController($meta);
            }

            $this->info("Completed: {$meta['studly']}");
        }

        return self::SUCCESS;
    }

    protected function buildMeta(string $modelName): array
    {
        return [
            'studly'         => Str::studly(Str::singular($modelName)),
            'lower'          => Str::lower(Str::singular($modelName)),
            'singular_snake' => Str::snake(Str::singular($modelName)),
            'plural_snake'   => Str::snake(Str::plural($modelName)),
            'route_resource' => Str::snake(Str::plural($modelName)),
        ];
    }

    protected function generateBladeFiles(array $meta): void
    {
        $targetDir      = base_path("{$this->backendViewDir}/{$meta['lower']}");
        $templateSource = base_path($this->crudTemplateDir);

        if (!File::isDirectory($templateSource)) {
            $this->error("Blade template directory not found: {$templateSource}");
            return;
        }

        $this->ensureDirectoryExists($targetDir);

        foreach (File::glob("{$templateSource}/*.blade.php") as $file) {
            $templateName = Str::before(basename($file), '.blade.php');
            $destPath     = "{$targetDir}/{$templateName}_{$meta['lower']}.blade.php";

            if (File::exists($destPath) && !$this->option('force')) {
                $this->warn("Blade exists: {$templateName}, skipping");
                continue;
            }

            $content = str_replace(
                ['{{ModelStudly}}', '{{ModelLower}}', '{{RouteResource}}'],
                [$meta['studly'], $meta['lower'], $meta['route_resource']],
                File::get($file)
            );

            $this->writeFile($destPath, $content);
            $this->info("View created: {$templateName}_{$meta['lower']}");
        }
    }

    protected function generateController(array $meta): void
    {
        $path = base_path("{$this->controllerDir}/{$meta['studly']}Controller.php");
        $stub = base_path("{$this->stubDir}/custom-controller.stub");

        if (File::exists($path) && !$this->option('force')) {
            $this->warn('Controller exists, skipping');
            return;
        }

        if (!File::exists($stub)) {
            $this->error("Controller stub missing: {$stub}");
            return;
        }

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}'],
            [$meta['studly'], $meta['lower']],
            File::get($stub)
        );

        $this->ensureDirectoryExists(dirname($path));
        $this->writeFile($path, $content);
        $this->info('Controller created');
    }

    protected function generateDataTable(array $meta, array $fields): void
    {
        $path = base_path("{$this->dataTableDir}/{$meta['studly']}DataTable.php");
        $stub = base_path("{$this->stubDir}/datatable.stub");

        if ((File::exists($path) && !$this->option('force')) || !File::exists($stub)) {
            return;
        }

        $columns = [];
        foreach ($fields as $name => $field) {
            if (in_array($name, ['id', 'status', 'action'], true)) {
                continue;
            }
            $columns[] = "            Column::make('{$name}')->title('" . Str::headline($name) . "'),";
        }
        $columns[] = "            Column::computed('status'),";
        $columns[] = "            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),";

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}', '{{Columns}}'],
            [$meta['studly'], $meta['lower'], implode("\n", $columns)],
            File::get($stub)
        );

        $this->ensureDirectoryExists(dirname($path));
        $this->writeFile($path, $content);
        $this->info('DataTable created');
    }

    protected function generateMigration(array $meta, array $fields): void
    {
        $table = $meta['plural_snake'];

        if (!$this->option('dry-run')) {
            $this->callSilent('make:migration', [
                'name'     => "create_{$table}_table",
                '--create' => $table,
            ]);
        }

        $file = $this->getLastMigrationFile();
        if (!$file || !File::exists($file)) {
            $this->warn('Migration file not found after generation.');
            return;
        }

        $schema  = $this->buildMigrationFields($fields);
        $content = File::get($file);

        $updated = preg_replace(
            '/Schema::create\([^,]+,\s*function\s*\(Blueprint \$table\)\s*\{[\s\S]*?\}\s*\);/',
            "Schema::create('{$table}', function (Blueprint \$table) {\n{$schema}        });",
            $content
        );

        if ($updated === null || $updated === $content) {
            $this->warn('Migration pattern replacement failed — check stub format.');
            return;
        }

        $this->writeFile($file, $updated);
        $this->info('Migration updated');
    }

    protected function buildMigrationFields(array $fields): string
    {
        $lines = ['            $table->id();'];

        foreach ($fields as $name => $field) {
            if ($name === 'id') {
                continue;
            }

            $type      = $field['type'];
            $maxLength = $field['maxLength'] ?? null;
            $nullable  = $field['nullable']  ?? false;
            $unique    = $field['unique']    ?? false;
            $useCurrent= $field['useCurrent']?? false;

            $col = "\$table->{$type}('{$name}'" . ($maxLength ? ", {$maxLength}" : '') . ')';

            if ($nullable)    $col .= '->nullable()';
            if ($unique)      $col .= '->unique()';
            if ($useCurrent)  $col .= '->useCurrent()';

            if (array_key_exists('default', $field)) {
                $val  = is_numeric($field['default']) ? $field['default'] : "'{$field['default']}'";
                $col .= "->default({$val})";
            }

            $lines[] = "            {$col};";
        }

        $lines[] = '            $table->timestamps();';

        return implode("\n", $lines) . "\n";
    }

    protected function generateComponent(array $meta, array $fields): void
    {
        $path     = base_path("{$this->componentViewDir}/{$meta['singular_snake']}-form.blade.php");
        $stubFile = base_path("{$this->stubDir}/component-form.stub");

        if (File::exists($path) && !$this->option('force')) {
            $this->warn('Component exists, skipping');
            return;
        }

        if (!File::exists($stubFile)) {
            $this->error("Stub missing: {$stubFile}");
            return;
        }

        $generatedFieldsHtml = $this->buildFormFields($fields, $meta);

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}', '{{route_name}}', '{!! $generatedFields !!}', '{{generatedFields}}'],
            [$meta['studly'], $meta['lower'], $meta['route_resource'], $generatedFieldsHtml, $generatedFieldsHtml],
            File::get($stubFile)
        );

        $this->ensureDirectoryExists(dirname($path));
        $this->writeFile($path, $content);
        $this->info("Component created: {$meta['singular_snake']}-form");
    }

    protected function buildFormFields(array $fields, array $meta): string
    {
        $stubPath = base_path("{$this->stubDir}/form-input.stub");
        if (!File::exists($stubPath)) {
            return '<!-- form-input.stub missing -->';
        }

        $fieldStub  = File::get($stubPath);
        $outputHtml = '';

        foreach ($fields as $name => $props) {
            if (in_array($name, ['id', 'created_at', 'updated_at'], true)) {
                continue;
            }

            $label      = Str::title(str_replace('_', ' ', $name));
            $type       = $props['type'] ?? 'string';
            // ✅ Fixed: read directly from field, not from options sub-key
            $isNullable = (bool) ($props['nullable'] ?? false);
            $required   = $isNullable ? '' : ' required';
            $valueExpr  = "old('{$name}', \${$meta['lower']}?->{$name})";

            // ✅ Fixed: include mediumText/longText as textarea types
            if (in_array($type, ['text', 'textarea', 'mediumText', 'longText'], true)) {
                $input = "<x-form.textarea name=\"{$name}\" rows=\"3\" placeholder=\"{$label}\" :value=\"{$valueExpr}\"{$required} />";
            } elseif ($type === 'boolean') {
                $input = "<x-form.checkbox name=\"{$name}\" label=\"{$label}\" :checked=\"old('{$name}', \${$meta['lower']}?->{$name} ?? 0) == 1\" />";
            } else {
                $input = "<x-form.text-input name=\"{$name}\" :value=\"{$valueExpr}\"{$required} placeholder=\"{$label}\" />";
            }

            $outputHtml .= str_replace(
                ['{{field}}', '{{label}}', '{{input}}'],
                [$name, $label, $input],
                $fieldStub
            ) . "\n";
        }

        return $outputHtml;
    }

    protected function generateApiController(array $meta): void
    {
        $path = base_path("{$this->apiControllerDir}/{$meta['studly']}ApiController.php");
        $stub = base_path("{$this->stubDir}/api-controller.stub");

        if (File::exists($path) && !$this->option('force')) {
            $this->warn('API Controller exists, skipping');
            return;
        }

        if (!File::exists($stub)) {
            $this->error("API Controller stub missing: {$stub}");
            return;
        }

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}', '{{ModelPlural}}'],
            [$meta['studly'], $meta['lower'], $meta['plural_snake']],
            File::get($stub)
        );

        $this->ensureDirectoryExists(dirname($path));
        $this->writeFile($path, $content);
        $this->info('API Controller created');
    }

    protected function appendRoutes(array $meta, bool $withApi = false): void
    {
        $routesChanged  = false;
        $webPath        = base_path($this->webRoutesPath);
        $webController  = "\\App\\Http\\Controllers\\Backend\\{$meta['studly']}Controller::class";
        $webRouteString = "Route::resource('{$meta['route_resource']}', {$webController});";

        if (File::exists($webPath) && !str_contains(File::get($webPath), "{$meta['studly']}Controller")) {
            if (!$this->option('dry-run')) {
                File::append($webPath, "\n" . $webRouteString);
            }
            $this->info('Web route added.');
            $routesChanged = true;
        }

        // ✅ Only add API route if --with-api flag is passed
        if ($withApi) {
            $apiPath        = base_path($this->apiRoutesPath);
            $apiController  = "\\App\\Http\\Controllers\\Api\\{$meta['studly']}ApiController::class";
            $apiRouteString = "Route::apiResource('{$meta['route_resource']}', {$apiController});";

            if (File::exists($apiPath) && !str_contains(File::get($apiPath), "{$meta['studly']}ApiController")) {
                if (!$this->option('dry-run')) {
                    File::append($apiPath, "\n" . $apiRouteString);
                }
                $this->info('API route added.');
                $routesChanged = true;
            }
        }

        if ($routesChanged && !$this->option('dry-run')) {
            $this->callSilent('route:clear');
            $this->info('Route cache cleared.');
        }
    }

    protected function getLastMigrationFile(): ?string
    {
        $files = glob(database_path('migrations/*.php')) ?: [];
        if (empty($files)) {
            return null;
        }
        // ✅ Sort by filename (timestamps embedded) — more reliable than filemtime
        natsort($files);
        return end($files) ?: null;
    }

    protected function ensureDirectoryExists(string $path): void
    {
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }
    }

    /**
     * Central write method — respects --dry-run flag.
     */
    protected function writeFile(string $path, string $content): void
    {
        if (!$this->option('dry-run')) {
            File::put($path, $content);
        }
    }

    protected function createPermissions(string $model): void
    {
        $actions     = ['menu', 'create', 'index', 'edit', 'status', 'delete'];
        $permissions = [];

        foreach ($actions as $action) {
            $permissions[] = Permission::firstOrCreate([
                'name'       => "{$model}.{$action}",
                'group_name' => $model,
            ]);
        }

        // ✅ Configurable super admin ID instead of hardcoded 1
        $superAdminId = config('auth.super_admin_id', 1);
        $user         = User::find($superAdminId);

        if ($user?->roles->isNotEmpty()) {
            foreach ($user->roles as $role) {
                $role->givePermissionTo($permissions);
                $this->info("Permissions assigned to role: {$role->name}");
            }
        } else {
            $this->warn("No user or roles found for super_admin_id: {$superAdminId}");
        }

        $this->info("Permissions created for: {$model}");
    }
}
