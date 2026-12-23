<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false);
            $t->boolean('must_change')->default(true);
            $t->integer('auth_version')->default(1);
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('tracking')->unique();
            $t->string('submission')->unique();
            $t->string('name');
            $t->string('email')->index();
            $t->string('service');
            $t->text('brief');
            $t->string('status')->default('Pending')->index();
            $t->timestamps();
        });
        Schema::create('order_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained();
            $t->string('status');
            $t->unique(['order_id','status']);
            $t->string('delivery')->default('Waiting');
            $t->timestamps();
        });
        Schema::create('content', function (Blueprint $t) {
            $t->string('field')->primary();
            $t->text('draft');
            $t->text('published')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['content','order_events','orders'] as $table) Schema::dropIfExists($table);
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn(['auth_version','must_change','is_admin']));
    }
};
