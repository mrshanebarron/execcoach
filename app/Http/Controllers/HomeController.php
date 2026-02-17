<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            ['value' => '500+', 'label' => 'Leaders Coached'],
            ['value' => '15', 'label' => 'Years Experience'],
            ['value' => '92%', 'label' => 'Client Retention'],
            ['value' => '40+', 'label' => 'Organizations Served'],
        ];

        $programs = [
            ['slug' => 'executive-leadership', 'title' => 'Executive Leadership', 'tagline' => 'For C-suite and senior leaders navigating complexity', 'icon' => 'crown'],
            ['slug' => 'emerging-leaders', 'title' => 'Emerging Leaders', 'tagline' => 'For high-potential managers stepping into senior roles', 'icon' => 'arrow-up'],
            ['slug' => 'team-alignment', 'title' => 'Team Alignment', 'tagline' => 'For leadership teams building cohesion and clarity', 'icon' => 'users'],
            ['slug' => 'career-transition', 'title' => 'Career Transition', 'tagline' => 'For executives navigating pivots, exits, or reinvention', 'icon' => 'compass'],
        ];

        $testimonials = [
            ['text' => 'Alden helped me see the patterns I was blind to. Within six months, I had restructured my leadership team and our revenue grew 40%.', 'name' => 'Sarah Chen', 'role' => 'CEO, NovaTech Solutions'],
            ['text' => 'The clarity I gained through coaching changed how I lead. I went from reactive to strategic, and my team felt the difference immediately.', 'name' => 'Marcus Williams', 'role' => 'VP Engineering, Meridian Health'],
            ['text' => 'Working with Alden was the single best investment I made in my career. He asks the questions you don\'t want to answer — and that\'s exactly the point.', 'name' => 'Elena Vasquez', 'role' => 'COO, Verdant Capital'],
        ];

        $featured = [
            ['slug' => 'ceo-turnaround', 'title' => 'From Burnout to Breakthrough', 'client' => 'Tech CEO', 'result' => '40% revenue growth in 12 months', 'industry' => 'Technology'],
            ['slug' => 'team-transformation', 'title' => 'Rebuilding a Fractured Team', 'client' => 'Healthcare VP', 'result' => 'Employee satisfaction up 35 points', 'industry' => 'Healthcare'],
        ];

        return view('pages.home', compact('stats', 'programs', 'testimonials', 'featured'));
    }
}
