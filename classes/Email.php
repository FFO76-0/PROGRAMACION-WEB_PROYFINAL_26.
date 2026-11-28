<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

class Email {

    public $email;
    public $nombre;
    public $token;

    public function __construct($email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    public function enviarConfirmacion() {
        $mail = $this->crearMailer();
        $mail->Subject = 'Confirma tu Cuenta';

        $nombre = htmlspecialchars($this->nombre, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $url = $this->urlAplicacion() . '/confirmar-cuenta?token=' . rawurlencode($this->token);
        $mail->Body = "<html><p><strong>Hola {$nombre}</strong> Has creado tu cuenta en App Salón, solo debes confirmarla presionando el siguiente enlace.</p>";
        $mail->Body .= "<p>Presiona aquí: <a href=\"{$url}\">Confirmar Cuenta</a></p>";
        $mail->Body .= '<p>Si tú no solicitaste este cambio, puedes ignorar el mensaje.</p></html>';

        $mail->send();
    }

    public function enviarInstrucciones() {
        $mail = $this->crearMailer();
        $mail->Subject = 'Reestablece tu password';

        $nombre = htmlspecialchars($this->nombre, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $url = $this->urlAplicacion() . '/recuperar?token=' . rawurlencode($this->token);
        $mail->Body = "<html><p><strong>Hola {$nombre}</strong> Has solicitado reestablecer tu password, sigue el siguiente enlace para hacerlo.</p>";
        $mail->Body .= "<p>Presiona aquí: <a href=\"{$url}\">Reestablecer Password</a></p>";
        $mail->Body .= '<p>Si tú no solicitaste este cambio, puedes ignorar el mensaje.</p></html>';

        $mail->send();
    }

    private function crearMailer(): PHPMailer {
        $host = getenv('SMTP_HOST');
        $username = getenv('SMTP_USER');
        $password = getenv('SMTP_PASSWORD');
        $fromEmail = getenv('SMTP_FROM_EMAIL');

        if (!$host || !$username || !$password || !$fromEmail) {
            throw new RuntimeException('Configura SMTP_HOST, SMTP_USER, SMTP_PASSWORD y SMTP_FROM_EMAIL para enviar correos.');
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Port = (int) (getenv('SMTP_PORT') ?: 587);
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->setFrom($fromEmail, getenv('SMTP_FROM_NAME') ?: 'AppSalon');
        $mail->addAddress($this->email, $this->nombre);
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        return $mail;
    }

    private function urlAplicacion(): string {
        return rtrim(getenv('APP_URL') ?: 'http://localhost:3000', '/');
    }
}
