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
            if ($page->name === 'Solutions') {
                $changes['name'] = 'Industries';
            }

            $badge = data_get(json_decode($page->content ?? '{}'), 'hero.badge.text');
            if (is_string($badge) && preg_match('/^SOLUTIONS(?:$| · )/', $badge)) {
                $changes['content->hero->badge->text'] = 'INDUSTRIES'.substr($badge, 9);
            }

            $title = data_get(json_decode($page->meta ?? '{}'), 'meta_title');
            if (is_string($title) && preg_match('/^(?:GAGE )?Solutions(?:$| \| )/', $title)) {
                $changes['meta->meta_title'] = preg_replace('/\bSolutions\b/', 'Industries', $title, 1);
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
