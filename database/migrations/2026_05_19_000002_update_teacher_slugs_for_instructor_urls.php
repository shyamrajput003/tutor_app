<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        User::withTrashed()
            ->where('type', 'teacher')
            ->chunkById(100, function ($teachers) {
                foreach ($teachers as $teacher) {
                    User::assignUniqueInstructorSlug($teacher);
                }
            });
    }

    public function down(): void
    {
        // Slugs are not reverted automatically.
    }
};
