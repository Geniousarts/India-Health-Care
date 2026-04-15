<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class GenerateModelsWithMigration extends Command
{
    protected $signature = 'app:gen
        {preset=default : Preset name}
        {--only= : Comma-separated tables}
        {--dry-run : Preview only}
        {--force : Overwrite generated files}';

    protected $description = 'Generate CRUD scaffolding, migrations, services, repositories, requests, resources, DataTables, imports, exports, and routes.';

    protected string $stubDir = 'resources/views/templates/stubs';

    protected string $crudTemplateDir = 'resources/views/templates/crud';

    protected string $backendViewDir = 'resources/views/backend';

    protected string $componentViewDir = 'resources/views/components/backend/backend_component';

    protected string $controllerDir = 'app/Http/Controllers/Backend';

    protected string $apiControllerDir = 'app/Http/Controllers/Api';

    protected string $backendRequestDir = 'app/Http/Requests/Backend';

    protected string $apiRequestDir = 'app/Http/Requests/Api';

    protected string $resourceDir = 'app/Http/Resources';

    protected string $repositoryDir = 'app/Repositories';

    protected string $serviceDir = 'app/Services';

    protected string $dataTableDir = 'app/DataTables';

    protected string $importDir = 'app/Imports';

    protected string $exportDir = 'app/Exports';

    protected string $webRoutesPath = 'routes/admin.php';

    protected string $apiRoutesPath = 'routes/api.php';

    protected bool $routesChanged = false;

    public function handle(): int
    {
        $preset = Str::lower((string) $this->argument('preset'));
        $modules = $this->filterModules($this->configuration($preset));

        if ($modules === []) {
            $this->error('No matching preset or modules found.');

            return self::FAILURE;
        }

        if ($this->option('dry-run')) {
            $this->table(
                ['Table', 'Model', 'Features'],
                collect($modules)->map(fn (array $module, string $table): array => [
                    $table,
                    $module['model'],
                    collect(['datatable', 'import', 'export'])->filter(fn (string $feature): bool => (bool) ($module[$feature] ?? false))->implode(', '),
                ])->values()->all()
            );

            return self::SUCCESS;
        }

        foreach ($modules as $table => $module) {
            $meta = $this->buildMeta($table, $module);

            $this->generateModel($meta, $module);
            $this->generateRepository($meta);
            $this->generateService($meta);
            $this->generateRequests($meta, $module);
            $this->generateResource($meta, $module);
            $this->generateController($meta, $module);
            $this->generateApiController($meta);
            $this->generateBladeFiles($meta);
            $this->generateComponent($meta, $module['fields']);
            $this->generateMigration($meta, $module);

            if (($module['datatable'] ?? false) === true) {
                $this->generateDataTable($meta, $module);
            }

            if (($module['import'] ?? false) === true) {
                $this->generateImport($meta, $module);
            }

            if (($module['export'] ?? false) === true) {
                $this->generateExport($meta, $module);
            }

            $this->createPermissions($module['permissions'] ?? ['menu', 'index', 'create', 'edit', 'delete'], $meta['permission']);
            $this->appendRoutes($meta);
        }

        if ($this->routesChanged) {
            $this->callSilent('route:clear');
        }

        return self::SUCCESS;
    }

    protected function configuration(string $preset): array
    {
        return match ($preset) {
            'default' => [
                'site_settings' => $this->module('SiteSetting', [
                    'logo' => ['type' => 'string', 'nullable' => true],
                    'favicon' => ['type' => 'string', 'nullable' => true],
                    'site_title' => ['type' => 'string', 'rules' => ['required', 'string', 'max:100']],
                    'app_name' => ['type' => 'string', 'nullable' => true],
                    'phone' => ['type' => 'string', 'nullable' => true],
                    'email' => ['type' => 'string', 'nullable' => true, 'rules' => ['nullable', 'email', 'max:100']],
                ], [], ['datatable' => true]),
            ],
            'crm' => $this->crmConfiguration(),
            default => [],
        };
    }

    protected function crmConfiguration(): array
    {
        return [
            'lead_sources' => $this->module('LeadSource', [
                'name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150'], 'unique' => true],
                'slug' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150'], 'unique' => true],
                'is_active' => ['type' => 'boolean', 'default' => 1],
            ], ['is_active' => 'boolean']),
            'lead_statuses' => $this->module('LeadStatus', [
                'name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150'], 'unique' => true],
                'slug' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150'], 'unique' => true],
                'sort_order' => ['type' => 'unsignedTinyInteger', 'default' => 0],
                'is_final' => ['type' => 'boolean', 'default' => 0],
            ], ['is_final' => 'boolean']),
            'companies' => $this->module('Company', [
                'name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']],
                'email' => ['type' => 'string', 'nullable' => true, 'rules' => ['nullable', 'email', 'max:255']],
                'phone' => ['type' => 'string', 'nullable' => true],
                'website' => ['type' => 'string', 'nullable' => true],
                'industry' => ['type' => 'string', 'nullable' => true],
                'logo' => ['type' => 'string', 'nullable' => true],
                'address' => ['type' => 'text', 'nullable' => true],
            ], [], ['datatable' => true, 'export' => true]),
            'contacts' => $this->module('Contact', [
                'company_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'companies'],
                'lead_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'leads'],
                'owner_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'],
                'name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']],
                'email' => ['type' => 'string', 'nullable' => true, 'rules' => ['nullable', 'email', 'max:255']],
                'phone' => ['type' => 'string', 'nullable' => true],
                'position' => ['type' => 'string', 'nullable' => true],
                'avatar' => ['type' => 'string', 'nullable' => true],
            ], [], ['datatable' => true, 'export' => true], ['use App\Models\Company;', 'use App\Models\Lead;', 'use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function company(): BelongsTo\n    {\n        return \$this->belongsTo(Company::class, 'company_id');\n    }",
                "    public function lead(): BelongsTo\n    {\n        return \$this->belongsTo(Lead::class, 'lead_id');\n    }",
                "    public function owner(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'owner_id');\n    }",
            ], [['index', ['company_id', 'owner_id', 'created_at']]]),
            'leads' => $this->module('Lead', [
                'assigned_to' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'],
                'source_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'lead_sources'],
                'status_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'lead_statuses'],
                'company_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'companies'],
                'name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']],
                'email' => ['type' => 'string', 'nullable' => true, 'rules' => ['nullable', 'email', 'max:255'], 'unique' => true],
                'phone' => ['type' => 'string', 'nullable' => true, 'unique' => true],
                'company' => ['type' => 'string', 'nullable' => true],
                'source' => ['type' => 'string', 'nullable' => true],
                'status' => ['type' => 'string', 'nullable' => true],
                'value' => ['type' => 'decimal', 'default' => 0],
                'converted_at' => ['type' => 'timestamp', 'nullable' => true],
                'lost_reason' => ['type' => 'text', 'nullable' => true],
            ], ['value' => 'decimal:2', 'converted_at' => 'datetime'], ['datatable' => true, 'import' => true, 'export' => true, 'permissions' => ['menu', 'index', 'create', 'edit', 'delete', 'import', 'export']], ['use App\Models\Company;', 'use App\Models\LeadSource;', 'use App\Models\LeadStatus;', 'use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function assignedTo(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'assigned_to');\n    }",
                "    public function leadSource(): BelongsTo\n    {\n        return \$this->belongsTo(LeadSource::class, 'source_id');\n    }",
                "    public function leadStatus(): BelongsTo\n    {\n        return \$this->belongsTo(LeadStatus::class, 'status_id');\n    }",
                "    public function companyProfile(): BelongsTo\n    {\n        return \$this->belongsTo(Company::class, 'company_id');\n    }",
            ], [['index', ['email', 'phone']], ['index', ['status_id', 'assigned_to', 'created_at']]]),
            'deal_stages' => $this->module('DealStage', [
                'name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150'], 'unique' => true],
                'slug' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150'], 'unique' => true],
                'probability' => ['type' => 'unsignedTinyInteger', 'default' => 0],
                'is_closed' => ['type' => 'boolean', 'default' => 0],
            ], ['is_closed' => 'boolean']),
            'deals' => $this->module('Deal', [
                'lead_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'leads'],
                'contact_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'contacts'],
                'company_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'companies'],
                'stage_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'deal_stages'],
                'assigned_to' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'],
                'title' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']],
                'value' => ['type' => 'decimal', 'default' => 0],
                'probability' => ['type' => 'unsignedTinyInteger', 'default' => 0],
                'expected_close_date' => ['type' => 'date', 'nullable' => true],
                'description' => ['type' => 'text', 'nullable' => true],
            ], ['value' => 'decimal:2', 'expected_close_date' => 'date'], ['datatable' => true, 'export' => true], ['use App\Models\Company;', 'use App\Models\Contact;', 'use App\Models\DealStage;', 'use App\Models\Lead;', 'use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function lead(): BelongsTo\n    {\n        return \$this->belongsTo(Lead::class, 'lead_id');\n    }",
                "    public function contact(): BelongsTo\n    {\n        return \$this->belongsTo(Contact::class, 'contact_id');\n    }",
                "    public function company(): BelongsTo\n    {\n        return \$this->belongsTo(Company::class, 'company_id');\n    }",
                "    public function stage(): BelongsTo\n    {\n        return \$this->belongsTo(DealStage::class, 'stage_id');\n    }",
                "    public function assignedTo(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'assigned_to');\n    }",
            ], [['index', ['stage_id', 'assigned_to', 'value']]]),
            'tasks' => $this->module('Task', [
                'user_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'],
                'title' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']],
                'description' => ['type' => 'text', 'nullable' => true],
                'priority' => ['type' => 'string', 'default' => 'medium'],
                'status' => ['type' => 'string', 'default' => 'pending'],
                'due_date' => ['type' => 'date', 'nullable' => true],
                'completed_at' => ['type' => 'timestamp', 'nullable' => true],
            ], ['due_date' => 'date', 'completed_at' => 'datetime'], ['datatable' => true], ['use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function user(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'user_id');\n    }",
            ], [['index', ['user_id', 'status', 'due_date']]]),
            'notes' => $this->module('Note', ['user_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'], 'content' => ['type' => 'longText', 'rules' => ['required', 'string']]], [], [], ['use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function user(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'user_id');\n    }",
            ]),
            'activities' => $this->module('Activity', ['causer_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'], 'description' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']]], [], [], ['use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function causer(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'causer_id');\n    }",
            ]),
            'attachments' => $this->module('Attachment', ['user_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'], 'disk' => ['type' => 'string', 'default' => 'public'], 'path' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']], 'original_name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:255']], 'mime_type' => ['type' => 'string', 'nullable' => true], 'size' => ['type' => 'unsignedBigInteger', 'default' => 0]], [], [], ['use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function user(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'user_id');\n    }",
            ]),
            'communication_logs' => $this->module('CommunicationLog', ['user_id' => ['type' => 'foreignId', 'nullable' => true, 'constrained' => 'users'], 'type' => ['type' => 'string', 'rules' => ['required', 'string', 'max:50']], 'subject' => ['type' => 'string', 'nullable' => true], 'body' => ['type' => 'longText', 'nullable' => true], 'logged_at' => ['type' => 'timestamp', 'nullable' => true]], ['logged_at' => 'datetime'], [], ['use App\Models\User;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function user(): BelongsTo\n    {\n        return \$this->belongsTo(User::class, 'user_id');\n    }",
            ]),
            'custom_fields' => $this->module('CustomField', ['entity_type' => ['type' => 'string', 'rules' => ['required', 'string', 'max:100']], 'name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150']], 'slug' => ['type' => 'string', 'rules' => ['required', 'string', 'max:150'], 'unique' => true], 'field_type' => ['type' => 'string', 'rules' => ['required', 'string', 'max:50']]]),
            'custom_field_values' => $this->module('CustomFieldValue', ['custom_field_id' => ['type' => 'foreignId', 'constrained' => 'custom_fields'], 'value' => ['type' => 'longText', 'nullable' => true]], [], [], ['use App\Models\CustomField;', 'use Illuminate\Database\Eloquent\Relations\BelongsTo;'], [
                "    public function customField(): BelongsTo\n    {\n        return \$this->belongsTo(CustomField::class, 'custom_field_id');\n    }",
            ]),
            'tags' => $this->module('Tag', ['name' => ['type' => 'string', 'rules' => ['required', 'string', 'max:120'], 'unique' => true], 'slug' => ['type' => 'string', 'rules' => ['required', 'string', 'max:120'], 'unique' => true], 'color' => ['type' => 'string', 'nullable' => true]]),
        ];
    }

    protected function module(string $model, array $fields, array $casts = [], array $extra = [], array $uses = [], array $relations = [], array $indexes = []): array
    {
        return array_merge([
            'model' => $model,
            'fields' => ['id' => ['type' => 'id'], ...$fields],
            'casts' => $casts,
            'uses' => $uses,
            'relations' => $relations,
            'indexes' => $indexes,
            'datatable' => false,
            'import' => false,
            'export' => false,
        ], $extra);
    }

    protected function filterModules(array $configuration): array
    {
        $only = collect(explode(',', (string) $this->option('only')))
            ->map(fn (string $value): string => Str::snake(trim($value)))
            ->filter()
            ->all();

        if ($only === []) {
            return $configuration;
        }

        return array_filter($configuration, fn (mixed $module, string $table): bool => in_array(Str::snake($table), $only, true), ARRAY_FILTER_USE_BOTH);
    }

    protected function buildMeta(string $table, array $module): array
    {
        return [
            'table' => $table,
            'studly' => $module['model'],
            'lower' => Str::lower($module['model']),
            'singular_snake' => Str::snake(Str::singular($module['model'])),
            'plural_snake' => Str::snake(Str::pluralStudly($module['model'])),
            'route' => $table,
            'permission' => Str::snake(Str::singular($table)),
        ];
    }

    protected function generateModel(array $meta, array $module): void
    {
        $path = base_path("app/Models/{$meta['studly']}.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $fillable = collect(array_keys($module['fields']))
            ->reject(fn (string $field): bool => $field === 'id')
            ->map(fn (string $field): string => "        '{$field}',")
            ->implode("\n");

        $casts = collect($module['casts'])
            ->map(fn (string $cast, string $field): string => "            '{$field}' => '{$cast}',")
            ->implode("\n");

        $uses = collect(['use Illuminate\Database\Eloquent\Factories\HasFactory;', 'use Illuminate\Database\Eloquent\Model;', ...$module['uses']])
            ->unique()
            ->implode("\n");

        $relations = implode("\n\n", $module['relations']);
        $castsBlock = $casts === '' ? '' : "\n    protected function casts(): array\n    {\n        return [\n{$casts}\n        ];\n    }\n";

        File::put($path, "<?php\n\nnamespace App\\Models;\n\n{$uses}\n\nclass {$meta['studly']} extends Model\n{\n    use HasFactory;\n\n    protected \$fillable = [\n{$fillable}\n    ];{$castsBlock}\n{$relations}\n}\n");
    }

    protected function generateRepository(array $meta): void
    {
        $path = base_path("{$this->repositoryDir}/{$meta['studly']}Repository.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        File::put($path, "<?php\n\nnamespace App\\Repositories;\n\nuse App\\Models\\{$meta['studly']};\nuse Illuminate\\Contracts\\Pagination\\LengthAwarePaginator;\nuse Illuminate\\Database\\Eloquent\\Builder;\n\nclass {$meta['studly']}Repository\n{\n    public function query(): Builder\n    {\n        return {$meta['studly']}::query()->latest();\n    }\n\n    public function paginate(int \$perPage = 15): LengthAwarePaginator\n    {\n        return \$this->query()->paginate(\$perPage);\n    }\n\n    public function create(array \$data): {$meta['studly']}\n    {\n        return {$meta['studly']}::query()->create(\$data);\n    }\n\n    public function update({$meta['studly']} \$model, array \$data): {$meta['studly']}\n    {\n        \$model->update(\$data);\n\n        return \$model->refresh();\n    }\n\n    public function delete({$meta['studly']} \$model): void\n    {\n        \$model->delete();\n    }\n}\n");
    }

    protected function generateService(array $meta): void
    {
        $path = base_path("{$this->serviceDir}/{$meta['studly']}Service.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        File::put($path, "<?php\n\nnamespace App\\Services;\n\nuse App\\Models\\{$meta['studly']};\nuse App\\Repositories\\{$meta['studly']}Repository;\nuse Illuminate\\Contracts\\Pagination\\LengthAwarePaginator;\n\nclass {$meta['studly']}Service\n{\n    public function __construct(public {$meta['studly']}Repository \$repository)\n    {\n    }\n\n    public function paginate(int \$perPage = 15): LengthAwarePaginator\n    {\n        return \$this->repository->paginate(\$perPage);\n    }\n\n    public function create(array \$data): {$meta['studly']}\n    {\n        return \$this->repository->create(\$data);\n    }\n\n    public function update({$meta['studly']} \$model, array \$data): {$meta['studly']}\n    {\n        return \$this->repository->update(\$model, \$data);\n    }\n\n    public function delete({$meta['studly']} \$model): void\n    {\n        \$this->repository->delete(\$model);\n    }\n}\n");
    }

    protected function generateRequests(array $meta, array $module): void
    {
        $this->generateRequestClass($this->backendRequestDir, 'Backend', 'Store', $meta, $module);
        $this->generateRequestClass($this->backendRequestDir, 'Backend', 'Update', $meta, $module);
        $this->generateRequestClass($this->apiRequestDir, 'Api', 'Store', $meta, $module);
        $this->generateRequestClass($this->apiRequestDir, 'Api', 'Update', $meta, $module);
    }

    protected function generateRequestClass(string $dir, string $namespace, string $action, array $meta, array $module): void
    {
        $class = "{$action}{$meta['studly']}Request";
        $path = base_path("{$dir}/{$class}.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $usesRule = collect($module['fields'])->contains(fn (array $field): bool => (bool) ($field['unique'] ?? false));
        $rules = collect($module['fields'])->reject(fn (array $field, string $name): bool => $name === 'id')->map(function (array $field, string $name) use ($meta, $action): string {
            $rules = $field['rules'] ?? ['nullable'];
            if (($field['unique'] ?? false) === true) {
                $rules[] = $action === 'Update'
                    ? "Rule::unique('{$meta['table']}', '{$name}')->ignore(\$this->route('{$meta['singular_snake']}'))"
                    : "Rule::unique('{$meta['table']}', '{$name}')";
            }

            $ruleText = collect($rules)->map(fn (string $rule): string => str_starts_with($rule, 'Rule::') ? $rule : "'{$rule}'")->implode(', ');

            return "            '{$name}' => [{$ruleText}],";
        })->implode("\n");

        $imports = $usesRule ? "use Illuminate\\Validation\\Rule;\n" : '';
        File::put($path, "<?php\n\nnamespace App\\Http\\Requests\\{$namespace};\n\nuse Illuminate\\Foundation\\Http\\FormRequest;\n{$imports}\nclass {$class} extends FormRequest\n{\n    public function authorize(): bool\n    {\n        return true;\n    }\n\n    public function rules(): array\n    {\n        return [\n{$rules}\n        ];\n    }\n}\n");
    }

    protected function generateResource(array $meta, array $module): void
    {
        $path = base_path("{$this->resourceDir}/{$meta['studly']}Resource.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $fields = collect(array_keys($module['fields']))->map(fn (string $field): string => "            '{$field}' => \$this->{$field},")->implode("\n");
        File::put($path, "<?php\n\nnamespace App\\Http\\Resources;\n\nuse Illuminate\\Http\\Request;\nuse Illuminate\\Http\\Resources\\Json\\JsonResource;\n\nclass {$meta['studly']}Resource extends JsonResource\n{\n    public function toArray(Request \$request): array\n    {\n        return [\n{$fields}\n            'created_at' => \$this->created_at,\n            'updated_at' => \$this->updated_at,\n        ];\n    }\n}\n");
    }

    protected function generateController(array $meta, array $module): void
    {
        $path = base_path("{$this->controllerDir}/{$meta['studly']}Controller.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $indexArg = ($module['datatable'] ?? false) ? "{$meta['studly']}DataTable \$dataTable" : '';
        $indexBody = ($module['datatable'] ?? false)
            ? "        return \$dataTable->render('backend.{$meta['lower']}.all_{$meta['lower']}');"
            : "        \${$meta['plural_snake']} = \$this->service->paginate();\n\n        return view('backend.{$meta['lower']}.all_{$meta['lower']}', compact('{$meta['plural_snake']}'));";
        $datatableUse = ($module['datatable'] ?? false) ? "use App\\DataTables\\{$meta['studly']}DataTable;\n" : '';

        File::put($path, "<?php\n\nnamespace App\\Http\\Controllers\\Backend;\n\n{$datatableUse}use App\\Http\\Controllers\\Controller;\nuse App\\Http\\Requests\\Backend\\Store{$meta['studly']}Request;\nuse App\\Http\\Requests\\Backend\\Update{$meta['studly']}Request;\nuse App\\Models\\{$meta['studly']};\nuse App\\Services\\{$meta['studly']}Service;\n\nclass {$meta['studly']}Controller extends Controller\n{\n    public function __construct(public {$meta['studly']}Service \$service)\n    {\n    }\n\n    public function index(".($indexArg === '' ? '' : $indexArg).")\n    {\n{$indexBody}\n    }\n\n    public function create()\n    {\n        return view('backend.{$meta['lower']}.add_{$meta['lower']}');\n    }\n\n    public function store(Store{$meta['studly']}Request \$request)\n    {\n        \$this->service->create(\$request->validated());\n\n        return redirect()->route('{$meta['route']}.index');\n    }\n\n    public function edit({$meta['studly']} \${$meta['singular_snake']})\n    {\n        \${$meta['lower']} = \${$meta['singular_snake']};\n\n        return view('backend.{$meta['lower']}.edit_{$meta['lower']}', compact('{$meta['lower']}'));\n    }\n\n    public function update(Update{$meta['studly']}Request \$request, {$meta['studly']} \${$meta['singular_snake']})\n    {\n        \$this->service->update(\${$meta['singular_snake']}, \$request->validated());\n\n        return redirect()->route('{$meta['route']}.index');\n    }\n\n    public function destroy({$meta['studly']} \${$meta['singular_snake']})\n    {\n        \$this->service->delete(\${$meta['singular_snake']});\n\n        return redirect()->route('{$meta['route']}.index');\n    }\n}\n");
    }

    protected function generateApiController(array $meta): void
    {
        $path = base_path("{$this->apiControllerDir}/{$meta['studly']}ApiController.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        File::put($path, "<?php\n\nnamespace App\\Http\\Controllers\\Api;\n\nuse App\\Http\\Controllers\\Controller;\nuse App\\Http\\Requests\\Api\\Store{$meta['studly']}Request;\nuse App\\Http\\Requests\\Api\\Update{$meta['studly']}Request;\nuse App\\Http\\Resources\\{$meta['studly']}Resource;\nuse App\\Models\\{$meta['studly']};\nuse App\\Services\\{$meta['studly']}Service;\nuse Illuminate\\Http\\JsonResponse;\nuse Symfony\\Component\\HttpFoundation\\Response;\n\nclass {$meta['studly']}ApiController extends Controller\n{\n    public function __construct(public {$meta['studly']}Service \$service)\n    {\n    }\n\n    public function index(): JsonResponse\n    {\n        return response()->json(['success' => true, 'data' => {$meta['studly']}Resource::collection(\$this->service->paginate())], Response::HTTP_OK);\n    }\n\n    public function store(Store{$meta['studly']}Request \$request): JsonResponse\n    {\n        return response()->json(['success' => true, 'data' => new {$meta['studly']}Resource(\$this->service->create(\$request->validated()))], Response::HTTP_CREATED);\n    }\n\n    public function show({$meta['studly']} \${$meta['singular_snake']}): JsonResponse\n    {\n        return response()->json(['success' => true, 'data' => new {$meta['studly']}Resource(\${$meta['singular_snake']})], Response::HTTP_OK);\n    }\n\n    public function update(Update{$meta['studly']}Request \$request, {$meta['studly']} \${$meta['singular_snake']}): JsonResponse\n    {\n        return response()->json(['success' => true, 'data' => new {$meta['studly']}Resource(\$this->service->update(\${$meta['singular_snake']}, \$request->validated()))], Response::HTTP_OK);\n    }\n\n    public function destroy({$meta['studly']} \${$meta['singular_snake']}): JsonResponse\n    {\n        \$this->service->delete(\${$meta['singular_snake']});\n\n        return response()->json(['success' => true], Response::HTTP_OK);\n    }\n}\n");
    }

    protected function generateBladeFiles(array $meta): void
    {
        $targetDir = base_path("{$this->backendViewDir}/{$meta['lower']}");
        $sourceDir = base_path($this->crudTemplateDir);
        $this->ensureDirectoryExists($targetDir);

        foreach (File::glob("{$sourceDir}/*.blade.php") as $file) {
            $name = Str::before(basename($file), '.blade.php');
            $destination = "{$targetDir}/{$name}_{$meta['lower']}.blade.php";
            if (! File::exists($destination) || $this->option('force')) {
                File::put($destination, $this->replacePlaceholders(File::get($file), $meta));
            }
        }
    }

    protected function generateComponent(array $meta, array $fields): void
    {
        $path = base_path("{$this->componentViewDir}/{$meta['singular_snake']}-form.blade.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $stub = base_path("{$this->stubDir}/component-form.stub");
        if (! File::exists($stub)) {
            return;
        }

        File::put($path, $this->replacePlaceholders(File::get($stub), $meta, [
            '{{generatedFields}}' => $this->buildFormFields($fields, $meta),
        ]));
    }

    protected function buildFormFields(array $fields, array $meta): string
    {
        return collect($fields)->reject(fn (array $field, string $name): bool => in_array($name, ['id'], true) || str_ends_with($name, '_id'))
            ->map(function (array $field, string $name) use ($meta): string {
                $label = Str::headline($name);
                $required = ($field['nullable'] ?? false) ? '' : ' required';
                $value = "old('{$name}', \${$meta['lower']}->{$name} ?? '')";
                $input = in_array($field['type'], ['text', 'longText'], true)
                    ? "<x-form.textarea name=\"{$name}\" rows=\"3\" :value=\"{$value}\"{$required} placeholder=\"{$label}\" />"
                    : "<x-form.text-input name=\"{$name}\" :value=\"{$value}\"{$required} placeholder=\"{$label}\" />";

                return "        <div class=\"col-lg-4 mb-3\">\n            <x-form.input-label for=\"{$name}\" value=\"{$label}\" />\n            {$input}\n            <x-form.input-error :messages=\"\$errors->get('{$name}')\" class=\"pt-3\" />\n        </div>";
            })->implode("\n\n");
    }

    protected function generateMigration(array $meta, array $module): void
    {
        if ($this->migrationExists($meta['table']) && ! $this->option('force')) {
            return;
        }

        $this->callSilent('make:migration', ['name' => "create_{$meta['table']}_table", '--create' => $meta['table']]);
        $file = $this->getLastMigrationFile();
        if ($file === null) {
            return;
        }

        $lines = collect($module['fields'])->map(function (array $field, string $name): string {
            if ($name === 'id') {
                return '            $table->id();';
            }

            $column = match ($field['type']) {
                'string' => "\$table->string('{$name}')",
                'text' => "\$table->text('{$name}')",
                'longText' => "\$table->longText('{$name}')",
                'boolean' => "\$table->boolean('{$name}')",
                'decimal' => "\$table->decimal('{$name}', 15, 2)",
                'date' => "\$table->date('{$name}')",
                'timestamp' => "\$table->timestamp('{$name}')",
                'unsignedTinyInteger' => "\$table->unsignedTinyInteger('{$name}')",
                'unsignedBigInteger' => "\$table->unsignedBigInteger('{$name}')",
                'foreignId' => "\$table->foreignId('{$name}')",
                default => "\$table->string('{$name}')",
            };

            if (($field['nullable'] ?? false) === true) {
                $column .= '->nullable()';
            }
            if (array_key_exists('default', $field)) {
                $default = is_numeric($field['default']) ? $field['default'] : "'{$field['default']}'";
                $column .= "->default({$default})";
            }
            if (($field['unique'] ?? false) === true) {
                $column .= '->unique()';
            }
            if (isset($field['constrained'])) {
                $column .= "->constrained('{$field['constrained']}')->nullOnDelete()";
            }

            return "            {$column};";
        })->push('            $table->timestamps();')->merge(
            collect($module['indexes'])->map(fn (array $index): string => "            \$table->{$index[0]}(['".implode("', '", $index[1])."']);")
        )->implode("\n");

        $updated = preg_replace('/Schema::create\(.*?\{[\s\S]*?\}\);/m', "Schema::create('{$meta['table']}', function (Blueprint \$table) {\n{$lines}\n        });", File::get($file));
        if ($updated !== null) {
            File::put($file, $updated);
        }
    }

    protected function generateDataTable(array $meta, array $module): void
    {
        $path = base_path("{$this->dataTableDir}/{$meta['studly']}DataTable.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $stub = base_path("{$this->stubDir}/datatable.stub");
        if (! File::exists($stub)) {
            return;
        }

        $displayColumns = collect(array_keys($module['fields']))
            ->reject(fn (string $field): bool => $field === 'id' || str_ends_with($field, '_id'))
            ->take(5)
            ->values();

        if (! $displayColumns->contains('created_at')) {
            $displayColumns->push('created_at');
        }

        $displayColumnsText = $displayColumns
            ->map(fn (string $field): string => "'{$field}'")
            ->implode(', ');

        File::put($path, $this->replacePlaceholders(File::get($stub), $meta, [
            '{{TableName}}' => $meta['table'],
            '{{PermissionPrefix}}' => $meta['permission'],
            '{{DisplayColumns}}' => $displayColumnsText,
        ]));
    }

    protected function generateImport(array $meta, array $module): void
    {
        $path = base_path("{$this->importDir}/{$meta['studly']}Import.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $fields = collect(array_keys($module['fields']))->reject(fn (string $field): bool => in_array($field, ['id'], true) || str_ends_with($field, '_id'))->map(fn (string $field): string => "            '{$field}' => \$row['{$field}'] ?? null,")->implode("\n");
        File::put($path, "<?php\n\nnamespace App\\Imports;\n\nuse App\\Models\\{$meta['studly']};\nuse Maatwebsite\\Excel\\Concerns\\ToModel;\nuse Maatwebsite\\Excel\\Concerns\\WithHeadingRow;\n\nclass {$meta['studly']}Import implements ToModel, WithHeadingRow\n{\n    public function model(array \$row): {$meta['studly']}\n    {\n        return new {$meta['studly']}([\n{$fields}\n        ]);\n    }\n}\n");
    }

    protected function generateExport(array $meta, array $module): void
    {
        $path = base_path("{$this->exportDir}/{$meta['studly']}Export.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $fields = collect(array_keys($module['fields']))->reject(fn (string $field): bool => in_array($field, ['id'], true) || str_ends_with($field, '_id'))->values();
        $select = "'".implode("', '", $fields->all())."'";
        $headings = "            '".implode("',\n            '", $fields->all())."'";
        File::put($path, "<?php\n\nnamespace App\\Exports;\n\nuse App\\Models\\{$meta['studly']};\nuse Maatwebsite\\Excel\\Concerns\\FromCollection;\nuse Maatwebsite\\Excel\\Concerns\\WithHeadings;\n\nclass {$meta['studly']}Export implements FromCollection, WithHeadings\n{\n    public function collection()\n    {\n        return {$meta['studly']}::query()->select([{$select}])->get();\n    }\n\n    public function headings(): array\n    {\n        return [\n{$headings}\n        ];\n    }\n}\n");
    }

    protected function createPermissions(array $actions, string $prefix): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $permissions = [];
        foreach ($actions as $action) {
            $permissions[] = Permission::firstOrCreate(['name' => "{$prefix}.{$action}", 'group_name' => $prefix]);
        }

        $user = User::query()->find(1);
        if ($user !== null && method_exists($user, 'roles')) {
            foreach ($user->roles as $role) {
                $role->givePermissionTo($permissions);
            }
        }
    }

    protected function appendRoutes(array $meta): void
    {
        $web = base_path($this->webRoutesPath);
        $api = base_path($this->apiRoutesPath);
        $webRoute = "Route::resource('{$meta['route']}', \\App\\Http\\Controllers\\Backend\\{$meta['studly']}Controller::class)->middleware('permission:{$meta['permission']}.index|{$meta['permission']}.create|{$meta['permission']}.edit');";
        $apiRoute = "Route::middleware(['auth:sanctum', 'throttle:api'])->apiResource('{$meta['route']}', \\App\\Http\\Controllers\\Api\\{$meta['studly']}ApiController::class);";

        if (File::exists($web) && ! str_contains(File::get($web), "{$meta['studly']}Controller")) {
            File::append($web, "\n".$webRoute);
            $this->routesChanged = true;
        }

        if (File::exists($api) && ! str_contains(File::get($api), "{$meta['studly']}ApiController")) {
            File::append($api, "\n".$apiRoute);
            $this->routesChanged = true;
        }
    }

    protected function getLastMigrationFile(): ?string
    {
        $files = glob(database_path('migrations/*.php')) ?: [];
        usort($files, static fn (string $a, string $b): int => filemtime($b) <=> filemtime($a));

        return $files[0] ?? null;
    }

    protected function migrationExists(string $table): bool
    {
        return glob(database_path("migrations/*_create_{$table}_table.php")) !== [];
    }

    protected function ensureDirectoryExists(string $path): void
    {
        if (! File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
    }

    protected function replacePlaceholders(string $content, array $meta, array $extra = []): string
    {
        $replacements = [
            '{{ModelStudly}}' => $meta['studly'],
            '{{ModelLower}}' => $meta['lower'],
            '{{ModelPlural}}' => $meta['plural_snake'],
            '{{RouteResource}}' => $meta['route'],
            '{{route_name}}' => $meta['route'],
            ...$extra,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }
}
