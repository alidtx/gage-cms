<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('page_contents')->where('page', 'solutions')->where('name', 'solutions')->update(['name' => 'Industries']);
    }

    public function down(): void
    {
        DB::table('page_contents')->where('page', 'solutions')->where('name', 'Industries')->update(['name' => 'solutions']);
    }
};
