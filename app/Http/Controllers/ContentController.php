<?php

namespace App\Http\Controllers;

class ContentController extends Controller
{
    public function about()
    {
        $credentials = [
            'ICF Professional Certified Coach (PCC)',
            'Marshall Goldsmith Stakeholder Centered Coaching',
            'Hogan Assessment Certified',
            'MBA, Stanford Graduate School of Business',
            'BA Psychology, UC Berkeley',
        ];

        $experience = [
            ['years' => '2010–2015', 'role' => 'VP People & Culture', 'company' => 'Stripe (early stage)', 'desc' => 'Built the leadership development function from scratch during Stripe\'s hypergrowth phase.'],
            ['years' => '2015–2018', 'role' => 'Chief of Staff to CEO', 'company' => 'Asana', 'desc' => 'Partnered directly with the CEO on organizational design, executive hiring, and culture.'],
            ['years' => '2018–present', 'role' => 'Executive Coach & Leadership Consultant', 'company' => 'Independent Practice', 'desc' => 'Coaching CEOs, founders, and senior leaders at companies from Series A to Fortune 500.'],
        ];

        $values = [
            ['title' => 'Radical Honesty', 'desc' => 'Growth starts with truth. I will always tell you what you need to hear, not what you want to hear.'],
            ['title' => 'Evidence Over Intuition', 'desc' => 'I use validated assessments, 360° feedback, and data to ground our work — not just instinct.'],
            ['title' => 'Confidentiality', 'desc' => 'What happens in coaching stays in coaching. Full stop. Your trust is the foundation of everything.'],
            ['title' => 'Sustainable Performance', 'desc' => 'I don\'t help you sprint harder. I help you build a leadership practice you can sustain for decades.'],
        ];

        return view('pages.about', compact('credentials', 'experience', 'values'));
    }

    public function booking()
    {
        $slots = [
            ['day' => 'Monday', 'times' => ['9:00 AM', '10:30 AM', '1:00 PM', '2:30 PM']],
            ['day' => 'Tuesday', 'times' => ['9:00 AM', '10:30 AM', '1:00 PM', '2:30 PM', '4:00 PM']],
            ['day' => 'Wednesday', 'times' => ['9:00 AM', '10:30 AM']],
            ['day' => 'Thursday', 'times' => ['9:00 AM', '10:30 AM', '1:00 PM', '2:30 PM', '4:00 PM']],
            ['day' => 'Friday', 'times' => ['9:00 AM', '10:30 AM']],
        ];

        $sessionTypes = [
            ['name' => 'Discovery Call', 'duration' => '30 min', 'price' => 'Free', 'desc' => 'A confidential conversation to explore whether coaching is the right investment for you right now.'],
            ['name' => 'Single Session', 'duration' => '90 min', 'price' => '$450', 'desc' => 'A focused deep-dive on one challenge. Ideal for leaders who need clarity on a specific decision.'],
            ['name' => 'Leadership Assessment', 'duration' => '2 hours', 'price' => '$800', 'desc' => 'Comprehensive assessment including 360° feedback debrief, psychometric analysis, and development plan.'],
        ];

        return view('pages.booking', compact('slots', 'sessionTypes'));
    }

    public function blog()
    {
        $posts = [
            ['slug' => 'the-loneliness-of-command', 'title' => 'The Loneliness of Command', 'excerpt' => 'Every CEO I\'ve coached has said some version of the same thing: "I can\'t talk to anyone about this." Here\'s why that\'s dangerous — and what to do about it.', 'date' => 'Feb 12, 2026', 'category' => 'Leadership', 'read_time' => '6 min'],
            ['slug' => 'first-100-days', 'title' => 'Your First 100 Days: A Framework', 'excerpt' => 'The transition into a new executive role is the highest-leverage period of your tenure. Most leaders waste it. Here\'s a better approach.', 'date' => 'Jan 28, 2026', 'category' => 'Transitions', 'read_time' => '8 min'],
            ['slug' => 'delegation-is-not-abdication', 'title' => 'Delegation Is Not Abdication', 'excerpt' => 'The most common mistake I see in growing leaders: confusing letting go with giving up. Real delegation requires more involvement, not less.', 'date' => 'Jan 14, 2026', 'category' => 'Management', 'read_time' => '5 min'],
            ['slug' => 'when-to-fire-yourself', 'title' => 'When to Fire Yourself', 'excerpt' => 'The hardest question a founder can ask: Am I still the right person to lead this company? Here are the signs — and what comes after.', 'date' => 'Dec 30, 2025', 'category' => 'Founders', 'read_time' => '7 min'],
            ['slug' => 'the-myth-of-work-life-balance', 'title' => 'The Myth of Work-Life Balance', 'excerpt' => 'Balance implies equal weight. But leadership isn\'t balanced — it\'s integrated. Here\'s a more honest framework for sustainable high performance.', 'date' => 'Dec 16, 2025', 'category' => 'Performance', 'read_time' => '6 min'],
        ];

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug)
    {
        $posts = [
            'the-loneliness-of-command' => [
                'title' => 'The Loneliness of Command',
                'date' => 'Feb 12, 2026',
                'category' => 'Leadership',
                'read_time' => '6 min',
                'content' => [
                    'Every CEO I\'ve coached — without exception — has said some version of the same thing in our first session: "I can\'t talk to anyone about this."',
                    'Not their board. Not their leadership team. Not their spouse. There are thoughts, fears, and doubts that live exclusively in the CEO\'s head, and the weight of carrying them alone is the hidden cost of command.',
                    'The loneliness isn\'t about being alone. Most CEOs are surrounded by people all day. It\'s about having no one who can hold the full picture with you — someone who understands the strategic complexity, the emotional weight, and the personal stakes simultaneously.',
                    'This is why executive coaching exists. Not because CEOs lack competence. But because the job, by design, isolates you from the kind of honest, unfiltered thinking partnership that everyone else in the organization has access to.',
                    'Your VP of Engineering can vent to their peers. Your CFO can test ideas with their team. You can\'t. Every word you say carries organizational weight. A casual concern becomes a company-wide panic. A hypothetical question becomes a strategic signal.',
                    'The solution isn\'t to share more broadly — it\'s to have one relationship where you can think out loud without consequences. Where the person across the table has no agenda except your clarity.',
                    'If you\'re carrying something you can\'t put down, it might be time to find someone who can hold it with you.',
                ],
            ],
            'first-100-days' => [
                'title' => 'Your First 100 Days: A Framework',
                'date' => 'Jan 28, 2026',
                'category' => 'Transitions',
                'read_time' => '8 min',
                'content' => [
                    'The first 100 days of an executive role are the highest-leverage period of your entire tenure. Every conversation, every decision, every thing you choose NOT to do — it all sets the foundation for the years ahead.',
                    'Most leaders waste this period by trying to prove themselves. They make big changes too fast, signal that the previous leader did everything wrong, and optimize for looking decisive rather than being thoughtful.',
                    'Here\'s a framework I use with every leader in transition:',
                    'Days 1-30: Listen. Meet every stakeholder. Ask the same five questions. Map the organization as it actually is, not as the org chart suggests. Your only job is to understand.',
                    'Days 30-60: Diagnose. Now that you\'ve listened, what patterns emerged? Where are the real bottlenecks? What does the organization believe about itself — and is it true? Share your observations with trusted advisors.',
                    'Days 60-90: Act. Choose 2-3 meaningful changes. Not more. Make them visible. Explain the reasoning. Let people see how you think, not just what you decide.',
                    'Days 90-100: Reflect. What have you learned? What would you do differently? Write it down. This reflection becomes the foundation for your first-year strategy.',
                    'The leaders who get this right don\'t move faster — they move with more intention.',
                ],
            ],
            'delegation-is-not-abdication' => [
                'title' => 'Delegation Is Not Abdication',
                'date' => 'Jan 14, 2026',
                'category' => 'Management',
                'read_time' => '5 min',
                'content' => [
                    'Here\'s the pattern I see constantly: A leader gets feedback that they\'re a micromanager. So they overcorrect. They stop checking in. They stop asking questions. They call it "empowerment."',
                    'Then things go wrong. And they say: "I delegated, but they couldn\'t handle it."',
                    'No. You didn\'t delegate. You abdicated. And there\'s a massive difference.',
                    'Delegation means transferring ownership of the outcome while maintaining accountability for the result. It requires MORE communication, not less. More clarity on expectations. More check-ins at the right cadence. More coaching when things go sideways.',
                    'Abdication is throwing something over the wall and hoping for the best. It feels like trust, but it\'s actually avoidance — avoiding the hard work of teaching, coaching, and building systems that enable independence.',
                    'The best delegators I\'ve coached share three habits: they define success clearly upfront, they establish a check-in cadence before starting (not after problems emerge), and they debrief every major outcome — good or bad.',
                    'Delegation is a skill. And like every skill, it requires practice, feedback, and refinement.',
                ],
            ],
        ];

        if (!isset($posts[$slug])) {
            abort(404);
        }

        $post = $posts[$slug];
        $post['slug'] = $slug;

        return view('blog.show', compact('post'));
    }

    public function contact()
    {
        $faqs = [
            ['q' => 'How do I know if coaching is right for me?', 'a' => 'Coaching works best when you\'re facing a challenge that matters, you\'re willing to be honest about your role in it, and you\'re ready to do the work. A discovery call is the best way to explore this.'],
            ['q' => 'What\'s the difference between coaching and consulting?', 'a' => 'Consultants give you answers. Coaches help you find your own. I don\'t tell you what to do — I help you think more clearly about what you already know.'],
            ['q' => 'Do you work with organizations or individuals?', 'a' => 'Both. I work with individual executives through 1:1 coaching and with leadership teams through the Team Alignment program. Many engagements are sponsor-funded by the organization.'],
            ['q' => 'What is your cancellation policy?', 'a' => 'Sessions can be rescheduled with 24 hours notice. Monthly coaching commitments require 30 days notice to conclude.'],
        ];

        return view('pages.contact', compact('faqs'));
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }
}
