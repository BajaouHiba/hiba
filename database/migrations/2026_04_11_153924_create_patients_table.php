<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    Schema::create('patients', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();

        $table->string('nom');
        $table->string('prenom');
        $table->string('telephone')->nullable();
        $table->date('date_naissance')->nullable();
        $table->text('adresse')->nullable();

        $table->enum('sexe', ['M', 'F'])->nullable();
        $table->string('groupe_sanguin')->nullable();
        $table->string('cin')->nullable();

        $table->string('num_dossier')->unique()->nullable();

        $table->timestamps();
    });
}
    public function down(): void { Schema::dropIfExists('patients'); }
};