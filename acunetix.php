<?php
include "header.php";
include "acunetix-banner.php";
?>
<?php
ini_set('display_errors', 0);
error_reporting(E_ERROR | E_WARNING | E_PARSE);
session_start();
$sessData = !empty($_SESSION['sessData'])?$_SESSION['sessData']:'';
if(!empty($sessData['status']['msg'])){
    $statusMsg = $sessData['status']['msg'];
    $statusMsgType = $sessData['status']['type'];
    unset($_SESSION['sessData']['status']);
}
?>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>Acunetix | Secure Application</title>
<meta name="description" content="secure application correlate with acunetix services' for Rectifying your network security vulnerabilities and protect your PC from other malware attacks"/>
<meta name="keywords" content="network security vulnerabilities, Acunetix, Acunetix online scanner,web vulnerability scan, cyber,Email security, Secure Application, cyber security in chennai"/>
<meta name="robots" content="index, follow" />
<meta name="revisit-after" content="7 days" />
<link rel="stylesheet" type="text/css" href="css/web_scanning_menu.css" />

<!--Content Start-->
<div class="container">
    <div class="nav" style="margin-top:-10px;">
        <p style="padding-top: 3px;"><a href="index.php">Home</a> >> Acunetix</p>
    </div>

    <div class="content">
        <div class="content_left">
            <div class="request_content" style="margin-left:22px;">
                <div class="free_request">
                    <h1 style="color:#0b97c4;font-size:20px;margin-top:-35px;">Secure Partnered with Acunetix On Demand</h1>
                    <h2 style="color:#000000;font-size:22px;margin-top:20px;">Online Scanner with Free Network Scans</span></h2>
                    <p style="font-size:14px;color:#555555;margin-top:25px;">Rectifying your network security vulnerabilities has never been easier - and now this can be done for FREE with Acunetix Online. The Acunetix online scanner performs a full web and network security scan from Acunetix servers. No download or installation is required. The Network Security Scan will report full details and remains active for one year. You can scan our test websites to review a sample of web vulnerability scan details.
                    </p>
                    <ul style="font-size:14px;color:#555555;margin-top:15px;list-style-type: disc;margin-left:22px;">
                        <li>Are your Network, FTP and Email secure?</li>
                        <li>Can hackers compromise your network services?</li>
                        <li>Have you checked thoroughly for trojans and other malware?</li>
                        <li>Are your servers running vulnerable applications?</li>
                    </ul>
                    <p style="font-size:14px;color:#e31e25;">Don't let your data leak out!<br>
                        Run a <span style="font-weight:bold;color:#e31e25;">FREE</span> network security scan from the <span style="font-weight:bold;color:#e31e25;">CLOUD.</span></p>
                    <p style="font-size:14px;color:#555555;">Acunetix Online scanner scans for over 35,000 vulnerabilities! By signing up for your FREE Network Security Scans you can also audit the security of your web site and perimeter servers.</p>
                </div>
            </div>
        </div>

        <div class="content_right">
              <div style="color:red;font-size:14px;margin-left:-150px;position:relative;top:50px;">
                  <?php echo !empty($statusMsg)?'<p class="'.$statusMsgType.'">'.$statusMsg.'</p>':''; ?>
              </div>
            <div class="form_container" style="margin-left:-185px;margin-top:70px;">
                <form method="post" action="#">
                    <div class="input_element">
                        <input type="text" class="name" name="first_name" placeholder="First Name"/>
                    </div>
                    <div class="input_element">
                        <input type="text" class="name" id="last_name" name="last_name" placeholder="Last Name"/>
                    </div>
                    <div class="email_element">
                        <input type="email" class="email" name="email" placeholder="E-Mail Address"/>
                    </div>
                    <div class="password_element">
                        <input type="password" class="password" name="password" placeholder="Password"/>
                    </div>
                    <div class="confirm_password">
                        <input type="password" class="password" name="confirm_password" placeholder="Retype Password"/>
                    </div>
                    <div class="field_box">
                        <div class="g-recaptcha" data-sitekey="6LdTRhgUAAAAAGE8Fo20zRy3Uz7YHRuxynKSYc4v" data-theme="white" style="margin-left:0px;margin-top:25px;"></div>
                        <script src='https://www.google.com/recaptcha/api.js'></script>
                    </div>
                    <div class="submit_form">
                        <input type="submit" class="register" id="imageField" onclick="pross" name="signupSubmit" value="Register"/>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Content End -->

<?php
include "footer.php";
?>

<style>
    form input {
        border:1px solid lightgray;
        font-size:14px;
        color:#555555;
        text-indent:10px;
        border-radius: 4px;
    }
    .input_element {
        display:inline-block;
    }
    .name {
        width:220px;
        height:35px;
    }
    #last_name {
        margin-left:20px;
    }
    .email {
        width:463px;
        position:relative;
        top:30px;
        height:35px;
    }
    .password_element {
        margin-top:60px;
    }
    .password {
        width:463px;
        height:35px;
    }
    .confirm_password {
        margin-top:30px;
    }
/*    .check_box_1 {
        margin-left:155px;
    }
    .checkbox_btn {
        display:inline-block;
        margin-top:30px;
        font-size:14px;
        color:#555555;
    }*/
    .register {
        width:463px;
        height:35px;
        cursor:pointer;
        color:white;
        background-color:#e31e25;
        margin-top:20px;
    }
</style>



