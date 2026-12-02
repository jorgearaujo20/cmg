<?php

// Redirecionar ou parar o processamento quando o usuario nao acessa o arquivo index.php
if (!defined('C7E3L8K9E5')) {
    //header("Location: /");
    die("Erro: Página não encontrada!<br>");
}

// Importar classes PHPMailer para o namespace global
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Enviar e-mail 
function sendEmail($option_conf_email, $email_data)
{
    //echo "Enviar e-mail: $email_data!<br>";
    //var_dump($email_data);

    // ID do e-mail estatico utilizado para enviar e-mail
    //$option_conf_email = 2;

    // Chamar a funcao para recuperar as credenciais do e-mail
    $value_email = confEmail($option_conf_email ? $option_conf_email : 1);

    // Acessar o IF quando encontrar as credenciais do e-mail
    if ($value_email) {
        // Incluir o composer
        require './lib/vendor/autoload.php';

        // Instanciar a classe PHP Mailer
        $mail = new PHPMailer(true);

        try {
            //Configuracao do servidor responsavel em enviar e-mail
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;  
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();
            $mail->Host       = $value_email['host_server'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $value_email['username'];
            $mail->Password   = $value_email['password'];
            $mail->SMTPSecure = $value_email['smtpsecure'];
            $mail->Port       = $value_email['port'];

            // Destinatario
            $mail->setFrom($value_email['email'], $value_email['name']);
            $mail->addAddress($email_data['to_email'], $email_data['to_name']);

            // Conteudo do e-mail
            $mail->isHTML(true);
            $mail->Subject = $email_data['subject'];
            $mail->Body    = $email_data['content_html'];
            $mail->AltBody = $email_data['content_text'];

            // Enviar e-mail
            $mail->send();
            //echo 'E-mail enviado com sucesso!<br>';

            // Retorna true quando enviar o e-mail com sucesso
            return true;
        } catch (Exception $e) {
            //echo "Erro: E-mail não enviado com sucesso!<br>. Mailer Error: {$mail->ErrorInfo}";
            // Retorna false quando não enviar o e-mail com sucesso
            return false;
        }
    }else{
        //echo "Erro: E-mail não enviado com sucesso!<br>";
        // Retorna false quando não enviar o e-mail com sucesso
        return false;
    }
}

// Recuperar as credencias do e-mail no banco de dados
function confEmail($option_conf_email)
{

    // Incluir o arquivo com a conexao com o banco de dados
    include './config/connection.php';

    // QUERY para recuperar as credenciar do servidor de e-mail
    $query_conf_email = "SELECT name, email, host_server, username, password, smtpsecure, port 
                FROM adms_confs_emails
                WHERE id = $option_conf_email
                LIMIT 1";

    // Executar a QUERY
    $result_conf_email = mysqli_query($conn, $query_conf_email);

    // Acessa o IF quando encontrar as credencias no banco de dados
    if (($result_conf_email) and ($result_conf_email->num_rows != 0)) {
        // Ler o resultado retornado do banco de dados
        $row_conf_email = mysqli_fetch_assoc($result_conf_email);

        // Retornar as credencias do servidor
        return $row_conf_email;
    } else {
        return false;
    }
}
