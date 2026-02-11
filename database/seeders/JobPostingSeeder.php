<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JobPosting;
use Illuminate\Database\Seeder;

class JobPostingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample user if none exists
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'John Employer',
                'email' => 'employer@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Sample job postings
        $jobs = [
            [
                'title' => 'Senior Full Stack Developer',
                'company' => 'Tech Innovations Inc',
                'description' => 'We are seeking an experienced Full Stack Developer to join our dynamic team. You will be responsible for developing and maintaining web applications using modern technologies including React, Vue.js, Laravel, and Node.js. This is an excellent opportunity to work on cutting-edge projects with a talented team.',
                'location' => 'San Francisco, CA',
                'salary_range' => '$120,000 - $180,000 per year',
                'employment_type' => 'Full-time',
                'category' => 'Technology',
                'requirements' => "5+ years of experience in full stack development\nStrong proficiency in JavaScript, PHP, and SQL\nExperience with React or Vue.js\nExperience with Laravel or similar PHP framework\nExcellent problem-solving skills\nStrong communication abilities",
                'benefits' => "Health, dental, and vision insurance\n401(k) with company match\nFlexible work hours\nRemote work options\nProfessional development budget\nUnlimited PTO",
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'title' => 'Digital Marketing Manager',
                'company' => 'Creative Solutions Agency',
                'description' => 'Join our award-winning marketing agency as a Digital Marketing Manager. Lead innovative campaigns, manage client relationships, and drive measurable results across multiple digital channels. Perfect for a strategic thinker with a passion for data-driven marketing.',
                'location' => 'New York, NY',
                'salary_range' => '$80,000 - $110,000 per year',
                'employment_type' => 'Full-time',
                'category' => 'Marketing',
                'requirements' => "Bachelor's degree in Marketing or related field\n3+ years of digital marketing experience\nProficiency in Google Analytics, SEO, and SEM\nExperience managing social media campaigns\nStrong analytical and project management skills\nExcellent written and verbal communication",
                'benefits' => "Comprehensive health insurance\nPerformance bonuses\nFlexible schedule\nWork from home Fridays\nCreative work environment\nCareer growth opportunities",
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'title' => 'UX/UI Designer',
                'company' => 'DesignHub Studios',
                'description' => 'We are looking for a talented UX/UI Designer to create amazing user experiences. The ideal candidate should have an eye for clean and artful design, possess superior UI skills, and be able to translate high-level requirements into interaction flows and artifacts.',
                'location' => 'Remote',
                'salary_range' => '$70,000 - $95,000 per year',
                'employment_type' => 'Remote',
                'category' => 'Design',
                'requirements' => "3+ years of UX/UI design experience\nProficiency in Figma, Sketch, or Adobe XD\nStrong portfolio demonstrating UX/UI skills\nUnderstanding of responsive design principles\nExperience with design systems\nCollaborative mindset",
                'benefits' => "100% remote work\nHealth insurance\nHome office stipend\nProfessional development allowance\nFlexible hours\nAnnual company retreat",
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'title' => 'Data Analyst',
                'company' => 'Analytics Pro',
                'description' => 'Seeking a detail-oriented Data Analyst to help us make data-driven decisions. You will collect, process, and perform statistical analyses on large datasets. Your insights will directly impact our business strategy and product development.',
                'location' => 'Boston, MA',
                'salary_range' => '$65,000 - $85,000 per year',
                'employment_type' => 'Full-time',
                'category' => 'Technology',
                'requirements' => "Bachelor's degree in Statistics, Mathematics, or related field\n2+ years of data analysis experience\nProficiency in SQL and Python or R\nExperience with data visualization tools (Tableau, Power BI)\nStrong analytical and problem-solving skills\nAttention to detail",
                'benefits' => "Medical, dental, vision insurance\n401(k) matching\nPaid time off\nLearning stipend\nModern office environment\nTeam building events",
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'title' => 'Customer Success Manager',
                'company' => 'SaaS Solutions Inc',
                'description' => 'Join our customer success team to ensure our clients achieve their desired outcomes. You will build strong relationships, drive product adoption, and identify opportunities for account growth. Perfect for someone who loves helping others succeed.',
                'location' => 'Austin, TX',
                'salary_range' => '$60,000 - $80,000 per year',
                'employment_type' => 'Full-time',
                'category' => 'Sales',
                'requirements' => "2+ years of customer success or account management experience\nExcellent communication and interpersonal skills\nExperience with CRM software\nProblem-solving abilities\nPassion for customer satisfaction\nAbility to work in a fast-paced environment",
                'benefits' => "Competitive salary with commission\nHealth benefits package\nStock options\nProfessional development\nTeam outings\nModern workspace",
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'title' => 'DevOps Engineer',
                'company' => 'Cloud Systems Corp',
                'description' => 'We are seeking a skilled DevOps Engineer to improve our development and deployment processes. You will work with development teams to automate and streamline operations and processes, build and maintain tools for deployment, monitoring, and operations.',
                'location' => 'Seattle, WA',
                'salary_range' => '$100,000 - $140,000 per year',
                'employment_type' => 'Full-time',
                'category' => 'Technology',
                'requirements' => "4+ years of DevOps experience\nStrong knowledge of AWS or Azure\nExperience with Docker and Kubernetes\nProficiency in scripting languages (Python, Bash)\nExperience with CI/CD pipelines\nProblem-solving mindset",
                'benefits' => "Comprehensive health coverage\nRetirement plan with matching\nRemote work flexibility\nLearning and development budget\nLatest tools and technology\nCollaborative culture",
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'title' => 'Content Writer',
                'company' => 'ContentCraft Media',
                'description' => 'Looking for a creative Content Writer to produce engaging content for our clients. You will research industry-related topics, write clear marketing copy, and proofread and edit content before publication. Great opportunity for a wordsmith!',
                'location' => 'Remote',
                'salary_range' => '$45,000 - $65,000 per year',
                'employment_type' => 'Remote',
                'category' => 'Marketing',
                'requirements' => "Bachelor's degree in English, Journalism, or related field\n2+ years of content writing experience\nExcellent writing and editing skills\nFamiliarity with SEO best practices\nAbility to meet deadlines\nStrong research skills",
                'benefits' => "Work from anywhere\nFlexible schedule\nHealth insurance\nPaid vacation\nProfessional growth opportunities\nSupportive team environment",
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'title' => 'Product Manager',
                'company' => 'Innovation Labs',
                'description' => 'Seeking an experienced Product Manager to lead product development from conception to launch. You will define product strategy, prioritize features, and work cross-functionally with engineering, design, and marketing teams.',
                'location' => 'Los Angeles, CA',
                'salary_range' => '$110,000 - $150,000 per year',
                'employment_type' => 'Full-time',
                'category' => 'Technology',
                'requirements' => "5+ years of product management experience\nProven track record of successful product launches\nStrong analytical and strategic thinking skills\nExcellent communication abilities\nExperience with Agile methodologies\nTechnical background preferred",
                'benefits' => "Competitive salary and equity\nPremium health insurance\nGenerous PTO policy\nRemote work options\nProfessional development\nModern office perks",
                'status' => 'active',
                'is_featured' => true,
            ],
        ];

        foreach ($jobs as $jobData) {
            $jobData['posted_by'] = $user->id;
            JobPosting::create($jobData);
        }

        $this->command->info('Created ' . count($jobs) . ' sample job postings!');
    }
}