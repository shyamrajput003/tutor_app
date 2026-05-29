<?php
// database/seeders/BlogSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $blogs = [
            [
                'title' => 'Unlocking the Future of Education: How LMS Transforms Learning',
                'short_description' => 'This blog explores the transformative impact of Learning Management Systems (LMS) on modern education, revolutionizing how students learn and teachers teach.',
                'content' => '<p>Learning Management Systems have revolutionized the educational landscape, providing unprecedented opportunities for both educators and learners. With the rise of digital learning, institutions are now able to offer flexible, accessible, and personalized education experiences.</p>
                <h2>The Digital Transformation</h2>
                <p>Modern LMS platforms offer features like interactive content, real-time analytics, and personalized learning paths that were unimaginable just a decade ago. Students can learn at their own pace, revisit difficult concepts, and access resources anytime, anywhere.</p>
                <h2>Benefits for Educators</h2>
                <p>Teachers can track student progress, identify learning gaps, and provide targeted support. Automated grading and assessment tools save valuable time, allowing educators to focus on what matters most – teaching.</p>
                <h2>Future Trends</h2>
                <p>AI-powered recommendations, virtual reality classrooms, and gamified learning experiences are just the beginning. The future of education is bright, and LMS platforms will continue to lead the way.</p>',
                'author_name' => 'Emily Dawson',
                'author_designation' => 'Tech Specialist',
                'published_date' => '2025-08-25',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
                'views' => 1250,
                'comments_count' => 45,
                'meta_title' => 'Unlocking the Future of Education - LMS Guide',
                'meta_description' => 'Discover how Learning Management Systems are transforming education with flexible, personalized learning experiences.',
                'meta_keywords' => 'LMS, education technology, digital learning, online courses'
            ],
            [
                'title' => 'Leveraging LMS for Workforce Development',
                'short_description' => 'Learn how organizations can use Learning Management Systems to upskill employees, track progress, and drive business growth.',
                'content' => '<p>Corporate training has undergone a massive transformation with the adoption of Learning Management Systems. Organizations now have powerful tools to develop their workforce efficiently and effectively.</p>
                <h2>Employee Upskilling</h2>
                <p>LMS platforms enable companies to create customized training programs that address specific skill gaps. Employees can access training modules at their convenience, ensuring minimal disruption to daily operations.</p>
                <h2>Tracking and Analytics</h2>
                <p>Detailed analytics provide insights into employee progress, completion rates, and knowledge retention. This data helps organizations refine their training programs for maximum impact.</p>
                <h2>ROI of Corporate Training</h2>
                <p>Investing in employee development yields significant returns through improved productivity, reduced turnover, and enhanced innovation. An LMS makes tracking this ROI transparent and measurable.</p>',
                'author_name' => 'Michael Harris',
                'author_designation' => 'UI Designer',
                'published_date' => '2025-04-18',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
                'views' => 890,
                'comments_count' => 28,
                'meta_title' => 'LMS for Workforce Development - Corporate Training',
                'meta_description' => 'Explore how organizations can leverage LMS platforms for effective employee training and development.',
                'meta_keywords' => 'corporate training, workforce development, LMS, employee upskilling'
            ],
            [
                'title' => 'Key Features and Considerations for Educational Institutions',
                'short_description' => 'A comprehensive guide to choosing the right Learning Management System for your educational institution.',
                'content' => '<p>Selecting the right Learning Management System is a critical decision for any educational institution. This guide outlines the key features to consider and common pitfalls to avoid.</p>
                <h2>Essential Features</h2>
                <p>Look for intuitive user interfaces, mobile compatibility, robust assessment tools, and comprehensive analytics. Integration capabilities with existing systems are also crucial for seamless operation.</p>
                <h2>Scalability Considerations</h2>
                <p>Your LMS should grow with your institution. Consider factors like user capacity, performance under load, and the ability to add new features as your needs evolve.</p>
                <h2>Implementation Strategy</h2>
                <p>Successful LMS adoption requires careful planning, stakeholder buy-in, and adequate training for both educators and students. A phased rollout approach often yields the best results.</p>',
                'author_name' => 'Sarah Thompson',
                'author_designation' => 'Tech Specialist',
                'published_date' => '2025-09-01',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
                'views' => 2100,
                'comments_count' => 67,
                'meta_title' => 'Choosing the Right LMS for Your Institution',
                'meta_description' => 'A comprehensive guide to selecting and implementing the perfect Learning Management System for your educational institution.',
                'meta_keywords' => 'LMS selection, educational technology, digital learning platform'
            ],
            [
                'title' => 'The Rise of Microlearning: Bite-Sized Education',
                'short_description' => 'Discover how microlearning is changing the way we consume educational content and retain information.',
                'content' => '<p>Microlearning has emerged as a powerful educational trend, delivering content in small, focused bursts that are easier to digest and retain. This approach aligns perfectly with modern attention spans and busy schedules.</p>
                <h2>Why Microlearning Works</h2>
                <p>Research shows that breaking information into smaller chunks improves knowledge retention by up to 80%. Learners can engage with content for 5-10 minutes at a time, making education more accessible and less overwhelming.</p>
                <h2>Implementation Strategies</h2>
                <p>Effective microlearning combines videos, infographics, quizzes, and interactive elements. Mobile-first design ensures learners can access content anytime, anywhere.</p>',
                'author_name' => 'Jessica Chen',
                'author_designation' => 'Learning Designer',
                'published_date' => '2025-10-15',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
                'views' => 560,
                'comments_count' => 19,
                'meta_title' => 'Microlearning - The Future of Education',
                'meta_description' => 'Learn how bite-sized learning is revolutionizing education and improving knowledge retention.',
                'meta_keywords' => 'microlearning, bite-sized education, learning strategies'
            ],
            [
                'title' => 'Gamification in Education: Making Learning Fun',
                'short_description' => 'Explore how game elements can boost engagement, motivation, and learning outcomes in educational settings.',
                'content' => '<p>Gamification applies game-design elements to non-game contexts, and in education, it\'s proving to be a game-changer. By incorporating points, badges, leaderboards, and challenges, educators can transform the learning experience.</p>
                <h2>Motivation and Engagement</h2>
                <p>Game elements tap into natural human desires for achievement, competition, and recognition. Students become more invested in their learning journey when it feels like play rather than work.</p>
                <h2>Successful Examples</h2>
                <p>From language learning apps to coding platforms, gamification has shown remarkable success across various subjects. The key is balancing fun with educational value.</p>',
                'author_name' => 'David Kim',
                'author_designation' => 'Educational Technologist',
                'published_date' => '2025-11-20',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
                'views' => 780,
                'comments_count' => 34,
                'meta_title' => 'Gamification in Education Guide',
                'meta_description' => 'Discover how gamification can boost student engagement and improve learning outcomes.',
                'meta_keywords' => 'gamification, educational games, student engagement'
            ],
            [
                'title' => 'AI in Education: Personalized Learning at Scale',
                'short_description' => 'How artificial intelligence is enabling personalized learning experiences for every student, regardless of class size.',
                'content' => '<p>Artificial Intelligence is transforming education by making personalized learning scalable. AI-powered systems can adapt to each student\'s pace, learning style, and knowledge gaps, providing truly individualized instruction.</p>
                <h2>Adaptive Learning Systems</h2>
                <p>AI algorithms analyze student performance in real-time, adjusting content difficulty and suggesting supplementary materials. This ensures each student receives the right challenge level at the right time.</p>
                <h2>Intelligent Tutoring</h2>
                <p>AI tutors can provide immediate feedback and guidance, filling the gap where human instructors may not be available. These systems learn from each interaction, continuously improving their effectiveness.</p>',
                'author_name' => 'Dr. Robert Foster',
                'author_designation' => 'AI Researcher',
                'published_date' => '2025-12-05',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
                'views' => 3450,
                'comments_count' => 112,
                'meta_title' => 'AI in Education - Personalized Learning',
                'meta_description' => 'Explore how artificial intelligence is enabling personalized learning experiences at scale.',
                'meta_keywords' => 'AI in education, personalized learning, adaptive learning'
            ]
        ];

        foreach ($blogs as $blogData) {
            Blog::create($blogData);
        }
    }
}