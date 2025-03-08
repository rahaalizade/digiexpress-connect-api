<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    public const ALL_SECTIONS = [
        Page::GENERAL => [
            "FOOTER_DESCRIPTION" => "Footer Description",
            "FOOTER_LINK_A" => "Footer Link A",
            "FOOTER_LINK_B" => "Footer Link B",
            "BENEFITS" => "Our Benefits",
            "HIRING_PROCESS" => "Hiring Process",
            "VALUES" => "Values Section",
            "OUR_CULTURE" => "Our Culture",
        ],
        Page::TEXT => [
            "HERO_INFO" => "HERO INFO",
            "STORY_TEXT" => "STORY TEXT",
            "NAV" => "NAV",
            "LINKEDIN_LINK" => "LINKEDIN LINK",
            "INSTAGRAM_LINK" => "INSTAGRAM LINK",
            "APARAT_LINK" => "APARAT LINK",
            "FOOTER_TEXT" => "FOOTER TEXT",
            "FOOTER_A_LINKS" => "FOOTER A LINKS",
            "FOOTER_B_LINKS" => "FOOTER B LINKS",
            "TEAMS_INFORMATION" => "Teams Information",
            "OPERATION_INFORMATION" => "Operation Information",
            "PAPER_INFORMATION" => "Paper Information",
            "DIGIEXPRESS_GENERAL_CHART" => "Digiexpress General Chart",
        ],
        Page::HOME => [
            "TOP_SLIDER" => "Home Page Top Slider",
            "SERVICES" => "Services",
            "SPECIAL_BOX" => "Home Special Box (Video)",
            "UNDER_TEAMS_BANNERS" => "Under Teams Banners",
            "UNDER_JOBS_BANNERS" => "Under Jobs Banners",
            "FAQ" => "FAQ",
        ],
        Page::JOB => [],
        Page::BLOG => [
            "BLOG_A_BANNERS" => "Blog A Banners",
            "BLOG_B_BANNERS" => "Blog B Banners",
        ],
        Page::BLOG_DETAIL => [],
        Page::PODCAST => [
            "PODCAST_A_BANNERS" => "Podcast A Banners",
            "PODCAST_B_BANNERS" => "Podcast B Banners",
        ],
        Page::PODCAST_DETAIL => [],
        Page::STORY => [
            "STORY_ITEM" => "Story Items",
        ],
        Page::FORM => [],
        Page::GALLERY => [],
        Page::TEAMS => [],
        Page::OPERATIONS => [],
        Page::ON_BOARDING => [
            "ON_BOARDING_TOP_BANNER" => "On-Boarding Top Banner",
        ],
        Page::LADDER => []
    ];
}
