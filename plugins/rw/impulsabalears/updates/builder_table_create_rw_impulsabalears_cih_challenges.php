<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCihChallenges extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_cih_challenges', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('hackathon_id');
            $table->integer('company_id');
            $table->integer('apa_id');
            $table->integer('num');
            $table->string('description');
            $table->string('solution');
            $table->string('universities');
            $table->string('color');
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_cih_challenges');
    }
}
