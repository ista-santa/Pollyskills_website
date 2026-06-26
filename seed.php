<?php
require_once 'config/config.php';

try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Create a Master Trainer if none exists
    $stmt = $dbh->query("SELECT id FROM users WHERE email = 'trainer@polyskills.com'");
    $trainerUser = $stmt->fetch(PDO::FETCH_OBJ);
    
    if(!$trainerUser) {
        $pwd = password_hash('password123', PASSWORD_DEFAULT);
        $dbh->query("INSERT INTO users (role_id, first_name, last_name, email, password, status, email_verified_at) VALUES (3, 'Master', 'Trainer', 'trainer@polyskills.com', '$pwd', 'active', NOW())");
        $userId = $dbh->lastInsertId();
        
        $dbh->query("INSERT INTO trainers (user_id, bio, expertise, approval_status) VALUES ($userId, 'Expert Instructor', 'All Fields', 'approved')");
        $trainerId = $dbh->lastInsertId();
    } else {
        $stmt = $dbh->query("SELECT id FROM trainers WHERE user_id = " . $trainerUser->id);
        $t = $stmt->fetch(PDO::FETCH_OBJ);
        if ($t) {
            $trainerId = $t->id;
        } else {
            $dbh->query("INSERT INTO trainers (user_id, bio, expertise, approval_status) VALUES ({$trainerUser->id}, 'Expert Instructor', 'All Fields', 'approved')");
            $trainerId = $dbh->lastInsertId();
        }
    }

    // 2. Define Courses to Seed
    $courses = [
        [
            'title' => 'Graphic Design Masterclass',
            'desc' => 'Learn Adobe Photoshop, Illustrator, and UI/UX design from scratch.',
            'fee' => 250000,
            'image' => 'https://images.unsplash.com/photo-1626785774573-4b799315345d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'modules' => ['Introduction to Graphic Design', 'Color Theory & Typography', 'Adobe Photoshop Basics', 'Advanced Photo Manipulation', 'Adobe Illustrator Essentials', 'Vector Art & Logos', 'UI/UX Design with Figma', 'Portfolio Building & Freelancing']
        ],
        [
            'title' => 'Photography & Filmmaking',
            'desc' => 'Master your DSLR, composition, lighting, and Adobe Premiere Pro.',
            'fee' => 200000,
            'image' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'modules' => ['Camera Basics & Exposure Triangle', 'Composition Rules', 'Lighting Techniques', 'Portrait Photography', 'Landscape Photography', 'Intro to Filmmaking', 'Video Editing in Premiere', 'Color Grading in DaVinci']
        ],
        [
            'title' => 'Fashion Design & Tailoring',
            'desc' => 'Learn sketching, pattern making, sewing, and fashion business.',
            'fee' => 300000,
            'image' => 'https://images.unsplash.com/photo-1558769132-cb1fac0840c2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'modules' => ['Fashion History & Trends', 'Fashion Sketching & Illustration', 'Textiles & Fabrics', 'Pattern Making Basics', 'Sewing Techniques', 'Garment Construction', 'Advanced Draping', 'Starting a Fashion Brand']
        ],
        [
            'title' => 'Full-Stack Web Development',
            'desc' => 'Build modern, responsive websites and web applications.',
            'fee' => 350000,
            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'modules' => ['HTML5 & CSS3 Fundamentals', 'Responsive Design & Bootstrap', 'JavaScript Basics', 'Advanced JS & DOM Manipulation', 'React.js Frontend Development', 'PHP & MySQL Database', 'Node.js & Express APIs', 'Deployment & DevOps']
        ]
    ];

    // 3. Seed Data
    foreach ($courses as $c) {
        $stmt = $dbh->prepare("INSERT INTO courses (trainer_id, title, description, type, fee, duration, thumbnail, status) VALUES (?, ?, ?, 'online', ?, '6 Months', ?, 'active')");
        $stmt->execute([$trainerId, $c['title'], $c['desc'], $c['fee'], $c['image']]);
        $courseId = $dbh->lastInsertId();

        $modIndex = 1;
        foreach ($c['modules'] as $modTitle) {
            $stmt = $dbh->prepare("INSERT INTO course_modules (course_id, title, order_index) VALUES (?, ?, ?)");
            $stmt->execute([$courseId, "Module $modIndex: $modTitle", $modIndex]);
            $modId = $dbh->lastInsertId();

            // Create 4 Chapters per Module
            for ($chapIndex = 1; $chapIndex <= 4; $chapIndex++) {
                $stmt = $dbh->prepare("INSERT INTO course_chapters (module_id, title, order_index) VALUES (?, ?, ?)");
                $stmt->execute([$modId, "Chapter $chapIndex: Deep Dive Part $chapIndex", $chapIndex]);
                $chapId = $dbh->lastInsertId();

                // Create 3 Lessons per Chapter
                for ($lessIndex = 1; $lessIndex <= 3; $lessIndex++) {
                    $stmt = $dbh->prepare("INSERT INTO course_lessons (module_id, chapter_id, title, content, order_index) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$modId, $chapId, "Lesson $lessIndex", "This is the content for lesson $lessIndex in chapter $chapIndex.", $lessIndex]);
                }
            }
            $modIndex++;
        }
    }

    echo "Seeding completed successfully!\n";

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
