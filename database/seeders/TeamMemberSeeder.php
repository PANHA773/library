<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Dr. Sovannary Chan',
                'role' => 'Chief Librarian',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAjhwDGBNU2PAhmLtV0L-JMPtiXbCyI1v9Fcue8p58u0k5JhtNESQtsVKOrPENxAqemFxztjLTWscmRxeYov4ANcJJT1f_3FobJCRS4NXdF5r0jqzaL__GTW5YVtvVnUAMdXLG1llpQfgDr8xzKlA6QWF9t71plQ44gq95zE76T3IE1-QTIQLUBVSSnUPBFmJ58r89WhqMcFpbbYpWWTjwIJaHAE6HfaJoCTCZ0paf5zPJYPzxcfwGDsiGduOZMg7pm4cNpcOhyCjXE',
            ],
            [
                'name' => 'Mr. Rathana Keo',
                'role' => 'Digital Infrastructure Director',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD617JJzXUnwoDlPwRBslq53Bac4hAYYYz0fyINIG6IBB3n2bF6XMGQLQHWPeCJQY9Fpz4k0jL0AL0OpbxbgewoMq1KfQAB8I3cXYSJ9xHDAofurel8Gk0l4Z9lfWB9QD6Ch2STEpwJKdFu1PsExn1qEegh9zCqSqcPS_9lRPFYBDoSr9JW7LmuRIqhBd_piY5lPAnwSa1Gam0aNdx--r7tXRaalOTE7lySthdBVXelc5IP3cv2FO_Le71vtPVejYZHt-XCbegwX-ac',
            ],
            [
                'name' => 'Ms. Phary Meas',
                'role' => 'Head of Archives',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDLo5-l8ucQHdwO3ZK0ewFrLP2FREYRhb4mrOc-tCgLI6Bbnfswc8IJB8KXTfIotFCORLtPCH7Krf0wk-TLBusP4o4z6_uRkLY-SOvYaTVHSgpSQXGiD87BoQtybid2x5EFRgKi0ib2-6jvai4DEN6V1Qh5ka_cIxKzar-6iBxEddw1Fp-W4lKH_H4xlTJ5KzSJXNukp4xWsBbd86mXT9Y56ivifBv9Q4jUyuFoEx0sLUlzl1f6b76oBr6_S06k6mwPce7OtjC_R-_u',
            ],
            [
                'name' => 'Mr. Samnang Vann',
                'role' => 'Operations Manager',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAiLmrny6dzP4PxmO5lIH0-HuFs1LEmFlp_ZmKH9eN7E-8Ljhdllgp8bqZrtabZs0K7ehwoXCHdQuYfMds1_4PDBdqNB6zk5uPTSTj2QuDgLedqYYMSwfPIEs2pNBPSd9T9EZl_AFWQvjnudCOTejtgkYnYH7zOxHbxGEFDOxKxCIebAzurnyCmnt9dWl7ybfjf1qTNxh0kKbm-K3XDN56F8930X937OgFMw-nNIEIUdBY77Kflxa2Ow8r0D4ceFfD9kOQUzGFkVYHm',
            ]
        ];

        foreach ($members as $member) {
            \App\Models\TeamMember::create($member);
        }
    }
}
