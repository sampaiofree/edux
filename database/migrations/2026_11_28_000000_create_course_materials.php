<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('courses', fn (Blueprint $t) => $t->boolean('materials_public')->default(false));
        Schema::create('material_sections', function (Blueprint $t) { $t->id(); $t->foreignId('course_id')->constrained()->cascadeOnDelete(); $t->string('title'); $t->unsignedInteger('position')->default(0); $t->timestamps(); });
        Schema::create('course_materials', function (Blueprint $t) { $t->id(); $t->foreignId('course_id')->constrained()->cascadeOnDelete(); $t->foreignId('material_section_id')->constrained()->cascadeOnDelete(); $t->string('title'); $t->string('path'); $t->unsignedInteger('pages'); $t->unsignedInteger('version')->default(1); $t->unsignedInteger('position')->default(0); $t->boolean('published')->default(false); $t->timestamps(); });
        Schema::create('material_progress', function (Blueprint $t) { $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->foreignId('course_material_id')->constrained()->cascadeOnDelete(); $t->unsignedInteger('version'); $t->unsignedInteger('last_page'); $t->unsignedInteger('max_page'); $t->timestamps(); $t->unique(['user_id','course_material_id','version']); });
    }
    public function down(): void { Schema::dropIfExists('material_progress'); Schema::dropIfExists('course_materials'); Schema::dropIfExists('material_sections'); Schema::table('courses', fn (Blueprint $t) => $t->dropColumn('materials_public')); }
};
