<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_mentor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['course_id', 'mentor_id']);
        });

        // carry over the existing single mentor assignment into the pivot table
        DB::table('courses')->whereNotNull('mentor_id')->select('id', 'mentor_id')->orderBy('id')
            ->each(function ($course) {
                DB::table('course_mentor')->insert([
                    'course_id' => $course->id,
                    'mentor_id' => $course->mentor_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('mentor_id');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('mentor_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
        });

        DB::table('course_mentor')->orderBy('id')->each(function ($row) {
            DB::table('courses')->where('id', $row->course_id)->update(['mentor_id' => $row->mentor_id]);
        });

        Schema::dropIfExists('course_mentor');
    }
};
