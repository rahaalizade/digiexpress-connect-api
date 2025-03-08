<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public const PAGES = [
        self::TEXT => "TEXT",
        self::GENERAL => "GENERAL",
        self::HOME => "HOMEPAGE",
        self::JOB => "JOB PAGE",
        self::BLOG => "BLOG MAIN PAGE",
        self::BLOG_DETAIL => "POST PAGE",
        self::PODCAST => "PODCAST MAIN PAGE",
        self::PODCAST_DETAIL => "PODCAST DETAIL PAGE",
        self::STORY => "OUR STORY PAGE",
        self::FORM => "FORM PAGE",
        self::GALLERY => "GALLERY PAGE",
        self::OPERATIONS => "OPERATIONS PAGE",
        self::OPERATION => "OPERATION PAGE",
        self::TEAMS => "TEAMS PAGE",
        self::TEAM => "TEAM PAGE",
        self::ON_BOARDING => "ONLINE ON-BOARDING",
        self::LADDER => "LADDER",
    ];

    public const TEXT = "TEXT";
    public const GENERAL = "GENERAL";
    public const HOME = "HOME";
    public const JOB = "JOB";
    public const BLOG = "BLOG";
    public const BLOG_DETAIL = "BLOG_DETAIL";
    public const PODCAST = "PODCAST";
    public const PODCAST_DETAIL = "PODCAST_DETAIL";
    public const STORY = "STORY";
    public const FORM = "FORM";
    public const GALLERY = "GALLERY";
    public const OPERATIONS = "OPERATIONS";
    public const OPERATION = "OPERATION";
    public const TEAMS = "TEAMS";
    public const TEAM = "TEAM";
    public const ON_BOARDING = "ON_BOARDING";
    public const LADDER = "LADDER";
}
