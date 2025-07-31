<?php

namespace App\Http\Controllers;

use App\Services\DataService;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $personalData = DataService::getPersonalData();
        $experiences = DataService::getExperiences();
        $projects = DataService::getProjects();
        $skills = DataService::getSkills();
        $certifications = DataService::getCertifications();
        $education = DataService::getEducation();

        return view('home', compact(
            'personalData',
            'experiences',
            'projects',
            'skills',
            'certifications',
            'education'
        ));
    }
}
