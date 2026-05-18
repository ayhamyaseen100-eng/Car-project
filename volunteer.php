<?php
require_once 'db.php';
global $conn;

$fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$confirmPassword = isset($_POST['confirmPassword']) ? trim($_POST['confirmPassword']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (empty($fullName) || empty($email) || empty($password) || empty($message)) {
    die("<p style='color:red'>Please fill in all fields.</p>");
}

if ($password !== $confirmPassword) {
    die("<p style='color:red'>Passwords do not match.</p>");
}

$escapedEmail = pg_escape_string($conn, $email);
$check = pg_query($conn, "SELECT * FROM volunteers WHERE email='$escapedEmail'");
if (pg_num_rows($check) > 0) {
    die("<p style='color:red'>This email is already registered.</p>");
}

$escapedName = pg_escape_string($conn, $fullName);
$escapedPassword = pg_escape_string($conn, password_hash($password, PASSWORD_DEFAULT));
$escapedMessage = pg_escape_string($conn, $message);

$result = pg_query($conn, "INSERT INTO volunteers (full_name, email, password, message) 
    VALUES ('$escapedName', '$escapedEmail', '$escapedPassword', '$escapedMessage')");

if ($result) {
    echo "
    <div style='display:flex; justify-content:center; align-items:center; min-height:50vh; background:#0f172a;'>
        <div style='background:#164e63; padding:40px; border-radius:20px; text-align:center; color:white;'>
            <h2 style='color:#22d3ee; font-size:24px; margin-bottom:10px;'>✓ Application Submitted!</h2>
            <p style='color:#cbd5e1;'>Thank you " . htmlspecialchars($fullName) . ", we will contact you soon.</p>
            <a href='javascript:history.back()' style='display:inline-block; margin-top:20px; color:#22d3ee;'>← Go Back</a>
        </div>
    </div>";
} else {
    echo "<p style='color:red'>Error: " . pg_last_error($conn) . "</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>Team Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black text-white">

<!-- HERO -->
<section class="relative overflow-hidden">

    <div class="absolute top-0 left-0 w-72 h-72 bg-sky-400 blur-3xl opacity-20 rounded-full"></div>

    <div class="max-w-7xl mx-auto px-6 py-20">

        <div class="flex flex-col lg:flex-row items-center justify-between gap-12">

            <!-- LEFT -->
            <div class="max-w-2xl">

                <h1 class="text-5xl md:text-7xl font-black leading-tight mb-6">
                    Welcome To
                    <span class="text-sky-400">The Team</span>
                </h1>

                <p class="text-gray-300 text-lg leading-8 mb-8">
                    You are now officially part of our creative fashion team.
                    Here you can access project files, download instructions,
                    review tasks, and stay connected with the team members.
                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="phase2report.pdf" download
                       class="px-8 py-4 bg-sky-400 text-black font-bold rounded-xl hover:scale-105 transition duration-300 shadow-2xl">
                        Download Instructions
                    </a>

                    <button
                        class="px-8 py-4 border border-sky-400 text-sky-400 font-bold rounded-xl hover:bg-sky-400 hover:text-black transition duration-300">
                        View Projects
                    </button>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="relative">

                <img
                    src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=1200&auto=format&fit=crop"
                    class="rounded-3xl border border-sky-400 shadow-2xl w-full max-w-xl">

            </div>

        </div>

    </div>

</section>

<!-- INFO CARDS -->
<section class="py-20 px-6">

    <div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-4 gap-8">

        <!-- CARD -->
        <div class="bg-slate-900 border border-sky-400 rounded-3xl p-8 hover:-translate-y-2 transition duration-300">

            <div class="text-5xl mb-5">📁</div>

            <h2 class="text-2xl font-bold mb-4">
                Team Files
            </h2>

            <p class="text-gray-400 leading-7">
                Access shared resources, presentations, and important fashion documents.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-slate-900 border border-sky-400 rounded-3xl p-8 hover:-translate-y-2 transition duration-300">

            <div class="text-5xl mb-5">📅</div>

            <h2 class="text-2xl font-bold mb-4">
                Weekly Meetings
            </h2>

            <p class="text-gray-400 leading-7">
                Stay updated with meetings, schedules, and upcoming project discussions.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-slate-900 border border-sky-400 rounded-3xl p-8 hover:-translate-y-2 transition duration-300">

            <div class="text-5xl mb-5">🚀</div>

            <h2 class="text-2xl font-bold mb-4">
                New Tasks
            </h2>

            <p class="text-gray-400 leading-7">
                Check your latest assignments and contribute to current collections.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-slate-900 border border-sky-400 rounded-3xl p-8 hover:-translate-y-2 transition duration-300">

            <div class="text-5xl mb-5">💡</div>

            <h2 class="text-2xl font-bold mb-4">
                Team Ideas
            </h2>

            <p class="text-gray-400 leading-7">
                Share concepts, inspirations, and innovative fashion ideas with everyone.
            </p>

        </div>

    </div>

</section>

<!-- TEAM SECTION -->
<section class="py-20 bg-slate-950 px-6">

    <h2 class="text-5xl font-bold text-center text-sky-400 mb-16">
        Team Members
    </h2>

    <div class="max-w-7xl mx-auto grid sm:grid-cols-2 lg:grid-cols-4 gap-10">

        <!-- MEMBER -->
        <div class="bg-black border border-sky-400 rounded-3xl overflow-hidden hover:scale-105 transition duration-300">

            <img
                src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=1200&auto=format&fit=crop"
                class="h-80 w-full object-cover">

            <div class="p-6">

                <h3 class="text-2xl font-bold">
                    James Carter
                </h3>

                <p class="text-sky-400 mt-2">
                    Creative Director
                </p>

            </div>

        </div>

        <!-- MEMBER -->
        <div class="bg-black border border-sky-400 rounded-3xl overflow-hidden hover:scale-105 transition duration-300">

            <img
                src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=1200&auto=format&fit=crop"
                class="h-80 w-full object-cover">

            <div class="p-6">

                <h3 class="text-2xl font-bold">
                    Sophia White
                </h3>

                <p class="text-sky-400 mt-2">
                    Fashion Designer
                </p>

            </div>

        </div>

        <!-- MEMBER -->
        <div class="bg-black border border-sky-400 rounded-3xl overflow-hidden hover:scale-105 transition duration-300">

            <img
                src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=1200&auto=format&fit=crop"
                class="h-80 w-full object-cover">

            <div class="p-6">

                <h3 class="text-2xl font-bold">
                    Daniel Brooks
                </h3>

                <p class="text-sky-400 mt-2">
                    Marketing Manager
                </p>

            </div>

        </div>

        <!-- MEMBER -->
        <div class="bg-black border border-sky-400 rounded-3xl overflow-hidden hover:scale-105 transition duration-300">

            <img
                src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=1200&auto=format&fit=crop"
                class="h-80 w-full object-cover">

            <div class="p-6">

                <h3 class="text-2xl font-bold">
                    Emily Stone
                </h3>

                <p class="text-sky-400 mt-2">
                    Brand Manager
                </p>

            </div>

        </div>

    </div>

</section>

</body>
</html>