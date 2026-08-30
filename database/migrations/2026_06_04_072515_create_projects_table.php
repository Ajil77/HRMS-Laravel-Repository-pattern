<?php

use App\Enum\PriorityData;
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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onUpdate('SET NULL')->onDelete('CASCADE');
            $table->string('project_name');
            $table->string('logo')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('priority')->default(PriorityData::HIGH->value);
            $table->string('project_value');
            $table->string('price_type');
            $table->string('description');
            $table->string('file_name')->nullable();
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
        Schema::dropIfExists('projects');
    }
};
