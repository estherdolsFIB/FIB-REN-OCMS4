<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsHomeCards extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_home_cards', function($table)
        {
            $table->integer('link_name_id')->unsigned()->nullable();
            $table->foreign('link_name_id')
                ->references('id')
                ->on('rw_impulsabalears_card_link_names')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('link', 191)->nullable()->change();
            $table->integer('pdf_id')->nullable()->change();
            $table->string('page', 191)->nullable()->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_home_cards', function($table)
        {
            $table->dropForeign('rw_impulsabalears_home_cards_link_name_id_foreign');
            $table->dropColumn('link_name_id');
            $table->string('link', 191)->nullable(false)->change();
            $table->integer('pdf_id')->nullable(false)->change();
            $table->string('page', 191)->nullable(false)->change();
        });
    }
}