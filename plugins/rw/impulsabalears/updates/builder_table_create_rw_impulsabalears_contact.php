<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsContact extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_contact_mails', function ($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->string('surnames');
            $table->string('company');
            $table->string('position');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->integer('subject_id');
            $table->text('message');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_contact_mails');
    }
}
