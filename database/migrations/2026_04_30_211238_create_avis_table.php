<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('avis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
            $table->tinyInteger('note'); // 1 à 5
            $table->text('commentaire')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'hotel_id']); // 1 avis par client par hôtel
        });
    }

    public function down(): void {
        Schema::dropIfExists('avis');
    }
};