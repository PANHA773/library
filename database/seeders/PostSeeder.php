<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'បណ្ណាល័យឌីជីថល៖ ការផ្លាស់ប្តូរការសិក្សាក្នុងយុគសម័យទំនើប',
                'abstract' => 'ការវិវឌ្ឍនៃបច្ចេកវិទ្យាបានផ្លាស់ប្តូររបៀបដែលយើងទទួលបានព័ត៌មាន។ ស្វែងយល់ពីរបៀបដែល PBSU Digital Library កំពុងនាំយកធនធានសិក្សាដ៏សំបូរបែបមកកាន់ដៃសិស្សានុសិស្ស។',
                'author_name' => 'ស៊ឹម វឌ្ឍនៈ',
                'published_at' => '2024-10-10 00:00:00',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDmNKub7Lfn1T2UgFpelpB5hFfKiftMOLL8ctF_PBOORva6Mre67rBqmXyY4Sg493uAznQ-ceCNx9-3jmdlOB0PTaWoI9F7z7WD66mAOllTYxiijk6zajawUjWGb3uc-PsuoSZssfn9Ues6dKe1ipubjJA5oF88XGMNksorjTPevFtnAeRB2BOL5ABJpKvO18QSH-DHhnWBrqgf2a6_jdnRXcG52_M0stxwbH5HjVo4hcZ7hOUmy5h6d44t-zovOqoBZSBlUq7mTpNT',
                'tags' => ['អត្ថបទពិសេស'],
                'is_featured' => true,
            ],
            [
                'title' => 'គន្លឹះក្នុងការស្រាវជ្រាវតាមប្រព័ន្ធអ៊ីនធឺណិតឱ្យមានប្រសិទ្ធភាព',
                'abstract' => 'តើអ្នកដឹងទេថា ការប្រើប្រាស់ពាក្យគន្លឹះត្រឹមត្រូវអាចជួយឱ្យការស្រាវជ្រាវរបស់អ្នកចំណាយពេលតិច និងទទួលបានលទ្ធផលល្អ?',
                'author_name' => 'កញ្ញា សុភា',
                'published_at' => '2024-10-08 00:00:00',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBf1dfi6E5tMCVZg95GeBAALWUIBTJyqVQEtuyYYsIpd4aZoyZRm5_OTxN3ptw2WlZItjAEMRjpVQKiVphshTj5Or7fYp6W-x17QSEJQ0QjoR6nzgc8Fml9bpEu2Ai_7npn-g4bhroSD42R-tMkIBd7VPQ14r4Z61aRt_BSDBhiVuXtBudDVwHSdFT9wdzGfAactOiGn32UUZd5y7sa7-IsANJJpzPhaASnAu6Rk1d1SEu4t2gWjD4NDbghaoVUSIEIPONSk773IDYL',
                'tags' => ['Study Tips'],
            ],
            [
                'title' => 'ការថែរក្សាសាស្ត្រាស្លឹករឹតតាមរយៈបច្ចេកវិទ្យាឌីជីថល',
                'abstract' => 'គម្រោងថ្មីរបស់បណ្ណាល័យក្នុងការរក្សាទុកឯកសារប្រវត្តិសាស្ត្រខ្មែរឱ្យនៅគង់វង្សសម្រាប់កូនចៅជំនាន់ក្រោយតាមរយៈការថតចម្លងជាឌីជីថល។',
                'author_name' => 'ចាន់ ធារ៉ា',
                'published_at' => '2024-10-05 00:00:00',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCZ14MunkT3FiyyOta0t9ThYlNK9o8uZA8XR4j9YCaHHakhjaudmyvEIEChsbzu5x67AMM4iuo4fKh4N4HAiXMdxWCKNU18fZJ1MpcglDFlf8e9Fc7_tOIWqQ3waC98Rzs6_xGgcbJq7sJGvafxX0FFvE5XKF_oCsHOz6quCieUdfvjETwZL7XKuaxjgGH5zKvRgUdWsNTL8qMjILP7hosHRrwVsrgERplUICxd0IkzuHH6a1OZH_1tdLXrQeLydB-b8NNIFZu0lFA4',
                'tags' => ['History'],
            ],
            [
                'title' => 'បណ្តាញបណ្ណាល័យសកល៖ ការភ្ជាប់ទំនាក់ទំនងរវាងនិស្សិត',
                'abstract' => 'ស្វែងយល់ពីរបៀបដែល PBSU កំពុងសហការជាមួយបណ្ណាល័យល្បីៗលើពិភពលោក ដើម្បីផ្តល់ឱកាសកាន់តែទូលំទូលាយដល់សិស្ស។',
                'author_name' => 'មាស វាសនា',
                'published_at' => '2024-10-01 00:00:00',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCJ0IrWnZ39KE5nDjOErfZOdDaBEC4QXZ84lRf3GL2IfEWtmQ71-oBVAoa4k19wgdY79aFopMemD8y1VJT4WJ972fKetNj79Jf31GkIdzspZiiSznNX9yU2g8CzRc22nX0oNEEms0vykO_qkpp7Gus7BX41oqBl1TafOzg6kZfCCVxAFLEvxKQN1q8BtLieMVuD_CFRR5Uucvrx4yzUE3n5mKknXEBO55BSURO86EV5opThl18ZwCXE2LfywkUdN8PK1uxjHrCDhoNK',
                'tags' => ['Network'],
            ],
            [
                'title' => 'កម្មវិធីទូរស័ព្ទថ្មី៖ បណ្ណាល័យនៅក្នុងហោប៉ៅរបស់អ្នក',
                'abstract' => 'បទពិសោធន៍ថ្មីស្រឡាងជាមួយកម្មវិធី PBSU App ដែលអនុញ្ញាតឱ្យអ្នកអានសៀវភៅបានគ្រប់ពេលវេលា និងគ្រប់ទីកន្លែង។',
                'author_name' => 'ស៊ឹម វឌ្ឍនៈ',
                'published_at' => '2024-09-28 00:00:00',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAA44ERicW9PG59kA6MEu0IjsXfYfbb3N6kX8D3pvkILQUyHuSpKN_kGcnZqrPDOT9Tnw1kF7Oslzk9p9gaN09UwDKBzkLAQt8l0M6FshDfJl2Vx_aGk_RAEuOYQxrkkvm1_nlblJYtiBtZF5D2_u_CnFI3uqsZDfDv5IGCN76VPTCOKN9JH4ciDd6SiN-yMefHE9FfbfyghNoyl5H72E4xjPUJEjrZjnzG_olILE5tR3YbOgv5CK9D-ACJKfyc4Se_C0YUy6NkK-ic',
                'tags' => ['Tech'],
            ],
            [
                'title' => 'តួនាទីនៃបញ្ញាសិប្បនិម្មិត (AI) ក្នុងការសិក្សាស្រាវជ្រាវ',
                'abstract' => 'AI មិនមែនជាការគំរាមកំហែងដល់ការអប់រំនោះទេ ប៉ុន្តែវាគឺជាឧបករណ៍ដ៏មានឥទ្ធិពលប្រសិនបើយើងដឹងពីវិធីប្រើប្រាស់វាដោយត្រឹមត្រូវ និងមានក្រមសីលធម៌។',
                'published_at' => '2024-09-25 00:00:00',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAdL6SpOUoHMTTVFs2UCnVpzh7EB1cBI6WubsnHfG4SNcV8gn8LXWhjxtxFl6k87iDphs42fyxSLQ03bOvVxXuRl_eDHKu6HJPpmBnGSketoDZ0TT-CHAreAs7j3ISS8a9qSnnWD3MzVunasYx1x6KeV7BXgeyEUjaHMO9SYmqpS6S05CDOP0xM55LkPdB3Jjnet1InRGcuOHktonaDOJ-PFVWbN9QP9YGHUnhUFAYfuvBynePSAxwK7Pci-8rRbgGQePF4CcVEa_Wl',
                'tags' => ['ស្វែងយល់បន្ថែម'],
                'is_featured' => true,
            ],
        ];

        foreach ($posts as $post) {
            \App\Models\Post::create($post);
        }
    }
}
