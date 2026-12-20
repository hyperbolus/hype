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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('followers_visibility')->after('remember_token')->nullable();
            $table->unsignedTinyInteger('following_visibility')->after('remember_token')->nullable();
            $table->unsignedTinyInteger('enemies_visibility')->after('remember_token')->nullable();
            $table->unsignedTinyInteger('friends_visibility')->after('remember_token')->nullable();

            $table->unsignedTinyInteger('profile_visibility')->after('remember_token')->nullable();

            $table->unsignedTinyInteger('default_rating_visibility')->after('remember_token')->nullable();
            $table->unsignedTinyInteger('profile_comment_permission')->after('remember_token')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('followers_visibility');
            $table->dropColumn('following_visibility');
            $table->dropColumn('enemies_visibility');
            $table->dropColumn('friends_visibility');

            $table->dropColumn('profile_visibility');

            $table->dropColumn('default_rating_visibility');
            $table->dropColumn('profile_comment_permission');
        });
    }
};
