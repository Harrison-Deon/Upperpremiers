<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAiInquiriesTable extends Migration
{
    public function up()
    {
        Schema::create('ai_inquiries', function (Blueprint $table) {
            $table->id();
            $table->boolean('needs_help')->default(true);
            $table->string('service')->nullable();
            $table->string('contact_method', 10)->nullable(); // 'email' or 'phone'
            $table->string('contact_value')->nullable();
            $table->text('user_note')->nullable();
            $table->text('user_message')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ai_inquiries');
    }
}
