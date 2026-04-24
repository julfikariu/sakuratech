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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
			// Ownership: Who wrote the note
        	$table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

			$table->string('title');
        	$table->text('description');

			/** * Morph Fields: This creates 'noteable_id' and 'noteable_type'.
         	* We use 'index()' for faster querying when the notes table grows large.
			*/
			$table->numericMorphs('noteable');

        	$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
