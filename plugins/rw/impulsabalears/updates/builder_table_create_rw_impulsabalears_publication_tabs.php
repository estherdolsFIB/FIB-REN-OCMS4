<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsPublicationTabs extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_publication_tabs', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('publication_id')->nullable()->unsigned();
            $table->foreign('publication_id')
                    ->references('id')
                    ->on('rw_impulsabalears_publications')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            $table->string('name');
            $table->text('title');
            $table->text('subtitle');
            $table->text('text');
            $table->text('footer');
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_publication_tabs', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_publication_tabs_publication_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_publication_tabs');
    }
}