<?php

namespace App\Services;

class DataService
{
    public static function getPersonalData()
    {
        return config('data.personal');
    }

    public static function getProjects()
    {
        return config('data.projects');
    }

    public static function getExperiences()
    {
        return config('data.experiences');
    }

    public static function getSkills()
    {
        return config('data.skills');
    }

    public static function getCertifications()
    {
        return config('data.certifications');
    }

    public static function getEducation()
    {
        return config('data.education');
    }
}
