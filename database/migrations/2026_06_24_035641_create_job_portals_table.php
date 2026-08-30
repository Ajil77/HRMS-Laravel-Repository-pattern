<?php

use App\Enum\StatusData;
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
        Schema::create('job_portals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('job_image')->nullable();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('catogery');
            $table->string('job_type');
            $table->string('job_level');
            $table->string('experience');
            $table->string('qualification');
            $table->string('gender');
            $table->string('min_salary');
            $table->string('max_salary');
            $table->date('expire_date');
            $table->string('skills');
            $table->string('address');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->string('zipcode');
            $table->string('status')->default(StatusData::ACTIVE->value);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_portals');
    }
};
