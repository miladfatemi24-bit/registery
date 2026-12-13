
<?php

// ساخت آرایه خطاها
$eror = [];

// مقدار اولیه متغیرها
$name = "";
$email = "";
$password = "";
$rpassword = "";
$gensiat = "";
$interests = [];
$accept = false;

// فهرست علایق
$alayegh = [
    "sports" => "ورزش",
    "music" => "موسیقی",
    "technology" => "تکنولوژی"
];

// بررسی ارسال شدن فرم
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // دریافت اطلاعات فرم
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $rpassword = $_POST["rpassword"] ?? "";
    $gensiat = $_POST["gensiat"] ?? "";
    $interests = $_POST["interests"] ?? [];
    $accept = isset($_POST["accept"]);

    // بررسی نام
    if ($name == "") {
        $eror["name"] = "نام را وارد کنید";
    }
    elseif (mb_strlen($name) < 3) {
        $eror["name"] = "نام باید حداقل 3 نویسه باشد";
    }
    elseif (mb_strlen($name) > 50) {
        $eror["name"] = "نام نباید بیشتر از 50 نویسه باشد";
    }

    // بررسی ایمیل
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $eror["email"] = "ایمیل معتبر نیست";
    }

    // بررسی رمز عبور
    if (strlen($password) < 8) {
        $eror["password"] = "رمز باید حداقل 8 نویسه باشد";
    }
    elseif (!preg_match('/[A-Za-z]/', $password)) {
        $eror["password"] = "رمز باید شامل حرف انگلیسی باشد";
    }
    elseif (!preg_match('/[0-9]/', $password)) {
        $eror["password"] = "رمز باید شامل عدد باشد";
    }

    // بررسی تکرار رمز
    if ($rpassword !== $password) {
        $eror["rpassword"] = "تکرار رمز با رمز اصلی برابر نیست";
    }

    // بررسی جنسیت
    if (!in_array($gensiat, ["male", "female"])) {
        $eror["gensiat"] = "جنسیت را انتخاب کنید";
    }

    // بررسی علایق
    if (!is_array($interests)) {
        $interests = [];
        $eror["interests"] = "علایق معتبر نیستند";
    }
    elseif (count($interests) == 0) {
        $eror["interests"] = "حداقل یک علاقه انتخاب کنید";
    }
    elseif (count(array_diff($interests, array_keys($alayegh))) > 0) {
        $eror["interests"] = "علایق معتبر نیستند";
    }

    // بررسی موافقت با قوانین
    if (!$accept) {
        $eror["accept"] = "باید قوانین را بپذیرید";
    }
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>ثبت نام</title>
</head>

<body>

<h1>فرم ثبت نام</h1>

<!-- فرم ثبت نام -->
<form method="POST">

    <!-- نام -->
    <label>نام:</label>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">

    <br>

    <?php
    if (isset($eror["name"])) {
        echo $eror["name"];
    }
    ?>

    <br><br>

    <!-- ایمیل -->
    <label>ایمیل:</label>
    <input type="email" name="email"
           value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

    <br>

    <?php
    if (isset($eror["email"])) {
        echo $eror["email"];
    }
    ?>

    <br><br>

    <!-- رمز عبور -->
    <label>رمز عبور:</label>
    <input type="password" name="password">

    <br>

    <?php
    if (isset($eror["password"])) {
        echo $eror["password"];
    }
    ?>

    <br><br>

    <!-- تکرار رمز -->
    <label>تکرار رمز عبور:</label>
    <input type="password" name="rpassword">

    <br>

    <?php
    if (isset($eror["rpassword"])) {
        echo $eror["rpassword"];
    }
    ?>

    <br><br>

    <!-- جنسیت -->
    <label>جنسیت:</label>

    <input type="radio" name="gensiat" value="male"
        <?php if ($gensiat == "male") echo "checked"; ?>>
    مرد

    <input type="radio" name="gensiat" value="female"
        <?php if ($gensiat == "female") echo "checked"; ?>>
    زن

    <br>

    <?php
    if (isset($eror["gensiat"])) {
        echo $eror["gensiat"];
    }
    ?>

    <br><br>

    <!-- علایق -->
    <label>علایق:</label>

    <input type="checkbox" name="interests[]" value="sports"
        <?php if (in_array("sports", $interests)) echo "checked"; ?>>
    ورزش

    <input type="checkbox" name="interests[]" value="music"
        <?php if (in_array("music", $interests)) echo "checked"; ?>>
    موسیقی

    <input type="checkbox" name="interests[]" value="technology"
        <?php if (in_array("technology", $interests)) echo "checked"; ?>>
    تکنولوژی

    <br>

    <?php
    if (isset($eror["interests"])) {
        echo $eror["interests"];
    }
    ?>

    <br><br>

    <!-- موافقت با قوانین -->
    <input type="checkbox" name="accept" value="1"
        <?php if ($accept) echo "checked"; ?>>
    قوانین را می‌پذیرم

    <br>

    <?php
    if (isset($eror["accept"])) {
        echo $eror["accept"];
    }
    ?>

    <br><br>

    <!-- دکمه ثبت نام -->
    <button type="submit">ثبت نام</button>

</form>

<?php

// نمایش نتیجه در صورت نبود خطا
if ($_SERVER["REQUEST_METHOD"] == "POST" && count($eror) == 0) {

    echo "<h2>ثبت نام با موفقیت انجام شد</h2>";

    // نمایش نام
    echo "نام: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "<br>";

    // نمایش ایمیل
    echo "ایمیل: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "<br>";

    // نمایش جنسیت
    if ($gensiat == "male") {
        echo "جنسیت: مرد<br>";
    }
    else {
        echo "جنسیت: زن<br>";
    }

    // نمایش علایق
    echo "علایق: ";

    foreach ($interests as $interest) {
        echo htmlspecialchars($alayegh[$interest], ENT_QUOTES, 'UTF-8') . " ";
    }
}

?>

</body>
</html>
