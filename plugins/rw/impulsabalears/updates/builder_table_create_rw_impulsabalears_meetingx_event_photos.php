<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsMeetingxEventPhotos extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_meetingx_event_photos', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name')->nullable();
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_meetingx_event_photos');
    }
}
