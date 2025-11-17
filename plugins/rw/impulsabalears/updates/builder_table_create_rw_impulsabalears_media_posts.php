<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsMediaPosts extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_media_posts', function ($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('classification_id')->nullable()->unsigned();
            $table->foreign('classification_id')
                        ->references('id')
                        ->on('rw_impulsabalears_media_classification')
                        ->onDelete('cascade')
                        ->onUpdate('cascade');
            $table->integer('type_id')->nullable()->unsigned();
            $table->foreign('type_id')
                        ->references('id')
                        ->on('rw_impulsabalears_media_types')
                        ->onDelete('cascade')
                        ->onUpdate('cascade');
            $table->integer('media_id')->nullable()->unsigned();
            $table->foreign('media_id')
                        ->references('id')
                        ->on('rw_impulsabalears_medias')
                        ->onDelete('cascade')
                        ->onUpdate('cascade');
            $table->string('title');
            $table->string('author')->nullable();
            $table->text('content')->nullable();
            $table->string('timing')->nullable();
            $table->string('link');
            $table->date('published_at');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_media_posts', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_media_posts_classification_id_foreign');
            $table->dropForeign('rw_impulsabalears_media_posts_type_id_foreign');
            $table->dropForeign('rw_impulsabalears_media_posts_media_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_media_posts');
    }
}
