<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel posts beserta kolom data dan waktu pencatatan.
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    // Menghapus tabel posts ketika migration dibatalkan dengan rollback.
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};