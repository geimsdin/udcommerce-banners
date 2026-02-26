<?php

namespace Unusualdope\BannerManager\Database\Seeders;

use Illuminate\Database\Seeder;
use Unusualdope\BannerManager\Models\BannerGroup;
use Unusualdope\BannerManager\Models\Banner;
use Unusualdope\BannerManager\Models\BannerTranslation;

class BannerManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Homepage Hero Banner Group
        $heroGroup = BannerGroup::create([
            'name' => 'Homepage Hero',
            'slug' => 'homepage-hero',
            'description' => 'Hero section banners for the homepage',
            'is_active' => true,
        ]);

        // Create a banner for the hero group
        $heroBanner = Banner::create([
            'banner_group_id' => $heroGroup->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Italian translation
        BannerTranslation::create([
            'banner_id' => $heroBanner->id,
            'locale' => 'it',
            'title' => 'Benvenuti in Donòri',
            'description' => 'Scopri la nostra linea di cosmetici naturali dalla foglia di ulivo',
            'image' => 'images/donori/banner-hero.jpg',
            'link_url' => '/prodotti',
            'button_text' => 'Scopri i Prodotti',
            'alt_text' => 'Banner hero Donòri',
        ]);

        // English translation
        BannerTranslation::create([
            'banner_id' => $heroBanner->id,
            'locale' => 'en',
            'title' => 'Welcome to Donori',
            'description' => 'Discover our natural cosmetics from olive leaf',
            'image' => 'images/donori/banner-hero.jpg',
            'link_url' => '/en/products',
            'button_text' => 'Discover Products',
            'alt_text' => 'Donori hero banner',
        ]);

        // Create Sidebar Banner Group
        $sidebarGroup = BannerGroup::create([
            'name' => 'Sidebar Banners',
            'slug' => 'sidebar',
            'description' => 'Banners for the sidebar section',
            'is_active' => true,
        ]);

        // Create a sidebar banner
        $sidebarBanner = Banner::create([
            'banner_group_id' => $sidebarGroup->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Italian translation
        BannerTranslation::create([
            'banner_id' => $sidebarBanner->id,
            'locale' => 'it',
            'title' => 'Offerta Speciale',
            'description' => 'Sconto del 20% su tutti i prodotti',
            'image' => 'images/donori/banner-sidebar.jpg',
            'link_url' => '/offerte',
            'button_text' => 'Scopri l\'Offerta',
            'alt_text' => 'Banner offerta speciale',
        ]);

        // English translation
        BannerTranslation::create([
            'banner_id' => $sidebarBanner->id,
            'locale' => 'en',
            'title' => 'Special Offer',
            'description' => '20% discount on all products',
            'image' => 'images/donori/banner-sidebar.jpg',
            'link_url' => '/en/offers',
            'button_text' => 'Discover Offer',
            'alt_text' => 'Special offer banner',
        ]);

        $this->command->info('Banner manager seeded successfully!');
        $this->command->info('You can now use: @cmsbanner("homepage-hero") or @cmsbanner("sidebar")');
    }
}
