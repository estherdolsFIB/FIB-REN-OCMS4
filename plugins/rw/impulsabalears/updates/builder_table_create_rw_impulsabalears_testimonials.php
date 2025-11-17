<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsTestimonials extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_testimonials', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->text('quote');
            $table->string('position');
            $table->integer('company_id')->unsigned();
            $table->foreign('company_id')
                ->references('id')
                ->on('rw_impulsabalears_impulse_company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('sort_order')->default(0);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_testimonials', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_testimonials_company_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_testimonials');
    }
}