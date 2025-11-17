<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCihRegistrations extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_cih_registrations', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('complet_name');
            $table->string('educational_institution');
            $table->string('degree');
            $table->string('course');
            $table->string('email');
            $table->string('phone');
            $table->string('rrpp_contact');
            $table->string('complet_name2');
            $table->string('educational_institution2');
            $table->string('degree2');
            $table->string('course2');
            $table->string('complet_name3');
            $table->string('educational_institution3');
            $table->string('degree3');
            $table->string('course3');
            $table->string('complet_name4');
            $table->string('educational_institution4');
            $table->string('degree4');
            $table->string('course4');
            $table->string('complet_name5');
            $table->string('educational_institution5');
            $table->string('degree5');
            $table->string('course5');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_cih_registrations');
    }
}
