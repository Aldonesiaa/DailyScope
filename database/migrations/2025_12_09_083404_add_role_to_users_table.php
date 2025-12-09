<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->date('birthday')->nullable();
            $table->enum('gender', ['Laki-laki', 'Perempuan', 'Custom'])->nullable();
            $table->integer('news_read')->default(0);
            $table->integer('favorites')->default(0);
            $table->integer('comments_count')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'birthday', 'gender', 'news_read', 'favorites', 'comments_count']);
        });
    }
};
