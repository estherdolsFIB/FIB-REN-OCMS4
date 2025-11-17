<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsAlertSystems extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_alert_systems', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->text('text');
            $table->text('alert_iframe');
            $table->integer('aplication_id')->nullable()->unsigned();
            $table->foreign('aplication_id')
                ->references('id')
                ->on('rw_impulsabalears_aplications')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_alert_systems', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_alert_systems_aplication_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_alert_systems');
    }
}
