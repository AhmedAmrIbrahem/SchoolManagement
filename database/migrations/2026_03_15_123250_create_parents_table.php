<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('parents', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');

            //Father information
            $table->string('Name_Father');
            $table->string('National_ID_Father');
            $table->string('Passport_ID_Father');
            $table->string('Phone_Father');
            $table->string('Job_Father');
            $table->foreignId('Nationality_Father_id')->constrained('nationalities')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('Blood_Type_Father_id')->constrained('type__bloods')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('Religion_Father_id')->constrained('religions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('Address_Father');

            //Mother information
            $table->string('Name_Mother');
            $table->string('National_ID_Mother');
            $table->string('Passport_ID_Mother');
            $table->string('Phone_Mother');
            $table->string('Job_Mother');
            $table->foreignId('Nationality_Mother_id')->constrained('nationalities')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('Blood_Type_Mother_id')->constrained('type__bloods')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('Religion_Mother_id')->constrained('religions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('Address_Mother');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('parents');
    }
};
