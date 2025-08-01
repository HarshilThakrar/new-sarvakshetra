<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Links to users.id
            $table->string('website_url');
            $table->string('logo')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Adds deleted_at column
        });
    }

    public function down()
    {
        Schema::dropIfExists('companies');
    }
}
