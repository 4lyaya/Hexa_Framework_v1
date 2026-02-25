<?php

declare(strict_types=1);

use Hexa\Core\Schema;

return new class {
    public function up(): void
    {
        Schema::create('tasks', function ($table) {
            $table->id();
            $table->string('title');
            $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
