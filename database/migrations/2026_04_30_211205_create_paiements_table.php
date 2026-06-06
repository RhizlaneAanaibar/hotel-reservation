<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade');
            $table->decimal('montant', 10, 2);
            $table->enum('methode', ['carte', 'especes', 'virement']);
            $table->enum('statut', ['en_attente', 'reussi', 'echoue'])->default('en_attente');
            $table->timestamp('date_paiement')->nullable();
            $table->string('reference')->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('paiements');
    }
};