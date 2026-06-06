<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('site_highlights', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('order')->default(0);
            $table->text('body')->nullable();
            $table->timestamps();
        });

        DB::table('site_highlights')->insert([
            [
                'title' => 'Why Choose Us',
                'order' => 1,
                'body'  => 'हम अपने विद्यार्थियों के प्रति तत्पर, विनम्र एवं संवेदनशील रहेंगे। हम युवा भारत की भाषा बोलेंगे और संवेदनशील बने रहेंगे। हम शिक्षा का वह स्तर बनायेंगे, जो हमारे विद्यार्थियों के सपनों को पूरा कर सके। उत्कृष्टता प्राप्ति के अत्याधुनिक प्रोद्यौगिकी अपनायेंगे।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Our Mission',
                'order' => 2,
                'body'  => 'विद्यार्थी के व्यक्तित्व का बहुआयामी विकास सुनिश्चित करते हुए उसे लक्ष्य तक पहुंचने हेतु काबिल बनाना तथा उसके अन्तर्मन में मानवीय गुणों को विकसित करना।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Our Vision',
                'order' => 3,
                'body'  => 'बौद्धिक, नैतिक और आध्यात्मिक रूप से स्वस्थ और प्रतिबद्ध नागरिकों का एक वर्ग बनाना जो उच्च क्षमता के मानव संसाधन बनेंगे।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('site_highlights');
    }
};
