
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ordonnances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->cascadeOnDelete();
            $table->json('medicaments');
            $table->text('instructions')->nullable();
            $table->integer('duree_validite')->nullable();
            $table->boolean('pdf_genere')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ordonnances'); }
};