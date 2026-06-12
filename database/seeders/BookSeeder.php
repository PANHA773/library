<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'cover_type' => 'main',
                'title' => 'មូលដ្ឋានគ្រឹះនៃភាពជាអ្នកដឹកនាំ',
                'author_name' => 'អ្នកជំនាញ',
                'description' => 'ស្វែងយល់ពីរបៀបដឹកនាំក្នុងសម័យកាលឌីជីថលថ្មីនេះជាមួយអ្នកជំនាញល្បីៗ។',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBJFFl6pAxowHpfjiqpEUQS71sLVc4IJPoUZM9EYohMWJLf3HEwYeR1Eh1LqooWiYlR5ZUN_g7m7zUcJAxcWIizEIQH0S1yEH62z_59RoESVRG5dsyjk74rOULOBHmXB_4EOhwpFtOaIuSH_SdA0HmZx28EK8mTyojVfEIYIv05QY6aOOqfzPaf7u0zErFdBzRmd8A4QrABA_IBCRyMttWSphZKC2WQ4rQ4USf4r5LCWELg0zL7Um1TfWPr2pMgRSiEU2AK82muI7kz',
                'tags' => ['ការជ្រើសរើសប្រចាំខែ'],
            ],
            [
                'cover_type' => 'secondary',
                'title' => 'វិទ្យាសាស្ត្រទិន្នន័យ',
                'author_name' => 'បណ្ឌិត. ចាន់ សិរី',
                'description' => '',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEhNFBoKCT9Eioj7b6joQqtPHB6xtZqgGEeCILzxJtSkPn1bOjGvHvDfSYYhszqCfstLyAzBtq4ANKN3c-ECqx9r2TLLz_pFx8XtMhS0_WivmSR91y38bwwTxsgNke7diybjFMtbW1hMj8nh988w_14tcsm6R_TwEB-D5Vh574qOdWnnOdybJo8640-jXWscAKlxsBzxrHUrFpwDYqlnR_VN0z2L-Plke19dxW8qqOawFJ95LUq004NSjZ8xRA_0UKbgpBRIJ7MEfC',
            ],
            [
                'cover_type' => 'secondary',
                'title' => 'ប្រវត្តិសាស្ត្រខ្មែរទំនើប',
                'author_name' => 'លោក ហេង វាសនា',
                'description' => '',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC23io-B1zpuuE5qIBWmxi64Aocin-QXBs84J-OiTyOG0Q6mAyywOpyneR0gpsK_0bcU9RGcSD_HWx8NppLTqxj_pUsqB4ybEL943gvZK7XcgpEP0780W8MrasUGwiz5VkmiWZwo22IqbDwfywhPqOSBG1SRMCzq9sJrbaVPDkgFYnyyyjZRiWbITfS3lF4_7DwpGLu3iwB786BmgiKWl5SbM9KGqnbJJqOjhuERqmVr-mdJK6QySaxN5hmVm-PrXnGTeasW0TeTVhs',
            ],
            [
                'cover_type' => 'arrival',
                'title' => 'សេដ្ឋកិច្ចកម្ពុជា ២០២៤',
                'author_name' => 'អ្នកស្រាវជ្រាវ',
                'description' => 'វិភាគស៊ីជម្រៅលើនិន្នាការសេដ្ឋកិច្ចថ្មីបំផុតក្នុងតំបន់អាស៊ាន។',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA0_ITG4q23RMmQgMTdRvVcHyKwIYyH1UcCn4ArMceP7n5vnWEl73i4vE0dhk71pXpeWz0G_56J6m-p1aFc_fZgZLxkYIlasZM9nVg0c6eRewzw870CeFdqQT3TcF2vXzlde7AY4oBtyUGgquUawZ17X2kMAvZ5vq94yh_ANzeb2wOySssBtZbIjrAssVLJhI0-LdmuELEkBNWx_3Rb8OumMu92KOIWxBcJKLduFYG4ydzKupk3A5M667LBtSg8FC7HiUmL5Rw52xce',
                'tags' => ['មកដល់ថ្មី'],
            ],
            [
                'title' => 'The Chronicles of Ancient Angkor: A Digital Archive',
                'author_name' => 'Dr. Sovannarith Meas',
                'author_title' => 'Professor of Archaeology, PBSU',
                'author_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD-2YdOhtMVot4H4ymERTAbGmGU2sZ8Ow1rjDyHgFkMTwDcFj2mJC5Zqzrjqqol6tNuL-AfmSFtjiT6hKmHQFsJGTZamnItfzeWkzYWjHSKN0OfFlrbaLGv052Zu1wdFjZcDXWXurAvP9UQ91vic1so0L9B_pGS2e2uBTZTmSnf_qalTBdYd8oD15P_Gyk-awSogAGVtBAioLn_5P2mPrDRfZW4pkZwdayt-SgOrBzBOQMnUzZIEPx8weuQlT5dt0FS2kZxprvhdriG',
                'abstract' => 'This comprehensive volume explores the architectural and societal evolution of the Khmer Empire during its zenith. Drawing from recently digitized inscriptions and advanced LiDAR mapping data, Dr. Meas provides a revolutionary perspective on the urban planning of Angkor Wat and its surrounding temple complexes.',
                'publication_year' => 2023,
                'isbn' => '978-0-123456-78-9',
                'language' => 'English, Khmer',
                'pages' => 428,
                'publisher' => 'PBSU Press',
                'format' => 'Digital PDF, ePub',
                'rating' => 4.9,
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBL7FVkZ0bLvGeweFXbSJSI7RjakTQyxohyD47F3D8damWSzZ7hV_bWL5B36w3WOFQJiZSVmJGbAHE6VZQsJ2CO__NvEPqXQDEXflduJVsZPtLNltywig2hL7H9vwC5N3zjjtrQIm3R9n2wcqdUiBj5oKhFPbkfudzAGanR5wlAjPLq_lG9IuTD9N27jxgl-zgndwEO8Fy-VTn4s0z38qoV-FiY42YPDoLQ8lUGMLlqLzTaLwfzMkeXvV1CqACZiiLXfEa7b_8zp2ij',
                'tags' => ['History', 'Archaeology', 'SE Asia'],
            ]
        ];

        foreach ($books as $book) {
            \App\Models\Book::create($book);
        }
    }
}
