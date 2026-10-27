<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBugReportsTable extends Migration
{
    public function up()
    {
        Schema::create('bug_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('source', 40)->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('reporter_name', 180)->nullable();
            $table->string('title', 180);
            $table->text('description');
            $table->text('steps')->nullable();
            $table->string('priority', 20)->default('normal')->index();
            $table->string('status', 20)->default('new')->index();
            $table->text('source_url')->nullable();
            $table->string('source_route', 180)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('viewport', 40)->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();
            $table->string('attachment_mime', 100)->nullable();
            $table->unsignedBigInteger('attachment_size')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bug_reports');
    }
}
