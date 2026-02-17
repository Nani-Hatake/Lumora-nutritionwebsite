
<?php 
session_start();
if(isset($_SESSION['user'])){
   header('location:main.php');
   exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumora | Wellness Coaching</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<header class="indexpage-header">
    <h2 class="logo">Lumora</h2>
    <nav>
        <a href="loginpage.php">Login</a>
        <a href="signup.php" class="btn">Get Started</a>
    </nav>
</header>

<section class="block1">
    <div class="block1-content">
        <h1>Transform Your Health,<br>One Habit at a Time</h1>
        <p>
            Personalized nutrition, wellness coaching, and sustainable lifestyle
            changes designed just for you.
        </p>
        <div class="block1-buttons">
            <a href="signup.php" class="primary-btn">Join Now</a>
            <a href="loginpage.php" class="secondary-btn">Already a Member</a>
        </div>
    </div>
</section>

<section class="features">
    <a id="index-features" href='signup.php'><div class="feature">
        <h3>Personalized Nutrition</h3>
        <p>Meal plans crafted to match your body, goals, and lifestyle.</p>
    </div>
    </a>
    
    <a id="index-features" href='signup.php'>
    <div class="feature">
        <h3>Wellness Coaching</h3>
        <p>Expert guidance to help you stay consistent and motivated.</p>
    </div>
    </a>

    <a id="index-features" href='signup.php'>
    <div class="feature">
        <h3>Sustainable Results</h3>
        <p>Small changes that create long-lasting health improvements.</p>
    </div>
    </a>
</section>

<footer class="indexpage-footer">
    <p>© <?php echo date("Y"); ?> Lumora. All rights reserved.</p>
    
</footer>

</body>
</html>
