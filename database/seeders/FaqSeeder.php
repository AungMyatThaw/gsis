<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faq::truncate();

        $faqs = [
            [
                'question' => 'How can I apply for my child?',
                'answer'   => "Please fill in the Registration Form on our website.\nOur office will contact you after we receive it.",
            ],
            [
                'question' => 'Which levels does the school offer?',
                'answer'   => 'We offer Reception, Primary and Secondary levels.',
            ],
            [
                'question' => 'What are the office working hours?',
                'answer'   => 'Our office is open Monday to Friday, 9:00 AM to 5:00 PM.',
            ],
            [
                'question' => 'How can I contact the school?',
                'answer'   => "You can call 09 786738115 or 09 771098582.\nYou can also email gsis@globalstarsis.com.",
            ],
            [
                'question' => 'Where is the school located?',
                'answer'   => 'We are in Kamayut Township, Yangon. The full address is on our Contact Us page.',
            ],
            [
                'question' => 'Can I visit the school before applying?',
                'answer'   => 'Yes. Please contact our office during working hours to arrange a visit.',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
