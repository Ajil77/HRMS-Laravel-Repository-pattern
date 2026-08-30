<?php

use App\Enum\PriorityData;
use App\Enum\TaskStatus;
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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained('projects')->onUpdate('SET NULL')->onDelete('CASCADE');
            $table->string('title');
            $table->date('due_date');
            $table->string('status')->default(TaskStatus::INPROGRESS->value);
            $table->string('priority')->default(PriorityData::HIGH->value);
            $table->string('description');
            $table->string('file_name')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
