<?php
$file = 'public/css/style.css';
$content = file_get_contents($file);
$content = str_replace('.course-card { transition: transform 0.3s ease, box-shadow 0.3s ease; } ', '', $content);
$content = str_replace('.course-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important; } ', '', $content);
file_put_contents($file, $content);
echo "CSS reverted.\n";
