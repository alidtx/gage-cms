<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $pages = DB::table('page_contents')
            ->where('page', 'solutions')
            ->orWhereIn('id', DB::table('solutions')->select('page_content_id'))
            ->lazyById();

        foreach ($pages as $page) {
            $changes = [];
            if ($page->name === 'Industries') {
                $changes['name'] = 'Solutions';
            }

            $badge = data_get(json_decode($page->content ?? '{}'), 'hero.badge.text');
            if (is_string($badge) && preg_match('/^INDUSTRIES(?:$| · )/', $badge)) {
                $changes['content->hero->badge->text'] = 'SOLUTIONS'.substr($badge, 10);
            }

            $title = data_get(json_decode($page->meta ?? '{}'), 'meta_title');
            if (is_string($title) && preg_match('/^(?:GAGE )?Industries(?:$| \| )/', $title)) {
                $changes['meta->meta_title'] = preg_replace('/\bIndustries\b/', 'Solutions', $title, 1);
            }

            if ($changes !== []) {
                DB::table('page_contents')->where('id', $page->id)->update($changes);
            }
        }
    }

    public function down(): void
    {
        // Original labels cannot be distinguished from subsequent editorial changes.
    }
};
