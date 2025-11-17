<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCompanyClass extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_company_class', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('company_id')->unsigned();
            $table->integer('type_id')->unsigned();
            $table->integer('initiative_id')->nullable()->unsigned();
            $table->integer('intervention_id')->nullable()->unsigned();
            $table->integer('meeting_id')->nullable()->unsigned();
            $table->string('intervention_plan')->nullable();
            $table->string('period')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_company_class');
    }
}
