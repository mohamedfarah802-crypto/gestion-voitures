<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nom');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('salaries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();
            $table->unsignedBigInteger('service_id');
            $table->timestamps();

            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
        });

        Schema::create('voiture', function (Blueprint $table) {
            $table->string('matricule')->primary();
            $table->string('marque');
            $table->string('modele');
            $table->string('couleur');
            $table->integer('annee');
            $table->timestamps();
        });

        Schema::create('utilisation', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('matricule');
            $table->unsignedBigInteger('salarie_id');
            $table->unsignedBigInteger('service_id');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->timestamps();

            $table->foreign('matricule')->references('matricule')->on('voiture')->onDelete('cascade');
            $table->foreign('salarie_id')->references('id')->on('salaries')->onDelete('cascade');
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('utilisation');
        Schema::dropIfExists('voiture');
        Schema::dropIfExists('salaries');
        Schema::dropIfExists('services');
    }
};
