<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('nim', 20)->unique();
            $table->string('nama', 100);
            $table->string('email')->unique();
            $table->string('program_studi', 100);
            $table->unsignedSmallInteger('angkatan');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->decimal('ipk', 3, 2)->nullable();
            $table->string('status', 20)->default('aktif');
            $table->timestamps();

            $table->index(['program_studi', 'angkatan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
