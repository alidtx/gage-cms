<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->string('slug')->nullable();
            $table->foreignId('page_content_id')->nullable()->unique()->constrained('page_contents')->nullOnDelete();
        });
        foreach (DB::table('services')->orderBy('id')->get(['id', 'entity_id', 'title']) as $service) {
            $base = Str::slug($service->title) ?: 'service';
            $slug = $base;
            $suffix = 2;
            while (DB::table('services')->where('entity_id', $service->entity_id)->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }
            DB::table('services')->where('id', $service->id)->update(['slug' => $slug]);
        }
        Schema::table('services', fn (Blueprint $table) => $table->unique(['entity_id', 'slug']));
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->dropUnique(['entity_id', 'slug']);
            $table->dropForeign(['page_content_id']);
            $table->dropUnique(['page_content_id']);
            $table->dropColumn(['slug', 'page_content_id']);
        });
    }
};
