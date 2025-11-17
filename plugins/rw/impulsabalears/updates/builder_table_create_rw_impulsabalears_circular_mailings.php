<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCircularMailings extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_circular_mailings', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('user_id');
            $table->string('email');
            $table->string('complet_name');
            $table->string('dash_id');
            $table->string('language');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_circular_mailings');
    }
}
