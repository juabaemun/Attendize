<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla nueva de Moderniza: sesiones del programa de un evento.
 *
 * Se crea en la MISMA base que Attendize, pero solo esta tabla es nueva.
 * Las tablas de Attendize (accounts, users, events...) no se tocan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_sessions', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('account_id');
            $table->unsignedInteger('event_id');
            $table->foreign('account_id')->references('id')->on('accounts')->cascadeOnDelete();
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();

            $table->string('title', 120);
            $table->text('description')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('room', 80);
            $table->unsignedInteger('capacity');

            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['account_id', 'event_id', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_sessions');
    }
};
