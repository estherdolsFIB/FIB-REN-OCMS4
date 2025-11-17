<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsMeetingxMembers extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_meetingx_members', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->string('surname');
            $table->string('position')->nullable();
            $table->string('company');
            $table->text('cv_content')->nullable();
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_meetingx_members');
    }
}
