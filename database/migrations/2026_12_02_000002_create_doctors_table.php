<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('qualification')->nullable();
            $table->longText('bio')->nullable();
            $table->string('image')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed existing doctors from aboutus carousel + /team bios
        $aboutPage = DB::table('pages')->where('slug', 'aboutus')->first();
        $teamPage = DB::table('pages')->where('slug', 'team')->first();

        $teamBios = [];
        if ($teamPage && !empty($teamPage->body_html)) {
            preg_match_all('/<div class="about-author">.*?<img[^>]+src="([^"]+)"[^>]*>.*?<div class="author-content">(.*?)<\/div>\s*<\/div>/is', $teamPage->body_html, $tm, PREG_SET_ORDER);
            foreach ($tm as $idx => $t) {
                $content = preg_replace('/^\s*<a[^>]*>.*?<\/a>\s*/is', '', trim($t[2]));
                $teamBios[$idx] = trim($content);
            }
        }

        // Map aboutus index => /team bio index
        $bioIndexMap = [0 => 0, 1 => 4, 2 => 1, 3 => 2, 4 => 3];

        $rows = [];
        $now = now();
        if ($aboutPage && !empty($aboutPage->body_html)) {
            preg_match_all('/<div class="col-md-12 team-type">.*?<img[^>]+src="([^"]+)"[^>]*>.*?<h6>(.*?)<\/h6>\s*<p>(.*?)<\/p>/is', $aboutPage->body_html, $m, PREG_SET_ORDER);
            foreach ($m as $i => $d) {
                $bioIdx = $bioIndexMap[$i] ?? $i;
                $rows[] = [
                    'name' => html_entity_decode(trim(strip_tags($d[2])), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    'qualification' => html_entity_decode(trim(strip_tags($d[3])), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    'bio' => $teamBios[$bioIdx] ?? null,
                    'image' => trim($d[1]),
                    'phone' => '+91- 9310999214',
                    'email' => 'drmansiarora@gmail.com',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('doctors')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
