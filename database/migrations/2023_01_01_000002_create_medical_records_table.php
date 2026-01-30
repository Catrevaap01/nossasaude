<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users');
            $table->enum('type', ['vital_signs', 'medication', 'procedure', 'observation', 'diagnosis']);
            $table->string('title');
            $table->text('description');
            $table->json('vital_signs')->nullable();
            $table->json('medications')->nullable();
            $table->json('procedures')->nullable();
            $table->text('observations')->nullable();
            $table->json('attachments')->nullable();
            $table->datetime('recorded_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('medical_records');
    }
};
