<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('moduls', function (Blueprint $table) {
            if (!Schema::hasColumn('moduls', 'isi')) {
                $table->longText('isi')->nullable();
            }
            if (!Schema::hasColumn('moduls', 'file_path')) {
                $table->string('file_path')->nullable();
            }
            if (!Schema::hasColumn('moduls', 'file_name')) {
                $table->string('file_name')->nullable();
            }
        });

        DB::table('moduls')->where('link', '#')->update(['link' => null]);
    }

    public function down(): void
    {
        //
    }
};