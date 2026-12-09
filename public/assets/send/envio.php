<?php
header('Content-Type: application/json; charset=utf-8');

$projectRoot = dirname(__DIR__, 3);
require_once $projectRoot . '/vendor/autoload.php';
\Dotenv\Dotenv::createImmutable($projectRoot)->safeLoad();

$raw = filter_input_array(INPUT_POST);

$name = isset($raw['name']) ? trim(strip_tags($raw['name'])) : '';
$localidad = isset($raw['localidad']) ? trim(strip_tags($raw['localidad'])) : '';
$email = isset($raw['email']) ? trim($raw['email']) : '';
$telefono = isset($raw['telefono']) ? trim(strip_tags($raw['telefono'])) : '';
$asunto = isset($raw['casunto']) ? trim(strip_tags($raw['casunto'])) : '';
$comment = isset($raw['comment']) ? trim($raw['comment']) : '';

// Server-side validation / normalization
$errors = [];
if (empty($name)) $errors[] = 'El campo Nombre y Apellido es obligatorio.';
if (empty($asunto)) $errors[] = 'El campo Asunto es obligatorio.';
if (empty($comment)) $errors[] = 'El campo Consulta es obligatorio.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'El Email no es válido.';

if (!empty($errors)){
	echo json_encode(['success' => false, 'message' => 'Error de validación', 'errors' => $errors]);
	exit;
}

$recaptchaSecret = $_ENV['GOOGLE_RECAPTCHA_SECRET_KEY'] ?? $_SERVER['GOOGLE_RECAPTCHA_SECRET_KEY'] ?? getenv('GOOGLE_RECAPTCHA_SECRET_KEY');
$captchaResponse = isset($raw['g-recaptcha-response']) ? trim($raw['g-recaptcha-response']) : '';
if (!$recaptchaSecret) {
	http_response_code(503);
	echo json_encode(['success' => false, 'message' => 'El servicio de verificación no está configurado.']);
	exit;
}
if ($captchaResponse === '') {
	http_response_code(422);
	echo json_encode(['success' => false, 'message' => 'Confirme que no es un robot.']);
	exit;
}

$verifyRequest = curl_init('https://www.google.com/recaptcha/api/siteverify');
if ($verifyRequest === false) {
	http_response_code(502);
	echo json_encode(['success' => false, 'message' => 'No se pudo verificar el CAPTCHA. Intente más tarde.']);
	exit;
}
curl_setopt_array($verifyRequest, [
	CURLOPT_POST => true,
	CURLOPT_POSTFIELDS => http_build_query([
		'secret' => $recaptchaSecret,
		'response' => $captchaResponse,
		'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
	]),
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_CONNECTTIMEOUT => 5,
	CURLOPT_TIMEOUT => 10,
]);
$verifyResponse = curl_exec($verifyRequest);
$verifyStatus = curl_getinfo($verifyRequest, CURLINFO_HTTP_CODE);
$verifyError = curl_errno($verifyRequest);
curl_close($verifyRequest);
$captchaResult = is_string($verifyResponse) ? json_decode($verifyResponse, true) : null;

if ($verifyError !== 0 || $verifyStatus !== 200 || !is_array($captchaResult)) {
	http_response_code(502);
	echo json_encode(['success' => false, 'message' => 'No se pudo verificar el CAPTCHA. Intente más tarde.']);
	exit;
}
if (empty($captchaResult['success'])) {
	http_response_code(422);
	echo json_encode(['success' => false, 'message' => 'La verificación CAPTCHA no fue válida. Intente nuevamente.']);
	exit;
}

// Normalize and escape for safe emailing
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$localidad = htmlspecialchars($localidad, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$telefono = htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8');
$asunto = htmlspecialchars($asunto, ENT_QUOTES, 'UTF-8');
$comment = nl2br(htmlspecialchars($comment, ENT_QUOTES, 'UTF-8'));

require(__DIR__ . "/PHPMailerAutoload.php");
$mail = new PHPMailer();

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'c1690638.ferozo.com';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'envio@simpaibero.com';                 // SMTP username
$mail->Password = 'HcDZsY/8gZ';                           // SMTP password
//$mail->SMTPSecure = 'ssl';                                  // Enable TLS encryption, `ssl` also accepted
//$mail->Port       = 465;

$mail->From = $email;
$mail->FromName = $name;

//$mail->addAddress('agi.iniguez@gmail.com');

$mail->addAddress('leandro@simpaibero.com');     // Add a recipient
$mail->addAddress('ekaplan@simpaibero.com');     // Add a recipient
$mail->addCC('agi.iniguez@gmail.com');     // Add a recipient


$mail->isHTML(true);
$mail->Subject = $asunto;
$body = "<strong>Nombre y Apellido:</strong> ".$name."<br />";
$body .= "<strong>Localidad:</strong> ".$localidad."<br />";
$body .= "<strong>E-mail:</strong> ".$email."<br />";
$body .= "<strong>Teléfono:</strong> ".$telefono."<br />";
$body .= "<strong>Mensaje:</strong> <br />".$comment."";
$mail->Body = $body; // Mensaje a enviar


if ($mail->send()){
	echo json_encode(['success' => true, 'message' => 'Mensaje enviado correctamente.']);
} else {
	$errorInfo = property_exists($mail, 'ErrorInfo') ? $mail->ErrorInfo : 'Error desconocido al enviar correo.';
	echo json_encode(['success' => false, 'message' => 'Error al enviar el correo.', 'error' => $errorInfo]);
}


?>
