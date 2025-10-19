<?php
include 'inc/db.php';
include 'inc/form.php';
include 'inc/select.php';

?>
<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bandar saeed bin daha </title>
    <link rel="stylesheet" href="./css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="./css/style.css">
    <style>
    /* body {
      margin: 0;
      padding: 0;
      overflow: hidden;
    } */
    #confetti-canvas {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none; /* so it won’t block clicks */
    }
  </style>
</head>

<body id="confi">
    <canvas id="confetti-canvas"></canvas>
    <div class="container">
        <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
            <div class="col-md-5 p-lg-5 mx-auto my-5">
                <img src="./images/logo.jpeg" width="200" height="200" alt="logo" />
                <h1 class="display-4 fw-normal">اربح مع بندر</h1>
                <p class="lead fw-normal">باقي على فتح التسجيل </p>
                <div id="demo"></div>
                <p class="lead fw-normal">للسحب على نسخة مجانية من برنامج </p>

            </div>
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">تابع البث المباشر على صفحتى على الفيسبوك بالتاريخ المذكور اعلاه</li>
            <li class="list-group-item">سأقوم ببث مباشر لمدة ساعة عبارة عن أسئلة ةأجوبة حرة للجميع </li>
            <li class="list-group-item">خلال فترة الساعة سيتم فتح صفحة التسجيل هنا حيث ستقوم بتسجيل اسمك وإيميلك</li>
            <li class="list-group-item">بنهاية البث سيتم اختيار اسم واحد من قاعدة البيانات بشكل عشوائي</li>
            <li class="list-group-item">الرابح سيحصل على نسخة مجانية من برنامج كامتازيا</li>
        </ul>
        <form action="index.php" method="post" class="bg-light p-5 rounded shadow">
            <div class="mb-5 mt-5">
                <h3 class="text-center ">سجل هنا</h3>
                <div class="mb-3">
                    <label for="firstName" class="form-label">الاسم الأول</label>
                    <input type="text" class="form-control" value="<?php echo $firstName ?>" name="firstName"
                        id="firstName" aria-describedby="emailHelp" />
                    <div id="emailHelp" class="form-text error"><?php echo $errors["firstNameError"] ?></div>
                </div>
                <div class="mb-3">
                    <label for="lastName" class="form-label">الاسم الأخير</label>
                    <input type="text" class="form-control" name="lastName" value="<?php echo $lastName ?>"
                        id="lastName" aria-describedby="emailHelp" />
                    <div id="emailHelp" class="form-text error"><?php echo $errors['lastNameError'] ?></div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="text" class="form-control" name="email" value="<?php echo $email ?>" id="email"
                        aria-describedby="emailHelp" />
                    <div id="emailHelp" class="form-text error"><?php echo $errors['emailError'] ?></div>
                </div>

            </div>
            <div class="text-center">
                <input type="submit" class="btn btn-primary" value="ارسال" name="submit">
            </div>

        </form>
    </div>

    <div  class="container mt-5 text-center">
        <input type="button" class="btn btn-success mb-3" id="winner" value=" اختيار الرابح " data-bs-toggle="modal"
            data-bs-target="#exampleModal" />

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">الرابح في المسابقة</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row" id="divWin">
                            <?php foreach ($users as $user): ?>

                                <h5><?php echo htmlspecialchars($user['firstName']); ?>
                                    <?php echo htmlspecialchars($user['lastName']); ?>
                                </h5>
                                <p><?php echo htmlspecialchars($user['email']); ?></p>

                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
    
<footer class="text-center">
    جميع الحقوق محفوظة &copy; 2025
</footer>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <!-- <script src="./js/confetti.min.js"></script> -->
     <script src="https://cdn.jsdelivr.net/npm/confetti-js@0.0.18/dist/index.min.js"></script>
    <script src="./js/script.js"></script>
</body>

</html>