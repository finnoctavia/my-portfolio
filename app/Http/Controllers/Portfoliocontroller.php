<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    // -------------------------------------------------------
    // HOME PAGE
    // -------------------------------------------------------
    public function home()
    {
        return view('pages.home');
    }

    // -------------------------------------------------------
    // ABOUT PAGE
    // -------------------------------------------------------
    public function about()
    {
        return view('pages.about');
    }

    // -------------------------------------------------------
    // PROJECTS PAGE
    // -------------------------------------------------------
    public function projects()
    {
        // Add your real projects here
        $projects = [
            [
                'title'       => 'E-Commerce Platform',
                'description' => 'A full-stack online store built with Laravel, featuring cart management, Stripe payments, and an admin dashboard.',
                'image'       => 'images/project1.jpg',
                'tech'        => ['Laravel', 'MySQL', 'TailwindCSS', 'Stripe'],
                'github'      => 'https://github.com/finnoctavia/ecommerce',
                'demo'        => 'https://finnoctavia.github.io/ecommerce',
            ],
            [
                'title'       => 'Task Manager App',
                'description' => 'A productivity app with drag-and-drop boards, real-time notifications, and team collaboration features.',
                'image'       => 'images/project2.jpg',
                'tech'        => ['Laravel', 'Vue.js', 'Pusher', 'MySQL'],
                'github'      => 'https://github.com/finnoctavia/taskmanager',
                'demo'        => 'https://finnoctavia.github.io/taskmanager',
            ],
            [
                'title'       => 'Weather Dashboard',
                'description' => 'A real-time weather app using OpenWeatherMap API, showing forecasts with beautiful data visualizations.',
                'image'       => 'images/project3.jpg',
                'tech'        => ['JavaScript', 'API', 'CSS3', 'Chart.js'],
                'github'      => 'https://github.com/finnoctavia/weather',
                'demo'        => 'https://finnoctavia.github.io/weather',
            ],
            [
                'title'       => 'Blog CMS',
                'description' => 'A content management system with Markdown editor, SEO tools, category management, and RSS feed.',
                'image'       => 'images/project4.jpg',
                'tech'        => ['Laravel', 'PHP', 'MySQL', 'TailwindCSS'],
                'github'      => 'https://github.com/finnoctavia/blog-cms',
                'demo'        => 'https://finnoctavia.github.io/blog',
            ],
            [
                'title'       => 'REST API Service',
                'description' => 'A scalable RESTful API with JWT authentication, rate limiting, and full Swagger documentation.',
                'image'       => 'images/project5.jpg',
                'tech'        => ['Laravel', 'JWT', 'MySQL', 'Swagger'],
                'github'      => 'https://github.com/finnoctavia/rest-api',
                'demo'        => 'https://finnoctavia.github.io/api-docs',
            ],
            [
                'title'       => 'Portfolio Website',
                'description' => 'This portfolio! Built with Laravel and TailwindCSS, featuring a modern design and full responsiveness.',
                'image'       => 'images/project6.jpg',
                'tech'        => ['Laravel', 'TailwindCSS', 'PHP', 'Git'],
                'github'      => 'https://github.com/finnoctavia/portfolio',
                'demo'        => 'https://github.com/finnoctavia',
            ],
        ];

        return view('pages.projects', compact('projects'));
    }

    // -------------------------------------------------------
    // SKILLS PAGE
    // -------------------------------------------------------
    public function skills()
    {
        $skills = [
            'Frontend' => [
                ['name' => 'HTML5',       'level' => 95, 'icon' => '🌐'],
                ['name' => 'CSS3',        'level' => 90, 'icon' => '🎨'],
                ['name' => 'JavaScript',  'level' => 85, 'icon' => '⚡'],
                ['name' => 'TailwindCSS', 'level' => 90, 'icon' => '💨'],
                ['name' => 'Vue.js',      'level' => 75, 'icon' => '💚'],
            ],
            'Backend' => [
                ['name' => 'PHP',         'level' => 90, 'icon' => '🐘'],
                ['name' => 'Laravel',     'level' => 88, 'icon' => '🔴'],
                ['name' => 'MySQL',       'level' => 85, 'icon' => '🗄️'],
                ['name' => 'REST APIs',   'level' => 82, 'icon' => '🔌'],
                ['name' => 'Node.js',     'level' => 70, 'icon' => '🟢'],
            ],
            'Tools' => [
                ['name' => 'Git & GitHub','level' => 88, 'icon' => '🐙'],
                ['name' => 'VS Code',     'level' => 95, 'icon' => '💙'],
                ['name' => 'Docker',      'level' => 70, 'icon' => '🐳'],
                ['name' => 'Linux',       'level' => 75, 'icon' => '🐧'],
                ['name' => 'Figma',       'level' => 65, 'icon' => '🎯'],
            ],
        ];

        return view('pages.skills', compact('skills'));
    }

    // -------------------------------------------------------
    // CONTACT PAGE
    // -------------------------------------------------------
    public function contact()
    {
        return view('pages.contact');
    }

    // -------------------------------------------------------
    // CONTACT FORM SUBMIT
    // -------------------------------------------------------
    

    public function sendContact(Request $request)
{
    $validated = $request->validate([
        'name'    => 'required|min:2|max:100',
        'email'   => 'required|email',
        'subject' => 'required|min:3|max:150',
        'message' => 'required|min:10|max:2000',
    ]);

    Mail::raw(
        "Name: {$validated['name']}\n" .
        "Email: {$validated['email']}\n\n" .
        "Message:\n{$validated['message']}",
        function ($mail) use ($validated) {
            $mail->to('finnoctavia100@gmail.com')
                 ->subject('Portfolio Contact: ' . $validated['subject'])
                 ->replyTo($validated['email'], $validated['name']);
        }
    );

    return back()->with('success', '✅ Message sent! I\'ll get back to you within 24 hours.');
}
}