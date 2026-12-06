<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class MentorshipController extends Controller
{
    public function index(): View
    {
        $settings = HomeController::resolveSettings();

        $learningAreas = [
            [
                'code' => '01 // CORE',
                'title' => 'Web & Application Development',
                'description' => 'Learn the foundations of building responsive websites and interactive applications, then progress into frontend and backend development.',
            ],
            [
                'code' => '02 // WORKFLOW',
                'title' => 'AI-Assisted Development',
                'description' => 'Learn to work with AI coding tools such as Google Antigravity to plan projects, implement features, review code, debug and iterate.',
            ],
            [
                'code' => '03 // OPERATIONS',
                'title' => 'DevOps & Deployment',
                'description' => 'Understand the tools and practices used to run applications, including Linux, Git, Docker, CI/CD and cloud deployment fundamentals.',
            ],
        ];

        $progressionSteps = [
            [
                'number' => '01',
                'title' => 'Understand',
                'description' => 'Learn the concepts and the purpose behind each technology.',
            ],
            [
                'number' => '02',
                'title' => 'Plan',
                'description' => 'Define the problem, requirements, user flow and project structure before coding.',
            ],
            [
                'number' => '03',
                'title' => 'Build',
                'description' => 'Implement the project in manageable phases, using AI assistance where useful.',
            ],
            [
                'number' => '04',
                'title' => 'Review',
                'description' => 'Inspect code, test behaviour, debug issues and validate each phase.',
            ],
            [
                'number' => '05',
                'title' => 'Deploy',
                'description' => 'Publish the work and learn the fundamentals of maintaining it.',
            ],
        ];

        $packages = [
            [
                'key' => 'starter',
                'index' => '01',
                'name' => 'Starter',
                'subtitle' => 'Web Development Fundamentals',
                'badge' => 'FOUNDATION PATH',
                'price_numeric' => 150000,
                'price_label' => '₦150,000',
                'duration' => '4 weeks',
                'sessions' => '8 classes',
                'sessions_alt' => '8 sessions',
                'week_range' => 'Weeks 1–4',
                'includes_note' => null,
                'summary' => 'For beginners who want to understand website development, build responsive pages and publish a first website.',
                'outcome_summary' => 'Build and publish a responsive website, understand core HTML/CSS concepts and use AI assistance in a structured way.',
                'outcomes' => [
                    'A personal portfolio built with HTML & CSS',
                    'A responsive business landing page',
                    'GitHub repository & version control experience',
                    'At least one live deployed website',
                ],
                'outcomes_text' => 'A personal portfolio, a business landing page, GitHub repository experience and at least one live deployed website.',
                'highlighted' => false,
                'curriculum_code' => '03 / CURRICULUM',
                'weeks' => [
                    [
                        'week' => 'WEEK 1',
                        'title' => 'Web development foundations & AI',
                        'groups' => [
                            [
                                'heading' => 'Concepts',
                                'items' => [
                                    'How websites work; frontend and backend; browsers, servers and domains.',
                                    'Introduction to website structure, UI/UX and page layouts.',
                                ],
                            ],
                            [
                                'heading' => 'AI workflow',
                                'items' => [
                                    'Introduction to AI coding assistants and Google Antigravity.',
                                    'Writing clear instructions, providing context and understanding AI-generated code.',
                                ],
                            ],
                        ],
                        'practical' => 'Plan and structure a simple personal portfolio website before implementation.',
                    ],
                    [
                        'week' => 'WEEK 2',
                        'title' => 'HTML & CSS',
                        'groups' => [
                            [
                                'heading' => 'HTML',
                                'items' => [
                                    'Document structure, elements, attributes, links, images, forms and semantic HTML.',
                                ],
                            ],
                            [
                                'heading' => 'CSS',
                                'items' => [
                                    'Selectors, colours, typography, spacing, positioning, Flexbox, Grid and responsive design.',
                                ],
                            ],
                        ],
                        'practical' => 'Build a responsive personal portfolio using HTML and CSS.',
                    ],
                    [
                        'week' => 'WEEK 3',
                        'title' => 'Modern website development',
                        'groups' => [
                            [
                                'heading' => 'Styling tools',
                                'items' => [
                                    'Introduction to Bootstrap and Tailwind CSS.',
                                    'Reusable styling patterns, responsive layouts, navigation and components.',
                                ],
                            ],
                            [
                                'heading' => 'AI-assisted implementation',
                                'items' => [
                                    'Break work into phases, implement components, inspect generated code and troubleshoot using browser developer tools.',
                                ],
                            ],
                        ],
                        'practical' => 'Build a responsive business landing page using an AI-assisted workflow.',
                    ],
                    [
                        'week' => 'WEEK 4',
                        'title' => 'Version control & deployment',
                        'groups' => [
                            [
                                'heading' => 'Developer tools',
                                'items' => [
                                    'Development environment basics, Git, GitHub, repositories, commits and version control.',
                                ],
                            ],
                            [
                                'heading' => 'Publishing',
                                'items' => [
                                    'Hosting concepts, domains and DNS basics, static website deployment and live-site testing.',
                                ],
                            ],
                        ],
                        'practical' => 'Complete and deploy a responsive business website; submit the project repository and live website.',
                    ],
                ],
            ],
            [
                'key' => 'professional',
                'index' => '02',
                'name' => 'Professional',
                'subtitle' => 'Frontend & Application Development',
                'badge' => 'POPULAR TRACK',
                'price_numeric' => 250000,
                'price_label' => '₦250,000',
                'duration' => '8 weeks',
                'sessions' => '16 classes',
                'sessions_alt' => '16 sessions',
                'week_range' => 'Weeks 5–8',
                'includes_note' => 'Weeks 1–4: Complete the Starter curriculum.',
                'summary' => 'For learners ready to build interactive frontend experiences and practical applications with JavaScript and React.',
                'outcome_summary' => 'Includes the Starter foundation. Outcome: build interactive frontend applications and deploy them.',
                'outcomes' => [
                    'Includes full Starter foundation (Weeks 1–4)',
                    'Practical JavaScript & React experience',
                    'API integration & structured AI workflows',
                    'Two portfolio-ready live deployed projects',
                ],
                'outcomes_text' => 'Practical JavaScript and React experience, API integration, GitHub repositories, two completed projects and live deployments.',
                'highlighted' => false,
                'curriculum_code' => '04 / CURRICULUM',
                'weeks' => [
                    [
                        'week' => 'WEEK 5',
                        'title' => 'JavaScript programming',
                        'groups' => [
                            [
                                'heading' => 'JavaScript fundamentals',
                                'items' => [
                                    'Variables, data types, operators, functions, conditions, loops, arrays and objects.',
                                ],
                            ],
                            [
                                'heading' => 'Interactive development',
                                'items' => [
                                    'DOM manipulation, events, form validation, browser storage, API concepts and fetching data.',
                                ],
                            ],
                        ],
                        'practical' => 'Build an interactive task manager or expense tracker.',
                    ],
                    [
                        'week' => 'WEEK 6',
                        'title' => 'Modern frontend development',
                        'groups' => [
                            [
                                'heading' => 'React',
                                'items' => [
                                    'Components, JSX, props, state, Hooks, event handling and reusable components.',
                                ],
                            ],
                            [
                                'heading' => 'Frontend styling',
                                'items' => [
                                    'Tailwind CSS, responsive application layouts, dashboard interfaces and component organisation.',
                                ],
                            ],
                        ],
                        'practical' => 'Build a functional React dashboard.',
                    ],
                    [
                        'week' => 'WEEK 7',
                        'title' => 'AI-powered application development',
                        'groups' => [
                            [
                                'heading' => 'AI workflow',
                                'items' => [
                                    'Use Antigravity with project context, requirements, architecture notes and phased implementation plans.',
                                    'Review generated changes, debug with AI and validate behaviour rather than accepting output blindly.',
                                ],
                            ],
                            [
                                'heading' => 'Application concepts',
                                'items' => [
                                    'User-interface workflows, API integration, data handling, application state and functional testing.',
                                ],
                            ],
                        ],
                        'practical' => 'Build a frontend application that consumes an API.',
                    ],
                    [
                        'week' => 'WEEK 8',
                        'title' => 'Version control, project completion & deployment',
                        'groups' => [
                            [
                                'heading' => 'Collaboration',
                                'items' => [
                                    'GitHub workflows, branching fundamentals, pull requests and project documentation.',
                                ],
                            ],
                            [
                                'heading' => 'Deployment',
                                'items' => [
                                    'Production builds, environment variables, frontend deployment and troubleshooting.',
                                ],
                            ],
                        ],
                        'practical' => 'Complete two portfolio-ready projects: a responsive business website and an interactive React application.',
                    ],
                ],
            ],
            [
                'key' => 'premium',
                'index' => '03',
                'name' => 'Premium',
                'subtitle' => 'Full-Stack & DevOps Engineering',
                'badge' => 'COMPLETE PATH',
                'price_numeric' => 450000,
                'price_label' => '₦450,000',
                'duration' => '16 weeks',
                'sessions' => '32 classes',
                'sessions_alt' => '32 sessions',
                'week_range' => 'Weeks 9–16',
                'includes_note' => 'Weeks 1–8: Complete the Starter and Professional curricula.',
                'summary' => 'For learners who want to progress into backend development, databases, APIs, containers and deployment workflows.',
                'outcome_summary' => 'Includes Starter and Professional. The final eight weeks introduce backend engineering, databases, APIs, containers and deployment.',
                'outcomes' => [
                    'Includes Starter & Professional tracks (Weeks 1–8)',
                    'PHP, Laravel, MySQL & Sanctum REST APIs',
                    'Linux, AWS EC2/S3, Docker & GitHub Actions CI/CD',
                    'Deployed full-stack app with admin dashboard',
                ],
                'outcomes_text' => 'A deployed full-stack application, API integration, database experience, Docker fundamentals, a basic CI/CD workflow and introductory cloud/server deployment experience.',
                'highlighted' => true,
                'curriculum_code' => '05 / CURRICULUM',
                'weeks' => [
                    [
                        'week' => 'WEEK 9',
                        'title' => 'Backend development foundations',
                        'groups' => [
                            [
                                'heading' => 'PHP',
                                'items' => [
                                    'Backend concepts, server-side programming, variables, data types, functions, conditions, arrays and loops.',
                                ],
                            ],
                            [
                                'heading' => 'Laravel',
                                'items' => [
                                    'Installation, project structure, routes, controllers, Blade templating and MVC architecture.',
                                ],
                            ],
                        ],
                        'practical' => 'Create a basic Laravel application.',
                    ],
                    [
                        'week' => 'WEEK 10',
                        'title' => 'Databases & Laravel integration',
                        'groups' => [
                            [
                                'heading' => 'MySQL',
                                'items' => [
                                    'Relational database concepts, SQL, tables, relationships, CRUD, primary and foreign keys.',
                                ],
                            ],
                            [
                                'heading' => 'Laravel data layer',
                                'items' => [
                                    'Database configuration, migrations, Eloquent models, relationships and queries.',
                                ],
                            ],
                        ],
                        'practical' => 'Build a database-driven application.',
                    ],
                    [
                        'week' => 'WEEK 11',
                        'title' => 'Full-stack application features',
                        'groups' => [
                            [
                                'heading' => 'Application functionality',
                                'items' => [
                                    'Registration, authentication, CRUD operations, validation, file uploads and data management.',
                                ],
                            ],
                            [
                                'heading' => 'Admin interfaces',
                                'items' => [
                                    'Dashboard structure, content management, user management and role-based access concepts.',
                                ],
                            ],
                        ],
                        'practical' => 'Build a content management application with an administrative dashboard.',
                    ],
                    [
                        'week' => 'WEEK 12',
                        'title' => 'API development & integration',
                        'groups' => [
                            [
                                'heading' => 'API foundations',
                                'items' => [
                                    'REST concepts, HTTP methods, JSON, requests, responses and status codes.',
                                ],
                            ],
                            [
                                'heading' => 'Laravel APIs',
                                'items' => [
                                    'API routes, controllers, resources, validation and authentication fundamentals with Sanctum.',
                                ],
                            ],
                        ],
                        'practical' => 'Build a Laravel API and connect it to a React frontend.',
                    ],
                    [
                        'week' => 'WEEK 13',
                        'title' => 'Application architecture & app development concepts',
                        'groups' => [
                            [
                                'heading' => 'Planning applications',
                                'items' => [
                                    'Requirements, architecture, database planning, workflows, project structure and security fundamentals.',
                                ],
                            ],
                            [
                                'heading' => 'App development overview',
                                'items' => [
                                    'Web apps versus mobile apps, native and cross-platform approaches, PWAs and an introduction to React Native.',
                                ],
                            ],
                        ],
                        'practical' => 'Plan and build a mobile-friendly application; explore cross-platform app architecture.',
                    ],
                    [
                        'week' => 'WEEK 14',
                        'title' => 'Linux & DevOps fundamentals',
                        'groups' => [
                            [
                                'heading' => 'Linux',
                                'items' => [
                                    'Linux commands, files and directories, users, permissions, processes, services and SSH.',
                                ],
                            ],
                            [
                                'heading' => 'DevOps & cloud',
                                'items' => [
                                    'Development and operations, deployment workflows, cloud concepts and an introduction to AWS EC2 and S3.',
                                ],
                            ],
                        ],
                        'practical' => 'Connect to and explore a Linux-based server environment.',
                    ],
                    [
                        'week' => 'WEEK 15',
                        'title' => 'Docker & CI/CD',
                        'groups' => [
                            [
                                'heading' => 'Docker',
                                'items' => [
                                    'Containers, images, Dockerfiles, building images, running containers and Docker Compose fundamentals.',
                                ],
                            ],
                            [
                                'heading' => 'CI/CD',
                                'items' => [
                                    'Continuous Integration and Continuous Deployment, GitHub Actions, automated builds and deployment troubleshooting.',
                                ],
                            ],
                        ],
                        'practical' => 'Containerise an application and create a basic automated workflow.',
                    ],
                    [
                        'week' => 'WEEK 16',
                        'title' => 'Production deployment & final project',
                        'groups' => [
                            [
                                'heading' => 'Production fundamentals',
                                'items' => [
                                    'AWS EC2 deployment concepts, Nginx, environment configuration, domains, DNS, HTTPS/SSL, logs and basic monitoring.',
                                ],
                            ],
                            [
                                'heading' => 'Final review',
                                'items' => [
                                    'Architecture review, testing, AI-assisted debugging, deployment, documentation and project presentation.',
                                ],
                            ],
                        ],
                        'practical' => 'Complete and deploy a full-stack application with a frontend, backend, database, authentication, admin dashboard, Docker and a basic CI/CD pipeline.',
                    ],
                ],
            ],
        ];

        $includedItems = [
            'Two guided live sessions per week, with each session lasting approximately 1.5–2 hours.',
            'Practical assignments and project-based exercises.',
            'Guidance on using AI coding tools and structured, phase-by-phase workflows.',
            'Progress reviews and opportunities to ask questions during the programme.',
            'A final practical project appropriate to the selected package.',
        ];

        $deliverySpecs = [
            [
                'label' => 'LIVE CLASSES',
                'value' => '2 sessions weekly',
                'code' => '01',
            ],
            [
                'label' => 'SESSION LENGTH',
                'value' => 'Approximately 1.5–2 hours',
                'code' => '02',
            ],
            [
                'label' => 'PRACTICAL WORK',
                'value' => 'Assignments and project exercises',
                'code' => '03',
            ],
            [
                'label' => 'PROGRESS REVIEW',
                'value' => 'Weekly check-ins and final assessment',
                'code' => '04',
            ],
        ];

        $requirements = [
            'A laptop suitable for development work and a reliable internet connection.',
            'Willingness to practise between sessions and complete assigned work.',
            'Access to the required development tools. Free tools will be used wherever practical.',
        ];

        $programmeNotes = [
            'Tuition covers the specified programme duration, live sessions and learning activities.',
            'Paid AI subscriptions, domains, hosting, cloud usage and other third-party charges are not included unless expressly agreed.',
            'The class schedule and any rescheduling arrangements will be agreed before the programme begins.',
            'Students are expected to complete foundation work before progressing to advanced topics.',
            'The programme provides practical foundations and guided project experience; it does not promise mastery of every technology or guaranteed employment.',
        ];

        return view('mentorship.index', [
            'settings' => $settings,
            'learningAreas' => $learningAreas,
            'progressionSteps' => $progressionSteps,
            'packages' => $packages,
            'includedItems' => $includedItems,
            'deliverySpecs' => $deliverySpecs,
            'requirements' => $requirements,
            'programmeNotes' => $programmeNotes,
        ]);
    }
}
