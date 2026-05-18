<?php
session_start();
global $conn;
require_once 'db.php';

$name = isset($_POST['newsName']) ? trim($_POST['newsName']) : '';
$newsEmail = isset($_POST['newsEmail']) ? trim($_POST['newsEmail']) : '';
$favorite = isset($_POST['newsFavorite']) ? trim($_POST['newsFavorite']) : '';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['subscribed']);
    unset($_SESSION['subscriberName']);
    unset($_SESSION['subscriberEmail']);
}

if (!empty($newsEmail) && !empty($name)) {
    $escapedEmail = pg_escape_string($conn, $newsEmail);
    $escapedName = pg_escape_string($conn, $name);
    $escapedFavorite = pg_escape_string($conn, $favorite);

    $checkResult = pg_query($conn, "SELECT * FROM newsletter WHERE email='$escapedEmail'");
    $existing = pg_fetch_assoc($checkResult);

    if ($existing) {
        if ($existing['name'] === $name) {
            pg_query($conn, "UPDATE newsletter SET favorite='$escapedFavorite' WHERE email='$escapedEmail'");
            $messageType = "success";
        } else {
            $message = "This email is already registered with a different name.";
            $messageType = "error";
        }
    } else {
        pg_query($conn, "INSERT INTO newsletter (name, email, favorite) VALUES ('$escapedName', '$escapedEmail', '$escapedFavorite')");
        $messageType = "success";
    }
}

if ($messageType === 'success') {
    $_SESSION['subscribed'] = true;
    $_SESSION['subscriberName'] = $name;
    $_SESSION['subscriberEmail'] = $newsEmail;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="./output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="input.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen px-6">
    <?php if ($messageType === 'error'): ?>
    <div class="bg-slate-800 border border-cyan-400/30 shadow-2xl rounded-3xl p-10 max-w-md w-full text-center">
        <div class="w-24 h-24 mx-auto rounded-full bg-cyan-400/10 flex items-center justify-center mb-6 border border-cyan-300/20">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-12 h-12 text-cyan-300"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
            </svg>
        </div>
        <h1 class="text-4xl font-bold text-cyan-300 mb-3">Login Failed</h1>
        <p class="text-slate-300 leading-7 mb-8">Wrong email or password. Please try again.</p>
        <a href="main.html" class="bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-semibold px-6 py-3 rounded-xl transition duration-300 inline-block">Go Back</a>
    </div>
</body>
</html>

<?php elseif ($messageType === 'success'): ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <script src="https://cdn.tailwindcss.com"></script>
        <title>NewsHub</title>
    </head>
    <body class="bg-slate-950 text-white">
    <!-- Navbar -->
    <nav class="bg-slate-900 border-b border-cyan-400/20 px-8 py-5 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-cyan-300">NewsHub</h1>
        <div class="flex gap-6 text-slate-300 font-medium">
            <a href="#" class="hover:text-cyan-300 transition">Home</a>
            <a href="#" class="hover:text-cyan-300 transition">News</a>
            <a href="#" class="hover:text-cyan-300 transition">Sports</a>
            <a href="#" class="hover:text-cyan-300 transition">Technology</a>
        </div>
    </nav>
    <!-- Hero Section -->
    <section class="px-8 lg:px-20 py-16">
        <div class="bg-gradient-to-r from-cyan-500 to-slate-800 rounded-3xl p-12 shadow-2xl">
            <p class="text-cyan-100 uppercase tracking-[4px] mb-4">Breaking News</p>
            <h1 class="text-6xl font-bold leading-tight max-w-4xl mb-8">Discover The Latest News Around The World In Real Time</h1>
            <p class="text-slate-200 max-w-3xl leading-9 text-lg mb-10">
                Stay updated with the latest technology,
                sports, business, politics, and global
                headlines through a modern and powerful
                news experience designed for readers who
                want fast and accurate information every day.
            </p>
            <button class="bg-white text-slate-900 px-8 py-4 rounded-2xl font-bold hover:scale-105 transition duration-300">Explore News</button>
        </div>
    </section>
    <!-- Main News Section -->
    <section class="px-8 lg:px-20 pb-24">
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-14 items-center">
            <!-- Image -->
            <div class="overflow-hidden rounded-3xl">
                <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=1400" class="w-full h-full object-cover hover:scale-105 transition duration-500">
            </div>
            <!-- Content -->
            <div><span class="text-cyan-300 uppercase tracking-[4px] text-sm font-semibold">World News</span>
                <h2 class="text-5xl font-bold leading-tight mt-5 mb-8">
                    The Digital World Is
                    Transforming Faster Than Ever
                </h2>
                <p class="text-slate-400 leading-9 text-lg mb-6">
                    Technology companies around the world are continuing
                    to reshape the future through artificial intelligence,
                    cybersecurity, cloud computing, and advanced digital
                    solutions. Millions of users are now relying on smart
                    platforms to improve communication, productivity,
                    and everyday experiences.
                </p>
                <p class="text-slate-400 leading-9 text-lg mb-6">
                    Experts believe that the next few years will introduce
                    even more revolutionary systems capable of automating
                    tasks, enhancing security, and helping businesses
                    expand globally. Governments and organizations are
                    investing billions into modern technologies in order
                    to remain competitive in the evolving digital economy.
                </p>
                <p class="text-slate-400 leading-9 text-lg mb-8">
                    As innovation continues to grow, users are becoming
                    more connected than ever before. From mobile devices
                    to smart cities, the world is moving toward a future
                    driven entirely by intelligent systems and advanced
                    digital infrastructure.
                </p>
                <button class="bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold px-8 py-4 rounded-2xl transition duration-300">Read Full Article</button>
            </div>
        </div>
    </section>
    <!-- Extra News Section -->
    <section class="px-8 lg:px-20 pb-28">
        <div class="mb-16"><span class="text-cyan-300 uppercase tracking-[4px] text-sm">Featured Stories</span>
            <h2 class="text-5xl font-bold mt-4">Explore More Headlines</h2>
        </div>
        <div class="space-y-16">
            <!-- Article 1 -->
            <div class="flex flex-col xl:flex-row gap-10 items-center border-b border-slate-800 pb-14">
                <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?q=80&w=1200" class="w-full xl:w-[420px] h-[300px] object-cover rounded-3xl">
                <div><span class="text-cyan-300 font-semibold uppercase tracking-[3px]">Technology</span>
                    <h3 class="text-5xl font-bold mt-4 mb-6 leading-tight">
                        Artificial Intelligence Is Becoming
                        Essential In Modern Businesses
                    </h3>
                    <p class="text-slate-400 leading-9 text-lg mb-6">
                        Modern companies are increasingly integrating AI
                        into their systems in order to automate operations,
                        analyze large amounts of data, and provide better
                        customer experiences. From healthcare to finance,
                        AI technologies are improving efficiency and helping
                        organizations make smarter decisions faster than ever.
                    </p>
                    <p class="text-slate-400 leading-9 text-lg mb-8">
                        Analysts expect AI-driven industries to continue
                        growing rapidly as more businesses adopt automation,
                        machine learning, and advanced analytics to remain
                        competitive in international markets.
                    </p>
                    <button class="text-cyan-300 hover:text-cyan-200 font-bold text-lg">Continue Reading →</button>
                </div>
            </div>
            <!-- Article 2 -->
            <div class="flex flex-col xl:flex-row gap-10 items-center border-b border-slate-800 pb-14">
                <img src="https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=1200" class="w-full xl:w-[420px] h-[300px] object-cover rounded-3xl">
                <div><span class="text-cyan-300 font-semibold uppercase tracking-[3px]">Sports</span>
                    <h3 class="text-5xl font-bold mt-4 mb-6 leading-tight">
                        International Sports Events Are
                        Bringing Millions Of Fans Together
                    </h3>
                    <p class="text-slate-400 leading-9 text-lg mb-6">
                        Global tournaments continue to unite audiences
                        from different countries through unforgettable
                        moments and exciting competitions. Fans are now
                        following their favorite teams online through
                        modern digital platforms and live broadcasts.
                    </p>
                    <p class="text-slate-400 leading-9 text-lg mb-8">
                        Sports organizations are also investing heavily
                        in technology and digital engagement to create
                        better experiences for supporters around the world.
                    </p>
                    <button class="text-cyan-300 hover:text-cyan-200 font-bold text-lg">Continue Reading →</button>
                </div>
            </div>
        </div>
    </section>
    </body>
    </html>

<?php else: ?>
    <!-- No form submitted yet — redirect back -->
    <script>window.location.href = 'index.html';</script>

<?php endif; ?>
