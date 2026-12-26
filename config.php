<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("sql309.byetcluster.com", "if0_43783108", "APNA_PASSWORD", "if0_43783108_edunova_db");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

function getCourseImage($title) {
    $t = strtolower($title);

    if (strpos($t, 'ielts') !== false) return 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800';
    if (strpos($t, 'english speaking') !== false) return 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=800';
    if (strpos($t, 'power bi') !== false) return 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800';
    if (strpos($t, 'freelancing') !== false) return 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800';
    if (strpos($t, 'artificial intelligence') !== false) return 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800';
    if (strpos($t, 'machine learning') !== false) return 'https://images.unsplash.com/photo-1555255707-c07966088b7b?w=800';
    if (strpos($t, 'data science') !== false) return 'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?w=800';
    if (strpos($t, 'ethical hacking') !== false) return 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=800';
    if (strpos($t, 'network security') !== false) return 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800';
    if (strpos($t, 'mern') !== false) return 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800';
    if (strpos($t, 'react') !== false) return 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800';
    if (strpos($t, 'full stack') !== false) return 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800';
    if (strpos($t, 'responsive') !== false) return 'https://images.unsplash.com/photo-1559028012-481c04fa702d?w=800';
    if (strpos($t, 'html') !== false) return 'https://images.unsplash.com/photo-1547658719-da2b51169166?w=800';
    if (strpos($t, 'php') !== false) return 'https://images.unsplash.com/photo-1599507593499-a3f7d7d97667?w=800';
    if (strpos($t, 'python') !== false) return 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=800';
    if (strpos($t, 'java') !== false) return 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800';
    if (strpos($t, 'javascript') !== false) return 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?w=800';
    if (strpos($t, 'wordpress') !== false) return 'https://images.unsplash.com/photo-1587614382346-4ec70e388b28?w=800';
    if (strpos($t, 'flutter') !== false || strpos($t, 'android') !== false) return 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800';
    if (strpos($t, 'figma') !== false || strpos($t, 'ui/ux') !== false) return 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800';
    if (strpos($t, 'photoshop') !== false || strpos($t, 'graphic') !== false) return 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=800';
    if (strpos($t, 'digital marketing') !== false || strpos($t, 'seo') !== false) return 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800';
    if (strpos($t, 'c++') !== false) return 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800';
    if (strpos($t, 'cyber') !== false || strpos($t, 'security') !== false) return 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800';
    if (strpos($t, 'web') !== false) return 'https://images.unsplash.com/photo-1547658719-da2b51169166?w=800';

    return 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=800';
}
?>