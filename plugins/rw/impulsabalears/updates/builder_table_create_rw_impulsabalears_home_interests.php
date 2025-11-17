<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsHomeInterests extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_home_interests', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title');
            $table->string('page');
            $table->string('link');
            $table->integer('pdf_id')->nullable()->unsigned();
            $table->foreign('pdf_id')
                    ->references('id')
                    ->on('rw_impulsabalears_pdfs')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->integer('link_name_id')->unsigned();
            $table->foreign('link_name_id')
                    ->references('id')
                    ->on('rw_impulsabalears_card_link_names')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->boolean('is_active')->default(1);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_home_interests', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_home_interests_link_name_id_foreign');
            $table->dropForeign('rw_impulsabalears_home_interests_pdf_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_home_interests');
    }
}
