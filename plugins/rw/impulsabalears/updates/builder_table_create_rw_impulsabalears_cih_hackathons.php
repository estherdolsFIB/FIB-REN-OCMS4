<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCihHackathons extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_cih_hackathons', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title', 200);
            $table->string('edition')->nullable();
            $table->string('date')->nullable();
            $table->string('students_num')->nullable();
            $table->string('slug');
            $table->string('location')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('active');
            $table->text('description');
            $table->string('challenges_num')->nullable();
            $table->string('competition_time')->nullable();
            $table->string('awards')->nullable();
            $table->text('challenges_introduction')->nullable();
            $table->boolean('have_gallery')->default(1);
            $table->boolean('have_videos')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_cih_hackathons');
    }
}
