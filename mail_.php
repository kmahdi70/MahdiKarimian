<?php
if (isset($_POST['mailme'])) {
    include('jdatetime.class.php');
    $date = new jDateTime(true, true, 'Asia/Tehran');
    $Now = $date->date("Y-m-d H:i", false, false);
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    if(trim($_POST['from']) == "")
        $_POST['from'] = "info@mysite.com";
    $headers .= "From: Me<".$_POST['from'].">\r\n";
    $Sent = mail(
        $_POST['to'],$_POST['subject'],
        "<div style='font-family: tahoma;font-size: 14px;direction: rtl;text-align: right;background-color: #bfd5b9;box-shadow: 0 0 5px #000000;border: 1px double #000000;border-radius: 8px;padding: 15px;margin: 15px'>
               تاریخ: {$Now}<br>
               عنوان: {$_POST['subject']}<br>
               متن: {$_POST['message']}",
        $headers
    );
    if ($Sent) {
        header("location: ./mail_.php?Sent=1");
        die();
    } else {
        header("location: ./mail_.php?Sent=0");
        die();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
    #Msg_OK {
        border: 1px solid #888888;
        background-color: rgba(121, 194, 131, 0.7);
        border-radius: 5px;
        padding: 20px;
        text-shadow: 1px 1px #ffffff;
        box-shadow: 0 0 5px #000000;
        text-align:center;
    }
    
    #Msg_NotOK {
        border: 1px solid #888888;
        background-color: rgba(209, 94, 89, 0.7);
        border-radius: 5px;
        padding: 20px;
        text-shadow: 1px 1px #ffffff;
        box-shadow: 0 0 5px #000000;
        text-align:center;
    }
    </style>
</head>

<body>
    <div class="container mt-5">
        <form action="./mail_.php" method="post" class="php-email-form">
            <div class="row mb-1">
                <div class="offset-4 col-12 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                <?php
                if (isset($_GET['Sent'])) {
                    if ($_GET['Sent'] == "1") {
                        ?>
                        <div id="Msg_OK">
                            پیام شما با موفقیت ارسال گردید
                        </div>
                        <?php
                    } else {
                        ?>
                        <div id="Msg_NotOK">
                            خطا در ارسال پیام، لطفا مجدد تلاش بفرمایید
                        </div>
                        <?php
                    }
                }
                ?>
                </div>
            </div>
            <div class="row mb-1">
                <div class="offset-4 col-12 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                    <input type="email" name="to" class="form-control" id="to" placeholder="ایمیل گیرنده">
                </div>
            </div>
            <div class="row mb-1">
                <div class="offset-4 col-12 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                    <input type="email" class="form-control" name="from" id="from" placeholder="ایمیل فرستنده">
                </div>
            </div>
            <div class="row mb-1">
                <div class="offset-4 col-12 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                    <input type="text" class="form-control rtl" name="subject" id="subject" placeholder="موضوع">
                </div>
            </div>
            <div class="row mb-1">
                <div class="offset-4 col-12 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                    <textarea class="form-control rtl" name="message" id="message" rows="5" placeholder="متن پیام"></textarea>
                </div>
            </div>
            <div class="row mb-1">
                <div class="offset-4 col-12 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                    <div class="text-center pt-3">
                        <button type="submit" class="btn btn-success form-control" name="mailme" value="1">ارسال</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {
            $("#Msg_OK").fadeOut(8000);
            $("#Msg_NotOK").fadeOut(8000);
        });
    </script>
</body>

</html>