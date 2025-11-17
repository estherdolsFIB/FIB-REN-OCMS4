<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsProfiles extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_profiles', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('company');
            $table->string('position');
            $table->string('phone');
            $table->boolean('is_newsletter')->default(0);
            $table->boolean('is_accepted')->default(0);
            $table->boolean('is_position')->default(0);
            $table->boolean('is_specialisation')->default(0);
            $table->boolean('is_dynamics')->default(0);
            $table->boolean('is_exporter')->default(0);
            $table->boolean('is_activation')->default(0);
            $table->boolean('is_events')->default(0);
            $table->integer('user_id')->nullable()->unsigned();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_profiles', function($table)
            {
                $table->dropForeign('rw_impulsabalears_profiles_user_id_foreign');
            });
        Schema::dropIfExists('rw_impulsabalears_profiles');
    }
}