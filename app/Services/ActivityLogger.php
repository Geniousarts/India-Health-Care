<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ActivityLogger
{
    public function log(?int $causerId, ?string $subjectType, ?int $subjectId, string $description, array $properties = []): void
    {
        if (! Schema::hasTable('activities')) {
            return;
        }

        DB::table('activities')->insert([
            'causer_id' => $causerId,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => $description,
            'properties' => $properties === [] ? null : json_encode($properties),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
