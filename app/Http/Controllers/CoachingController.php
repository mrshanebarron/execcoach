<?php

namespace App\Http\Controllers;

class CoachingController extends Controller
{
    private function programs(): array
    {
        return [
            'executive-leadership' => [
                'title' => 'Executive Leadership Coaching',
                'tagline' => 'For C-suite and senior leaders navigating complexity',
                'desc' => 'A rigorous, confidential coaching engagement designed for CEOs, founders, and senior executives who need a thinking partner at the highest level. We work on the challenges no one else in the organization can see — strategic blind spots, leadership presence, stakeholder dynamics, and the loneliness of command.',
                'duration' => '6–12 months',
                'format' => 'Bi-weekly 90-min sessions + async support',
                'price' => '$2,500/month',
                'ideal_for' => ['CEOs and founders scaling beyond $10M', 'C-suite executives in their first 100 days', 'Leaders navigating board dynamics or M&A', 'Executives preparing for public company leadership'],
                'includes' => ['Comprehensive leadership assessment (360° feedback, psychometric profiling)', 'Bi-weekly deep-dive coaching sessions', 'Unlimited async messaging for real-time decisions', 'Quarterly stakeholder alignment reviews', 'Access to executive peer network events'],
                'outcomes' => ['Clearer strategic thinking under pressure', 'Stronger executive presence and board communication', 'Better talent decisions and team architecture', 'Sustainable high performance without burnout'],
            ],
            'emerging-leaders' => [
                'title' => 'Emerging Leaders Program',
                'tagline' => 'For high-potential managers stepping into senior roles',
                'desc' => 'The leap from manager to director — or director to VP — is where most careers stall. This program is designed for the leaders your organization can\'t afford to lose. We build the strategic thinking, executive communication, and political awareness that separate good managers from great leaders.',
                'duration' => '4–6 months',
                'format' => 'Bi-weekly 60-min sessions',
                'price' => '$1,500/month',
                'ideal_for' => ['Directors being groomed for VP or C-suite', 'Technical leaders transitioning to people leadership', 'Managers leading increasingly complex teams', 'High-performers who need to develop strategic thinking'],
                'includes' => ['Leadership style assessment and development plan', 'Bi-weekly coaching sessions focused on real challenges', 'Leadership communication toolkit', 'Stakeholder mapping and influence strategy', 'Program completion report for sponsors'],
                'outcomes' => ['Confidence in executive-level conversations', 'Ability to lead through ambiguity', 'Stronger cross-functional influence', 'Clear path to the next level'],
            ],
            'team-alignment' => [
                'title' => 'Team Alignment Intensive',
                'tagline' => 'For leadership teams building cohesion and clarity',
                'desc' => 'When a leadership team is misaligned, the entire organization feels it. This intensive works with your leadership team to surface the unspoken dynamics, clarify shared priorities, and build the trust required for real collaboration at the top.',
                'duration' => '3 months',
                'format' => 'Monthly full-day sessions + individual coaching',
                'price' => 'Custom pricing',
                'ideal_for' => ['Newly formed leadership teams', 'Teams navigating rapid growth or restructuring', 'Post-merger integration teams', 'Teams with persistent conflict or silos'],
                'includes' => ['Team diagnostic assessment', 'Three full-day facilitated sessions', 'Individual coaching sessions for each team member', 'Shared operating agreements and accountability framework', 'Follow-up assessment at 90 days'],
                'outcomes' => ['Shared language and decision-making framework', 'Reduced friction in cross-functional work', 'Honest, productive disagreement', 'Measurable improvement in team effectiveness scores'],
            ],
            'career-transition' => [
                'title' => 'Career Transition Coaching',
                'tagline' => 'For executives navigating pivots, exits, or reinvention',
                'desc' => 'Leaving a role — whether by choice or circumstance — is one of the most disorienting experiences in an executive\'s career. This program helps you process the ending, clarify what\'s next, and build the strategy and confidence to step into your next chapter.',
                'duration' => '3–6 months',
                'format' => 'Weekly 60-min sessions',
                'price' => '$1,800/month',
                'ideal_for' => ['Executives exiting a long-tenure role', 'Founders post-acquisition or exit', 'Leaders pivoting industries or functions', 'Executives returning after sabbatical or personal leave'],
                'includes' => ['Career narrative and identity work', 'Weekly coaching sessions', 'Market positioning and networking strategy', 'Interview preparation and negotiation coaching', 'Access to executive placement network'],
                'outcomes' => ['Clarity on what you want (not just what you\'re qualified for)', 'Compelling career narrative for the market', 'Strategic networking plan', 'Confidence through a period of uncertainty'],
            ],
        ];
    }

    public function index()
    {
        $programs = $this->programs();

        return view('coaching.index', compact('programs'));
    }

    public function show(string $slug)
    {
        $programs = $this->programs();

        if (!isset($programs[$slug])) {
            abort(404);
        }

        $program = $programs[$slug];
        $program['slug'] = $slug;

        $others = collect($programs)->except($slug)->take(3)->all();

        return view('coaching.show', compact('program', 'others'));
    }
}
